<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Seller Dashboard - Banglar Bariwala</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link class="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar -->
    <aside class="w-full md:w-64 bg-slate-900 text-slate-300 flex-shrink-0 flex flex-col border-r border-slate-800">
        <!-- Logo -->
        <div class="h-20 flex items-center px-6 border-b border-slate-800 gap-2">
            <div class="w-8 h-8 rounded-lg gradient-bg flex items-center justify-center text-white">
                <i class="fa-solid fa-hotel text-sm"></i>
            </div>
            <span class="text-lg font-bold tracking-tight text-white">
                Host<span class="text-emerald-400 font-light">Panel</span>
            </span>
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
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-6 md:px-8">
            <h2 class="font-bold text-xl text-slate-800">@yield('page_title', 'Overview')</h2>
            
            <div class="flex items-center gap-4">
                @if($profile && $profile->membership_status === 'approved')
                    <span class="text-[10px] font-bold uppercase tracking-wider bg-amber-500 text-white shadow shadow-amber-500/10 px-3 py-1.5 rounded-full flex items-center gap-1.5 animate-pulse">
                        <i class="fa-solid fa-crown"></i> Premium Host
                    </span>
                @else
                    <a href="{{ route('seller.profile') }}" class="text-[10px] font-bold uppercase tracking-wider border border-slate-200 hover:border-amber-400 text-slate-500 hover:text-amber-500 px-3 py-1.5 rounded-full flex items-center gap-1 transition-all">
                        Upgrade to Premium
                    </a>
                @endif
            </div>
        </header>

        <!-- Content Body -->
        <main class="flex-grow p-6 md:p-8">
            <!-- Messages / Toasts -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2 animate-fade-in">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('warning'))
                <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-250 text-amber-800 text-sm font-medium flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-amber-600"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
