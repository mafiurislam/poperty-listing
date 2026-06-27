@extends('layouts.seller')

@section('page_title', 'Profile Settings & Verifications')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Profile & Business Details (Left) -->
    <div class="lg:col-span-8 space-y-8">
        
        <!-- Profile Info Form -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-md">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-address-card text-emerald-600"></i>
                <span>Business &amp; Profile Details</span>
            </h3>

            <form action="{{ route('seller.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <!-- Business Name & WhatsApp -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Business / Agency Name</label>
                        <input type="text" name="business_name" value="{{ old('business_name', $profile->business_name) }}" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-400">WhatsApp Contact Number</label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $profile->whatsapp_number) }}" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                    </div>
                </div>

                <!-- Bio / Description -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Agency Bio / Host Profile</label>
                    <textarea name="bio" rows="4" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all placeholder:text-slate-400" placeholder="Describe your real estate history, locations served, etc.">{{ old('bio', $profile->bio) }}</textarea>
                </div>

                <!-- Website & Profile Photo -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Website URL (Optional)</label>
                        <input type="url" name="website" value="{{ old('website', $profile->website) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                    </div>
                    
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Profile / Business Photo</label>
                        <div class="flex items-center gap-4">
                            @if($profile->profile_photo)
                                <img src="{{ $profile->profile_photo }}" alt="Profile photo preview" class="w-12 h-12 rounded-xl object-cover border border-slate-200">
                            @endif
                            <input type="file" name="profile_photo" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
                        </div>
                    </div>
                </div>

                <!-- Phone (User account phone) -->
                <div class="space-y-1.5 max-w-sm">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Account Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="gradient-bg hover:shadow shadow-emerald-500/10 text-white font-bold py-2.5 px-6 rounded-xl transition-all gradient-hover text-sm">
                    Save Profile Settings
                </button>

            </form>
        </div>

        <!-- KYC Verification Form -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-md">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-id-card text-emerald-600"></i>
                <span>KYC Identity Verification</span>
            </h3>

            <!-- KYC Status Banner -->
            <div class="p-4 rounded-2xl mb-6 flex items-start gap-3.5
                @if($profile->kyc_status === 'approved') bg-emerald-50 border border-emerald-200 text-emerald-800
                @elseif($profile->kyc_status === 'pending') bg-amber-50 border border-amber-200 text-amber-800
                @else bg-rose-50 border border-rose-200 text-rose-800 @endif">
                <div class="text-lg">
                    @if($profile->kyc_status === 'approved')
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    @elseif($profile->kyc_status === 'pending')
                        <i class="fa-solid fa-hourglass-half text-amber-600"></i>
                    @else
                        <i class="fa-solid fa-circle-xmark text-rose-600"></i>
                    @endif
                </div>
                <div class="text-xs">
                    <p class="font-bold">KYC Status: <span class="uppercase">{{ $profile->kyc_status }}</span></p>
                    @if($profile->kyc_status === 'approved')
                        <p class="font-light mt-0.5 text-emerald-600">Identity successfully verified. You can now post property listings!</p>
                    @elseif($profile->kyc_status === 'pending')
                        @if($profile->kyc_document)
                            <p class="font-light mt-0.5 text-amber-600">Documents submitted and under review. Admin will inspect soon.</p>
                        @else
                            <p class="font-light mt-0.5 text-amber-600">Verification is required. Please fill in your details and upload scans below.</p>
                        @endif
                    @else
                        <p class="font-bold mt-0.5 text-rose-700">Rejection Reason: {{ $profile->rejection_reason ?? 'Invalid documents provided.' }}</p>
                        <p class="font-light mt-0.5 text-rose-500">Please correct the entries and re-submit your documents for verification.</p>
                    @endif
                </div>
            </div>

            @if($profile->kyc_status !== 'approved')
                <form action="{{ route('seller.profile.kyc') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Aadhar Number -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Aadhar Card Number (12 Digits)</label>
                            <input type="text" name="aadhar_number" value="{{ old('aadhar_number', $profile->aadhar_number) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all" placeholder="e.g. 123456789012">
                        </div>

                        <!-- PAN Number -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-400">PAN Card Number (10 Digits)</label>
                            <input type="text" name="pan_number" value="{{ old('pan_number', $profile->pan_number) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all placeholder:text-slate-400" placeholder="e.g. ABCDE1234F">
                        </div>
                    </div>

                    <!-- Doc Type & File Select -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Document Type Uploading</label>
                            <select name="kyc_document_type" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                                <option value="aadhar" {{ $profile->kyc_document_type === 'aadhar' ? 'selected' : '' }}>Aadhar Card Scan</option>
                                <option value="pan" {{ $profile->kyc_document_type === 'pan' ? 'selected' : '' }}>PAN Card Scan</option>
                                <option value="voter_id" {{ $profile->kyc_document_type === 'voter_id' ? 'selected' : '' }}>Voter ID Card Scan</option>
                            </select>
                        </div>
                        
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Document Scan File (Image or PDF)</label>
                            <input type="file" name="kyc_document" required class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
                        </div>
                    </div>

                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl transition-all shadow text-sm">
                        Submit Documents
                    </button>

                </form>
            @else
                <div class="text-sm text-slate-550 space-y-2">
                    <p class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-500"></i> <strong>Aadhar Card:</strong> {{ $profile->aadhar_number ? 'Verified' : 'Not Provided' }}</p>
                    <p class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-500"></i> <strong>PAN Card:</strong> {{ $profile->pan_number ? 'Verified' : 'Not Provided' }}</p>
                    <p class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-500"></i> <strong>Uploaded Document Type:</strong> {{ strtoupper($profile->kyc_document_type) }}</p>
                </div>
            @endif
        </div>

    </div>

    <!-- Right Side Premium Subscription Card -->
    <div class="lg:col-span-4 space-y-8">
        
        <!-- Premium Benefits Box -->
        <div class="bg-slate-900 text-white rounded-3xl p-6 shadow-xl space-y-6 relative overflow-hidden">
            <div class="absolute -right-16 -top-16 w-36 h-36 rounded-full bg-emerald-500/10 blur-xl"></div>
            
            <div class="text-center space-y-2">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-xl mx-auto shadow"><i class="fa-solid fa-crown"></i></div>
                <h3 class="font-bold text-lg">Premium Host Membership</h3>
                <p class="text-slate-400 text-2xs font-light">Stand out from other hosts in West Bengal and multiply listings count.</p>
            </div>

            <!-- Features Checklist -->
            <ul class="space-y-3.5 text-xs">
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-check text-emerald-400 mt-0.5"></i>
                    <div>
                        <strong class="text-white">Unlimited Listings</strong>
                        <p class="text-slate-400 text-2xs font-light mt-0.5">Post as many rentals and sales as you want (regular hosts are limited to 3).</p>
                    </div>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-check text-emerald-400 mt-0.5"></i>
                    <div>
                        <strong class="text-white">Featured Badge &amp; Placements</strong>
                        <p class="text-slate-400 text-2xs font-light mt-0.5">Rank higher in searches, get "Featured" tags, and double buyer leads.</p>
                    </div>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-check text-emerald-400 mt-0.5"></i>
                    <div>
                        <strong class="text-white">WhatsApp Direct Links</strong>
                        <p class="text-slate-400 text-2xs font-light mt-0.5">Receive buyer messages directly to WhatsApp with automated listings details.</p>
                    </div>
                </li>
            </ul>

            <!-- Membership Status Widget -->
            <div class="pt-4 border-t border-slate-800 text-xs">
                @if($profile->membership_status === 'approved')
                    <div class="p-3.5 rounded-xl bg-emerald-950/80 border border-emerald-500/20 text-emerald-400 font-bold text-center flex items-center justify-center gap-2">
                        <i class="fa-solid fa-crown text-amber-400"></i>
                        <span>Premium Status Active</span>
                    </div>
                @elseif($profile->membership_status === 'pending' && $profile->membership_screenshot)
                    <div class="p-3.5 rounded-xl bg-amber-950/80 border border-amber-500/20 text-amber-400 font-bold text-center flex items-center justify-center gap-2">
                        <i class="fa-solid fa-hourglass-half"></i>
                        <span>Pending Payment Audit</span>
                    </div>
                @else
                    <!-- Subscription Form -->
                    <div class="space-y-4">
                        <div class="p-3 bg-slate-850 rounded-xl border border-slate-800 text-slate-350">
                            <p class="text-center font-bold text-sm text-white">Price: ₹1,499 / Year</p>
                            <p class="text-2xs text-center mt-1">UPI ID: <strong class="text-slate-200">pay@banglarbariwala</strong></p>
                        </div>

                        <!-- Upload receipt form -->
                        <form action="{{ route('seller.profile.membership') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div class="space-y-1">
                                <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Upload Transfer Screenshot</label>
                                <input type="file" name="membership_screenshot" required class="w-full text-2xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-2xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-755 cursor-pointer">
                            </div>
                            <button type="submit" class="w-full gradient-bg hover:shadow-emerald-500/10 text-white font-bold py-2 rounded-xl text-2xs uppercase tracking-wider transition-all">
                                Request Verification
                            </button>
                        </form>
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection
