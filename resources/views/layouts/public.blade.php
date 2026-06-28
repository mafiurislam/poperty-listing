<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $siteSettings['site_name'] ?? 'Banglar Bariwala' }} - {{ $siteSettings['site_tagline'] ?? 'Premium Property Listing' }}</title>
    @if(!empty($siteSettings['site_favicon']))
        <link rel="icon" type="image/x-icon" href="{{ $siteSettings['site_favicon'] }}">
    @else
        <link rel="icon" type="image/x-icon" href="/favicon.ico">
    @endif

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Heroicons CDN for easy standard icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --color-header-bg: {{ $siteSettings['theme_header_bg'] ?? '#000000' }};
            --color-body-bg: {{ $siteSettings['theme_body_bg'] ?? '#000000' }};
            --color-footer-bg: {{ $siteSettings['theme_footer_bg'] ?? '#000000' }};
            --color-text: {{ $siteSettings['theme_text_color'] ?? '#FFFFFF' }};
            --color-button-bg: {{ $siteSettings['theme_button_bg'] ?? '#660033' }};
            --color-button-hover: {{ $siteSettings['theme_button_hover'] ?? '#7A003D' }};
            --color-link: {{ $siteSettings['theme_link_color'] ?? '#FFFFFF' }};
        }
        body {
            font-family: 'Poppins', sans-serif !important;
            background-color: var(--color-body-bg) !important;
            color: var(--color-text) !important;
            font-size: 17px !important;
        }
        
        /* Sticky Header */
        .sticky-header {
            position: sticky !important;
            top: 0 !important;
            background-color: var(--color-header-bg) !important;
            z-index: 50 !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        }

        /* Typography sizing overrides */
        h1 {
            font-size: clamp(2.5rem, 5vw, 3rem) !important; /* 40px - 48px */
            line-height: 1.25 !important;
            font-weight: 800 !important;
            color: var(--color-text) !important;
        }
        h2, h3 {
            font-size: clamp(1.375rem, 3vw, 1.75rem) !important; /* 22px - 28px */
            font-weight: 700 !important;
            color: var(--color-text) !important;
        }
        p, span, label, td, th {
            font-size: clamp(1.0625rem, 2vw, 1.125rem) !important; /* 17px - 18px */
        }
        
        /* Dynamic link styles */
        a {
            color: var(--color-link);
            transition: all 0.3s ease;
        }
        a:hover {
            color: var(--color-button-hover) !important;
        }
        
        /* Premium Buttons */
        .gradient-bg, button[type="submit"], .btn-premium {
            background: var(--color-button-bg) !important;
            color: #FFFFFF !important;
            border-radius: 9999px !important; /* Pill style */
            font-size: 17px !important; /* 16px - 18px */
            font-weight: 600 !important;
            padding: 0.85rem 2.25rem !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3) !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            border: none !important;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .gradient-bg:hover, button[type="submit"]:hover, .btn-premium:hover {
            background: var(--color-button-hover) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4) !important;
        }
        
        /* Glass Cards */
        .glass-card, .bg-white, .rounded-3xl, .rounded-2xl {
            background-color: rgba(255, 255, 255, 0.04) !important;
            backdrop-filter: blur(16px) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3) !important;
            border-radius: 24px !important;
            transition: all 0.3s ease !important;
            color: var(--color-text) !important;
        }
        
        /* Hover card zoom/glow */
        .hover\:shadow-2xl:hover, .group:hover {
            transform: translateY(-5px) !important;
            border-color: var(--color-button-bg) !important;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4) !important;
        }
        
        /* Inputs & forms style */
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], select, textarea {
            background-color: rgba(255, 255, 255, 0.03) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #FFFFFF !important;
            border-radius: 12px !important;
            padding: 0.85rem 1.25rem !important;
            font-size: 17px !important;
            transition: all 0.3s ease !important;
            width: 100%;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none !important;
            border-color: var(--color-button-bg) !important;
            box-shadow: 0 0 0 3px rgba(102, 0, 51, 0.2) !important;
            background-color: rgba(255, 255, 255, 0.06) !important;
        }
        
        /* Text color semantic overrides to prevent black on black */
        .text-slate-900, .text-slate-800, .text-slate-700, .text-slate-600, .text-slate-500, .text-slate-400, .text-gray-500, .text-gray-900 {
            color: rgba(255, 255, 255, 0.7) !important;
        }
        
        .text-white {
            color: #FFFFFF !important;
        }
        
        .bg-slate-50, .bg-slate-100, .bg-slate-200, .bg-slate-800, .bg-slate-900, .bg-gray-100, .bg-gray-50 {
            background-color: transparent !important;
        }

        .bg-emerald-50, .bg-emerald-600, .text-emerald-600, .text-emerald-400, .text-emerald-700 {
            background-color: transparent !important;
            color: var(--color-button-bg) !important;
        }
        
        /* Subtle Fade In Slide Up Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        main {
            animation: fadeInUp 0.6s ease-out both;
        }
    </style>
</head>
<body class="bg-slate-50/50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Glassmorphic Navbar (Sticky Header) -->
    <nav class="glass-nav fixed top-0 w-full z-50 transition-all duration-300 sticky-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        @if(!empty($siteSettings['site_logo']))
                            <img src="{{ $siteSettings['site_logo'] }}" alt="Logo" class="object-contain" style="width: {{ $siteSettings['logo_width'] ?? '150' }}px;">
                        @else
                            <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform duration-300">
                                <i class="fa-solid fa-hotel text-lg"></i>
                            </div>
                            <span class="text-2xl font-bold tracking-tight text-slate-900 group-hover:text-emerald-600 transition-colors">
                                {!! str_replace('Bariwala', '<span class="font-light text-emerald-650">Bariwala</span>', e($siteSettings['site_name'] ?? 'Banglar Bariwala')) !!}
                            </span>
                        @endif
                    </a>
                </div>

                <!-- Nav Links (Desktop) -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="font-medium text-sm transition-colors {{ request()->routeIs('home') ? 'text-emerald-600' : 'text-slate-600 hover:text-emerald-600' }}">{{ __('Home') }}</a>
                    <a href="{{ route('properties.browse') }}" class="font-medium text-sm transition-colors {{ request()->routeIs('properties.browse') ? 'text-emerald-600' : 'text-slate-600 hover:text-emerald-600' }}">{{ __('Browse Properties') }}</a>
                    <a href="{{ route('properties.browse', ['listing_type' => 'rent']) }}" class="font-medium text-sm text-slate-600 hover:text-emerald-600 transition-colors">{{ __('Rentals') }}</a>
                    <a href="{{ route('properties.browse', ['listing_type' => 'sale']) }}" class="font-medium text-sm text-slate-600 hover:text-emerald-600 transition-colors">{{ __('Buy Property') }}</a>
                </div>

                <!-- Auth Buttons, Language Switcher & CTAs (Desktop) -->
                <div class="hidden md:flex items-center gap-4">
                    <!-- Language Switcher -->
                    <div class="relative inline-block text-left">
                        <select onchange="window.location.href=this.value" class="bg-slate-800 border border-slate-700 text-white text-xs rounded-xl px-2.5 py-1.5 focus:outline-none focus:ring-1 focus:ring-emerald-500 cursor-pointer">
                            <option value="{{ route('locale.switch', 'en') }}" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>EN</option>
                            <option value="{{ route('locale.switch', 'bn') }}" {{ app()->getLocale() === 'bn' ? 'selected' : '' }}>BN</option>
                        </select>
                    </div>

                    @auth
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-slate-700 hover:text-emerald-600 font-semibold text-sm px-4 py-2 rounded-xl transition-all border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300">
                            <i class="fa-solid fa-circle-user text-emerald-600 text-base"></i>
                            {{ __('Dashboard') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-slate-500 hover:text-rose-600 transition-colors">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="font-medium text-sm text-slate-700 hover:text-emerald-600 transition-colors">{{ __('Login') }}</a>
                        <a href="{{ route('register') }}" class="gradient-bg text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-emerald-500/10 hover:shadow-lg hover:shadow-emerald-500/20 transition-all gradient-hover">
                            {{ __('Register') }}
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center gap-3">
                    <!-- Language Switcher Mobile -->
                    <select onchange="window.location.href=this.value" class="bg-slate-800 border border-slate-700 text-white text-xs rounded-xl px-2 py-1 focus:outline-none cursor-pointer">
                        <option value="{{ route('locale.switch', 'en') }}" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>EN</option>
                        <option value="{{ route('locale.switch', 'bn') }}" {{ app()->getLocale() === 'bn' ? 'selected' : '' }}>BN</option>
                    </select>
                    <button id="mobile-menu-btn" class="p-2.5 rounded-xl text-slate-600 hover:text-emerald-600 hover:bg-slate-100/50 transition-all focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-100 bg-white/95 backdrop-blur-xl px-4 pt-4 pb-6 space-y-3 shadow-xl">
            <a href="{{ route('home') }}" class="block px-4 py-2.5 rounded-xl text-base font-medium {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-600 hover:bg-slate-50 hover:text-emerald-600' }}">{{ __('Home') }}</a>
            <a href="{{ route('properties.browse') }}" class="block px-4 py-2.5 rounded-xl text-base font-medium {{ request()->routeIs('properties.browse') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-600 hover:bg-slate-50 hover:text-emerald-600' }}">{{ __('Browse Properties') }}</a>
            <a href="{{ route('properties.browse', ['listing_type' => 'rent']) }}" class="block px-4 py-2.5 rounded-xl text-base font-medium text-slate-600 hover:bg-slate-50 hover:text-emerald-600">{{ __('Rentals') }}</a>
            <a href="{{ route('properties.browse', ['listing_type' => 'sale']) }}" class="block px-4 py-2.5 rounded-xl text-base font-medium text-slate-600 hover:bg-slate-50 hover:text-emerald-600">{{ __('Buy Property') }}</a>
            <hr class="border-slate-100 my-2">
            @auth
                <a href="{{ route('dashboard') }}" class="block text-center px-4 py-2.5 rounded-xl text-base font-semibold border border-slate-200 text-slate-700 bg-slate-50 hover:bg-slate-100">
                    <i class="fa-solid fa-circle-user text-emerald-600 mr-1.5"></i> {{ __('Dashboard') }}
                </a>
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit" class="w-full text-center px-4 py-2.5 rounded-xl text-base font-semibold text-rose-600 hover:bg-rose-50/50">
                        {{ __('Log Out') }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-center px-4 py-2.5 rounded-xl text-base font-medium text-slate-700 hover:bg-slate-50">{{ __('Login') }}</a>
                <a href="{{ route('register') }}" class="block text-center px-4 py-2.5 rounded-xl text-base font-semibold gradient-bg text-white shadow-md shadow-emerald-500/10">{{ __('Register') }}</a>
            @endauth
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="flex-grow pt-20">
        @yield('content')
    </main>

    <!-- Footer Area -->
    <footer class="bg-slate-900 text-slate-300 mt-20 pt-16 pb-8 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 pb-12 border-b border-slate-800">
                
                <!-- Logo & Bio -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        @if(!empty($siteSettings['footer_logo']))
                            <img src="{{ $siteSettings['footer_logo'] }}" alt="Footer Logo" class="h-10 max-w-[200px] object-contain">
                        @elseif(!empty($siteSettings['site_logo']))
                            <img src="{{ $siteSettings['site_logo'] }}" alt="Logo" class="h-10 max-w-[200px] object-contain">
                        @else
                            <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center text-white">
                                <i class="fa-solid fa-hotel text-lg"></i>
                            </div>
                            <span class="text-2xl font-bold tracking-tight text-white">
                                {{ $siteSettings['site_name'] ?? 'Banglar Bariwala' }}
                            </span>
                        @endif
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        {{ $siteSettings['site_tagline'] ?? "Bengal's premium property listing portal. Connecting home seekers with verified hosts and real estate experts across West Bengal." }}
                    </p>
                    <div class="flex gap-4 pt-2">
                        <a href="#" class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:bg-slate-700 transition-colors"><i class="fa-brands fa-facebook-f text-sm"></i></a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:bg-slate-700 transition-colors"><i class="fa-brands fa-twitter text-sm"></i></a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:bg-slate-700 transition-colors"><i class="fa-brands fa-instagram text-sm"></i></a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:bg-slate-700 transition-colors"><i class="fa-brands fa-linkedin-in text-sm"></i></a>
                    </div>
                </div>

                <!-- Navigation Columns -->
                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-5">Quick Links</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('home') }}" class="text-slate-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{ route('properties.browse') }}" class="text-slate-400 hover:text-white transition-colors">Browse Listings</a></li>
                        <li><a href="{{ route('properties.browse', ['listing_type' => 'rent']) }}" class="text-slate-400 hover:text-white transition-colors">Rent Properties</a></li>
                        <li><a href="{{ route('properties.browse', ['listing_type' => 'sale']) }}" class="text-slate-400 hover:text-white transition-colors">Buy Properties</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-5">Seller Program</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('register') }}" class="text-slate-400 hover:text-white transition-colors">Register as Seller</a></li>
                        <li><a href="{{ route('login') }}" class="text-slate-400 hover:text-white transition-colors">Host Login</a></li>
                        <li><a href="{{ route('properties.browse') }}" class="text-slate-400 hover:text-white transition-colors">Browse Properties</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">How it Works</a></li>
                    </ul>
                </div>

                <!-- Contact & Newsletter -->
                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-5">Contact Us</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-center gap-2"><i class="fa-solid fa-location-dot text-emerald-400 text-xs w-4"></i> {{ $siteSettings['office_address'] ?? 'Salt Lake Sector V, Kolkata, India' }}</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-phone text-emerald-400 text-xs w-4"></i> {{ $siteSettings['contact_phone'] ?? '+91 (33) 4001-5002' }}</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-envelope text-emerald-400 text-xs w-4"></i> {{ $siteSettings['contact_email'] ?? 'support@banglarbariwala.com' }}</li>
                    </ul>
                </div>

            </div>

            <!-- Footer Bottom -->
            <div class="flex flex-col sm:flex-row justify-between items-center pt-8 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $siteSettings['company_name'] ?? ($siteSettings['site_name'] ?? 'Banglar Bariwala') }}. All rights reserved.</p>
                <div class="flex gap-6 mt-4 sm:mt-0">
                    <a href="#" class="hover:text-slate-300 transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-slate-300 transition-colors">Terms of Service</a>
                    <a href="#" class="hover:text-slate-300 transition-colors">Cookie Settings</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Notification Widget -->
    @if(session('success') || session('error') || session('warning') || session('status'))
        <div id="toast" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-5 py-4 rounded-xl shadow-2xl transition-all duration-500 transform translate-y-10 opacity-0
            @if(session('success')) bg-emerald-900/95 border border-emerald-500/20 text-white
            @elseif(session('error')) bg-rose-950/95 border border-rose-500/20 text-white
            @elseif(session('warning')) bg-amber-950/95 border border-amber-500/20 text-white
            @else bg-slate-900/95 border border-slate-700/20 text-white @endif">
            
            <div class="text-lg">
                @if(session('success'))
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                @elseif(session('error'))
                    <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                @elseif(session('warning'))
                    <i class="fa-solid fa-triangle-exclamation text-amber-400"></i>
                @else
                    <i class="fa-solid fa-circle-info text-blue-400"></i>
                @endif
            </div>
            
            <p class="text-sm font-medium pr-4">
                {{ session('success') ?? session('error') ?? session('warning') ?? session('status') }}
            </p>
            
            <button onclick="closeToast()" class="text-slate-400 hover:text-white text-xs focus:outline-none ml-auto">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toast = document.getElementById('toast');
                setTimeout(() => {
                    toast.classList.remove('translate-y-10', 'opacity-0');
                }, 100);

                // Auto dismiss after 5 seconds
                setTimeout(closeToast, 5000);
            });

            function closeToast() {
                const toast = document.getElementById('toast');
                if (toast) {
                    toast.classList.add('translate-y-10', 'opacity-0');
                    setTimeout(() => {
                        toast.remove();
                    }, 500);
                }
            }
        </script>
    @endif

    <script>
        // Mobile menu toggle
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            const icon = mobileBtn.querySelector('i');
            if (mobileMenu.classList.contains('hidden')) {
                icon.className = 'fa-solid fa-bars text-xl';
            } else {
                icon.className = 'fa-solid fa-xmark text-xl';
            }
        });

        // Navbar transition on scroll
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('.glass-nav');
            if (window.scrollY > 20) {
                nav.style.padding = '5px 0';
                nav.style.backgroundColor = 'rgba(255, 255, 255, 0.85)';
                nav.style.boxShadow = '0 10px 15px -3px rgba(0, 0, 0, 0.05)';
            } else {
                nav.style.padding = '0';
                nav.style.backgroundColor = 'rgba(255, 255, 255, 0.7)';
                nav.style.boxShadow = 'none';
            }
        });
    </script>
</body>
</html>
