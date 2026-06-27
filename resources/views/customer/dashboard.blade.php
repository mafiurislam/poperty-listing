@extends('layouts.public')

@section('content')
<section class="py-12 bg-slate-50/50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Welcome Header -->
        <div class="mb-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="space-y-1">
                <h1 class="text-3xl font-extrabold text-slate-900">Welcome, {{ Auth::user()->name }}</h1>
                <p class="text-slate-500 font-light text-sm">Manage your saved listings and view enquiry status.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <span class="text-xs font-semibold px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700">
                    Role: Customer (Buyer/Tenant)
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Submitted Enquiries (Left) -->
            <div class="lg:col-span-8 bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-md space-y-6">
                <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane text-emerald-600"></i>
                    <span>Sent Enquiries</span>
                </h3>

                @if($enquiries->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider">
                                    <th class="pb-3">Property Info</th>
                                    <th class="pb-3 px-3">Sent Message</th>
                                    <th class="pb-3 px-3">Sent At</th>
                                    <th class="pb-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @foreach($enquiries as $enq)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <!-- Property Info -->
                                        <td class="py-4 pr-3">
                                            <a href="{{ route('properties.show', $enq->property->slug) }}" target="_blank" class="font-bold text-emerald-600 hover:text-emerald-700 hover:underline line-clamp-1">
                                                {{ $enq->property->title }}
                                            </a>
                                            <span class="text-2xs text-slate-400 block mt-0.5">
                                                By: {{ $enq->property->sellerProfile->business_name ?? $enq->property->sellerProfile->user->name }}
                                            </span>
                                        </td>

                                        <!-- Message -->
                                        <td class="py-4 px-3">
                                            <p class="text-xs font-light text-slate-500 line-clamp-2 max-w-xs" title="{{ $enq->message }}">
                                                {{ $enq->message }}
                                            </p>
                                        </td>

                                        <!-- Sent Date -->
                                        <td class="py-4 px-3 text-slate-400 font-light text-xs shrink-0">
                                            {{ $enq->created_at->format('d M Y') }}
                                        </td>

                                        <!-- Lead Status -->
                                        <td class="py-4 pl-3 text-right shrink-0">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                                @if($enq->status === 'new') bg-emerald-50 text-emerald-700
                                                @elseif($enq->status === 'contacted') bg-indigo-50 text-indigo-700
                                                @else bg-slate-100 text-slate-650 @endif">
                                                {{ $enq->status === 'new' ? 'Open / Sent' : ucfirst($enq->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="pt-4">
                        {{ $enquiries->links() }}
                    </div>
                @else
                    <div class="text-center py-8 text-slate-400 font-light space-y-3">
                        <div class="text-2xl"><i class="fa-solid fa-envelope-open"></i></div>
                        <p class="text-sm">You haven't submitted any property enquiries yet.</p>
                        <a href="{{ route('properties.browse') }}" class="inline-block text-xs font-semibold text-emerald-600 hover:underline">Browse properties and contact hosts</a>
                    </div>
                @endif
            </div>

            <!-- Saved Favorites (Right) -->
            <div class="lg:col-span-4 bg-white border border-slate-100 rounded-3xl p-6 shadow-md space-y-6">
                <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <i class="fa-solid fa-heart text-rose-500"></i>
                    <span>Favorites / Saved</span>
                </h3>

                @if($favorites->count() > 0)
                    <div class="space-y-4">
                        @foreach($favorites as $fav)
                            <div class="flex items-center gap-3 border border-slate-100 rounded-2xl p-3 hover:shadow transition-shadow">
                                <div class="w-14 h-14 rounded-xl overflow-hidden bg-slate-100 shrink-0 border border-slate-100">
                                    <img src="{{ $fav->mainImage->image_path ?? ($fav->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop') }}" alt="Property thumbnail" class="w-full h-full object-cover">
                                </div>
                                <div class="min-w-0 flex-grow">
                                    <a href="{{ route('properties.show', $fav->slug) }}" target="_blank" class="font-bold text-sm text-slate-800 hover:text-emerald-600 transition-colors line-clamp-1">
                                        {{ $fav->title }}
                                    </a>
                                    <div class="flex items-center justify-between mt-1 text-2xs text-slate-400">
                                        <span class="font-bold text-slate-850">{{ $fav->formatted_price }}</span>
                                        <span>{{ $fav->city }}</span>
                                    </div>
                                </div>
                                <form action="{{ route('properties.favorite', $fav->id) }}" method="POST" class="shrink-0">
                                    @csrf
                                    <button type="submit" class="text-rose-500 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition-colors" title="Remove Favorite">
                                        <i class="fa-solid fa-heart-crack"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-slate-400 font-light space-y-2">
                        <div class="text-xl"><i class="fa-solid fa-heart-circle-xmark"></i></div>
                        <p class="text-xs">No saved properties yet.</p>
                    </div>
                @endif
            </div>

        </div>

    </div>
</section>
@endsection
