<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $siteSettings['site_name'] ?? 'Banglar Bariwala' }} - {{ $siteSettings['site_tagline'] ?? 'Premium Property Portal' }}</title>

    <!-- Google Fonts Dynamic Loader -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @if(($siteSettings['site_font'] ?? 'Inter') === 'Poppins')
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @elseif(($siteSettings['site_font'] ?? 'Inter') === 'Manrope')
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @endif

    <!-- Favicon -->
    @if(!empty($siteSettings['site_favicon']))
        <link rel="icon" type="image/*" href="{{ $siteSettings['site_favicon'] }}">
    @else
        <link rel="icon" type="image/x-icon" href="/favicon.ico">
    @endif

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Dynamic Theme System -->
    <style>
        :root {
            --header-bg: {{ $siteSettings['header_bg_color'] ?? '#003333' }};
            --footer-bg: {{ $siteSettings['footer_bg_color'] ?? '#003333' }};
            --body-bg: {{ $siteSettings['body_bg_color'] ?? '#004d4d' }};
            --primary-color: {{ $siteSettings['primary_color'] ?? '#00cc99' }};
            --secondary-color: {{ $siteSettings['secondary_color'] ?? '#00b386' }};
            
            --button-color: {{ $siteSettings['button_color'] ?? '#00cc99' }};
            --button-hover: {{ $siteSettings['button_hover_color'] ?? '#00b386' }};
            --link-color: {{ $siteSettings['link_color'] ?? '#00cc99' }};
            --hover-color: {{ $siteSettings['hover_color'] ?? '#00b386' }};
            --card-bg: {{ $siteSettings['card_bg_color'] ?? '#006666' }};
            --border-color: {{ $siteSettings['border_color'] ?? '#008080' }};
            --text-color: {{ $siteSettings['text_color'] ?? '#FFFFFF' }};
            --font-family: '{{ $siteSettings['site_font'] ?? 'Inter' }}', sans-serif;
            
            --footer-text: {{ $siteSettings['footer_text_color'] ?? '#cbd5e1' }};
            --footer-link: {{ $siteSettings['footer_link_color'] ?? '#00cc99' }};
        }

        body {
            font-family: var(--font-family) !important;
            background-color: var(--body-bg) !important;
            color: var(--text-color) !important;
        }

        h1, h2, h3, h4, h5, h6, .font-serif {
            font-family: var(--font-family) !important;
        }

        /* Glassmorphic Navbar Custom styles */
        .glass-nav {
            background-color: var(--header-bg) !important;
            border-bottom: 1px solid var(--border-color) !important;
            backdrop-filter: blur(12px);
        }

        .footer-bg {
            background-color: var(--footer-bg) !important;
            color: var(--footer-text) !important;
            border-top: 1px solid var(--border-color) !important;
        }

        .footer-bg a {
            color: var(--footer-text) !important;
            transition: all 0.2s ease;
        }

        .footer-bg a:hover {
            color: var(--footer-link) !important;
        }

        .footer-bg h4 {
            color: #FFFFFF !important;
        }

        .footer-bg .footer-icon {
            color: var(--footer-link) !important;
        }

        .footer-bg .social-icon-link {
            color: var(--footer-text) !important;
            background-color: rgba(255, 255, 255, 0.05) !important;
            transition: all 0.2s ease;
        }

        .footer-bg .social-icon-link:hover {
            color: #FFFFFF !important;
            background-color: var(--footer-link) !important;
        }

        .glass-card {
            background-color: var(--card-bg) !important;
            border: 1px solid var(--border-color) !important;
            backdrop-filter: blur(8px);
        }

        .gradient-bg {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
        }

        .text-emerald-600, .text-emerald-700, .text-emerald-500 {
            color: var(--link-color) !important;
        }

        .hover\:text-emerald-600:hover, .hover\:text-emerald-500:hover {
            color: var(--hover-color) !important;
        }

        .bg-slate-50, .bg-slate-100 {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }

        .border-slate-100, .border-slate-200 {
            border-color: var(--border-color) !important;
        }

        /* Premium Buttons */
        .btn-primary {
            background-color: var(--button-color) !important;
            color: #FFFFFF !important;
            font-weight: 600;
            padding: 0.65rem 1.5rem;
            border-radius: 0.75rem;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            background-color: var(--button-hover) !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 204, 153, 0.35);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background-color: rgba(255, 255, 255, 0.08) !important;
            color: var(--text-color) !important;
            border: 1px solid var(--border-color) !important;
            font-weight: 600;
            padding: 0.65rem 1.5rem;
            border-radius: 0.75rem;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.15) !important;
            border-color: var(--primary-color) !important;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--body-bg);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-color);
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col pt-20">

    <!-- Glassmorphic Navbar -->
    <nav class="glass-nav fixed top-0 w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        @if(!empty($siteSettings['site_logo']))
                            <img src="{{ $siteSettings['site_logo'] }}" alt="{{ $siteSettings['site_name'] }}" style="width: {{ $siteSettings['logo_width'] ?? '130' }}px; height: {{ $siteSettings['logo_height'] ?? '32' }}px; object-fit: contain;">
                        @else
                            <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform duration-300">
                                <i class="fa-solid fa-hotel text-lg"></i>
                            </div>
                            <span class="text-2xl font-bold tracking-tight text-white group-hover:text-emerald-400 transition-colors">
                                {{ explode(' ', $siteSettings['site_name'] ?? 'Banglar Bariwala')[0] }}<span class="font-light text-emerald-400">{{ explode(' ', $siteSettings['site_name'] ?? 'Banglar Bariwala')[1] ?? '' }}</span>
                            </span>
                        @endif
                    </a>
                </div>

                <!-- Nav Links (Desktop) -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="font-semibold text-sm transition-colors hover:text-emerald-400 {{ request()->routeIs('home') ? 'text-emerald-400' : 'text-slate-300' }}" data-i18n="nav_home">Home</a>
                    <a href="{{ route('properties.browse') }}" class="font-semibold text-sm transition-colors hover:text-emerald-400 {{ request()->routeIs('properties.browse') ? 'text-emerald-400' : 'text-slate-300' }}" data-i18n="nav_browse">Browse Properties</a>
                    <a href="{{ route('properties.browse', ['listing_type' => 'rent']) }}" class="font-semibold text-sm text-slate-300 hover:text-emerald-400 transition-colors" data-i18n="nav_rentals">Rentals</a>
                    <a href="{{ route('properties.browse', ['listing_type' => 'sale']) }}" class="font-semibold text-sm text-slate-300 hover:text-emerald-400 transition-colors" data-i18n="nav_buy">Buy Property</a>
                </div>

                <!-- Right Header Actions (Desktop) -->
                <div class="hidden md:flex items-center gap-6">
                    
                    <!-- English/Bengali Language Switcher -->
                    <div class="relative inline-block text-left">
                        <select onchange="switchLanguage(this.value)" class="bg-slate-800/80 border border-slate-700 text-white font-bold text-xs rounded-xl px-3 py-2 focus:outline-none focus:border-emerald-500 cursor-pointer transition-colors">
                            <option value="en" {{ session('locale', 'en') === 'en' ? 'selected' : '' }}>🇬🇧 EN</option>
                            <option value="bn" {{ session('locale', 'en') === 'bn' ? 'selected' : '' }}>🇧🇩 বাংলা</option>
                        </select>
                    </div>

                    @auth
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-white hover:text-emerald-400 font-semibold text-sm px-4 py-2 rounded-xl transition-all border border-slate-700 bg-slate-800/60 hover:bg-slate-800">
                            <i class="fa-solid fa-circle-user text-emerald-400 text-base"></i>
                            <span data-i18n="nav_dashboard">Dashboard</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-semibold text-slate-400 hover:text-rose-450 transition-colors" data-i18n="nav_logout">
                                Log Out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-sm text-slate-300 hover:text-emerald-400 transition-colors" data-i18n="nav_login">Login</a>
                        <a href="{{ route('register') }}" class="btn-primary" data-i18n="nav_register">
                            Register
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center gap-4">
                    <!-- Language switcher mobile -->
                    <select onchange="switchLanguage(this.value)" class="bg-slate-800 border border-slate-700 text-white font-bold text-2xs rounded-lg px-2 py-1.5 focus:outline-none">
                        <option value="en" {{ session('locale', 'en') === 'en' ? 'selected' : '' }}>EN</option>
                        <option value="bn" {{ session('locale', 'en') === 'bn' ? 'selected' : '' }}>বাংলা</option>
                    </select>

                    <button id="mobile-menu-btn" class="p-2 rounded-xl text-slate-300 hover:text-emerald-400 hover:bg-slate-800/50 transition-all">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-800 bg-slate-900/95 backdrop-blur-xl px-4 pt-4 pb-6 space-y-3 shadow-xl">
            <a href="{{ route('home') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold {{ request()->routeIs('home') ? 'bg-slate-850 text-emerald-400' : 'text-slate-300 hover:bg-slate-800/50 hover:text-emerald-400' }}" data-i18n="nav_home">Home</a>
            <a href="{{ route('properties.browse') }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold {{ request()->routeIs('properties.browse') ? 'bg-slate-850 text-emerald-400' : 'text-slate-300 hover:bg-slate-800/50 hover:text-emerald-400' }}" data-i18n="nav_browse">Browse Properties</a>
            <a href="{{ route('properties.browse', ['listing_type' => 'rent']) }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-300 hover:bg-slate-800/50 hover:text-emerald-400" data-i18n="nav_rentals">Rentals</a>
            <a href="{{ route('properties.browse', ['listing_type' => 'sale']) }}" class="block px-4 py-2.5 rounded-xl text-base font-semibold text-slate-300 hover:bg-slate-800/50 hover:text-emerald-400" data-i18n="nav_buy">Buy Property</a>
            <hr class="border-slate-800 my-2">
            @auth
                <a href="{{ route('dashboard') }}" class="block text-center px-4 py-2.5 rounded-xl text-base font-bold border border-slate-700 text-white bg-slate-800" data-i18n="nav_dashboard">
                    Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit" class="w-full text-center px-4 py-2.5 rounded-xl text-base font-bold text-rose-450 hover:bg-rose-500/10" data-i18n="nav_logout">
                        Log Out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-center px-4 py-2.5 rounded-xl text-base font-semibold text-slate-300 hover:bg-slate-800/50" data-i18n="nav_login">Login</a>
                <a href="{{ route('register') }}" class="block text-center px-4 py-2.5 rounded-xl text-base font-bold gradient-bg text-white shadow-md shadow-emerald-500/10" data-i18n="nav_register">Register</a>
            @endauth
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Area -->
    <footer class="footer-bg mt-20 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 {{ ($siteSettings['footer_contact_enabled'] ?? '1') === '1' ? 'md:grid-cols-4' : 'md:grid-cols-3' }} gap-12 pb-12 border-b border-slate-800">
                
                <!-- Logo & Bio -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        @if(!empty($siteSettings['footer_logo']))
                            <img src="{{ $siteSettings['footer_logo'] }}" alt="Footer Logo" style="width: {{ $siteSettings['logo_width'] ?? '130' }}px; height: {{ $siteSettings['logo_height'] ?? '32' }}px; object-fit: contain;">
                        @else
                            <div class="w-8 h-8 rounded-lg gradient-bg flex items-center justify-center text-white">
                                <i class="fa-solid fa-hotel text-sm"></i>
                            </div>
                            <span class="text-xl font-bold tracking-tight text-white">
                                {{ $siteSettings['site_name'] ?? 'Banglar Bariwala' }}
                            </span>
                        @endif
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed" data-i18n="footer_text">
                        {{ \App\Models\Translation::trans('footer_text', 'Bengal\'s premium property listing portal. Connecting home seekers with verified hosts and real estate experts.') }}
                    </p>
                    <div class="flex gap-4 pt-2">
                        <a href="#" class="w-8 h-8 rounded-lg social-icon-link flex items-center justify-center transition-all"><i class="fa-brands fa-facebook-f text-sm"></i></a>
                        <a href="#" class="w-8 h-8 rounded-lg social-icon-link flex items-center justify-center transition-all"><i class="fa-brands fa-twitter text-sm"></i></a>
                        <a href="#" class="w-8 h-8 rounded-lg social-icon-link flex items-center justify-center transition-all"><i class="fa-brands fa-instagram text-sm"></i></a>
                        <a href="#" class="w-8 h-8 rounded-lg social-icon-link flex items-center justify-center transition-all"><i class="fa-brands fa-linkedin-in text-sm"></i></a>
                    </div>
                </div>

                <!-- Navigation Columns -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-5" data-i18n="quick_links">Quick Links</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('home') }}" class="text-slate-400 hover:text-white transition-colors" data-i18n="nav_home">Home</a></li>
                        <li><a href="{{ route('properties.browse') }}" class="text-slate-400 hover:text-white transition-colors" data-i18n="nav_browse">Browse Listings</a></li>
                        <li><a href="{{ route('properties.browse', ['listing_type' => 'rent']) }}" class="text-slate-400 hover:text-white transition-colors" data-i18n="nav_rentals">Rent Properties</a></li>
                        <li><a href="{{ route('properties.browse', ['listing_type' => 'sale']) }}" class="text-slate-400 hover:text-white transition-colors" data-i18n="nav_buy">Buy Properties</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-5" data-i18n="seller_program">Seller Program</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('register') }}" class="text-slate-400 hover:text-white transition-colors" data-i18n="register_as_seller">Register as Seller</a></li>
                        <li><a href="{{ route('login') }}" class="text-slate-400 hover:text-white transition-colors" data-i18n="host_login">Host Login</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors" data-i18n="how_it_works">How it Works</a></li>
                    </ul>
                </div>

                @if(($siteSettings['footer_contact_enabled'] ?? '1') === '1')
                <!-- Contact Info -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-5">
                        {{ $siteSettings['footer_contact_title'] ?? 'Contact Us' }}
                    </h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        @if(!empty($siteSettings['office_address']))
                            <li class="flex items-start gap-2">
                                <i class="fa-solid fa-location-dot footer-icon text-xs w-4 mt-1"></i>
                                <div>
                                    {{ $siteSettings['office_address'] }}
                                    @if(!empty($siteSettings['google_map_link']))
                                        <br>
                                        <a href="{{ $siteSettings['google_map_link'] }}" target="_blank" class="text-xs hover:underline inline-flex items-center gap-1 mt-1 font-semibold" style="color: var(--footer-link)">
                                            <i class="fa-solid fa-map-location-dot"></i> View on Map
                                        </a>
                                    @endif
                                </div>
                            </li>
                        @endif
                        @if(!empty($siteSettings['contact_phone']))
                            <li class="flex items-center gap-2">
                                <i class="fa-solid fa-phone footer-icon text-xs w-4"></i> 
                                {{ $siteSettings['contact_phone'] }}
                            </li>
                        @endif
                        @if(!empty($siteSettings['whatsapp_number']))
                            <li class="flex items-center gap-2">
                                <i class="fa-brands fa-whatsapp footer-icon text-sm w-4"></i>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number']) }}" target="_blank" class="hover:underline" style="color: var(--footer-link)">
                                    WhatsApp Chat
                                </a>
                            </li>
                        @endif
                        @if(!empty($siteSettings['contact_email']))
                            <li class="flex items-center gap-2">
                                <i class="fa-solid fa-envelope footer-icon text-xs w-4"></i> 
                                {{ $siteSettings['contact_email'] }}
                            </li>
                        @endif
                        @if(!empty($siteSettings['working_hours']))
                            <li class="flex items-center gap-2">
                                <i class="fa-regular fa-clock footer-icon text-xs w-4"></i> 
                                {{ $siteSettings['working_hours'] }}
                            </li>
                        @endif
                    </ul>
                </div>
                @endif

            </div>

            <!-- Footer Bottom -->
            <div class="flex flex-col sm:flex-row justify-between items-center pt-8 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $siteSettings['company_name'] }}. All rights reserved.</p>
                <div class="flex gap-6 mt-4 sm:mt-0">
                    <a href="#" class="hover:text-slate-350 transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-slate-350 transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Notification Widget -->
    @if(session('success') || session('error') || session('warning') || session('status'))
        <div id="toast" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-5 py-4 rounded-xl shadow-2xl transition-all duration-500 transform translate-y-10 opacity-0 bg-slate-900 border border-slate-700 text-white">
            <div class="text-lg">
                @if(session('success'))
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                @elseif(session('error'))
                    <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                @else
                    <i class="fa-solid fa-circle-info text-blue-400"></i>
                @endif
            </div>
            
            <p class="text-sm font-semibold pr-4">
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

    <!-- Translation catalog for client-side switches -->
    <script>
        window.translations = {
            en: @json(\App\Models\Translation::where('locale', 'en')->pluck('value', 'key')),
            bn: @json(\App\Models\Translation::where('locale', 'bn')->pluck('value', 'key'))
        };
        window.currentLocale = "{{ session('locale', 'en') }}";

        function switchLanguage(locale) {
            fetch(`/set-locale/${locale}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.currentLocale = locale;
                    document.documentElement.lang = locale;
                    
                    // Translate elements
                    document.querySelectorAll('[data-i18n]').forEach(el => {
                        const key = el.getAttribute('data-i18n');
                        if (window.translations[locale] && window.translations[locale][key]) {
                            el.textContent = window.translations[locale][key];
                        }
                    });

                    // Translate placeholders
                    document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
                        const key = el.getAttribute('data-i18n-placeholder');
                        if (window.translations[locale] && window.translations[locale][key]) {
                            el.setAttribute('placeholder', window.translations[locale][key]);
                        }
                    });
                }
            })
            .catch(err => console.error("Language switch error:", err));
        }

        // Apply translations on load if it is Bengali
        document.addEventListener('DOMContentLoaded', () => {
            if (window.currentLocale === 'bn') {
                switchLanguage('bn');
            }
        });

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
    </script>
    @include('components.chatbot')
</body>
</html>
