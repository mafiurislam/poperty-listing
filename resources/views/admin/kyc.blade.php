@extends('layouts.admin')

@section('page_title', 'KYC Document Verification')

@section('content')
<div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-md">
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider">
                    <th class="pb-3 pt-2">Seller Details</th>
                    <th class="pb-3 pt-2">Identifiers</th>
                    <th class="pb-3 pt-2">Document Scan</th>
                    <th class="pb-3 pt-2">Status</th>
                    <th class="pb-3 pt-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @forelse($profiles as $profile)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <!-- Seller details -->
                        <td class="py-4 pr-3">
                            <div class="font-bold text-slate-800">{{ $profile->business_name ?? 'N/A' }}</div>
                            <div class="text-xs text-slate-400 font-light mt-0.5">
                                User: {{ $profile->user->name }} | Email: {{ $profile->user->email }}
                            </div>
                        </td>

                        <!-- Identifiers -->
                        <td class="py-4 px-3">
                            <div class="text-xs">
                                <p><strong>Aadhar:</strong> {{ $profile->aadhar_number ?? 'N/A' }}</p>
                                <p class="mt-0.5"><strong>PAN:</strong> {{ $profile->pan_number ?? 'N/A' }}</p>
                            </div>
                        </td>

                        <!-- Document Scan link -->
                        <td class="py-4 px-3">
                            @if($profile->kyc_document)
                                <a href="{{ $profile->kyc_document }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 hover:text-emerald-700 underline">
                                    <i class="fa-solid fa-file-invoice"></i>
                                    <span>View Scan ({{ strtoupper($profile->kyc_document_type) }})</span>
                                </a>
                            @else
                                <span class="text-slate-400 text-xs font-light">No Doc Uploaded</span>
                            @endif
                        </td>

                        <!-- Status badge -->
                        <td class="py-4 px-3">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                @if($profile->kyc_status === 'approved') bg-emerald-50 text-emerald-700
                                @elseif($profile->kyc_status === 'pending') bg-amber-50 text-amber-700
                                @else bg-rose-50 text-rose-700 @endif">
                                {{ ucfirst($profile->kyc_status) }}
                            </span>
                            @if($profile->kyc_status === 'rejected' && $profile->rejection_reason)
                                <p class="text-rose-600 text-2xs mt-1 font-light max-w-xs">Reason: {{ $profile->rejection_reason }}</p>
                            @endif
                        </td>

                        <!-- Action Buttons -->
                        <td class="py-4 pl-3 text-right shrink-0">
                            @if($profile->kyc_status === 'pending')
                                <div class="flex justify-end gap-2">
                                    <!-- Approve -->
                                    <form action="{{ route('admin.kyc.approve', $profile->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-3 py-1.5 rounded-xl text-xs transition-colors shadow shadow-emerald-600/10">
                                            Approve
                                        </button>
                                    </form>

                                    <!-- Reject Toggle -->
                                    <button onclick="toggleRejectModal({{ $profile->id }})" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-3 py-1.5 rounded-xl text-xs transition-colors shadow shadow-rose-600/10">
                                        Reject
                                    </button>
                                </div>
                            @elseif($profile->kyc_status === 'approved')
                                <button onclick="toggleRejectModal({{ $profile->id }})" class="text-rose-600 hover:underline text-xs font-semibold">
                                    Revoke / Reject
                                </button>
                            @else
                                <form action="{{ route('admin.kyc.approve', $profile->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-emerald-600 hover:underline text-xs font-semibold">
                                        Approve Now
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400 font-light">No KYC records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pt-6">
        {{ $profiles->links() }}
    </div>

</div>

<!-- Reject Modal Dialog -->
<div id="reject-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl p-6 shadow-2xl max-w-md w-full border border-slate-100 space-y-4">
        <h3 class="font-bold text-lg text-slate-800">Reject KYC Document</h3>
        <p class="text-xs text-slate-400 font-light leading-relaxed">Please state the reason for rejecting this document. The seller will be notified of this feedback immediately in their dashboard.</p>
        
        <form id="reject-form" action="" method="POST" class="space-y-4">
            @csrf
            
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Rejection Reason</label>
                <textarea name="rejection_reason" rows="3" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all placeholder:text-slate-400" placeholder="e.g. Document image is blurry, Aadhar/PAN mismatch, Voter ID rejected."></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeRejectModal()" class="border border-slate-200 hover:bg-slate-50 text-slate-600 font-semibold px-4 py-2 rounded-xl text-sm transition-all">
                    Cancel
                </button>
                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-4 py-2 rounded-xl text-sm transition-all">
                    Submit Rejection
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleRejectModal(profileId) {
        const modal = document.getElementById('reject-modal');
        const form = document.getElementById('reject-form');
        form.action = `/admin/kyc/${profileId}/reject`;
        modal.classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('reject-modal').classList.add('hidden');
    }
</script>
@endsection
