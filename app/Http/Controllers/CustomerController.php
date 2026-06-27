<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // Fetch sent enquiries
        $enquiries = Enquiry::with(['property.category', 'property.sellerProfile.user'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        // Fetch favorite properties from session
        $favoriteIds = session()->get('favorites', []);
        $favorites = Property::with(['category', 'sellerProfile.user', 'mainImage'])
            ->whereIn('id', $favoriteIds)
            ->where('status', 'available')
            ->get();

        return view('customer.dashboard', compact('enquiries', 'favorites'));
    }

    public function toggleFavorite($id)
    {
        $property = Property::findOrFail($id);
        $favorites = session()->get('favorites', []);

        if (in_array($property->id, $favorites)) {
            // Remove from favorites
            $favorites = array_filter($favorites, fn($favId) => $favId != $property->id);
            $message = 'Property removed from your favorites.';
        } else {
            // Add to favorites
            $favorites[] = $property->id;
            $message = 'Property added to your favorites!';
        }

        session()->put('favorites', $favorites);

        return back()->with('success', $message);
    }
}
