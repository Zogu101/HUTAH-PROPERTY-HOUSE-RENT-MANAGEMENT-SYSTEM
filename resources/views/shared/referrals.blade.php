{{--
|--------------------------------------------------------------------------
| Shared — Referrals Page
|--------------------------------------------------------------------------
| Shows the user's referral code, referral history, and earned credits.
| Route: GET /referrals
--}}
@php
    $layout   = auth()->user()->isLandlord() ? 'layouts.landlord'
        : (auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.tenant');
    $isTenant = auth()->user()->isTenant();
    $user     = auth()->user();

    // Load referral data
    $referrals     = \App\Models\Referral::where('referrer_id', $user->id)
        ->with('referred')
        ->latest()
        ->get();
    $totalEarned   = $referrals->where('status', 'completed')->sum('reward_amount');
    $pendingCount  = $referrals->where('status', 'pending')->count();
    $completedCount = $referrals->where('status', 'completed')->count();
@endphp

@extends($layout)
@section('title', 'Referrals')
@section('page_title', 'Referrals')
@section('breadcrumb')
    <li class="breadcrumb-item active">Referrals</li>
@endsection

@section('content')

@if($isTenant)
    <div class="row pb30">
        <div class="col-lg-12">
            <div class="dashboard_title_area">
                <h2>Referrals</h2>
                <p class="text">Share your code and earn credits on service fees.</p>
            </div>
        </div>
    </div>
@endif

@php $cardClass = $isTenant ? 'ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30' : 'card mb-4'; @endphp

<div class="row g-4">

    {{-- Referral Code Card --}}
    <div class="col-xl-5">
        <div class="{{ $cardClass }}">
            @if(!$isTenant)
                <div class="card-header"><h4 class="card-title mb-0">Your Referral Code</h4></div>
                <div class="card-body">
            @else
                <h5 class="title fz17 mb20">Your Referral Code</h5>
            @endif

            <div class="text-center py-3">
                <p class="{{ $isTenant ? 'text' : 'text-muted' }} fz13 mb-2">
                    Share this code with friends to earn credits
                </p>
                <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                    <div class="px-4 py-3 rounded"
                         style="background:#f0f4ff;border:2px dashed #0d6efd;
                                font-size:22px;font-weight:700;letter-spacing:3px;
                                color:#0d6efd;font-family:monospace;">
                        {{ $user->referral_code ?? 'Not generated yet' }}
                    </div>
                    @if($user->referral_code)
                        <button type="button"
                                onclick="copyCode('{{ $user->referral_code }}')"
                                class="{{ $isTenant ? 'ud-btn btn-thm2 bdrs60' : 'btn btn-outline-primary' }}">
                            @if($isTenant)
                                <i class="fal fa-copy mr5"></i> Copy
                            @else
                                <i class="ri-file-copy-line me-1"></i> Copy
                            @endif
                        </button>
                    @endif
                </div>
                <p id="copiedMsg" class="text-success fz12 mb-0" style="display:none;">
                    ✓ Copied to clipboard!
                </p>
            </div>

            {{-- How it works --}}
            <div class="mt-3 p-3 rounded" style="background:#f9f9f9;">
                <p class="fw-semibold fz14 mb-2">How it works</p>
                <div class="d-flex gap-2 mb-2">
                    <span class="badge bg-primary rounded-circle flex-shrink-0" style="width:22px;height:22px;line-height:14px;">1</span>
                    <span class="fz13 {{ $isTenant ? 'text' : 'text-muted' }}">Share your referral code with a friend</span>
                </div>
                <div class="d-flex gap-2 mb-2">
                    <span class="badge bg-primary rounded-circle flex-shrink-0" style="width:22px;height:22px;line-height:14px;">2</span>
                    <span class="fz13 {{ $isTenant ? 'text' : 'text-muted' }}">Friend registers on Hutah using your code</span>
                </div>
                <div class="d-flex gap-2 mb-2">
                    <span class="badge bg-primary rounded-circle flex-shrink-0" style="width:22px;height:22px;line-height:14px;">3</span>
                    <span class="fz13 {{ $isTenant ? 'text' : 'text-muted' }}">Friend completes their first rent payment</span>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge bg-success rounded-circle flex-shrink-0" style="width:22px;height:22px;line-height:14px;">✓</span>
                    <span class="fz13 {{ $isTenant ? 'text' : 'text-muted' }}">You earn a credit deducted from your next service fee</span>
                </div>
            </div>

            @if(!$isTenant)</div>@endif
        </div>

        {{-- Summary Stats --}}
        <div class="{{ $cardClass }}">
            @if(!$isTenant)
                <div class="card-body">
            @endif
            <div class="row g-3 text-center">
                <div class="col-4">
                    <p class="{{ $isTenant ? 'text' : 'text-muted' }} fz12 mb-1">Referrals</p>
                    <p class="{{ $isTenant ? 'fw600 dark-color' : 'fw-semibold' }} fz20 mb-0">
                        {{ $referrals->count() }}
                    </p>
                </div>
                <div class="col-4">
                    <p class="{{ $isTenant ? 'text' : 'text-muted' }} fz12 mb-1">Completed</p>
                    <p class="{{ $isTenant ? 'fw600 dark-color' : 'fw-semibold' }} fz20 mb-0 text-success">
                        {{ $completedCount }}
                    </p>
                </div>
                <div class="col-4">
                    <p class="{{ $isTenant ? 'text' : 'text-muted' }} fz12 mb-1">Credits Earned</p>
                    <p class="{{ $isTenant ? 'fw600 dark-color' : 'fw-semibold' }} fz20 mb-0 text-primary">
                        ₦{{ number_format($totalEarned, 0) }}
                    </p>
                </div>
            </div>
            @if(!$isTenant)</div>@endif
        </div>
    </div>

    {{-- Referral History --}}
    <div class="col-xl-7">
        <div class="{{ $cardClass }}">
            @if(!$isTenant)
                <div class="card-header"><h4 class="card-title mb-0">Referral History</h4></div>
                <div class="card-body p-0">
            @else
                <h5 class="title fz17 mb20">Referral History</h5>
            @endif

            @if($referrals->isEmpty())
                <div class="text-center py-4">
                    @if($isTenant)
                        <i class="flaticon-gift fz40 d-block mb15" style="color:#ccc;"></i>
                    @else
                        <iconify-icon icon="solar:gift-broken" class="fs-48 text-muted d-block mb-3"></iconify-icon>
                    @endif
                    <p class="{{ $isTenant ? 'text' : 'text-muted' }} fz14">No referrals yet. Share your code!</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead style="background:#f9f9f9;">
                            <tr>
                                <th class="fz13">Referred User</th>
                                <th class="fz13">Status</th>
                                <th class="fz13">Reward</th>
                                <th class="fz13">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($referrals as $ref)
                                <tr>
                                    <td>
                                        <p class="fw-semibold mb-0 fz13">{{ $ref->referred->name }}</p>
                                        <p class="text-muted fz12 mb-0">{{ $ref->referred->email }}</p>
                                    </td>
                                    <td>
                                        @if($ref->isCompleted())
                                            <span class="badge bg-success-subtle text-success fz12">Completed</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning fz12">Pending</span>
                                        @endif
                                    </td>
                                    <td class="fz13 {{ $ref->isCompleted() ? 'fw-semibold text-success' : 'text-muted' }}">
                                        @if($ref->isCompleted())
                                            ₦{{ number_format($ref->reward_amount, 0) }}
                                            @if($ref->reward_applied)
                                                <br><small class="text-muted fz11">Applied</small>
                                            @endif
                                        @else
                                            Pending
                                        @endif
                                    </td>
                                    <td class="text-muted fz12">
                                        {{ $ref->created_at->format('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if(!$isTenant)</div>@endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function copyCode(code) {
    navigator.clipboard.writeText(code).then(function () {
        document.getElementById('copiedMsg').style.display = 'block';
        setTimeout(() => { document.getElementById('copiedMsg').style.display = 'none'; }, 3000);
    });
}
</script>
@endpush