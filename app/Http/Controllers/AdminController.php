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
