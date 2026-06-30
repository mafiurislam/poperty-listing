<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Seller Dashboard - {{ $siteSettings['site_name'] ?? 'Banglar Bariwala' }}</title>

    <!-- Google Fonts Dynamic Loader -->
    <link class="preconnect" href="https://fonts.googleapis.com">
    <link class="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
        }

        body {
            font-family: var(--font-family) !important;
            background-color: var(--body-bg) !important;
            color: var(--text-color) !important;
        }

        .glass-card {
            background-color: var(--card-bg) !important;
            border: 1px solid var(--border-color) !important;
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

        .hover\:text-emerald-600:hover {
            color: var(--hover-color) !important;
        }

        .bg-slate-50, .bg-slate-100 {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }

        .border-slate-100, .border-slate-200 {
            border-color: var(--border-color) !important;
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--button-color) !important;
            color: #FFFFFF !important;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            background-color: var(--button-hover) !important;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: rgba(255, 255, 255, 0.05) !important;
            color: var(--text-color) !important;
            border: 1px solid var(--border-color) !important;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.12) !important;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar -->
    <aside class="w-full md:w-64 bg-slate-900 text-slate-300 flex-shrink-0 flex flex-col border-r border-slate-800">
        <!-- Logo -->
        <div class="h-20 flex items-center px-6 border-b border-slate-800 gap-2">
            <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2 group">
                @if(!empty($siteSettings['site_logo']))
                    <img src="{{ $siteSettings['site_logo'] }}" alt="Logo" style="width: {{ $siteSettings['logo_width'] ?? '130' }}px; height: {{ $siteSettings['logo_height'] ?? '32' }}px; object-fit: contain;">
                @else
                    <div class="w-8 h-8 rounded-lg gradient-bg flex items-center justify-center text-white">
                        <i class="fa-solid fa-hotel text-sm"></i>
                    </div>
                    <span class="text-base font-bold tracking-tight text-white">
                        Host<span class="text-emerald-400 font-light">Panel</span>
                    </span>
                @endif
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-grow p-4 space-y-1">
            <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('seller.dashboard') ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-chart-line w-5 text-center"></i>
                <span>My Listings</span>
            </a>
            
            <a href="{{ route('seller.profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('seller.profile') ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-id-card w-5 text-center"></i>
                <span>Profile &amp; KYC</span>
                @php
                    $profile = Auth::user()->sellerProfile;
                @endphp
                @if(!$profile || $profile->kyc_status !== 'approved')
                    <span class="ml-auto w-2.5 h-2.5 rounded-full bg-amber-500" title="KYC Incomplete"></span>
                @endif
            </a>

            <a href="{{ route('seller.properties.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('seller.properties.create') ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-circle-plus w-5 text-center"></i>
                <span>Post New Property</span>
            </a>

            <a href="{{ route('seller.leads.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('seller.leads.*') ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-envelope-open-text w-5 text-center"></i>
                <span>Property Leads</span>
                @php
                    $profileId = $profile->id ?? 0;
                    $pendingLeads = \App\Models\Enquiry::whereHas('property', function($q) use ($profileId) {
                        $q->where('seller_profile_id', $profileId);
                    })->where('status', 'new')->count();
                @endphp
                @if($pendingLeads > 0)
                    <span class="ml-auto bg-emerald-500 text-slate-950 font-bold px-2 py-0.5 rounded-full text-2xs">{{ $pendingLeads }}</span>
                @endif
            </a>

            <hr class="border-slate-800 my-4">

            <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition-all">
                <i class="fa-solid fa-globe w-5 text-center"></i>
                <span>Go to Public Site</span>
            </a>
        </nav>

        <!-- User Logout widget -->
        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center justify-between">
                <div class="text-xs">
                    <p class="font-bold text-white line-clamp-1">{{ Auth::user()->name }}</p>
                    <p class="text-slate-500 font-light mt-0.5">Verified Host</p>
                </div>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-slate-800 rounded-xl transition-all" title="Logout">
                        <i class="fa-solid fa-power-off text-base"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Panel -->
    <div class="flex-grow flex flex-col min-h-screen">
        <!-- Top Nav -->
        <header class="h-20 bg-slate-900 border-b border-slate-850 flex items-center justify-between px-6 md:px-8">
            <h2 class="font-bold text-xl text-white">@yield('page_title', 'Overview')</h2>
            
            <div class="flex items-center gap-4">
                @if($profile && $profile->membership_status === 'approved')
                    <span class="text-[10px] font-bold uppercase tracking-wider bg-amber-500 text-white shadow shadow-amber-500/10 px-3 py-1.5 rounded-full flex items-center gap-1.5 animate-pulse">
                        <i class="fa-solid fa-crown"></i> Premium Host
                    </span>
                @else
                    <a href="{{ route('seller.profile') }}" class="text-[10px] font-bold uppercase tracking-wider border border-slate-700 hover:border-amber-400 text-slate-400 hover:text-amber-500 px-3 py-1.5 rounded-full flex items-center gap-1 transition-all">
                        Upgrade to Premium
                    </a>
                @endif
            </div>
        </header>

        <!-- Content Body -->
        <main class="flex-grow p-6 md:p-8">
            @yield('content')
        </main>
    </div>

</body>
</html>
