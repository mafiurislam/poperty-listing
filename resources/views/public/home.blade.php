@extends('layouts.public')

@section('content')
<!-- Hero Section -->
<section class="relative bg-slate-900 overflow-hidden min-h-[85vh] flex items-center pt-10" style="background-image: url('{{ $siteSettings['homepage_banner'] ?? 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=1600&auto=format&fit=crop' }}'); background-size: cover; background-position: center;">
    <!-- Dark overlay to ensure readability -->
    <div class="absolute inset-0 bg-slate-950/80 z-0"></div>
    <!-- Abstract background decorations -->
    <div class="absolute inset-0 z-0 opacity-30">
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-emerald-500 blur-[120px]"></div>
        <div class="absolute top-1/2 -left-40 w-96 h-96 rounded-full bg-teal-500 blur-[120px]"></div>
        <!-- Grid overlay -->
        <div class="w-full h-full bg-[radial-gradient(#1e293b_1px,transparent_1px)] [background-size:24px_24px] opacity-20"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-16 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Hero Text -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                    <i class="fa-solid fa-sparkles text-emerald-400"></i> {{ __('Easy & Verified Property Search') }}
                </span>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-[1.15]">
                    {!! str_replace('Bariwala', '<span class="gradient-text">Bariwala</span>', e($siteSettings['site_name'] ?? 'Banglar Bariwala')) !!}
                </h1>
                
                <p class="text-slate-400 text-lg sm:text-xl max-w-2xl mx-auto lg:mx-0 leading-relaxed font-light">
                    {{ $siteSettings['site_tagline'] ?? "Bengal's Premium Property Listing Portal" }}
                </p>

                <!-- Features Badges -->
                <div class="flex flex-wrap justify-center lg:justify-start gap-6 pt-4 text-sm text-slate-300">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center text-emerald-400"><i class="fa-solid fa-circle-check text-xs"></i></span>
                        <span>100% Verified KYCs</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center text-emerald-400"><i class="fa-solid fa-shield-halved text-xs"></i></span>
                        <span>Direct Host Contact</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center text-emerald-400"><i class="fa-solid fa-ban text-xs"></i></span>
                        <span>Zero Fake Listings</span>
                    </div>
                </div>
            </div>

            <!-- Search Card Column -->
            <div class="lg:col-span-5">
                <div class="glass-card bg-slate-900/60 border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-teal-500/5 rounded-3xl -z-10"></div>
                    
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass text-emerald-400 text-lg"></i>
                        {{ __('Find Property') }}
                    </h3>

                    <!-- Search Form -->
                    <form action="{{ route('properties.browse') }}" method="GET" class="space-y-4">
                        
                        <!-- Listing Type Toggle (Rent/Sale) -->
                        <div class="grid grid-cols-2 gap-2 bg-slate-800/80 p-1 rounded-xl">
                            <label class="cursor-pointer text-center">
                                <input type="radio" name="listing_type" value="rent" class="peer hidden" checked>
                                <span class="block py-2.5 rounded-lg text-sm font-semibold text-slate-400 peer-checked:bg-emerald-600 peer-checked:text-white transition-all">{{ __('Rent') }}</span>
                            </label>
                            <label class="cursor-pointer text-center">
                                <input type="radio" name="listing_type" value="sale" class="peer hidden">
                                <span class="block py-2.5 rounded-lg text-sm font-semibold text-slate-400 peer-checked:bg-emerald-600 peer-checked:text-white transition-all">{{ __('Buy') }}</span>
                            </label>
                        </div>

                        <!-- Keyword -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ __('Search Keyword') }}</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-font"></i></span>
                                <input type="text" name="keyword" placeholder="e.g. flat near Salt Lake, villa" class="w-full bg-slate-800/50 border border-slate-700 text-white rounded-xl py-3 pl-10 pr-4 text-sm focus:outline-none focus:border-emerald-500 transition-colors placeholder:text-slate-500">
                            </div>
                        </div>

                        <!-- City & Category Group -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- City -->
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ __('City') }}</label>
                                <select name="city" class="w-full bg-slate-800/50 border border-slate-700 text-white rounded-xl py-3 px-3.5 text-sm focus:outline-none focus:border-emerald-500 transition-colors">
                                    <option value="">{{ __('All Cities') }}</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city }}">{{ $city }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Category -->
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ __('Type') }}</label>
                                <select name="category" class="w-full bg-slate-800/50 border border-slate-700 text-white rounded-xl py-3 px-3.5 text-sm focus:outline-none focus:border-emerald-500 transition-colors">
                                    <option value="">{{ __('All Types') }}</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Search Button -->
                        <button type="submit" class="w-full gradient-bg hover:shadow-emerald-500/20 shadow-lg text-white font-bold py-3.5 rounded-xl transition-all duration-300 flex items-center justify-center gap-2 mt-2 group">
                            <span>{{ __('Search Listings') }}</span>
                            <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Categories Grid Section -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <span class="text-emerald-600 font-bold text-xs uppercase tracking-widest">{{ __('Categories') }}</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">{{ __('Explore Properties by Category') }}</h2>
            <p class="text-slate-500 font-light leading-relaxed">
                Whether you want to rent a cozy studio flat or buy a luxury suburban villa, we have properties categorized to fit your exact lifestyle.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($categories as $category)
                <a href="{{ route('properties.browse', ['category' => $category->slug]) }}" class="group block relative rounded-2xl overflow-hidden shadow-md bg-white border border-slate-100 hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300">
                    <!-- Aspect ratio box -->
                    <div class="aspect-w-16 aspect-h-10 bg-slate-100 h-48 relative">
                        <img src="{{ $category->image ?? 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=800&auto=format&fit=crop' }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-slate-900/10 to-transparent"></div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6 space-y-2">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                @if($category->icon == 'building-office')
                                    <i class="fa-solid fa-building"></i>
                                @elseif($category->icon == 'home')
                                    <i class="fa-solid fa-house"></i>
                                @elseif($category->icon == 'briefcase')
                                    <i class="fa-solid fa-briefcase"></i>
                                @else
                                    <i class="fa-solid fa-map"></i>
                                @endif
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">{{ $category->name }}</h3>
                        </div>
                        <p class="text-slate-400 text-xs leading-normal font-light line-clamp-2">
                            {{ $category->description }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Listings Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-6">
            <div class="space-y-3 text-center md:text-left max-w-2xl">
                <span class="text-emerald-600 font-bold text-xs uppercase tracking-widest">{{ __('Handpicked Listings') }}</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">{{ __('Featured Properties') }}</h2>
                <p class="text-slate-500 font-light leading-relaxed">
                    Premium and curated property listings uploaded by verified hosts. Enjoy priority virtual tour scheduling.
                </p>
            </div>
            
            <a href="{{ route('properties.browse') }}" class="flex items-center gap-2 text-emerald-600 font-semibold hover:text-emerald-700 transition-colors group">
                <span>{{ __('View All Properties') }}</span>
                <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredProperties as $property)
                <!-- Property Card -->
                <div class="group rounded-3xl bg-white border border-slate-100 overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col">
                    
                    <!-- Image -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop' }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                        
                        <!-- Badges -->
                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            <span class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white {{ $property->listing_type === 'sale' ? 'bg-indigo-650' : 'bg-emerald-650' }} shadow-md">
                                {{ $property->listing_type === 'sale' ? __('For Sale') : __('For Rent') }}
                            </span>
                            @if($property->sellerProfile->isPremium())
                                <span class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-amber-500 text-white shadow-md flex items-center gap-1.5">
                                    <i class="fa-solid fa-crown text-[10px]"></i> {{ __('Premium') }}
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
                            <div class="flex items-center justify-between text-slate-400 text-xs uppercase tracking-wider">
                                <span class="font-bold text-emerald-600">{{ $property->category->name }}</span>
                                <span class="flex items-center gap-1"><i class="fa-solid fa-location-dot"></i> {{ $property->city }}</span>
                            </div>

                            <a href="{{ route('properties.show', $property->slug) }}" class="block">
                                <h3 class="text-lg font-bold text-slate-800 hover:text-emerald-600 transition-colors line-clamp-1">
                                    {{ $property->title }}
                                </h3>
                            </a>

                            <p class="text-slate-400 font-light text-sm line-clamp-2 leading-relaxed">
                                {{ $property->description }}
                            </p>
                        </div>

                        <!-- Amenities -->
                        <div class="grid grid-cols-3 gap-2 py-3 border-t border-b border-slate-100 text-xs text-slate-500">
                            @if($property->bedrooms)
                                <div class="flex items-center gap-1.5 justify-center">
                                    <i class="fa-solid fa-bed text-emerald-500"></i>
                                    <span>{{ $property->bedrooms }} Beds</span>
                                </div>
                            @endif
                            @if($property->bathrooms)
                                <div class="flex items-center gap-1.5 justify-center">
                                    <i class="fa-solid fa-bath text-emerald-500"></i>
                                    <span>{{ $property->bathrooms }} Baths</span>
                                </div>
                            @endif
                            <div class="flex items-center gap-1.5 justify-center">
                                <i class="fa-solid fa-maximize text-emerald-500"></i>
                                <span>{{ round($property->area) }} {{ $property->area_unit }}</span>
                            </div>
                        </div>

                        <!-- Host & Favorite Actions -->
                        <div class="flex justify-between items-center pt-2">
                            <!-- Host Info -->
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center text-white font-bold text-xs uppercase shadow">
                                    {{ substr($property->sellerProfile->business_name ?? $property->sellerProfile->user->name, 0, 1) }}
                                </div>
                                <div class="text-xs">
                                    <p class="font-bold text-slate-800 line-clamp-1">{{ $property->sellerProfile->business_name ?? $property->sellerProfile->user->name }}</p>
                                    <span class="text-slate-400 font-light">{{ __('Verified Host') }}</span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2">
                                <form action="{{ route('properties.favorite', $property->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="w-9 h-9 rounded-xl border border-slate-200 flex items-center justify-center hover:bg-rose-50 hover:text-rose-500 transition-colors {{ in_array($property->id, session('favorites', [])) ? 'text-rose-500 bg-rose-50 border-rose-100' : 'text-slate-400' }}">
                                        <i class="fa-solid fa-heart"></i>
                                    </button>
                                </form>
                                <a href="{{ route('properties.show', $property->slug) }}" class="w-9 h-9 gradient-bg rounded-xl text-white flex items-center justify-center hover:shadow-md hover:shadow-emerald-500/10 transition-all">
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

