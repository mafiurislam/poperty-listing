@extends('layouts.public')

@section('content')
<section class="py-12 min-h-screen" style="background-color: var(--body-bg);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-10 space-y-2">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white" data-i18n="nav_browse">Browse Properties</h1>
            <p class="text-slate-300 font-light text-sm">
                Showing {{ $properties->firstItem() ?? 0 }} - {{ $properties->lastItem() ?? 0 }} of {{ $properties->total() }} available listings
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Sidebar Filter Panel -->
            <div class="lg:col-span-4 rounded-3xl p-6 space-y-6 sticky top-24 glass-card">
                <div class="flex justify-between items-center pb-4 border-b" style="border-color: var(--border-color);">
                    <h3 class="font-bold text-lg text-white flex items-center gap-2">
                        <i class="fa-solid fa-sliders" style="color: var(--primary-color);"></i> Filters
                    </h3>
                    <a href="{{ route('properties.browse') }}" class="text-xs font-semibold hover:text-white transition-colors" style="color: var(--primary-color);">Clear All</a>
                </div>

                <form action="{{ route('properties.browse') }}" method="GET" class="space-y-5">
                    <!-- Keyword -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-300" data-i18n="search_keyword_placeholder">Search Keyword</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400"><i class="fa-solid fa-magnifying-glass text-xs"></i></span>
                            <input type="text" name="keyword" value="{{ request('keyword') }}" data-i18n-placeholder="search_keyword_placeholder" placeholder="e.g. flat, salt lake" class="w-full bg-slate-800/50 border text-white rounded-xl py-2.5 pl-9 pr-4 text-sm focus:outline-none focus:border-emerald-500 transition-all placeholder:text-slate-400" style="border-color: var(--border-color);">
                        </div>
                    </div>

                    <!-- Listing Type -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-300">Listing Type</label>
                        <select name="listing_type" class="w-full bg-slate-800/50 border text-white rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 transition-all" style="border-color: var(--border-color);">
                            <option value="">Any Type</option>
                            <option value="rent" {{ request('listing_type') == 'rent' ? 'selected' : '' }}>For Rent</option>
                            <option value="sale" {{ request('listing_type') == 'sale' ? 'selected' : '' }}>For Sale</option>
                        </select>
                    </div>

                    <!-- Category -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-300">Property Type</label>
                        <select name="category" class="w-full bg-slate-800/50 border text-white rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 transition-all" style="border-color: var(--border-color);">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- City -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-300">City Location</label>
                        <select name="city" class="w-full bg-slate-800/50 border text-white rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 transition-all" style="border-color: var(--border-color);">
                            <option value="">All Cities</option>
                            @foreach($cities as $city)
                                <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-300">Min Price (₹)</label>
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full bg-slate-800/50 border text-white rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 transition-all" style="border-color: var(--border-color);">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-300">Max Price (₹)</label>
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full bg-slate-800/50 border text-white rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 transition-all" style="border-color: var(--border-color);">
                        </div>
                    </div>

                    <!-- Bedrooms -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-300" data-i18n="bedrooms">Bedrooms</label>
                        <div class="grid grid-cols-5 gap-2">
                            @foreach(['1', '2', '3', '4', '4+'] as $beds)
                                <label class="cursor-pointer text-center">
                                    <input type="radio" name="bedrooms" value="{{ $beds }}" class="peer hidden" {{ request('bedrooms') == $beds ? 'checked' : '' }}>
                                    <span class="block py-2 border rounded-xl text-xs font-semibold text-slate-350 hover:bg-slate-800 peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-600 transition-all" style="border-color: var(--border-color);">
                                        {{ $beds }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Features Checklist -->
                    <div class="space-y-2.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-300">Amenities</label>
                        <div class="grid grid-cols-2 gap-2 text-sm text-slate-300">
                            @foreach(['Wifi', 'Security Lift', 'Power Backup', 'Gym', 'Gated Community', 'Air Conditioning', 'Private Garden'] as $amenity)
                                <label class="flex items-center gap-2 cursor-pointer py-1">
                                    <input type="checkbox" name="features[]" value="{{ $amenity }}" class="rounded border-slate-700 bg-slate-850 text-emerald-600 focus:ring-emerald-500" {{ is_array(request('features')) && in_array($amenity, request('features')) ? 'checked' : '' }}>
                                    <span>{{ $amenity }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Apply Filters Button -->
                    <button type="submit" class="w-full btn-primary py-3 text-sm">
                        Apply Filters
                    </button>
                </form>
            </div>

            <!-- Listings Grid -->
            <div class="lg:col-span-8 space-y-8">
                
                @if($properties->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($properties as $property)
                            <!-- Property Card -->
                            <div class="group rounded-3xl overflow-hidden flex flex-col glass-card hover:shadow-xl transition-all duration-300">
                                
                                <!-- Image -->
                                <div class="relative h-56 overflow-hidden">
                                    <img loading="lazy" src="{{ $property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop' }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    
                                    <!-- Badges -->
                                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                                        <span class="px-2.5 py-1 rounded-xl text-[10px] font-bold uppercase tracking-wider text-white shadow-md" style="background-color: var(--primary-color);">
                                            For {{ ucfirst($property->listing_type) }}
                                        </span>
                                        @if($property->sellerProfile->isPremium())
                                            <span class="px-2.5 py-1 rounded-xl text-[10px] font-bold uppercase tracking-wider bg-amber-500 text-white shadow-md flex items-center gap-1">
                                                <i class="fa-solid fa-crown text-[8px]"></i> Premium
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Price -->
                                    <div class="absolute bottom-4 right-4 bg-slate-900/80 backdrop-blur-md px-3.5 py-1.5 rounded-xl text-white font-bold text-base shadow">
                                        {{ $property->formatted_price }}
                                        @if($property->listing_type === 'rent')
                                            <span class="text-[10px] font-light text-slate-300">/mo</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Details -->
                                <div class="p-5 flex-grow flex flex-col justify-between space-y-4">
                                    <div class="space-y-1.5">
                                        <!-- Category & Location -->
                                        <div class="flex items-center justify-between text-slate-300 text-[10px] uppercase tracking-wider">
                                            <span class="font-bold" style="color: var(--primary-color);">{{ $property->category->name }}</span>
                                            <span class="flex items-center gap-0.5"><i class="fa-solid fa-location-dot"></i> {{ $property->city }}</span>
                                        </div>

                                        <a href="{{ route('properties.show', $property->slug) }}" class="block">
                                            <h3 class="text-base font-bold text-white hover:text-emerald-400 transition-colors line-clamp-1">
                                                {{ $property->title }}
                                            </h3>
                                        </a>

                                        <p class="text-slate-350 font-light text-xs line-clamp-2 leading-relaxed">
                                            {{ $property->description }}
                                        </p>
                                    </div>

                                    <!-- Amenities -->
                                    <div class="grid grid-cols-3 gap-1 py-2.5 text-[10px] text-slate-300 border-t border-b" style="border-color: var(--border-color);">
                                        @if($property->bedrooms)
                                            <div class="flex items-center gap-1 justify-center">
                                                <i class="fa-solid fa-bed" style="color: var(--primary-color);"></i>
                                                <span>{{ $property->bedrooms }} Beds</span>
                                            </div>
                                        @endif
                                        @if($property->bathrooms)
                                            <div class="flex items-center gap-1 justify-center">
                                                <i class="fa-solid fa-bath" style="color: var(--primary-color);"></i>
                                                <span>{{ $property->bathrooms }} Baths</span>
                                            </div>
                                        @endif
                                        <div class="flex items-center gap-1 justify-center">
                                            <i class="fa-solid fa-maximize" style="color: var(--primary-color);"></i>
                                            <span>{{ round($property->area) }} {{ $property->area_unit }}</span>
                                        </div>
                                    </div>

                                    <!-- Host & Actions -->
                                    <div class="flex justify-between items-center pt-1.5">
                                        <!-- Host Info -->
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-full gradient-bg flex items-center justify-center text-white font-bold text-[10px] uppercase shadow">
                                                {{ substr($property->sellerProfile->business_name ?? $property->sellerProfile->user->name, 0, 1) }}
                                            </div>
                                            <div class="text-[10px]">
                                                <p class="font-bold text-white line-clamp-1">{{ $property->sellerProfile->business_name ?? $property->sellerProfile->user->name }}</p>
                                                <span class="text-slate-400 font-light">Verified Host</span>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex items-center gap-2">
                                            <form action="{{ route('properties.favorite', $property->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="w-8 h-8 rounded-lg border flex items-center justify-center hover:bg-slate-800 transition-colors {{ in_array($property->id, session('favorites', [])) ? 'text-rose-500 bg-slate-800' : 'text-slate-400' }}" style="border-color: var(--border-color);">
                                                    <i class="fa-solid fa-heart text-xs"></i>
                                                </button>
                                            </form>
                                            <a href="{{ route('properties.show', $property->slug) }}" class="btn-primary py-1 px-2.5 text-2xs">
                                                <span data-i18n="view_details">Details</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="pt-6">
                        {{ $properties->links() }}
                    </div>

                @else
                    <!-- No listings state -->
                    <div class="rounded-3xl p-12 text-center space-y-5 shadow-sm glass-card">
                        <div class="w-16 h-16 rounded-full bg-slate-850 text-slate-400 flex items-center justify-center mx-auto text-2xl">
                            <i class="fa-solid fa-magnifying-glass-chart"></i>
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-xl font-bold text-white">No Listings Found</h3>
                            <p class="text-slate-300 text-sm font-light max-w-md mx-auto">
                                We couldn't find any properties matching your current filter choices. Try broadening your criteria or keyword search.
                            </p>
                        </div>
                        <a href="{{ route('properties.browse') }}" class="btn-primary">
                            Reset Search
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>
@endsection
