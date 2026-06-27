@extends('layouts.admin')

@section('page_title', 'Super Admin Dashboard - Banglar Bariwala')

@section('content')
<div class="space-y-8">
    
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-3xl p-4 shadow-sm flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-emerald-650 text-lg"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total Sellers -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex items-center gap-5">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Total Sellers</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $stats['total_sellers'] }}</h3>
                <p class="text-slate-400 text-2xs mt-0.5">Active seller hosts</p>
            </div>
        </div>

        <!-- Total Listings -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex items-center gap-5">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow">
                <i class="fa-solid fa-building-user"></i>
            </div>
            <div>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Total Listings</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $stats['total_listings'] }}</h3>
                <p class="text-slate-400 text-2xs mt-0.5">{{ $stats['approved_listings'] }} approved (published)</p>
            </div>
        </div>

        <!-- Pending Approval -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex items-center gap-5">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shadow animate-pulse">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Pending Approval</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $stats['pending_approval'] }}</h3>
                <p class="text-slate-400 text-2xs mt-0.5">Awaiting verification</p>
            </div>
        </div>

        <!-- Views count -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm flex items-center gap-5">
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl shadow">
                <i class="fa-solid fa-eye"></i>
            </div>
            <div>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Total Portal Views</p>
                <h3 class="text-2xl font-bold text-slate-800">{{ $stats['total_views'] }}</h3>
                <p class="text-slate-400 text-2xs mt-0.5">Organic guest traffic</p>
            </div>
        </div>

    </div>

    <!-- Main Workspace Split Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        
        <!-- Pending Property Submissions Table -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-md xl:col-span-2 space-y-6">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="font-bold text-lg text-slate-800">Pending Property Reviews</h3>
                <span class="bg-amber-100 text-amber-800 text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-lg">Action Required</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider">
                            <th class="pb-3">Property</th>
                            <th class="pb-3 px-3">Price</th>
                            <th class="pb-3 px-3">Seller Agency</th>
                            <th class="pb-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($pendingProperties as $property)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <!-- Property details -->
                                <td class="py-3 flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl overflow-hidden bg-slate-100 border shrink-0">
                                        <img src="{{ $property->mainImage->image_path ?? ($property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop') }}" alt="Property thumbnail" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <span class="font-bold text-slate-850 line-clamp-1 text-xs">{{ $property->title }}</span>
                                        <span class="text-[10px] text-slate-405 font-light block">{{ $property->category->name }} | {{ $property->city }}</span>
                                    </div>
                                </td>
                                
                                <!-- Price -->
                                <td class="py-3 px-3 font-semibold text-slate-800 text-xs">
                                    {{ $property->formatted_price }}
                                </td>

                                <!-- Seller Agency -->
                                <td class="py-3 px-3 text-xs text-slate-500 font-medium">
                                    {{ $property->sellerProfile->business_name }}
                                </td>

                                <!-- Inspect Button -->
                                <td class="py-3 text-right">
                                    <a href="{{ route('admin.properties.inspect', $property->id) }}" class="bg-indigo-550 hover:bg-indigo-600 text-white font-bold text-[10px] px-3.5 py-1.5 rounded-xl transition-all shadow-sm">
                                        Inspect Submission & Payment
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400 font-light text-xs">
                                    No properties currently pending approval. All caught up!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- QR Code Settings Manager -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-md space-y-6">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-bold text-lg text-slate-800">QR Code Manager</h3>
                <p class="text-slate-400 text-2xs mt-0.5">Upload/Replace payment QR Code displayed to sellers</p>
            </div>

            <!-- Current QR Code Preview -->
            <div class="text-center space-y-2">
                <span class="text-2xs font-bold uppercase tracking-wider text-slate-400 block">Current Active QR Code</span>
                <div class="inline-block p-3 bg-slate-50 border border-slate-200 rounded-2xl">
                    @if($qrCode)
                        <img src="{{ $qrCode }}" alt="Current UPI QR Code" class="w-36 h-36 object-contain mx-auto">
                    @else
                        <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" alt="Default QR Code Placeholder" class="w-36 h-36 object-contain mx-auto">
                    @endif
                </div>
            </div>

            <!-- QR Code Upload Form -->
            <form action="{{ route('admin.settings.qr-code') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Upload New QR Code Image</label>
                    <input type="file" name="payment_qr_code" required accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-[10px] file:font-bold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
                    <x-input-error :messages="$errors->get('payment_qr_code')" class="mt-1" />
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 rounded-xl text-xs transition-colors shadow-sm">
                    Replace QR Code
                </button>
            </form>
        </div>

    </div>

    <!-- Recent Property Listings List -->
    <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-md space-y-4">
        <h3 class="font-bold text-lg text-slate-800">Recent Listings Log</h3>
        
        @if($recentProperties->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($recentProperties as $property)
                    <div class="border border-slate-100 rounded-2xl p-4 flex gap-3.5 items-center hover:bg-slate-50/30 transition-colors">
                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 shrink-0">
                            <img src="{{ $property->mainImage->image_path ?? ($property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop') }}" alt="Property layout thumbnail" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-bold text-xs text-slate-850 line-clamp-1">
                                <a href="{{ route('properties.show', $property->slug) }}" target="_blank" class="hover:text-emerald-600 transition-colors">{{ $property->title }}</a>
                            </h4>
                            <p class="text-[10px] text-slate-400 mt-0.5">By: {{ $property->sellerProfile->business_name }}</p>
                            <div class="flex gap-2 items-center mt-1">
                                <span class="text-2xs font-extrabold text-emerald-600">{{ $property->formatted_price }}</span>
                                <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.2 rounded bg-slate-100 text-slate-600">
                                    {{ $property->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-slate-400 text-xs font-light text-center py-6">No properties listed yet.</p>
        @endif
    </div>

</div>
@endsection
