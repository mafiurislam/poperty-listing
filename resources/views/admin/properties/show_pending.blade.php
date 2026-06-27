@extends('layouts.admin')

@section('page_title', 'Inspect Submission - Banglar Bariwala')

@section('content')
<div class="space-y-8 max-w-5xl mx-auto">
    
    <!-- Top Action Nav -->
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.dashboard') }}" class="text-xs text-slate-400 hover:text-slate-700 transition-colors flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <!-- Main Inspection Workspace Split -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Side: Property Specifications & Gallery -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Specs Card -->
            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-md space-y-6">
                <div>
                    <span class="text-3xs uppercase px-2 py-0.5 font-bold rounded-lg bg-amber-50 text-amber-705 border border-amber-200">
                        {{ str_replace('_', ' ', $property->status) }}
                    </span>
                    <h3 class="font-bold text-xl text-slate-850 mt-2">{{ $property->title }}</h3>
                    <p class="text-xs text-slate-450 mt-1"><i class="fa-solid fa-location-dot"></i> {{ $property->address }}, {{ $property->locality }}, {{ $property->city }}</p>
                </div>

                <!-- Basic Meta Info -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-4 border-y border-slate-100 text-center">
                    <div>
                        <span class="text-3xs font-bold text-slate-400 uppercase tracking-wider block">Price</span>
                        <span class="text-sm font-extrabold text-emerald-650">{{ $property->formatted_price }}</span>
                    </div>
                    <div>
                        <span class="text-3xs font-bold text-slate-400 uppercase tracking-wider block">Area</span>
                        <span class="text-sm font-bold text-slate-800">{{ round($property->area) }} {{ $property->area_unit }}</span>
                    </div>
                    <div>
                        <span class="text-3xs font-bold text-slate-400 uppercase tracking-wider block">Type</span>
                        <span class="text-sm font-bold text-slate-800 uppercase">{{ $property->listing_type }}</span>
                    </div>
                    <div>
                        <span class="text-3xs font-bold text-slate-400 uppercase tracking-wider block">Category</span>
                        <span class="text-sm font-bold text-slate-800">{{ $property->category->name }}</span>
                    </div>
                </div>

                <!-- Description -->
                <div class="space-y-2">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Description</h4>
                    <p class="text-slate-650 text-sm leading-relaxed whitespace-pre-line">{{ $property->description }}</p>
                </div>

                <!-- Specifications List -->
                <div class="grid grid-cols-2 gap-4 bg-slate-50 rounded-2xl p-4 text-xs text-slate-600">
                    <div><span class="font-medium text-slate-450">Bedrooms:</span> {{ $property->bedrooms ?? 'N/A' }}</div>
                    <div><span class="font-medium text-slate-450">Bathrooms:</span> {{ $property->bathrooms ?? 'N/A' }}</div>
                    <div><span class="font-medium text-slate-450">Parking Spaces:</span> {{ $property->parking }}</div>
                    <div><span class="font-medium text-slate-450">Location:</span> West Bengal, {{ $property->city }}</div>
                </div>

                <!-- Amenities/Features -->
                @if(is_array($property->features) && count($property->features) > 0)
                    <div class="space-y-2">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Amenities &amp; Features</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($property->features as $feat)
                                <span class="text-3xs font-bold bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg">{{ $feat }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Photo Gallery Preview -->
                @if($property->images->count() > 0)
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Listing Photos</h4>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($property->images as $img)
                                <a href="{{ $img->image_path }}" target="_blank" class="block rounded-2xl overflow-hidden h-28 border border-slate-100 shadow-sm hover:scale-102 transition-transform duration-300">
                                    <img src="{{ $img->image_path }}" alt="Property photo" class="w-full h-full object-cover">
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

        </div>

        <!-- Right Side: Payment Screenshot & Verification Form -->
        <div class="space-y-6">
            
            <!-- Payment Proof Screenshot -->
            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-md space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-sm text-slate-800">Verification Details</h3>
                    <p class="text-slate-400 text-3xs mt-0.5">Uploaded proof of listing fee payment</p>
                </div>

                @if($property->payment_screenshot)
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200 shadow-inner bg-slate-50 p-2">
                        <a href="{{ $property->payment_screenshot }}" target="_blank" title="Click to view full image">
                            <img src="{{ $property->payment_screenshot }}" alt="Proof of Payment Screenshot" class="w-full max-h-80 object-contain rounded-xl hover:opacity-90 transition-opacity duration-300">
                        </a>
                        <span class="text-3xs font-bold text-center block text-slate-400 mt-2">Click screenshot to view full resolution</span>
                    </div>
                @else
                    <div class="rounded-2xl bg-rose-50 border border-rose-100 p-4 text-center text-rose-800 text-xs font-bold">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> No payment screenshot uploaded!
                    </div>
                @endif

                <!-- Seller Profile Context -->
                <div class="bg-slate-50 rounded-2xl p-4 text-xs space-y-2 border border-slate-100">
                    <h4 class="font-bold text-slate-700">Seller Information</h4>
                    <p><span class="text-slate-450 font-medium">Agency:</span> {{ $property->sellerProfile->business_name }}</p>
                    <p><span class="text-slate-450 font-medium">Representative:</span> {{ $property->sellerProfile->user->name }}</p>
                    <p><span class="text-slate-450 font-medium">Phone:</span> {{ $property->sellerProfile->user->phone }}</p>
                    <p><span class="text-slate-450 font-medium">WhatsApp:</span> {{ $property->sellerProfile->whatsapp_number }}</p>
                </div>
            </div>

            <!-- Action Verification Form -->
            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-md">
                <div class="border-b border-slate-100 pb-3 mb-4">
                    <h3 class="font-bold text-sm text-slate-800">Approval Decision</h3>
                </div>

                <form action="{{ route('admin.properties.verify', $property->id) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div class="space-y-2">
                        <label class="text-2xs font-bold uppercase tracking-wider text-slate-400">Review Outcome</label>
                        <div class="grid grid-cols-2 gap-3">
                            <!-- Approve -->
                            <label class="flex flex-col items-center justify-center p-3 rounded-2xl border-2 border-slate-200 cursor-pointer bg-slate-50 hover:bg-slate-100/50 transition-all select-none" id="label-approve">
                                <input type="radio" name="status" value="approved" class="hidden" required onchange="toggleFormMode('approved')">
                                <i class="fa-solid fa-circle-check text-slate-350 text-lg mb-1" id="icon-approve"></i>
                                <span class="text-xs font-bold text-slate-600" id="text-approve">Approve</span>
                            </label>
                            
                            <!-- Reject -->
                            <label class="flex flex-col items-center justify-center p-3 rounded-2xl border-2 border-slate-200 cursor-pointer bg-slate-50 hover:bg-slate-100/50 transition-all select-none" id="label-reject">
                                <input type="radio" name="status" value="rejected" class="hidden" required onchange="toggleFormMode('rejected')">
                                <i class="fa-solid fa-circle-xmark text-slate-350 text-lg mb-1" id="icon-reject"></i>
                                <span class="text-xs font-bold text-slate-600" id="text-reject">Reject</span>
                            </label>
                        </div>
                    </div>

                    <!-- Remarks Form (Shown on Rejection) -->
                    <div class="space-y-1.5 hidden" id="remarks-container">
                        <label class="text-2xs font-bold uppercase tracking-wider text-slate-400">Rejection Remarks</label>
                        <textarea name="admin_remarks" id="admin_remarks" rows="4" placeholder="Specify why the listing or receipt was rejected..." class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-xs focus:outline-none focus:border-rose-500 focus:bg-white transition-all"></textarea>
                        <x-input-error :messages="$errors->get('admin_remarks')" class="mt-1" />
                    </div>

                    <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 px-6 rounded-2xl transition-colors text-xs flex items-center justify-center gap-1.5 shadow" id="btn-submit" disabled>
                        Submit Evaluation
                    </button>

                </form>
            </div>

        </div>

    </div>

</div>

<script>
    function toggleFormMode(mode) {
        const remarksContainer = document.getElementById('remarks-container');
        const remarksInput = document.getElementById('admin_remarks');
        const submitBtn = document.getElementById('btn-submit');
        
        const labelApprove = document.getElementById('label-approve');
        const iconApprove = document.getElementById('icon-approve');
        const textApprove = document.getElementById('text-approve');
        
        const labelReject = document.getElementById('label-reject');
        const iconReject = document.getElementById('icon-reject');
        const textReject = document.getElementById('text-reject');

        submitBtn.disabled = false;
        
        if (mode === 'approved') {
            remarksContainer.classList.add('hidden');
            remarksInput.required = false;
            
            // Highlight Approve
            labelApprove.className = "flex flex-col items-center justify-center p-3 rounded-2xl border-2 border-emerald-500 cursor-pointer bg-emerald-50/50 transition-all select-none";
            iconApprove.className = "fa-solid fa-circle-check text-emerald-600 text-lg mb-1";
            textApprove.className = "text-xs font-bold text-emerald-700";
            
            // Dim Reject
            labelReject.className = "flex flex-col items-center justify-center p-3 rounded-2xl border-2 border-slate-200 cursor-pointer bg-slate-50 hover:bg-slate-100/50 transition-all select-none";
            iconReject.className = "fa-solid fa-circle-xmark text-slate-350 text-lg mb-1";
            textReject.className = "text-xs font-bold text-slate-600";
            
            submitBtn.className = "w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-6 rounded-2xl transition-colors text-xs flex items-center justify-center gap-1.5 shadow";
        } else {
            remarksContainer.classList.remove('hidden');
            remarksInput.required = true;
            remarksInput.focus();
            
            // Highlight Reject
            labelReject.className = "flex flex-col items-center justify-center p-3 rounded-2xl border-2 border-rose-500 cursor-pointer bg-rose-50/50 transition-all select-none";
            iconReject.className = "fa-solid fa-circle-xmark text-rose-600 text-lg mb-1";
            textReject.className = "text-xs font-bold text-rose-700";
            
            // Dim Approve
            labelApprove.className = "flex flex-col items-center justify-center p-3 rounded-2xl border-2 border-slate-200 cursor-pointer bg-slate-50 hover:bg-slate-100/50 transition-all select-none";
            iconApprove.className = "fa-solid fa-circle-check text-slate-350 text-lg mb-1";
            textApprove.className = "text-xs font-bold text-slate-600";
            
            submitBtn.className = "w-full bg-rose-600 hover:bg-rose-750 text-white font-bold py-3 px-6 rounded-2xl transition-colors text-xs flex items-center justify-center gap-1.5 shadow";
        }
    }
</script>
@endsection
