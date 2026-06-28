<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Property;
use App\Models\SellerProfile;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_sellers' => User::where('role', 'seller')->count(),
            'total_listings' => Property::count(),
            'pending_approval' => Property::where('status', 'payment_submitted')->count(),
            'approved_listings' => Property::where('status', 'approved')->count(),
            'total_views' => Property::sum('views_count'),
        ];

        // Fetch properties pending review (where payment proof has been submitted)
        $pendingProperties = Property::with(['category', 'sellerProfile.user'])
            ->where('status', 'payment_submitted')
            ->latest()
            ->get();

        // Fetch recent properties
        $recentProperties = Property::with(['category', 'sellerProfile.user'])
            ->latest()
            ->take(5)
            ->get();

        // Fetch current QR Code
        $qrCode = Setting::get('payment_qr_code');

        return view('admin.dashboard', compact('stats', 'pendingProperties', 'recentProperties', 'qrCode'));
    }

    public function showProperty(Property $property)
    {
        return view('admin.properties.show_pending', compact('property'));
    }

    public function verifyProperty(Request $request, Property $property)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_remarks' => 'required_if:status,rejected|nullable|string|max:1000',
        ]);

        $property->update([
            'status' => $request->status,
            'admin_remarks' => $request->status === 'rejected' ? $request->admin_remarks : null,
        ]);

        $statusText = $request->status === 'approved' ? 'approved & published' : 'rejected';

        return redirect()->route('admin.dashboard')->with('success', "Property '{$property->title}' has been successfully {$statusText}.");
    }

    public function updateQrCode(Request $request)
    {
        $request->validate([
            'payment_qr_code' => 'required|image|mimes:jpeg,png,jpg|max:3072',
        ]);

        if ($request->hasFile('payment_qr_code')) {
            $file = $request->file('payment_qr_code');
            $filename = 'qr_code_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('settings', $filename, 'public');
            
            Setting::set('payment_qr_code', '/storage/' . $path);
        }

        return back()->with('success', 'Payment QR Code updated successfully!');
    }

    public function settings()
    {
        $settings = [
            'site_name' => Setting::get('site_name', 'Banglar Bariwala'),
            'site_tagline' => Setting::get('site_tagline', "Bengal's Premium Property Listing Portal"),
            'primary_color' => Setting::get('primary_color', '#059669'),
            'secondary_color' => Setting::get('secondary_color', '#10b981'),
            'company_name' => Setting::get('company_name', 'Banglar Bariwala'),
            'contact_phone' => Setting::get('contact_phone', '+91 (33) 4001-5002'),
            'whatsapp_number' => Setting::get('whatsapp_number', '+919876543210'),
            'contact_email' => Setting::get('contact_email', 'support@banglarbariwala.com'),
            'office_address' => Setting::get('office_address', 'Salt Lake Sector V, Kolkata, India'),
            'site_logo' => Setting::get('site_logo'),
            'site_favicon' => Setting::get('site_favicon'),
            'homepage_banner' => Setting::get('homepage_banner'),
            'footer_logo' => Setting::get('footer_logo'),
            
            'logo_width' => Setting::get('logo_width', '150'),
            'theme_header_bg' => Setting::get('theme_header_bg', '#000000'),
            'theme_body_bg' => Setting::get('theme_body_bg', '#000000'),
            'theme_footer_bg' => Setting::get('theme_footer_bg', '#000000'),
            'theme_text_color' => Setting::get('theme_text_color', '#FFFFFF'),
            'theme_button_bg' => Setting::get('theme_button_bg', '#660033'),
            'theme_button_hover' => Setting::get('theme_button_hover', '#7A003D'),
            'theme_link_color' => Setting::get('theme_link_color', '#FFFFFF'),
        ];

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_tagline' => 'required|string|max:255',
            'primary_color' => 'required|string|size:7|starts_with:#',
            'secondary_color' => 'required|string|size:7|starts_with:#',
            'company_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'whatsapp_number' => 'required|string|max:20',
            'contact_email' => 'required|email|max:255',
            'office_address' => 'required|string|max:500',
            'site_logo' => 'nullable|image|mimes:png,jpg,jpeg,svg,gif|max:2048',
            'site_favicon' => 'nullable|image|mimes:png,jpg,jpeg,ico|max:1024',
            'homepage_banner' => 'nullable|image|mimes:png,jpg,jpeg|max:4096',
            'footer_logo' => 'nullable|image|mimes:png,jpg,jpeg,svg,gif|max:2048',
            
            'logo_width' => 'required|integer|between:50,400',
            'theme_header_bg' => 'required|string|size:7|starts_with:#',
            'theme_body_bg' => 'required|string|size:7|starts_with:#',
            'theme_footer_bg' => 'required|string|size:7|starts_with:#',
            'theme_text_color' => 'required|string|size:7|starts_with:#',
            'theme_button_bg' => 'required|string|size:7|starts_with:#',
            'theme_button_hover' => 'required|string|size:7|starts_with:#',
            'theme_link_color' => 'required|string|size:7|starts_with:#',
        ]);

        $settings = $request->only([
            'site_name', 'site_tagline', 'primary_color', 'secondary_color',
            'company_name', 'contact_phone', 'whatsapp_number', 'contact_email', 'office_address',
            'logo_width', 'theme_header_bg', 'theme_body_bg', 'theme_footer_bg',
            'theme_text_color', 'theme_button_bg', 'theme_button_hover', 'theme_link_color'
        ]);

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        // Handle File Uploads
        $files = ['site_logo', 'site_favicon', 'homepage_banner', 'footer_logo'];
        foreach ($files as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $file = $request->file($fileKey);
                $filename = $fileKey . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('branding', $filename, 'public');
                Setting::set($fileKey, '/storage/' . $path);
            }
        }

        return back()->with('success', 'Website settings and branding updated successfully!');
    }

    // Category CRUD
    public function categoriesIndex()
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function categoriesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:residential,commercial,land,agricultural',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|url|max:255',
            'sort_order' => 'required|integer',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'type' => $request->type,
            'description' => $request->description,
            'icon' => $request->icon ?? 'home',
            'image' => $request->image,
            'sort_order' => $request->sort_order,
            'is_active' => true,
        ]);

        return back()->with('success', 'Category created successfully!');
    }

    public function categoriesUpdate(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:residential,commercial,land,agricultural',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|url|max:255',
            'sort_order' => 'required|integer',
            'is_active' => 'required|boolean',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'type' => $request->type,
            'description' => $request->description,
            'icon' => $request->icon ?? 'home',
            'image' => $request->image,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ]);

        return back()->with('success', 'Category updated successfully!');
    }

    public function categoriesDestroy(Category $category)
    {
        if ($category->properties()->count() > 0) {
            return back()->with('error', 'Cannot delete category as it has property listings assigned to it.');
        }

        $category->delete();
        return back()->with('success', 'Category deleted successfully!');
    }
}
