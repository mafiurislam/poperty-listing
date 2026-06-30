@extends('layouts.public')

@section('content')
<section class="py-12" style="background-color: var(--body-bg);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs & Favorite Button -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div class="flex items-center gap-2 text-sm text-slate-300 font-light">
                <a href="{{ route('home') }}" class="hover:text-emerald-400 transition-colors" data-i18n="nav_home">Home</a>
                <span><i class="fa-solid fa-chevron-right text-[10px]"></i></span>
                <a href="{{ route('properties.browse') }}" class="hover:text-emerald-400 transition-colors" data-i18n="nav_browse">Browse</a>
                <span><i class="fa-solid fa-chevron-right text-[10px]"></i></span>
                <span class="text-white font-normal line-clamp-1">{{ $property->title }}</span>
            </div>
            
            <form action="{{ route('properties.favorite', $property->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="flex items-center gap-2 px-4 py-2 border rounded-xl hover:bg-slate-800 transition-all font-semibold text-sm {{ in_array($property->id, session('favorites', [])) ? 'text-rose-500 bg-slate-800' : 'text-slate-300' }}" style="border-color: var(--border-color);">
                    <i class="fa-solid fa-heart"></i>
                    <span>{{ in_array($property->id, session('favorites', [])) ? 'Saved to Favorites' : 'Add to Favorites' }}</span>
                </button>
            </form>
        </div>

        <!-- Main Property Title & Price Block -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6 mb-8 pb-6 border-b" style="border-color: var(--border-color);">
            <div class="space-y-3">
                <div class="flex flex-wrap gap-2.5 items-center">
                    <span class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white" style="background-color: var(--primary-color);">
                        For {{ ucfirst($property->listing_type) }}
                    </span>
                    <span class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white bg-slate-800/80 border" style="border-color: var(--border-color);">
                        {{ $property->category->name }}
                    </span>
                    @if($property->sellerProfile->isPremium())
                        <span class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-amber-500 text-white flex items-center gap-1.5">
                            <i class="fa-solid fa-crown text-[10px]"></i> Premium Seller
                        </span>
                    @endif
                </div>
                
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white leading-tight">
                    {{ $property->title }}
                </h1>
                
                <p class="text-slate-300 font-light flex items-center gap-1.5 text-sm">
                    <i class="fa-solid fa-location-dot" style="color: var(--primary-color);"></i>
                    {{ $property->address }}, {{ $property->locality ? $property->locality . ', ' : '' }}{{ $property->city }}
                </p>
            </div>

            <!-- Price -->
            <div class="text-left lg:text-right lg:shrink-0 space-y-1">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400" data-i18n="price">Total Price</p>
                <div class="text-3xl sm:text-4xl font-extrabold text-white">
                    {{ $property->formatted_price }}
                    @if($property->listing_type === 'rent')
                        <span class="text-sm font-light text-slate-300">/mo</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: Media Gallery, Description, Amenities, Map -->
            <div class="lg:col-span-8 space-y-8">
                
                <!-- Image Gallery -->
                <div class="space-y-4">
                    <!-- Main Image -->
                    <div class="rounded-3xl overflow-hidden h-[450px] bg-slate-900 shadow-md border" style="border-color: var(--border-color);">
                        <img id="main-gallery-img" src="{{ $property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop' }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                    </div>

                    <!-- Thumbnails -->
                    @if($property->images->count() > 1)
                        <div class="grid grid-cols-5 gap-3">
                            @foreach($property->images as $index => $img)
                                <button onclick="changeMainImage('{{ $img->image_path }}')" class="rounded-xl overflow-hidden h-20 border-2 border-transparent hover:border-emerald-500 focus:outline-none focus:border-emerald-500 transition-all opacity-80 hover:opacity-100" style="border-color: var(--border-color);">
                                    <img src="{{ $img->image_path }}" alt="Property thumbnail" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Stats Overview Sheets -->
                <div class="rounded-3xl p-6 shadow-sm grid grid-cols-2 sm:grid-cols-4 gap-6 text-center glass-card">
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-slate-300 uppercase tracking-wider" data-i18n="area">Area Size</p>
                        <div class="flex items-center justify-center gap-1.5 text-white">
                            <i class="fa-solid fa-maximize text-base" style="color: var(--primary-color);"></i>
                            <span class="font-bold text-lg">{{ round($property->area) }} {{ $property->area_unit }}</span>
                        </div>
                    </div>
                    @if($property->bedrooms)
                        <div class="space-y-1 border-l" style="border-color: var(--border-color);">
                            <p class="text-xs font-bold text-slate-300 uppercase tracking-wider" data-i18n="bedrooms">Bedrooms</p>
                            <div class="flex items-center justify-center gap-1.5 text-white">
                                <i class="fa-solid fa-bed text-base" style="color: var(--primary-color);"></i>
                                <span class="font-bold text-lg">{{ $property->bedrooms }} Beds</span>
                            </div>
                        </div>
                    @endif
                    @if($property->bathrooms)
                        <div class="space-y-1 border-l" style="border-color: var(--border-color);">
                            <p class="text-xs font-bold text-slate-300 uppercase tracking-wider" data-i18n="bathrooms">Bathrooms</p>
                            <div class="flex items-center justify-center gap-1.5 text-white">
                                <i class="fa-solid fa-bath text-base" style="color: var(--primary-color);"></i>
                                <span class="font-bold text-lg">{{ $property->bathrooms }} Baths</span>
                            </div>
                        </div>
                    @endif
                    <div class="space-y-1 border-l" style="border-color: var(--border-color);">
                        <p class="text-xs font-bold text-slate-300 uppercase tracking-wider" data-i18n="parking">Parking Space</p>
                        <div class="flex items-center justify-center gap-1.5 text-white">
                            <i class="fa-solid fa-car text-base" style="color: var(--primary-color);"></i>
                            <span class="font-bold text-lg">{{ $property->parking > 0 ? $property->parking . ' Car(s)' : 'No' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="rounded-3xl p-6 sm:p-8 shadow-sm space-y-4 glass-card">
                    <h3 class="text-xl font-bold text-white">Description</h3>
                    <p class="text-slate-300 font-light leading-relaxed whitespace-pre-line text-sm sm:text-base">
                        {{ $property->description }}
                    </p>
                </div>

                <!-- Amenities/Features checklist -->
                @if($property->features && count($property->features) > 0)
                    <div class="rounded-3xl p-6 sm:p-8 shadow-sm space-y-5 glass-card">
                        <h3 class="text-xl font-bold text-white">Amenities &amp; Features</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($property->features as $feature)
                                <div class="flex items-center gap-3 py-1 text-slate-200 text-sm font-medium">
                                    <span class="w-7 h-7 rounded-lg bg-white/5 flex items-center justify-center text-xs" style="color: var(--primary-color);"><i class="fa-solid fa-check"></i></span>
                                    <span>{{ $feature }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Map -->
                <div class="rounded-3xl p-6 sm:p-8 shadow-sm space-y-4 glass-card">
                    <h3 class="text-xl font-bold text-white">Location Map</h3>
                    @if($property->google_maps_link)
                        <div class="rounded-2xl overflow-hidden h-[300px] relative border" style="border-color: var(--border-color);">
                            <iframe src="{{ $property->google_maps_link }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    @else
                        <!-- Dummy Interactive Looking Map -->
                        <div class="rounded-2xl h-[300px] flex flex-col items-center justify-center gap-3 text-center p-6 text-slate-400 relative overflow-hidden group border" style="background-color: var(--body-bg); border-color: var(--border-color);">
                            <!-- Background Map Decor -->
                            <div class="absolute inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px] opacity-10"></div>
                            
                            <div class="w-14 h-14 rounded-full flex items-center justify-center text-xl shadow relative z-10 animate-bounce" style="background: rgba(255,255,255,0.05); color: var(--primary-color);">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="space-y-1 relative z-10">
                                <h4 class="font-bold text-white text-sm">Location Registered</h4>
                                <p class="text-xs text-slate-300 max-w-sm font-light">
                                    {{ $property->address }}, {{ $property->city }}, West Bengal
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

            </div>

            <!-- Right Column: Host Widget & Enquiry Form -->
            <div class="lg:col-span-4 space-y-8 sticky top-24">
                
                <!-- Host Profile Card -->
                <div class="rounded-3xl p-6 shadow-md space-y-5 text-center glass-card">
                    <div class="w-16 h-16 rounded-full gradient-bg flex items-center justify-center text-white font-bold text-2xl uppercase shadow mx-auto">
                        {{ substr($property->sellerProfile->business_name ?? $property->sellerProfile->user->name, 0, 1) }}
                    </div>
                    
                    <div class="space-y-1.5">
                        <h3 class="font-bold text-lg text-white line-clamp-1">
                            {{ $property->sellerProfile->business_name ?? $property->sellerProfile->user->name }}
                        </h3>
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-950/80 border border-emerald-800 text-emerald-400">
                            <i class="fa-solid fa-circle-check"></i> Verified Host
                        </span>
                    </div>

                    <p class="text-xs text-slate-300 font-light leading-relaxed">
                        {{ $property->sellerProfile->bio ?? 'Host bio is currently unavailable.' }}
                    </p>

                    <!-- Contact Channels -->
                    <div class="flex flex-col gap-3 pt-3">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $property->sellerProfile->whatsapp_number ?? $property->sellerProfile->user->phone) }}" target="_blank" class="w-full bg-[#25d366] hover:bg-[#20ba5a] text-white font-bold py-2.5 rounded-xl transition-all flex items-center justify-center gap-2 text-sm shadow">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            <span>Chat on WhatsApp</span>
                        </a>
                        <a href="tel:{{ $property->sellerProfile->user->phone }}" class="w-full border text-white font-semibold py-2.5 rounded-xl transition-all flex items-center justify-center gap-2 text-sm bg-slate-800/80 hover:bg-slate-800" style="border-color: var(--border-color);">
                            <i class="fa-solid fa-phone"></i>
                            <span>Call Host: {{ $property->sellerProfile->user->phone }}</span>
                        </a>
                    </div>
                </div>

                <!-- Enquiry Lead Form -->
                <div class="rounded-3xl p-6 shadow-xl space-y-5 glass-card">
                    <div class="space-y-1">
                        <h3 class="font-bold text-white text-lg" data-i18n="enquiry_title">Enquire About Listing</h3>
                        <p class="text-slate-350 text-xs font-light">Fill in your contact details and the landlord/host will respond shortly.</p>
                    </div>

                    <form action="{{ route('properties.enquiry', $property->id) }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <!-- Name -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-300" data-i18n="enquiry_name">Full Name</label>
                            <input type="text" name="name" value="{{ Auth::check() ? Auth::user()->name : '' }}" required class="w-full bg-slate-850 border text-white text-xs rounded-xl py-2.5 px-3 focus:outline-none focus:border-emerald-500 transition-colors" style="border-color: var(--border-color);">
                        </div>

                        <!-- Email -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-300" data-i18n="enquiry_email">Email Address</label>
                            <input type="email" name="email" value="{{ Auth::check() ? Auth::user()->email : '' }}" required class="w-full bg-slate-850 border text-white text-xs rounded-xl py-2.5 px-3 focus:outline-none focus:border-emerald-500 transition-colors" style="border-color: var(--border-color);">
                        </div>

                        <!-- Phone -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-300" data-i18n="enquiry_phone">Phone Number</label>
                            <input type="text" name="phone" value="{{ Auth::check() ? Auth::user()->phone : '' }}" required class="w-full bg-slate-850 border text-white text-xs rounded-xl py-2.5 px-3 focus:outline-none focus:border-emerald-500 transition-colors" style="border-color: var(--border-color);">
                        </div>

                        <!-- Message -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-300" data-i18n="enquiry_message">Your Message</label>
                            <textarea name="message" rows="3" required class="w-full bg-slate-850 border text-white text-xs rounded-xl py-2.5 px-3 focus:outline-none focus:border-emerald-500 transition-colors placeholder:text-slate-500" style="border-color: var(--border-color);" placeholder="Hello, I am interested in this property. Please let me know when we can arrange a viewing.">Hello, I am interested in this property ({{ $property->title }}). Please share the details.</textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full btn-primary py-3 text-xs uppercase tracking-wider flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span data-i18n="enquiry_submit">Send Inquiry</span>
                        </button>
                    </form>
                </div>

            </div>

        </div>

        <!-- Similar Listings -->
        @if($similarProperties->count() > 0)
            <div class="mt-20 space-y-8">
                <h3 class="text-2xl font-bold text-white border-b pb-4" style="border-color: var(--border-color);">Similar Properties You May Like</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($similarProperties as $simProp)
                        <div class="group rounded-2xl overflow-hidden flex flex-col glass-card hover:shadow-lg transition-all duration-300">
                            <div class="relative h-48 overflow-hidden">
                                <img loading="lazy" src="{{ $simProp->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop' }}" alt="{{ $simProp->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute bottom-3 right-3 bg-slate-900/80 backdrop-blur-md px-3 py-1 rounded-xl text-white font-bold text-sm shadow">
                                    {{ $simProp->formatted_price }}
                                </div>
                            </div>
                            <div class="p-5 space-y-3 flex-grow flex flex-col justify-between">
                                <div class="space-y-1">
                                    <span class="font-bold text-[10px] uppercase tracking-wider" style="color: var(--primary-color);">{{ $simProp->category->name }}</span>
                                    <a href="{{ route('properties.show', $simProp->slug) }}" class="block">
                                        <h4 class="text-sm font-bold text-white hover:text-emerald-400 transition-colors line-clamp-1">{{ $simProp->title }}</h4>
                                    </a>
                                    <p class="text-slate-350 text-xs font-light line-clamp-2">{{ $simProp->description }}</p>
                                </div>
                                <div class="flex justify-between items-center pt-2 border-t text-[10px] text-slate-300" style="border-color: var(--border-color);">
                                    <span>{{ $simProp->city }}</span>
                                    <a href="{{ route('properties.show', $simProp->slug) }}" class="font-bold hover:underline" style="color: var(--primary-color);">View Details</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>

<script>
    function changeMainImage(src) {
        document.getElementById('main-gallery-img').src = src;
    }
</script>
@endsection
