<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Enquiry;
use App\Models\SellerProfile;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SellerController extends Controller
{
    private function getSellerProfile()
    {
        $profile = Auth::user()->sellerProfile;
        if (!$profile) {
            // Self-healing: create profile if missing
            $profile = SellerProfile::create([
                'user_id' => Auth::id(),
                'kyc_status' => 'approved', // KYC is auto-approved under simplified flow
                'membership_status' => 'approved', // Membership is auto-approved
            ]);
        }
        return $profile;
    }

    public function dashboard()
    {
        $profile = $this->getSellerProfile();
        
        $stats = [
            'total_listings' => $profile->properties()->count(),
            'approved_listings' => $profile->properties()->where('status', 'approved')->count(),
            'pending_payment' => $profile->properties()->where('status', 'pending_payment')->count(),
            'pending_approval' => $profile->properties()->where('status', 'payment_submitted')->count(),
            'rejected_listings' => $profile->properties()->where('status', 'rejected')->count(),
            'views' => $profile->total_views,
            'leads_count' => Enquiry::whereHas('property', function($q) use ($profile) {
                $q->where('seller_profile_id', $profile->id);
            })->count(),
            'pending_leads' => Enquiry::whereHas('property', function($q) use ($profile) {
                $q->where('seller_profile_id', $profile->id);
            })->where('status', 'new')->count()
        ];

        $properties = $profile->properties()->with(['category', 'mainImage'])->latest()->get();

        return view('seller.dashboard', compact('profile', 'stats', 'properties'));
    }

    public function profile()
    {
        $profile = $this->getSellerProfile();
        return view('seller.profile', compact('profile'));
    }

    public function profileUpdate(Request $request)
    {
        $profile = $this->getSellerProfile();

        $request->validate([
            'business_name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'whatsapp_number' => 'required|string|max:15',
            'website' => 'nullable|url|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['business_name', 'bio', 'whatsapp_number', 'website']);

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('profiles', $filename, 'public');
            $data['profile_photo'] = '/storage/' . $path;
        }

        $profile->update($data);

        if ($request->filled('phone')) {
            Auth::user()->update(['phone' => $request->phone]);
        }

        return back()->with('success', 'Profile settings updated successfully!');
    }

    public function propertyCreate()
    {
        $categories = Category::where('is_active', true)->get();
        return view('seller.properties.create', compact('categories'));
    }

    public function propertyStore(Request $request)
    {
        $profile = $this->getSellerProfile();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'listing_type' => 'required|in:rent,sale',
            'area' => 'required|numeric|min:1',
            'area_unit' => 'required|in:sqft,katha,bigha',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'parking' => 'nullable|integer|min:0',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'locality' => 'nullable|string|max:100',
            'google_maps_link' => 'nullable|string',
            'features' => 'nullable|array',
            'images' => 'required|array|min:1|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:3072',
        ]);

        // Generate Slug
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (Property::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $property = Property::create([
            'seller_profile_id' => $profile->id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => $slug,
            'description' => $request->description,
            'price' => $request->price,
            'status' => 'pending_payment', // Listings default to pending_payment
            'listing_type' => $request->listing_type,
            'area' => $request->area,
            'area_unit' => $request->area_unit,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'parking' => $request->parking ?? 0,
            'address' => $request->address,
            'city' => $request->city,
            'locality' => $request->locality,
            'state' => 'West Bengal',
            'google_maps_link' => $request->google_maps_link,
            'is_featured' => $request->filled('is_featured') ? true : false,
            'features' => $request->features ?? [],
            'views_count' => 0,
        ]);

        // Save Images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('properties', $filename, 'public');
                
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => '/storage/' . $path,
                    'is_main' => ($index === 0),
                    'sort_order' => $index,
                ]);
            }
        }

        $profile->increment('total_listings');

        return redirect()->route('seller.properties.pay', $property->id)
            ->with('success', 'Property listing created! Please pay the listing fee to publish.');
    }

    public function pay(Property $property)
    {
        $profile = $this->getSellerProfile();

        if ($property->seller_profile_id !== $profile->id) {
            abort(403, 'Unauthorized action.');
        }

        // Fetch payment QR Code setting
        $qrCode = Setting::get('payment_qr_code');

        return view('seller.properties.pay', compact('property', 'qrCode'));
    }

    public function submitPayment(Request $request, Property $property)
    {
        $profile = $this->getSellerProfile();

        if ($property->seller_profile_id !== $profile->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        if ($request->hasFile('payment_screenshot')) {
            $file = $request->file('payment_screenshot');
            $filename = 'pay_' . $property->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payments', $filename, 'public');
            
            $property->update([
                'payment_screenshot' => '/storage/' . $path,
                'status' => 'payment_submitted', // Transition status to payment_submitted
                'admin_remarks' => null, // Clear any previous remarks
            ]);
        }

        return redirect()->route('seller.dashboard')->with('success', 'Payment proof submitted successfully! Super Admin will review your listing shortly.');
    }

    public function propertyEdit(Property $property)
    {
        $profile = $this->getSellerProfile();

        if ($property->seller_profile_id !== $profile->id) {
            abort(403, 'Unauthorized action.');
        }

        $categories = Category::where('is_active', true)->get();
        return view('seller.properties.edit', compact('property', 'categories'));
    }

    public function propertyUpdate(Request $request, Property $property)
    {
        $profile = $this->getSellerProfile();

        if ($property->seller_profile_id !== $profile->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'listing_type' => 'required|in:rent,sale',
            'status' => 'required|in:draft,pending_payment,payment_submitted,approved,rejected,expired',
            'area' => 'required|numeric|min:1',
            'area_unit' => 'required|in:sqft,katha,bigha',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'parking' => 'nullable|integer|min:0',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'locality' => 'nullable|string|max:100',
            'google_maps_link' => 'nullable|string',
            'features' => 'nullable|array',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:3072',
        ]);

        $property->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'status' => $request->status,
            'listing_type' => $request->listing_type,
            'area' => $request->area,
            'area_unit' => $request->area_unit,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'parking' => $request->parking ?? 0,
            'address' => $request->address,
            'city' => $request->city,
            'locality' => $request->locality,
            'google_maps_link' => $request->google_maps_link,
            'is_featured' => $request->filled('is_featured') ? true : false,
            'features' => $request->features ?? [],
        ]);

        if ($request->hasFile('images')) {
            $highestOrder = PropertyImage::where('property_id', $property->id)->max('sort_order') ?? -1;
            $hasMain = PropertyImage::where('property_id', $property->id)->where('is_main', true)->exists();

            foreach ($request->file('images') as $index => $file) {
                $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('properties', $filename, 'public');
                
                $highestOrder++;
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => '/storage/' . $path,
                    'is_main' => (!$hasMain && $index === 0),
                    'sort_order' => $highestOrder,
                ]);

                if (!$hasMain && $index === 0) {
                    $hasMain = true;
                }
            }
        }

        return redirect()->route('seller.dashboard')->with('success', 'Property listing updated successfully!');
    }

    public function propertyDestroy(Property $property)
    {
        $profile = $this->getSellerProfile();

        if ($property->seller_profile_id !== $profile->id) {
            abort(403, 'Unauthorized action.');
        }

        foreach ($property->images as $img) {
            $relPath = str_replace('/storage/', '', $img->image_path);
            if (Storage::disk('public')->exists($relPath)) {
                Storage::disk('public')->delete($relPath);
            }
        }

        $property->delete();
        $profile->decrement('total_listings');

        return redirect()->route('seller.dashboard')->with('success', 'Property listing deleted successfully!');
    }

    public function leadsList()
    {
        $profile = $this->getSellerProfile();
        
        $leads = Enquiry::with('property')
            ->whereHas('property', function($q) use ($profile) {
                $q->where('seller_profile_id', $profile->id);
            })
            ->latest()
            ->paginate(15);

        return view('seller.leads', compact('leads'));
    }

    public function leadsUpdateStatus(Request $request, Enquiry $enquiry)
    {
        $profile = $this->getSellerProfile();

        if ($enquiry->property->seller_profile_id !== $profile->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'status' => 'required|in:new,contacted,closed',
        ]);

        $enquiry->update(['status' => $request->status]);

        return back()->with('success', 'Lead status updated successfully!');
    }
}
