@extends('layouts.seller')

@section('page_title', 'Post New Property')

@section('content')
<div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-md max-w-4xl mx-auto">
    
    <form action="{{ route('seller.properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        
        <!-- Basic Info Section -->
        <div class="space-y-4">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3">Basic Information</h3>
            
            <!-- Title -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Property Title</label>
                <input type="text" name="title" required value="{{ old('title') }}" placeholder="e.g. Spacious 3 BHK Flat in Salt Lake Sector V" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
            </div>

            <!-- Description -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Detailed Description</label>
                <textarea name="description" rows="5" required placeholder="Describe the layout, building quality, location advantage, amenities, terms, etc." class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Category -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Property Category</label>
                    <select name="category_id" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Listing Type -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Listing Purpose</label>
                    <select name="listing_type" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                        <option value="rent">For Rent</option>
                        <option value="sale">For Sale</option>
                    </select>
                </div>

                <!-- Price -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Price (INR ₹)</label>
                    <input type="number" name="price" required value="{{ old('price') }}" placeholder="e.g. 25000" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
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
                        <input type="number" name="area" required value="{{ old('area') }}" placeholder="e.g. 1200" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                        <select name="area_unit" class="bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all shrink-0">
                            <option value="sqft">Sq. Ft.</option>
                            <option value="katha">Katha</option>
                            <option value="bigha">Bigha</option>
                        </select>
                    </div>
                </div>

                <!-- Bedrooms -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Bedrooms Count</label>
                    <input type="number" name="bedrooms" value="{{ old('bedrooms') }}" placeholder="e.g. 3 (leave blank if N/A)" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Bathrooms -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Bathrooms Count</label>
                    <input type="number" name="bathrooms" value="{{ old('bathrooms') }}" placeholder="e.g. 2" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>

                <!-- Parking -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Parking Space Count</label>
                    <input type="number" name="parking" value="{{ old('parking', 0) }}" placeholder="e.g. 1" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>
        </div>

        <!-- Location Section -->
        <div class="space-y-4">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3">Address &amp; Location</h3>
            
            <!-- Address line -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Street Address</label>
                <input type="text" name="address" required value="{{ old('address') }}" placeholder="e.g. Flat 3A, BJ Block, Sector II" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- City -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">City</label>
                    <input type="text" name="city" required value="{{ old('city') }}" placeholder="e.g. Kolkata" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>

                <!-- Locality -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Locality / Neighborhood</label>
                    <input type="text" name="locality" value="{{ old('locality') }}" placeholder="e.g. Salt Lake" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Maps Embed Link -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Google Maps Iframe Embed Source URL (Optional)</label>
                <input type="text" name="google_maps_link" value="{{ old('google_maps_link') }}" placeholder="e.g. https://www.google.com/maps/embed?pb=..." class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                <p class="text-2xs text-slate-400 font-light">To find this, go to Google Maps -> Share -> Embed Map, and copy the URL inside the src="..." attribute.</p>
            </div>
        </div>

        <!-- Amenities Features -->
        <div class="space-y-4">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3">Amenities / Features</h3>
            
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm text-slate-700">
                @foreach(['Wifi', 'Security Lift', 'Power Backup', 'Gym', 'Gated Community', 'Air Conditioning', 'Private Garden', 'Furnished', 'Semi-Furnished', '24/7 Water Supply', 'Gas Pipeline'] as $feat)
                    <label class="flex items-center gap-2 cursor-pointer py-1.5 px-3 rounded-xl border border-slate-100 bg-slate-50 hover:bg-slate-100 transition-colors">
                        <input type="checkbox" name="features[]" value="{{ $feat }}" class="rounded text-emerald-600 border-slate-350 focus:ring-emerald-500">
                        <span>{{ $feat }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Property Photos Upload -->
        <div class="space-y-4">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3">Property Photos</h3>
            
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 font-semibold">Select Images (Max 10 files. First image will be marked as cover/main photo.)</label>
                <input type="file" name="images[]" required multiple accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex justify-end gap-4 pt-6 border-t border-slate-100">
            <a href="{{ route('seller.dashboard') }}" class="border border-slate-200 hover:bg-slate-50 text-slate-600 font-semibold px-6 py-2.5 rounded-xl text-sm transition-all">
                Cancel
            </a>
            <button type="submit" class="gradient-bg hover:shadow shadow-emerald-500/10 text-white font-bold py-2.5 px-6 rounded-xl transition-all gradient-hover text-sm">
                Publish Listing
            </button>
        </div>

    </form>
</div>
@endsection
