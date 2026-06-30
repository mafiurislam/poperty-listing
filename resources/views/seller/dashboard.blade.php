@extends('layouts.seller')

@section('page_title', 'Seller Dashboard')

@section('content')
<div class="space-y-8">
    
    <!-- Notifications/Alerts Feed -->
    @php
        $rejectedProperties = $properties->where('status', 'rejected');
        $approvedCount = $properties->where('status', 'approved')->count();
    @endphp

    @if($rejectedProperties->count() > 0)
        <div class="bg-rose-950/80 border border-rose-800 rounded-3xl p-6 shadow-sm space-y-4">
            <h4 class="text-rose-300 font-bold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation animate-bounce text-rose-450"></i>
                Action Required: Property Listing Rejections
            </h4>
            <div class="space-y-3">
                @foreach($rejectedProperties as $rejected)
                    <div class="glass-card rounded-2xl p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <span class="font-bold text-white">{{ $rejected->title }}</span>
                            <p class="text-slate-300 text-xs mt-1">
                                <span class="font-semibold text-rose-400">Remarks:</span> {{ $rejected->admin_remarks ?? 'Proof of payment was invalid or unreadable.' }}
                            </p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('seller.properties.pay', $rejected->id) }}" class="btn-primary text-xs py-2">
                                Update Payment Proof
                            </a>
                            <a href="{{ route('seller.properties.edit', $rejected->id) }}" class="btn-secondary text-xs py-2">
                                Edit Details
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-950 border border-emerald-800 text-emerald-300 text-sm font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-400"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total Listings -->
        <div class="glass-card rounded-3xl p-6 shadow-sm flex items-center gap-5">
            <div class="w-12 h-12 rounded-2xl bg-white/5 text-indigo-400 flex items-center justify-center text-xl shadow">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <div>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Total Listings</p>
                <h3 class="text-2xl font-bold text-white">{{ $stats['total_listings'] }}</h3>
                <p class="text-slate-450 text-2xs mt-0.5">{{ $stats['approved_listings'] }} approved listings</p>
            </div>
        </div>

        <!-- Pending Approval -->
        <div class="glass-card rounded-3xl p-6 shadow-sm flex items-center gap-5">
            <div class="w-12 h-12 rounded-2xl bg-white/5 text-amber-400 flex items-center justify-center text-xl shadow">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Pending Review</p>
                <h3 class="text-2xl font-bold text-white">{{ $stats['pending_approval'] }}</h3>
                <p class="text-slate-450 text-2xs mt-0.5">{{ $stats['pending_payment'] }} awaiting payment</p>
            </div>
        </div>

        <!-- Total Views -->
        <div class="glass-card rounded-3xl p-6 shadow-sm flex items-center gap-5">
            <div class="w-12 h-12 rounded-2xl bg-white/5 text-sky-400 flex items-center justify-center text-xl shadow">
                <i class="fa-solid fa-eye"></i>
            </div>
            <div>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Listing Views</p>
                <h3 class="text-2xl font-bold text-white">{{ $stats['views'] }}</h3>
                <p class="text-slate-450 text-2xs mt-0.5">Total organic views</p>
            </div>
        </div>

        <!-- Received Leads -->
        <a href="{{ route('seller.leads.index') }}" class="glass-card rounded-3xl p-6 shadow-sm flex items-center gap-5 hover:border-emerald-500 transition-colors">
            <div class="w-12 h-12 rounded-2xl bg-white/5 text-teal-400 flex items-center justify-center text-xl shadow">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
            <div>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Leads Received</p>
                <h3 class="text-2xl font-bold text-white">{{ $stats['leads_count'] }}</h3>
                <p class="text-emerald-400 font-bold text-2xs mt-0.5 flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-450 @if($stats['pending_leads'] > 0) animate-pulse @endif"></span>
                    <span>{{ $stats['pending_leads'] }} new leads</span>
                </p>
            </div>
        </a>

    </div>

    <!-- Properties Management Table -->
    <div class="glass-card rounded-3xl p-6 shadow-md">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <h3 class="font-bold text-lg text-white">My Listed Properties</h3>
            <a href="{{ route('seller.properties.create') }}" class="btn-primary py-2 px-4 text-xs">
                <i class="fa-solid fa-circle-plus"></i> Post Property
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400 text-xs font-bold uppercase tracking-wider">
                        <th class="pb-3">Property</th>
                        <th class="pb-3 px-3">Price</th>
                        <th class="pb-3 px-3">Type</th>
                        <th class="pb-3 px-3">Status</th>
                        <th class="pb-3 px-3">Views</th>
                        <th class="pb-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @forelse($properties as $property)
                        <tr class="hover:bg-slate-900/30 transition-colors">
                            <!-- Title & Image -->
                            <td class="py-3.5 flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-900 border border-slate-800 shrink-0 shadow-sm">
                                    <img src="{{ $property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop' }}" alt="Property main thumbnail" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <a href="{{ route('properties.show', $property->slug) }}" target="_blank" class="font-bold text-white hover:text-emerald-400 transition-colors line-clamp-1">
                                        {{ $property->title }}
                                    </a>
                                    <span class="text-[10px] text-slate-400 font-light block mt-0.5">
                                        {{ $property->category->name }} | {{ $property->city }}
                                    </span>
                                </div>
                            </td>

                            <!-- Price -->
                            <td class="py-3.5 px-3 font-semibold text-white">
                                {{ $property->formatted_price }}
                                @if($property->listing_type === 'rent')
                                    <span class="text-[10px] font-light text-slate-450">/mo</span>
                                @endif
                            </td>

                            <!-- Listing Type -->
                            <td class="py-3.5 px-3 uppercase text-2xs font-bold text-slate-400">
                                {{ $property->listing_type }}
                            </td>

                            <!-- Status -->
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-2xs font-bold uppercase tracking-wider
                                    @if($property->status === 'approved') bg-emerald-950 text-emerald-450 border border-emerald-800
                                    @elseif($property->status === 'pending_payment') bg-amber-950 text-amber-450 border border-amber-800
                                    @elseif($property->status === 'payment_submitted') bg-blue-950 text-blue-450 border border-blue-800
                                    @elseif($property->status === 'rejected') bg-rose-950 text-rose-450 border border-rose-800
                                    @else bg-slate-900 text-slate-400 @endif">
                                    @if($property->status === 'payment_submitted')
                                        Submitted (Reviewing)
                                    @else
                                        {{ str_replace('_', ' ', $property->status) }}
                                    @endif
                                </span>
                            </td>

                            <!-- Views count -->
                            <td class="py-3.5 px-3 text-slate-400 font-light">
                                <i class="fa-solid fa-eye text-2xs mr-0.5"></i>
                                <span class="font-bold text-white">{{ $property->views_count }}</span>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 text-right shrink-0">
                                <div class="flex justify-end gap-3.5">
                                    @if($property->status === 'pending_payment' || $property->status === 'rejected')
                                        <a href="{{ route('seller.properties.pay', $property->id) }}" class="text-amber-400 hover:text-amber-500 font-bold text-xs flex items-center gap-0.5">
                                            <i class="fa-solid fa-qrcode"></i> Pay & Publish
                                        </a>
                                    @endif

                                    <!-- Edit -->
                                    <a href="{{ route('seller.properties.edit', $property->id) }}" class="text-emerald-400 hover:text-emerald-500 font-semibold text-xs flex items-center gap-0.5">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('seller.properties.destroy', $property->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this listing?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-400 hover:text-rose-500 font-semibold text-xs flex items-center gap-0.5">
                                            <i class="fa-solid fa-trash-can"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-450 font-light">
                                No properties listed yet. 
                                <a href="{{ route('seller.properties.create') }}" class="text-emerald-400 font-semibold underline">Post your first listing</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
