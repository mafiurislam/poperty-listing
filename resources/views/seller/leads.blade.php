@extends('layouts.seller')

@section('page_title', 'Property Enquiries & Leads')

@section('content')
<div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-md">
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider">
                    <th class="pb-3">Enquirer Details</th>
                    <th class="pb-3 px-3">Property Listing</th>
                    <th class="pb-3 px-3">Enquiry Message</th>
                    <th class="pb-3 px-3">Received At</th>
                    <th class="pb-3 px-3">Lead Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($leads as $lead)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <!-- Enquirer info -->
                        <td class="py-4 pr-3">
                            <div class="font-bold text-slate-800">{{ $lead->name }}</div>
                            <div class="text-xs text-slate-400 font-light mt-1">
                                <p class="flex items-center gap-1"><i class="fa-solid fa-envelope text-slate-400"></i> {{ $lead->email }}</p>
                                <p class="flex items-center gap-1 mt-0.5"><i class="fa-solid fa-phone text-slate-400"></i> {{ $lead->phone }}</p>
                            </div>
                        </td>

                        <!-- Property Name -->
                        <td class="py-4 px-3">
                            <a href="{{ route('properties.show', $lead->property->slug) }}" target="_blank" class="font-bold text-emerald-600 hover:text-emerald-700 hover:underline line-clamp-1">
                                {{ $lead->property->title }}
                            </a>
                            <span class="text-2xs text-slate-400 block mt-0.5">{{ $lead->property->city }}</span>
                        </td>

                        <!-- Message -->
                        <td class="py-4 px-3">
                            <p class="text-xs font-light text-slate-500 max-w-sm whitespace-pre-line leading-relaxed">
                                {{ $lead->message }}
                            </p>
                        </td>

                        <!-- Date -->
                        <td class="py-4 px-3 text-slate-400 font-light text-xs">
                            {{ $lead->created_at->format('d M Y') }}
                            <span class="block text-3xs text-slate-400/80 mt-0.5">{{ $lead->created_at->format('h:i A') }}</span>
                        </td>

                        <!-- Status dropdown selection -->
                        <td class="py-4 px-3 shrink-0">
                            <form action="{{ route('seller.leads.status', $lead->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="text-xs font-bold rounded-xl py-1.5 px-3 border border-slate-200 focus:outline-none focus:border-emerald-500 cursor-pointer
                                    @if($lead->status === 'new') bg-emerald-50 text-emerald-700 border-emerald-100
                                    @elseif($lead->status === 'contacted') bg-indigo-50 text-indigo-700 border-indigo-100
                                    @else bg-slate-100 text-slate-600 @endif">
                                    <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>New / Open</option>
                                    <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                    <option value="closed" {{ $lead->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400 font-light">No enquiries received for your listings yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pt-6">
        {{ $leads->links() }}
    </div>

</div>
@endsection
