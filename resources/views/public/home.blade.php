@extends('layouts.public')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden min-h-[85vh] flex items-center pt-10 bg-slate-950">
    <!-- Full-width Responsive Background Image with Dark Overlay -->
    <div class="absolute inset-0 z-0 select-none pointer-events-none">
        <!-- Premium dark overlays for maximum text readability -->
        <div class="absolute inset-0 bg-slate-950"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/85 to-transparent opacity-95"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-slate-950/50 opacity-90"></div>
        
        <!-- Glowing radial spots representing primary/secondary branding -->
        <div class="absolute -top-40 -right-40 w-[500px] h-[500px] rounded-full blur-[150px] opacity-30" style="background-color: var(--primary-color);"></div>
        <div class="absolute bottom-[-100px] left-[-100px] w-[500px] h-[500px] rounded-full blur-[150px] opacity-20" style="background-color: var(--secondary-color);"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-16 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Hero Text -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/10 text-white border" style="border-color: var(--border-color);">
                    <i class="fa-solid fa-sparkles" style="color: var(--primary-color);"></i> Easy &amp; Verified Property Search
                </span>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-[1.15]" data-i18n="hero_title">
                    {{ \App\Models\Translation::trans('hero_title', 'Find Your Dream Home in Bengal') }}
                </h1>
                
                <p class="text-slate-300 text-lg sm:text-xl max-w-2xl mx-auto lg:mx-0 leading-relaxed font-light" data-i18n="hero_subtitle">
                    {{ \App\Models\Translation::trans('hero_subtitle', 'Connecting you with verified landlords and premium properties.') }}
                </p>

                <!-- Features Badges -->
                <div class="flex flex-wrap justify-center lg:justify-start gap-6 pt-4 text-sm text-slate-200">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-white/10" style="color: var(--primary-color);"><i class="fa-solid fa-circle-check text-xs"></i></span>
                        <span>100% Verified KYCs</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-white/10" style="color: var(--primary-color);"><i class="fa-solid fa-shield-halved text-xs"></i></span>
                        <span>Direct Host Contact</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center bg-white/10" style="color: var(--primary-color);"><i class="fa-solid fa-ban text-xs"></i></span>
                        <span>Zero Fake Listings</span>
                    </div>
                </div>
            </div>

            <!-- Search Card Column -->
            <div class="lg:col-span-5">
                <div class="glass-card rounded-3xl p-6 sm:p-8 shadow-2xl relative">
                    <div class="absolute inset-0 rounded-3xl -z-10 opacity-5" style="background: linear-gradient(to bottom right, var(--primary-color), var(--secondary-color));"></div>
                    
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass text-emerald-400 text-lg" style="color: var(--primary-color);"></i>
                        <span data-i18n="search_btn">Search</span>
                    </h3>

                    <!-- Search Form -->
                    <form action="{{ route('properties.browse') }}" method="GET" class="space-y-4">
                        
                        <!-- Listing Type Toggle (Rent/Sale) -->
                        <div class="grid grid-cols-2 gap-2 p-1 rounded-xl bg-slate-900/50" style="border: 1px solid var(--border-color);">
                            <label class="cursor-pointer text-center">
                                <input type="radio" name="listing_type" value="rent" class="peer hidden" checked>
                                <span class="block py-2.5 rounded-lg text-sm font-semibold text-slate-300 peer-checked:text-white transition-all" style="background: transparent;" data-i18n="search_type_rent">Rent</span>
                            </label>
                            <label class="cursor-pointer text-center">
                                <input type="radio" name="listing_type" value="sale" class="peer hidden">
                                <span class="block py-2.5 rounded-lg text-sm font-semibold text-slate-300 peer-checked:text-white transition-all" style="background: transparent;" data-i18n="search_type_buy">Buy</span>
                            </label>
                        </div>

                        <!-- Keyword -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold uppercase tracking-wider text-slate-300" data-i18n="search_keyword_placeholder">Search Keyword</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400"><i class="fa-solid fa-font"></i></span>
                                <input type="text" name="keyword" data-i18n-placeholder="search_keyword_placeholder" placeholder="{{ \App\Models\Translation::trans('search_keyword_placeholder', 'Search by city, locality, title...') }}" class="w-full bg-slate-800/50 border text-white rounded-xl py-3 pl-10 pr-4 text-sm focus:outline-none focus:border-emerald-500 transition-colors placeholder:text-slate-400" style="border-color: var(--border-color);">
                            </div>
                        </div>

                        <!-- City & Category Group -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- City -->
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold uppercase tracking-wider text-slate-300">City</label>
                                <select name="city" class="w-full bg-slate-800/50 border text-white rounded-xl py-3 px-3.5 text-sm focus:outline-none focus:border-emerald-500 transition-colors" style="border-color: var(--border-color);">
                                    <option value="">All Cities</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city }}">{{ $city }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Category -->
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold uppercase tracking-wider text-slate-300">Type</label>
                                <select name="category" class="w-full bg-slate-800/50 border text-white rounded-xl py-3 px-3.5 text-sm focus:outline-none focus:border-emerald-500 transition-colors" style="border-color: var(--border-color);">
                                    <option value="">All Types</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Search Button -->
                        <button type="submit" class="w-full btn-primary py-3.5 mt-2 flex items-center justify-center gap-2 group">
                            <span data-i18n="search_btn">Search</span>
                            <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Featured Listings Section -->
