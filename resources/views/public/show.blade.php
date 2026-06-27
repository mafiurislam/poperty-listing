@extends('layouts.public')

@section('content')
<section class="py-12 bg-slate-50/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs & Favorite Button -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div class="flex items-center gap-2 text-sm text-slate-500 font-light">
                <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
                <span><i class="fa-solid fa-chevron-right text-[10px]"></i></span>
                <a href="{{ route('properties.browse') }}" class="hover:text-emerald-600 transition-colors">Browse</a>
                <span><i class="fa-solid fa-chevron-right text-[10px]"></i></span>
                <span class="text-slate-800 font-normal line-clamp-1">{{ $property->title }}</span>
            </div>
            
            <form action="{{ route('properties.favorite', $property->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="flex items-center gap-2 px-4 py-2 border border-slate-200 rounded-xl bg-white hover:bg-rose-50 hover:text-rose-500 hover:border-rose-100 transition-all font-semibold text-sm {{ in_array($property->id, session('favorites', [])) ? 'text-rose-500 bg-rose-50 border-rose-100' : 'text-slate-600' }}">
                    <i class="fa-solid fa-heart"></i>
                    <span>{{ in_array($property->id, session('favorites', [])) ? 'Saved to Favorites' : 'Add to Favorites' }}</span>
                </button>
            </form>
        </div>

        <!-- Main Property Title & Price Block -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6 mb-8 pb-6 border-b border-slate-200/65">
            <div class="space-y-3">
                <div class="flex flex-wrap gap-2.5 items-center">
                    <span class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white {{ $property->listing_type === 'sale' ? 'bg-indigo-600' : 'bg-emerald-600' }}">
                        For {{ ucfirst($property->listing_type) }}
                    </span>
                    <span class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700">
                        {{ $property->category->name }}
                    </span>
                    @if($property->sellerProfile->isPremium())
                        <span class="px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-amber-500 text-white flex items-center gap-1.5">
                            <i class="fa-solid fa-crown text-[10px]"></i> Premium Seller
                        </span>
                    @endif
                </div>
                
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight">
                    {{ $property->title }}
                </h1>
                
                <p class="text-slate-500 font-light flex items-center gap-1.5 text-sm">
                    <i class="fa-solid fa-location-dot text-emerald-600"></i>
                    {{ $property->address }}, {{ $property->locality ? $property->locality . ', ' : '' }}{{ $property->city }}
                </p>
            </div>

            <!-- Price -->
            <div class="text-left lg:text-right lg:shrink-0 space-y-1">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Price</p>
                <div class="text-3xl sm:text-4xl font-extrabold text-slate-950">
                    {{ $property->formatted_price }}
                    @if($property->listing_type === 'rent')
                        <span class="text-sm font-light text-slate-500">/mo</span>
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
                    <div class="rounded-3xl overflow-hidden h-[450px] bg-slate-100 shadow-md">
                        <img id="main-gallery-img" src="{{ $property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop' }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                    </div>

                    <!-- Thumbnails -->
                    @if($property->images->count() > 1)
                        <div class="grid grid-cols-5 gap-3">
                            @foreach($property->images as $index => $img)
                                <button onclick="changeMainImage('{{ $img->image_path }}')" class="rounded-xl overflow-hidden h-20 border-2 border-transparent hover:border-emerald-500 focus:outline-none focus:border-emerald-500 transition-all opacity-85 hover:opacity-100">
                                    <img src="{{ $img->image_path }}" alt="Property thumbnail" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Stats Overview Sheets -->
                <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Area Size</p>
                        <div class="flex items-center justify-center gap-1.5 text-slate-800">
                            <i class="fa-solid fa-maximize text-emerald-600 text-base"></i>
                            <span class="font-bold text-lg">{{ round($property->area) }} {{ $property->area_unit }}</span>
                        </div>
                    </div>
                    @if($property->bedrooms)
                        <div class="space-y-1 border-l border-slate-100">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Bedrooms</p>
                            <div class="flex items-center justify-center gap-1.5 text-slate-800">
                                <i class="fa-solid fa-bed text-emerald-600 text-base"></i>
                                <span class="font-bold text-lg">{{ $property->bedrooms }} Beds</span>
                            </div>
                        </div>
                    @endif
                    @if($property->bathrooms)
                        <div class="space-y-1 border-l border-slate-100">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Bathrooms</p>
                            <div class="flex items-center justify-center gap-1.5 text-slate-800">
                                <i class="fa-solid fa-bath text-emerald-600 text-base"></i>
                                <span class="font-bold text-lg">{{ $property->bathrooms }} Baths</span>
                            </div>
                        </div>
                    @endif
                    <div class="space-y-1 border-l border-slate-100">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Parking Space</p>
                        <div class="flex items-center justify-center gap-1.5 text-slate-800">
                            <i class="fa-solid fa-car text-emerald-600 text-base"></i>
                            <span class="font-bold text-lg">{{ $property->parking > 0 ? $property->parking . ' Car(s)' : 'No' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                    <h3 class="text-xl font-bold text-slate-800">Description</h3>
                    <p class="text-slate-500 font-light leading-relaxed whitespace-pre-line text-sm sm:text-base">
                        {{ $property->description }}
                    </p>
                </div>

                <!-- Amenities/Features checklist -->
                @if($property->features && count($property->features) > 0)
                    <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
                        <h3 class="text-xl font-bold text-slate-800">Amenities &amp; Features</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($property->features as $feature)
                                <div class="flex items-center gap-3 py-1 text-slate-600 text-sm font-medium">
                                    <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs"><i class="fa-solid fa-check"></i></span>
                                    <span>{{ $feature }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Map placeholder -->
                <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                    <h3 class="text-xl font-bold text-slate-800">Location Map</h3>
                    @if($property->google_maps_link)
                        <div class="rounded-2xl overflow-hidden h-[300px] border border-slate-150 relative">
                            <iframe src="{{ $property->google_maps_link }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    @else
                        <!-- Dummy Interactive Looking Map -->
                        <div class="rounded-2xl bg-slate-100 border border-slate-200 h-[300px] flex flex-col items-center justify-center gap-3 text-center p-6 text-slate-400 relative overflow-hidden group">
                            <!-- Background Map Decor -->
                            <div class="absolute inset-0 bg-[radial-gradient(#cbd5e1_1px,transparent_1px)] [background-size:16px_16px] opacity-40"></div>
                            
                            <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow relative z-10 animate-bounce">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="space-y-1 relative z-10">
                                <h4 class="font-bold text-slate-700 text-sm">Location Registered</h4>
                                <p class="text-xs text-slate-400 max-w-sm font-light">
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
                <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-md space-y-5 text-center">
                    <div class="w-16 h-16 rounded-full gradient-bg flex items-center justify-center text-white font-bold text-2xl uppercase shadow mx-auto">
                        {{ substr($property->sellerProfile->business_name ?? $property->sellerProfile->user->name, 0, 1) }}
                    </div>
                    
                    <div class="space-y-1.5">
                        <h3 class="font-bold text-lg text-slate-800 line-clamp-1">
                            {{ $property->sellerProfile->business_name ?? $property->sellerProfile->user->name }}
                        </h3>
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600">
                            <i class="fa-solid fa-circle-check"></i> Verified Host
                        </span>
                    </div>

                    <p class="text-xs text-slate-400 font-light leading-relaxed">
                        {{ $property->sellerProfile->bio ?? 'Host bio is currently unavailable.' }}
                    </p>

                    <!-- Contact Channels -->
                    <div class="flex flex-col gap-3 pt-3">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $property->sellerProfile->whatsapp_number ?? $property->sellerProfile->user->phone) }}" target="_blank" class="w-full bg-[#25d366] hover:bg-[#20ba5a] text-white font-bold py-2.5 rounded-xl transition-all flex items-center justify-center gap-2 text-sm">
                            <i class="fa-brands fa-whatsapp text-lg"></i>
                            <span>Chat on WhatsApp</span>
                        </a>
                        <a href="tel:{{ $property->sellerProfile->user->phone }}" class="w-full border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold py-2.5 rounded-xl transition-all flex items-center justify-center gap-2 text-sm">
                            <i class="fa-solid fa-phone"></i>
                            <span>Call Host: {{ $property->sellerProfile->user->phone }}</span>
                        </a>
                    </div>
                </div>

                <!-- Enquiry Lead Form -->
                <div class="bg-slate-900 text-white rounded-3xl p-6 shadow-xl space-y-5">
                    <div class="space-y-1">
                        <h3 class="font-bold text-lg">Enquire About Listing</h3>
                        <p class="text-slate-400 text-xs font-light">Fill in your contact details and the landlord/host will respond shortly.</p>
                    </div>

                    <form action="{{ route('properties.enquiry', $property->id) }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <!-- Name -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Full Name</label>
                            <input type="text" name="name" value="{{ Auth::check() ? Auth::user()->name : '' }}" required class="w-full bg-slate-800 border border-slate-700 text-white text-xs rounded-xl py-2.5 px-3 focus:outline-none focus:border-emerald-500 transition-colors">
                        </div>

                        <!-- Email -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email Address</label>
                            <input type="email" name="email" value="{{ Auth::check() ? Auth::user()->email : '' }}" required class="w-full bg-slate-800 border border-slate-700 text-white text-xs rounded-xl py-2.5 px-3 focus:outline-none focus:border-emerald-500 transition-colors">
                        </div>

                        <!-- Phone -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Phone Number</label>
                            <input type="text" name="phone" value="{{ Auth::check() ? Auth::user()->phone : '' }}" required class="w-full bg-slate-800 border border-slate-700 text-white text-xs rounded-xl py-2.5 px-3 focus:outline-none focus:border-emerald-500 transition-colors">
                        </div>

                        <!-- Message -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Your Message</label>
                            <textarea name="message" rows="3" required class="w-full bg-slate-800 border border-slate-700 text-white text-xs rounded-xl py-2.5 px-3 focus:outline-none focus:border-emerald-500 transition-colors placeholder:text-slate-500" placeholder="Hello, I am interested in this property. Please let me know when we can arrange a viewing.">Hello, I am interested in this property ({{ $property->title }}). Please share the details.</textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full gradient-bg hover:shadow-emerald-500/20 shadow-lg text-white font-bold py-3 rounded-xl transition-all duration-300 text-xs uppercase tracking-wider flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Send Inquiry</span>
                        </button>
                    </form>
                </div>

            </div>

        </div>

        <!-- Similar Listings -->
        @if($similarProperties->count() > 0)
            <div class="mt-20 space-y-8">
                <h3 class="text-2xl font-bold text-slate-900 border-b border-slate-200 pb-4">Similar Properties You May Like</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($similarProperties as $simProp)
                        <div class="group rounded-2xl bg-white border border-slate-100 overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col">
                            <div class="relative h-48 overflow-hidden">
                                <img src="{{ $simProp->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop' }}" alt="{{ $simProp->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute bottom-3 right-3 bg-slate-900/80 backdrop-blur-md px-3 py-1 rounded-xl text-white font-bold text-sm shadow">
                                    {{ $simProp->formatted_price }}
                                </div>
                            </div>
                            <div class="p-5 space-y-3 flex-grow flex flex-col justify-between">
                                <div class="space-y-1">
                                    <span class="text-emerald-600 font-bold text-[10px] uppercase tracking-wider">{{ $simProp->category->name }}</span>
                                    <a href="{{ route('properties.show', $simProp->slug) }}" class="block">
                                        <h4 class="text-sm font-bold text-slate-800 hover:text-emerald-600 transition-colors line-clamp-1">{{ $simProp->title }}</h4>
                                    </a>
                                    <p class="text-slate-400 text-xs font-light line-clamp-2">{{ $simProp->description }}</p>
                                </div>
                                <div class="flex justify-between items-center pt-2 border-t border-slate-100 text-[10px] text-slate-500">
                                    <span>{{ $simProp->city }}</span>
                                    <a href="{{ route('properties.show', $simProp->slug) }}" class="text-emerald-600 font-bold hover:underline">View Details</a>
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
