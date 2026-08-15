{{--
|--------------------------------------------------------------------------
| Landlord — Payout & Bank Details
|--------------------------------------------------------------------------
| File: resources/views/landlord/payout.blade.php
| Route: GET /landlord/payout
|
| Shows:
|   1. Current bank details (read-only view)
|   2. Link to update via profile page
|   3. Summary of what has been collected (payout history)
|   4. Pending payout amount
--}}
@extends('layouts.landlord')

@section('title', 'Payout & Bank Details')
@section('page_title', 'Payout & Bank Details')

@section('breadcrumb')
    <li class="breadcrumb-item active">Payout & Bank Details</li>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">

    {{-- ================================================================
         LEFT — Bank Details Card
    ================================================================ --}}
    <div class="col-xl-5">

        {{-- Bank Account Card --}}
        <div class="card mb-4"
             style="border-top: 4px solid #198754 !important;">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h4 class="card-title mb-0">
                    <iconify-icon icon="solar:bank-bold-duotone"
                                  class="me-2 text-success fs-20"></iconify-icon>
                    Payout Bank Account
                </h4>
                @if(auth()->user()->bank_account_number)
                    <span class="badge bg-success-subtle text-success px-3 py-1">
                        <i class="ri-check-line me-1"></i> Configured
                    </span>
                @else
                    <span class="badge bg-warning-subtle text-warning px-3 py-1">
                        <i class="ri-alert-line me-1"></i> Not Set
                    </span>
                @endif
            </div>
            <div class="card-body">

                @if(auth()->user()->bank_account_number)
                    {{-- Show configured bank details --}}
                    <div class="d-flex flex-column gap-3">

                        <div class="d-flex align-items-center p-3 bdrs8"
                             style="background:#f8f9fa;">
                            <div class="flex-shrink-0 me-3">
                                <iconify-icon icon="solar:buildings-bold-duotone"
                                              class="fs-24 text-success"></iconify-icon>
                            </div>
                            <div>
                                <p class="text-muted small mb-0">Bank Name</p>
                                <p class="fw-semibold mb-0">
                                    {{ auth()->user()->bank_name }}
                                </p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center p-3 bdrs8"
                             style="background:#f8f9fa;">
                            <div class="flex-shrink-0 me-3">
                                <iconify-icon icon="solar:card-bold-duotone"
                                              class="fs-24 text-primary"></iconify-icon>
                            </div>
                            <div>
                                <p class="text-muted small mb-0">Account Number</p>
                                <p class="fw-semibold mb-0 font-monospace">
                                    {{-- Mask middle digits for security --}}
                                    {{ substr(auth()->user()->bank_account_number, 0, 3) }}
                                    ****
                                    {{ substr(auth()->user()->bank_account_number, -3) }}
                                </p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center p-3 bdrs8"
                             style="background:#f8f9fa;">
                            <div class="flex-shrink-0 me-3">
                                <iconify-icon icon="solar:user-bold-duotone"
                                              class="fs-24 text-info"></iconify-icon>
                            </div>
                            <div>
                                <p class="text-muted small mb-0">Account Name</p>
                                <p class="fw-semibold mb-0">
                                    {{ auth()->user()->bank_account_name }}
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="mt-4">
                        <a href="{{ route('landlord.profile') }}#bank-details"
                           class="btn btn-outline-success w-100">
                            <i class="ri-edit-line me-2"></i>
                            Update Bank Details
                        </a>
                    </div>

                @else
                    {{-- No bank details yet --}}
                    <div class="text-center py-4">
                        <iconify-icon icon="solar:bank-broken"
                                      class="fs-48 text-muted d-block mb-3"></iconify-icon>
                        <h5 class="text-muted">No bank account added yet</h5>
                        <p class="text-muted small mb-4">
                            Add your bank account details to receive rent payouts
                            directly to your account.
                        </p>
                        <a href="{{ route('landlord.profile') }}#bank-details"
                           class="btn btn-success">
                            <i class="ri-bank-line me-2"></i>
                            Add Bank Details
                        </a>
                    </div>
                @endif

            </div>
        </div>

        {{-- Payout Summary Card --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <iconify-icon icon="solar:chart-bold-duotone"
                                  class="me-2 text-primary fs-20"></iconify-icon>
                    Payout Summary
                </h4>
            </div>
            <div class="card-body p-0">

                <div class="d-flex justify-content-between align-items-center
                             px-4 py-3 border-bottom">
                    <div>
                        <p class="text-muted small mb-0">Total Collected (All Time)</p>
                        <h5 class="text-success fw-bold mb-0">
                            ₦{{ number_format($totalCollected, 0) }}
                        </h5>
                    </div>
                    <iconify-icon icon="solar:money-bag-bold-duotone"
                                  class="fs-32 text-success opacity-50"></iconify-icon>
                </div>

                <div class="d-flex justify-content-between align-items-center
                             px-4 py-3 border-bottom">
                    <div>
                        <p class="text-muted small mb-0">This Month</p>
                        <h5 class="text-primary fw-bold mb-0">
                            ₦{{ number_format($thisMonthCollected, 0) }}
                        </h5>
                    </div>
                    <iconify-icon icon="solar:calendar-bold-duotone"
                                  class="fs-32 text-primary opacity-50"></iconify-icon>
                </div>

                <div class="d-flex justify-content-between align-items-center
                             px-4 py-3 border-bottom">
                    <div>
                        <p class="text-muted small mb-0">Outstanding (Overdue)</p>
                        <h5 class="text-danger fw-bold mb-0">
                            ₦{{ number_format($overdueAmount, 0) }}
                        </h5>
                    </div>
                    <iconify-icon icon="solar:danger-bold-duotone"
                                  class="fs-32 text-danger opacity-50"></iconify-icon>
                </div>

                <div class="d-flex justify-content-between align-items-center
                             px-4 py-3">
                    <div>
                        <p class="text-muted small mb-0">Active Tenants Paying</p>
                        <h5 class="fw-bold mb-0">{{ $activeTenantsCount }}</h5>
                    </div>
                    <iconify-icon icon="solar:users-group-bold-duotone"
                                  class="fs-32 text-muted opacity-50"></iconify-icon>
                </div>

            </div>
        </div>

    </div>

    {{-- ================================================================
         RIGHT — Payment History
    ================================================================ --}}
    <div class="col-xl-7">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h4 class="card-title mb-0">
                    <iconify-icon icon="solar:bill-list-bold-duotone"
                                  class="me-2 text-primary fs-20"></iconify-icon>
                    Recent Rent Collections
                </h4>
                <a href="{{ route('landlord.reports.index') }}"
                   class="btn btn-sm btn-outline-primary">
                    Full Reports →
                </a>
            </div>
            <div class="card-body p-0">

                @if($recentPayments->isEmpty())
                    <div class="text-center py-5">
                        <iconify-icon icon="solar:bill-list-broken"
                                      class="fs-48 text-muted d-block mb-3"></iconify-icon>
                        <p class="text-muted mb-0">No payments received yet.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3 fz13">Tenant</th>
                                    <th class="fz13">Property</th>
                                    <th class="fz13">Period</th>
                                    <th class="fz13">Amount</th>
                                    <th class="fz13">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentPayments as $payment)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2">
                                                {{-- Tenant photo --}}
                                                @include('partials.avatar', [
                                                    'user' => $payment->tenant ?? (object)['name'=>'?','profile_photo'=>null,'role'=>'tenant'],
                                                    'size' => 32,
                                                ])
                                                <span class="fz13 fw-semibold">
                                                    {{ $payment->tenant->name ?? '—' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="fz13 text-muted">
                                            {{ Str::limit($payment->lease->property->title ?? '—', 25) }}
                                        </td>
                                        <td class="fz13 text-muted">
                                            {{ $payment->period_label ?? '—' }}
                                        </td>
                                        <td class="fz13 text-success fw-semibold">
                                            ₦{{ number_format($payment->amount_paid, 0) }}
                                        </td>
                                        <td class="fz13 text-muted">
                                            {{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>

</div>

@endsection