<!-- Call to Action / How It Works Section -->
<section class="py-20 bg-slate-900 text-white relative overflow-hidden">
    <!-- Decors -->
    <div class="absolute inset-0 z-0 opacity-10">
        <div class="absolute top-1/2 -right-40 w-96 h-96 rounded-full bg-emerald-500 blur-[150px]"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            
            <div class="lg:col-span-6 space-y-6">
                <span class="text-emerald-400 font-bold text-xs uppercase tracking-widest">Simplifying Real Estate</span>
                <h2 class="text-3xl sm:text-4xl font-serif font-bold">Why Search With Banglar Bariwala?</h2>
                <p class="text-slate-400 font-light leading-relaxed">
                    We designed this platform specifically for West Bengal's unique real estate environment, helping landlords (Bariwalas) and tenants/buyers connect transparently.
                </p>

                <!-- Checklist -->
                <div class="space-y-4 pt-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center flex-shrink-0 mt-0.5"><i class="fa-solid fa-check text-xs"></i></div>
                        <div>
                            <h4 class="font-bold text-white text-base">Direct Landlord Communication</h4>
                            <p class="text-slate-400 text-sm font-light mt-0.5">Contact hosts directly via WhatsApp or Phone to enquire, avoiding broker fees.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5">
                        <div class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center flex-shrink-0 mt-0.5"><i class="fa-solid fa-check text-xs"></i></div>
                        <div>
                            <h4 class="font-bold text-white text-base">KYC Verified Profiles</h4>
                            <p class="text-slate-400 text-sm font-light mt-0.5">Sellers must undergo PAN and Aadhar manual verification to avoid listings fraud.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5">
                        <div class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center flex-shrink-0 mt-0.5"><i class="fa-solid fa-check text-xs"></i></div>
                        <div>
                            <h4 class="font-bold text-white text-base">Interactive Details & Pricing</h4>
                            <p class="text-slate-400 text-sm font-light mt-0.5">View structured pricing, amenities, room sizes, and location specifics immediately.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seller CTA banner -->
            <div class="lg:col-span-6">
                <div class="rounded-3xl p-8 bg-slate-800/50 border border-slate-800 shadow-2xl space-y-6 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center mx-auto text-2xl"><i class="fa-solid fa-house-chimney-user"></i></div>
                    
                    <div class="space-y-2">
                        <h3 class="text-2xl font-bold">Are you a landlord or broker?</h3>
                        <p class="text-slate-400 text-sm font-light leading-relaxed">
                            List your properties in minutes, upload Aadhar/PAN verification, and gain immediate buyer enquiries directly in your inbox.
                        </p>
                    </div>

                    <div class="pt-4 flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('register') }}" class="gradient-bg hover:shadow-lg hover:shadow-emerald-500/10 text-white font-bold px-8 py-3.5 rounded-xl transition-all duration-300">
                            {{ __('Register as Host') }}
                        </a>
                        <a href="{{ route('login') }}" class="border border-slate-700 hover:bg-slate-800/80 text-white font-semibold px-8 py-3.5 rounded-xl transition-all">
                            {{ __('Host Login') }}
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
