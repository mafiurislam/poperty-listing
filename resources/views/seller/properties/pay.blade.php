@extends('layouts.seller')

@section('page_title', 'Pay Listing Fee - Banglar Bariwala')

@section('content')
<div class="max-w-2xl mx-auto">
    
    <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-xl space-y-8">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <div class="w-16 h-16 mx-auto rounded-3xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl shadow-sm">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <h3 class="font-bold text-xl text-slate-800">Publish Your Property Listing</h3>
            <p class="text-slate-500 text-sm max-w-md mx-auto">
                Please complete the payment of the property listing fee to submit your listing for Super Admin approval.
            </p>
        </div>

        <!-- Property Summary Card -->
        <div class="bg-slate-50 rounded-2xl p-4 flex gap-4 items-center">
            <div class="w-16 h-16 rounded-xl overflow-hidden bg-slate-200 shrink-0 border border-slate-100 shadow-sm">
                <img src="{{ $property->mainImage->image_path ?? ($property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop') }}" alt="Property layout photo" class="w-full h-full object-cover">
            </div>
            <div>
                <h4 class="font-bold text-slate-850 line-clamp-1 text-sm">{{ $property->title }}</h4>
                <p class="text-xs text-slate-400 mt-0.5">{{ $property->category->name }} | {{ $property->city }}</p>
                <p class="text-xs font-bold text-emerald-600 mt-1">Price: {{ $property->formatted_price }}</p>
            </div>
        </div>

        <!-- QR Code Section -->
        <div class="border-t border-slate-100 pt-6 text-center space-y-4">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Step 1: Scan QR Code to Pay</span>
            
            <div class="inline-block p-4 bg-white border border-slate-200 rounded-3xl shadow-md">
                @if($qrCode)
                    <img src="{{ $qrCode }}" alt="Payment QR Code" class="w-48 h-48 object-contain mx-auto">
                @else
                    <!-- Fallback default placeholder QR code -->
                    <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" alt="Payment QR Code Placeholder" class="w-48 h-48 object-contain mx-auto">
                @endif
            </div>
            
            <p class="text-xs text-slate-500 italic max-w-sm mx-auto">
                Scan this QR code with any UPI app (GPAY, PhonePe, Paytm) to complete the payment transaction.
            </p>
        </div>

        <!-- Upload Proof Section -->
        <form action="{{ route('seller.properties.submit-payment', $property->id) }}" method="POST" enctype="multipart/form-data" class="border-t border-slate-100 pt-6 space-y-5">
            @csrf
            
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Step 2: Upload Payment Screenshot</span>
                
                <div class="flex items-center justify-center w-full">
                    <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-slate-200 border-dashed rounded-3xl cursor-pointer bg-slate-50 hover:bg-slate-100/70 transition-colors">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6 text-slate-500">
                            <i class="fa-solid fa-cloud-arrow-up text-2xl mb-2 text-emerald-500"></i>
                            <p class="mb-1 text-sm font-bold text-slate-700">Click to upload screenshot</p>
                            <p class="text-xs text-slate-450">PNG, JPG or JPEG (Max 4MB)</p>
                        </div>
                        <input type="file" name="payment_screenshot" required accept="image/*" class="hidden" onchange="showFilename(this)">
                    </label>
                </div>
                <p id="filename-preview" class="text-xs text-emerald-650 font-bold text-center mt-2 hidden"></p>
                <x-input-error :messages="$errors->get('payment_screenshot')" class="mt-2 text-center" />
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full gradient-bg hover:shadow-lg shadow-emerald-500/10 text-white font-bold py-3.5 px-6 rounded-2xl transition-all gradient-hover text-sm flex items-center justify-center gap-2">
                <i class="fa-solid fa-circle-check"></i> Submit Payment Proof
            </button>

            <!-- Cancel/Back -->
            <div class="text-center">
                <a href="{{ route('seller.dashboard') }}" class="text-xs text-slate-450 hover:text-slate-700 transition-colors underline font-medium">
                    Cancel and Return to Dashboard
                </a>
            </div>
        </form>

    </div>

</div>

<script>
    function showFilename(input) {
        const preview = document.getElementById('filename-preview');
        if (input.files && input.files[0]) {
            preview.innerText = "Selected file: " + input.files[0].name;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    }
</script>
@endsection