<section class="py-20" style="background-color: var(--body-bg);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-6">
            <div class="space-y-3 text-center md:text-left max-w-2xl">
                <span class="font-bold text-xs uppercase tracking-widest" style="color: var(--primary-color);" data-i18n="featured_subtitle">Handpicked Listings</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white" data-i18n="featured_title">{{ \App\Models\Translation::trans('featured_title', 'Featured Properties') }}</h2>
                <p class="text-slate-300 font-light leading-relaxed" data-i18n="featured_subtitle">
                    {{ \App\Models\Translation::trans('featured_subtitle', 'Premium handpicked listings from top verified sellers') }}
                </p>
            </div>
            
            <a href="{{ route('properties.browse') }}" class="flex items-center gap-2 font-semibold hover:text-white transition-colors group" style="color: var(--primary-color);">
                <span data-i18n="nav_browse">View All Properties</span>
                <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredProperties as $property)
                <!-- Property Card -->
                <div class="group rounded-3xl overflow-hidden flex flex-col glass-card hover:shadow-2xl transition-all duration-300">
                    
                    <!-- Image -->
                    <div class="relative h-64 overflow-hidden">
                        <img loading="lazy" src="{{ $property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop' }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        
                        <!-- Badges -->
                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            <span class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white shadow-md" style="background-color: var(--primary-color);">
                                For {{ ucfirst($property->listing_type) }}
                            </span>
                            @if($property->sellerProfile->isPremium())
                                <span class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-amber-500 text-white shadow-md flex items-center gap-1.5">
                                    <i class="fa-solid fa-crown text-[10px]"></i> Premium
                                </span>
                            @endif
                        </div>

                        <!-- Price -->
                        <div class="absolute bottom-4 right-4 bg-slate-900/80 backdrop-blur-md px-4 py-2 rounded-xl text-white font-bold text-lg shadow-lg">
                            {{ $property->formatted_price }}
                            @if($property->listing_type === 'rent')
                                <span class="text-xs font-light text-slate-300">/mo</span>
                            @endif
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <!-- Category & Location -->
                            <div class="flex items-center justify-between text-slate-300 text-xs uppercase tracking-wider">
                                <span class="font-bold" style="color: var(--primary-color);">{{ $property->category->name }}</span>
                                <span class="flex items-center gap-1"><i class="fa-solid fa-location-dot"></i> {{ $property->city }}</span>
                            </div>

                            <a href="{{ route('properties.show', $property->slug) }}" class="block">
                                <h3 class="text-lg font-bold text-white hover:text-emerald-400 transition-colors line-clamp-1">
                                    {{ $property->title }}
                                </h3>
                            </a>

                            <p class="text-slate-300 font-light text-sm line-clamp-2 leading-relaxed">
                                {{ $property->description }}
                            </p>
                        </div>

                        <!-- Amenities -->
                        <div class="grid grid-cols-3 gap-2 py-3 text-xs text-slate-300 border-t border-b" style="border-color: var(--border-color);">
                            @if($property->bedrooms)
                                <div class="flex items-center gap-1.5 justify-center">
                                    <i class="fa-solid fa-bed" style="color: var(--primary-color);"></i>
                                    <span>{{ $property->bedrooms }} Beds</span>
                                </div>
                            @endif
                            @if($property->bathrooms)
                                <div class="flex items-center gap-1.5 justify-center">
                                    <i class="fa-solid fa-bath" style="color: var(--primary-color);"></i>
                                    <span>{{ $property->bathrooms }} Baths</span>
                                </div>
                            @endif
                            <div class="flex items-center gap-1.5 justify-center">
                                <i class="fa-solid fa-maximize" style="color: var(--primary-color);"></i>
                                <span>{{ round($property->area) }} {{ $property->area_unit }}</span>
                            </div>
                        </div>

                        <!-- Host & Actions -->
                        <div class="flex justify-between items-center pt-2">
                            <!-- Host Info -->
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center text-white font-bold text-xs uppercase shadow">
                                    {{ substr($property->sellerProfile->business_name ?? $property->sellerProfile->user->name, 0, 1) }}
                                </div>
                                <div class="text-xs">
                                    <p class="font-bold text-white line-clamp-1">{{ $property->sellerProfile->business_name ?? $property->sellerProfile->user->name }}</p>
                                    <span class="text-slate-400 font-light">Verified Host</span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2">
                                <form action="{{ route('properties.favorite', $property->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="w-9 h-9 rounded-xl border flex items-center justify-center hover:bg-slate-800 transition-colors {{ in_array($property->id, session('favorites', [])) ? 'text-rose-500 bg-slate-800' : 'text-slate-400' }}" style="border-color: var(--border-color);">
                                        <i class="fa-solid fa-heart"></i>
                                    </button>
                                </form>
                                <a href="{{ route('properties.show', $property->slug) }}" class="w-9 h-9 gradient-bg rounded-xl text-white flex items-center justify-center hover:shadow-md transition-all">
                                    <i class="fa-solid fa-chevron-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Latest Listings Section -->
