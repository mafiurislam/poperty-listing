<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Property;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->take(4)->get();
        
        $featuredProperties = Property::with(['category', 'sellerProfile.user', 'images'])
            ->where('status', 'approved')
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        $latestProperties = Property::with(['category', 'sellerProfile.user', 'images'])
            ->where('status', 'approved')
            ->latest()
            ->take(6)
            ->get();

        // Get unique cities for search dropdown
        $cities = Property::where('status', 'approved')
            ->distinct()
            ->pluck('city');

        return view('public.home', compact('categories', 'featuredProperties', 'latestProperties', 'cities'));
    }

    public function browse(Request $request)
    {
        $query = Property::with(['category', 'sellerProfile.user', 'images'])
            ->where('status', 'approved');

        // Filter by Search Keyword (Title, Description, Address)
        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%")
                  ->orWhere('address', 'like', "%{$keyword}%")
                  ->orWhere('locality', 'like', "%{$keyword}%");
            });
        }

        // Filter by Listing Type (Rent / Sale)
        if ($request->filled('listing_type') && in_array($request->listing_type, ['rent', 'sale'])) {
            $query->where('listing_type', $request->listing_type);
        }

        // Filter by Category
        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by City
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        // Filter by Min Price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // Filter by Max Price
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by Bedrooms
        if ($request->filled('bedrooms')) {
            if ($request->bedrooms == '4+') {
                $query->where('bedrooms', '>=', 4);
            } else {
                $query->where('bedrooms', $request->bedrooms);
            }
        }

        // Filter by Amenities / Features
        if ($request->filled('features') && is_array($request->features)) {
            foreach ($request->features as $feature) {
                $query->where('features', 'like', "%\"{$feature}\"%");
            }
        }

        $properties = $query->latest()->paginate(9)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        
        $cities = Property::where('status', 'approved')
            ->distinct()
            ->pluck('city');

        return view('public.browse', compact('properties', 'categories', 'cities'));
    }

    public function show($slug)
    {
        $property = Property::with(['category', 'sellerProfile.user', 'images', 'sellerProfile.properties'])
            ->where('slug', $slug)
            ->where(function($q) {
                // Allow seller to view their own property even if not approved
                if (Auth::check() && Auth::user()->role === 'seller' && Auth::user()->sellerProfile) {
                    $q->where('status', 'approved')
                      ->orWhere('seller_profile_id', Auth::user()->sellerProfile->id);
                } else {
                    $q->where('status', 'approved');
                }
            })
            ->firstOrFail();

        // Increment view count
        $property->increment('views_count');
        
        // Also increment total views for the seller profile
        $property->sellerProfile->increment('total_views');

        // Similar properties in the same category
        $similarProperties = Property::with(['category', 'images', 'sellerProfile.user'])
            ->where('category_id', $property->category_id)
            ->where('id', '!=', $property->id)
            ->where('status', 'approved')
            ->take(3)
            ->get();

        return view('public.show', compact('property', 'similarProperties'));
    }

    public function submitEnquiry(Request $request, Property $property)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'message' => 'required|string|max:2000',
        ]);

        Enquiry::create([
            'property_id' => $property->id,
            'user_id' => Auth::check() ? Auth::id() : null,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'status' => 'new',
        ]);

        return back()->with('success', 'Your enquiry has been submitted successfully! The seller will contact you shortly.');
    }

    public function dashboardRedirect()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = Auth::user()->role;

        if ($role === 'super_admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('seller.dashboard');
    }
}
