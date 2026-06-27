@extends('layouts.seller')

@section('page_title', 'Edit Property Listing')

@section('content')
<div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-md max-w-4xl mx-auto">
    
    <form action="{{ route('seller.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PATCH')
        
        <!-- Basic Info Section -->
        <div class="space-y-4">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3">Basic Information</h3>
            
            <!-- Title -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Property Title</label>
                <input type="text" name="title" required value="{{ old('title', $property->title) }}" placeholder="e.g. Spacious 3 BHK Flat in Salt Lake Sector V" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
            </div>

            <!-- Description -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Detailed Description</label>
                <textarea name="description" rows="5" required placeholder="Describe the layout, building quality, location advantage, amenities, terms, etc." class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">{{ old('description', $property->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-6">
                <!-- Category -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Property Category</label>
                    <select name="category_id" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $property->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Listing Type -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Listing Purpose</label>
                    <select name="listing_type" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                        <option value="rent" {{ $property->listing_type === 'rent' ? 'selected' : '' }}>For Rent</option>
                        <option value="sale" {{ $property->listing_type === 'sale' ? 'selected' : '' }}>For Sale</option>
                    </select>
                </div>

                <!-- Status -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Listing Status</label>
                    <select name="status" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                        @if($property->status === 'approved')
                            <option value="approved" selected>Published (Approved)</option>
                        @elseif($property->status === 'payment_submitted')
                            <option value="payment_submitted" selected>Submitted (Pending Review)</option>
                        @elseif($property->status === 'pending_payment')
                            <option value="pending_payment" selected>Pending Payment</option>
                        @elseif($property->status === 'rejected')
                            <option value="rejected" selected>Rejected</option>
                        @endif
                        <option value="draft" {{ $property->status === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="expired" {{ $property->status === 'expired' ? 'selected' : '' }}>Expired / Off-Market</option>
                    </select>
                </div>

                <!-- Price -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Price (INR ₹)</label>
                    <input type="number" name="price" required value="{{ old('price', round($property->price)) }}" placeholder="e.g. 25000" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>
        </div>

        <!-- Specifications & Sizing Section -->
        <div class="space-y-4">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3">Property Specifications</h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Area -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Built-up / Plot Area</label>
                    <div class="flex gap-2">
                        <input type="number" name="area" required value="{{ old('area', round($property->area)) }}" placeholder="e.g. 1200" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                        <select name="area_unit" class="bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all shrink-0">
                            <option value="sqft" {{ $property->area_unit === 'sqft' ? 'selected' : '' }}>Sq. Ft.</option>
                            <option value="katha" {{ $property->area_unit === 'katha' ? 'selected' : '' }}>Katha</option>
                            <option value="bigha" {{ $property->area_unit === 'bigha' ? 'selected' : '' }}>Bigha</option>
                        </select>
                    </div>
                </div>

                <!-- Bedrooms -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Bedrooms Count</label>
                    <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" placeholder="e.g. 3 (leave blank if N/A)" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Bathrooms -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Bathrooms Count</label>
                    <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" placeholder="e.g. 2" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>

                <!-- Parking -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Parking Space Count</label>
                    <input type="number" name="parking" value="{{ old('parking', $property->parking) }}" placeholder="e.g. 1" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>
        </div>

        <!-- Location Section -->
        <div class="space-y-4">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3">Address &amp; Location</h3>
            
            <!-- Address line -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Street Address</label>
                <input type="text" name="address" required value="{{ old('address', $property->address) }}" placeholder="e.g. Flat 3A, BJ Block, Sector II" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- City -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">City</label>
                    <input type="text" name="city" required value="{{ old('city', $property->city) }}" placeholder="e.g. Kolkata" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>

                <!-- Locality -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Locality / Neighborhood</label>
                    <input type="text" name="locality" value="{{ old('locality', $property->locality) }}" placeholder="e.g. Salt Lake" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Maps Embed Link -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Google Maps Iframe Embed Source URL (Optional)</label>
                <input type="text" name="google_maps_link" value="{{ old('google_maps_link', $property->google_maps_link) }}" placeholder="e.g. https://www.google.com/maps/embed?pb=..." class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
            </div>
        </div>

        <!-- Amenities Features -->
        <div class="space-y-4">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3">Amenities / Features</h3>
            
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm text-slate-700">
                @foreach(['Wifi', 'Security Lift', 'Power Backup', 'Gym', 'Gated Community', 'Air Conditioning', 'Private Garden', 'Furnished', 'Semi-Furnished', '24/7 Water Supply', 'Gas Pipeline'] as $feat)
                    <label class="flex items-center gap-2 cursor-pointer py-1.5 px-3 rounded-xl border border-slate-100 bg-slate-50 hover:bg-slate-100 transition-colors">
                        <input type="checkbox" name="features[]" value="{{ $feat }}" class="rounded text-emerald-600 border-slate-350 focus:ring-emerald-500" {{ is_array($property->features) && in_array($feat, $property->features) ? 'checked' : '' }}>
                        <span>{{ $feat }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Property Photos Upload -->
        <div class="space-y-6">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3">Photos Manager</h3>
            
            <!-- Existing Images -->
            @if($property->images->count() > 0)
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Current Uploaded Photos</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        @foreach($property->images as $img)
                            <div class="relative rounded-xl overflow-hidden h-24 border border-slate-200 shadow-sm">
                                <img src="{{ $img->image_path }}" alt="Property layout photo" class="w-full h-full object-cover">
                                @if($img->is_main)
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded bg-emerald-600 text-white font-bold text-3xs uppercase tracking-wider">Cover</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 font-semibold">Upload More Images (Max 10 total. New files will be appended to the current gallery.)</label>
                <input type="file" name="images[]" multiple accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex justify-end gap-4 pt-6 border-t border-slate-100">
            <a href="{{ route('seller.dashboard') }}" class="border border-slate-200 hover:bg-slate-50 text-slate-600 font-semibold px-6 py-2.5 rounded-xl text-sm transition-all">
                Cancel
            </a>
            <button type="submit" class="gradient-bg hover:shadow shadow-emerald-500/10 text-white font-bold py-2.5 px-6 rounded-xl transition-all gradient-hover text-sm">
                Save Changes
            </button>
        </div>

    </form>
</div>
@endsection