<section class="py-20" style="background-color: rgba(255,255,255,0.03);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <span class="font-bold text-xs uppercase tracking-widest" style="color: var(--primary-color);" data-i18n="latest_subtitle">Latest Listings</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white" data-i18n="latest_title">{{ \App\Models\Translation::trans('latest_title', 'Latest Listings') }}</h2>
            <p class="text-slate-300 font-light leading-relaxed" data-i18n="latest_subtitle">
                {{ \App\Models\Translation::trans('latest_subtitle', 'Freshly listed homes and commercial spaces') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($latestProperties as $property)
                <!-- Property Card -->
                <div class="group rounded-3xl overflow-hidden flex flex-col glass-card hover:shadow-2xl transition-all duration-300">
                    
                    <!-- Image -->
                    <div class="relative h-64 overflow-hidden">
                        <img loading="lazy" src="{{ $property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800&auto=format&fit=crop' }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        
                        <!-- Badges -->
                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            <span class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white shadow-md" style="background-color: var(--primary-color);">
                                For {{ ucfirst($property->listing_type) }}
                            </span>
                        </div>

                        <!-- Price -->
                        <div class="absolute bottom-4 right-4 bg-slate-900/80 backdrop-blur-md px-4 py-2 rounded-xl text-white font-bold text-lg shadow-lg">
                            {{ $property->formatted_price }}
                            @if($property->listing_type === 'rent')
                                <span class="text-xs font-light text-slate-300">/mo</span>
                            @endif
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-slate-300 text-xs uppercase tracking-wider">
                                <span class="font-bold" style="color: var(--primary-color);">{{ $property->category->name }}</span>
                                <span class="flex items-center gap-1"><i class="fa-solid fa-location-dot"></i> {{ $property->city }}</span>
                            </div>

                            <a href="{{ route('properties.show', $property->slug) }}" class="block">
                                <h3 class="text-lg font-bold text-white hover:text-emerald-400 transition-colors line-clamp-1">
                                    {{ $property->title }}
                                </h3>
                            </a>

                            <p class="text-slate-300 font-light text-sm line-clamp-2 leading-relaxed">
                                {{ $property->description }}
                            </p>
                        </div>

                        <div class="grid grid-cols-3 gap-2 py-3 text-xs text-slate-300 border-t border-b" style="border-color: var(--border-color);">
                            @if($property->bedrooms)
                                <div class="flex items-center gap-1.5 justify-center">
                                    <i class="fa-solid fa-bed" style="color: var(--primary-color);"></i>
                                    <span>{{ $property->bedrooms }} Beds</span>
                                </div>
                            @endif
                            @if($property->bathrooms)
                                <div class="flex items-center gap-1.5 justify-center">
                                    <i class="fa-solid fa-bath" style="color: var(--primary-color);"></i>
                                    <span>{{ $property->bathrooms }} Baths</span>
                                </div>
                            @endif
                            <div class="flex items-center gap-1.5 justify-center">
                                <i class="fa-solid fa-maximize" style="color: var(--primary-color);"></i>
                                <span>{{ round($property->area) }} {{ $property->area_unit }}</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-2">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center text-white font-bold text-xs uppercase shadow">
                                    {{ substr($property->sellerProfile->business_name ?? $property->sellerProfile->user->name, 0, 1) }}
                                </div>
                                <div class="text-xs">
                                    <p class="font-bold text-white line-clamp-1">{{ $property->sellerProfile->business_name ?? $property->sellerProfile->user->name }}</p>
                                    <span class="text-slate-400 font-light">Verified Host</span>
                                </div>
                            </div>

                            <a href="{{ route('properties.show', $property->slug) }}" class="btn-primary py-1.5 px-3.5 text-xs">
                                <span data-i18n="view_details">Details</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Call to Action / How It Works Section -->
<section class="py-20 text-white relative overflow-hidden" style="background-color: var(--header-bg); border-top: 1px solid var(--border-color);">
    <div class="absolute inset-0 z-0 opacity-10">
        <div class="absolute top-1/2 -right-40 w-96 h-96 rounded-full blur-[150px]" style="background-color: var(--primary-color);"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            
            <div class="lg:col-span-6 space-y-6">
                <span class="font-bold text-xs uppercase tracking-widest" style="color: var(--primary-color);" data-i18n="how_it_works">Simplifying Real Estate</span>
                <h2 class="text-3xl sm:text-4xl font-bold">Why Search With {{ $siteSettings['site_name'] ?? 'Banglar Bariwala' }}?</h2>
                <p class="text-slate-300 font-light leading-relaxed">
                    We designed this platform specifically for West Bengal's unique real estate environment, helping landlords (Bariwalas) and tenants/buyers connect transparently.
                </p>

                <!-- Checklist -->
                <div class="space-y-4 pt-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5" style="background: rgba(255,255,255,0.08); color: var(--primary-color);"><i class="fa-solid fa-check text-xs"></i></div>
                        <div>
                            <h4 class="font-bold text-white text-base">Direct Landlord Communication</h4>
                            <p class="text-slate-350 text-sm font-light mt-0.5">Contact hosts directly via WhatsApp or Phone to enquire, avoiding broker fees.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5" style="background: rgba(255,255,255,0.08); color: var(--primary-color);"><i class="fa-solid fa-check text-xs"></i></div>
                        <div>
                            <h4 class="font-bold text-white text-base">Verified Profiles</h4>
                            <p class="text-slate-350 text-sm font-light mt-0.5">Sellers must undergo PAN and Aadhar verification to upload active properties.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seller CTA banner -->
            <div class="lg:col-span-6">
                <div class="rounded-3xl p-8 shadow-2xl space-y-6 text-center border" style="background-color: var(--card-bg); border-color: var(--border-color);">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto text-2xl" style="background: rgba(255,255,255,0.05); color: var(--primary-color);"><i class="fa-solid fa-house-chimney-user"></i></div>
                    
                    <div class="space-y-2">
                        <h3 class="text-2xl font-bold">Are you a landlord or broker?</h3>
                        <p class="text-slate-300 text-sm font-light leading-relaxed" data-i18n="register_as_seller">
                            List your properties in minutes, upload Aadhar/PAN verification, and gain immediate buyer enquiries directly in your inbox.
                        </p>
                    </div>

                    <div class="pt-4 flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('register') }}" class="btn-primary">
                            <span data-i18n="register_as_seller">Register as Host</span>
                        </a>
                        <a href="{{ route('login') }}" class="btn-secondary">
                            <span data-i18n="host_login">Host Login</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
