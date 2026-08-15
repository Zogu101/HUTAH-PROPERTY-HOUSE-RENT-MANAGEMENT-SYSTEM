{{--
|--------------------------------------------------------------------------
| Tenant — My Lease
|--------------------------------------------------------------------------
| Shows the tenant's active lease with all terms, payment history,
| and a PDF download button.
| Route: GET /tenant/lease
| Controller: LeaseController@tenantShow
--}}
@extends('layouts.tenant')

@section('title', 'My Lease')

@section('content')

<div class="row pb30">
    <div class="col-lg-12">
        <div class="dashboard_title_area">
            <h2>My Lease</h2>
            <p class="text">Your current tenancy agreement and payment details.</p>
        </div>
    </div>
</div>

@if($lease)

    {{-- ================================================================
         ACTIVE LEASE
    ================================================================ --}}
    <div class="row">

        {{-- Left — Lease Terms + Payment History --}}
        <div class="col-xl-8">

            {{-- Lease Terms --}}
            <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb25">
                    <h4 class="title fz17 mb0">
                        <i class="flaticon-contract mr10 text-thm"></i>
                        Lease Agreement
                    </h4>
                    <div class="d-flex gap-2 align-items-center">
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 fz13">
                            Active
                        </span>
                        {{-- PDF Download --}}
                        <a href="{{ route('tenant.lease.pdf', $lease) }}"
                           class="ud-btn btn-thm2 bdrs60 btn-sm">
                            <i class="fal fa-download mr5"></i> Download PDF
                        </a>
                    </div>
                </div>

                {{-- Property Info --}}
                <div class="row mb25">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="rounded overflow-hidden" style="height:120px;">
                            <img src="{{ $lease->property->getCoverPhotoUrl() }}"
                                 alt=""
                                 class="w-100 h-100"
                                 style="object-fit:cover;">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h5 class="fw600 dark-color mb5">
                            {{ $lease->property->title }}
                        </h5>
                        <p class="text fz14 mb10">
                            <i class="flaticon-pin mr5"></i>
                            {{ $lease->property->address }},
                            {{ $lease->property->city }},
                            {{ $lease->property->state }}
                        </p>
                        <p class="text fz13 mb5">
                            Landlord:
                            <span class="fw600 dark-color">{{ $lease->landlord->name }}</span>
                        </p>
                    </div>
                </div>

                {{-- Lease Term Details --}}
                <div class="row g-3 pt20" style="border-top: 1px solid #f0f0f0;">

                    <div class="col-6 col-md-3">
                        <p class="text fz13 mb5">Monthly Rent</p>
                        <p class="fw600 dark-color fz16 mb0">
                            ₦{{ number_format($lease->rent_amount, 0) }}
                        </p>
                    </div>

                    <div class="col-6 col-md-3">
                        <p class="text fz13 mb5">Frequency</p>
                        <p class="fw600 dark-color fz16 mb0">
                            {{ ucfirst(str_replace('_', '-', $lease->rent_frequency)) }}
                        </p>
                    </div>

                    <div class="col-6 col-md-3">
                        <p class="text fz13 mb5">Lease Start</p>
                        <p class="fw600 dark-color mb0">
                            {{ $lease->start_date->format('d M Y') }}
                        </p>
                    </div>

                    <div class="col-6 col-md-3">
                        <p class="text fz13 mb5">Lease End</p>
                        <p class="fw600 mb0 {{ $lease->isExpiringSoon(60) ? 'text-warning' : 'dark-color' }}">
                            {{ $lease->end_date->format('d M Y') }}
                            @if($lease->isExpiringSoon(60))
                                <br>
                                <small class="fz12">
                                    ⚠ {{ $lease->daysUntilExpiry() }} days left
                                </small>
                            @endif
                        </p>
                    </div>

                    @if($lease->caution_deposit)
                        <div class="col-6 col-md-3">
                            <p class="text fz13 mb5">Caution Deposit</p>
                            <p class="fw600 dark-color mb0">
                                ₦{{ number_format($lease->caution_deposit, 0) }}
                                <span class="badge fz11 {{ $lease->caution_paid ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning' }}">
                                    {{ $lease->caution_paid ? 'Paid' : 'Unpaid' }}
                                </span>
                            </p>
                        </div>
                    @endif

                    <div class="col-6 col-md-3">
                        <p class="text fz13 mb5">Total Paid</p>
                        <p class="fw600 text-success fz16 mb0">
                            ₦{{ number_format($totalPaid, 0) }}
                        </p>
                    </div>

                </div>

            </div>

            {{-- Payment History --}}
            <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">
                <h4 class="title fz17 mb25">
                    <i class="flaticon-protection mr10 text-thm"></i>
                    Payment History
                </h4>

                @if($lease->rentPayments->isEmpty())
                    <div class="text-center py-3">
                        <i class="flaticon-protection fz36 d-block mb10" style="color:#ccc;"></i>
                        <p class="text fz14">No payment records yet.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb0">
                            <thead style="background:#f9f9f9;">
                                <tr>
                                    <th class="fz13">Period</th>
                                    <th class="fz13">Amount Due</th>
                                    <th class="fz13">Amount Paid</th>
                                    <th class="fz13">Due Date</th>
                                    <th class="fz13">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lease->rentPayments as $payment)
                                    <tr>
                                        <td class="fw600 dark-color fz13">
                                            {{ $payment->period_label }}
                                        </td>
                                        <td class="fz13">
                                            ₦{{ number_format($payment->amount_due, 0) }}
                                            @if($payment->penalty_amount > 0)
                                                <br>
                                                <small class="text-danger fz12">
                                                    +₦{{ number_format($payment->penalty_amount, 0) }} penalty
                                                </small>
                                            @endif
                                        </td>
                                        <td class="fz13 fw600">
                                            @if($payment->amount_paid > 0)
                                                ₦{{ number_format($payment->amount_paid, 0) }}
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td class="text fz13">
                                            {{ $payment->due_date->format('d M Y') }}
                                        </td>
                                        <td>
                                            @php
                                                $paymentColors = [
                                                    'paid'           => ['bg' => '#e8f5e9', 'text' => '#2e7d32'],
                                                    'unpaid'         => ['bg' => '#fff8e1', 'text' => '#f57f17'],
                                                    'overdue'        => ['bg' => '#fce4ec', 'text' => '#c62828'],
                                                    'partially_paid' => ['bg' => '#e3f2fd', 'text' => '#1565c0'],
                                                ];
                                                $pc = $paymentColors[$payment->status] ?? ['bg' => '#f5f5f5', 'text' => '#666'];
                                            @endphp
                                            <span class="bdrs4 px-2 py-1 fz12 fw600"
                                                  style="background:{{ $pc['bg'] }};color:{{ $pc['text'] }};">
                                                {{ ucfirst(str_replace('_', ' ', $payment->status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>

        {{-- Right — Next Payment + Quick Actions --}}
        <div class="col-xl-4">

            {{-- Next Payment Due --}}
            @if($nextPayment)
                <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">
                    <h4 class="title fz17 mb20">
                        <i class="flaticon-protection mr10 text-thm"></i>
                        Next Payment Due
                    </h4>
                    <div class="text-center py-2">
                        <p class="text fz13 mb5">{{ $nextPayment->period_label }}</p>
                        <div class="fz28 fw700 dark-color mb5">
                            ₦{{ number_format($nextPayment->amount_due, 0) }}
                        </div>
                        @if($nextPayment->penalty_amount > 0)
                            <p class="text-danger fz13 mb5">
                                + ₦{{ number_format($nextPayment->penalty_amount, 0) }} penalty
                            </p>
                        @endif
                        <p class="fz14 mb20 {{ $nextPayment->status === 'overdue' ? 'text-danger fw600' : 'text' }}">
                            Due: {{ $nextPayment->due_date->format('d F Y') }}
                        </p>
                        {{-- Pay Now — wired in Phase 4 --}}
                        <div class="d-grid">
                            <form method="POST" action="{{ route('tenant.payments.pay', $nextPayment) }}">
                                @csrf
                                <button type="submit" class="ud-btn btn-thm bdrs60">Pay Now</button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 text-center">
                    <i class="flaticon-checkbox fz40 text-success d-block mb15"></i>
                    <p class="fw600 dark-color mb5">All Clear!</p>
                    <p class="text fz13">No outstanding payments.</p>
                </div>
            @endif

            {{-- Quick Actions --}}
            <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden position-relative">
                <h4 class="title fz17 mb20">Quick Actions</h4>
                <div class="d-grid gap-2">
                    <a href="{{ route('tenant.lease.pdf', $lease) }}"
                       class="ud-btn btn-thm2 bdrs60">
                        <i class="fal fa-download mr5"></i> Download Lease PDF
                    </a>
                    {{-- Maintenance — wired in Phase 5 --}}
                    <a href="#" class="ud-btn btn-white2 bdrs60">
                        <i class="flaticon-repair mr5"></i> Report Maintenance
                    </a>
                    {{-- Message landlord — wired in Phase 5 --}}
                    <a href="#" class="ud-btn btn-white2 bdrs60">
                        <i class="flaticon-chat-1 mr5"></i> Message Landlord
                    </a>
                </div>
            </div>

        </div>
    </div>

@else

    {{-- ================================================================
         NO ACTIVE LEASE
    ================================================================ --}}
    <div class="row">
        <div class="col-12">
            <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 text-center">
                <i class="flaticon-contract fz50 d-block mb20" style="color:#ccc;"></i>
                <h4 class="fw600 dark-color mb10">No Active Lease</h4>
                <p class="text mb25">
                    You don't have an active lease yet. Browse available properties
                    and submit an application to get started.
                </p>
                <a href="{{ route('properties.index') }}"
                   class="ud-btn btn-thm bdrs60">
                    Browse Properties <i class="fal fa-arrow-right-long"></i>
                </a>
            </div>
        </div>

        {{-- Past Leases (if any) --}}
        @if($pastLeases->isNotEmpty())
            <div class="col-12">
                <div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30">
                    <h4 class="title fz17 mb25">Past Leases</h4>
                    @foreach($pastLeases as $past)
                        <div class="d-flex align-items-center justify-content-between
                                    py15 {{ !$loop->last ? 'bdrt1' : '' }}">
                            <div>
                                <p class="fw600 dark-color mb0 fz14">
                                    {{ $past->property->title }}
                                </p>
                                <p class="text fz13 mb0">
                                    {{ $past->start_date->format('M Y') }} —
                                    {{ $past->end_date->format('M Y') }}
                                </p>
                            </div>
                            <span class="badge fz12
                                {{ $past->status === 'expired' ? 'bg-secondary bg-opacity-10 text-secondary' : 'bg-danger bg-opacity-10 text-danger' }}
                                px-2 py-1">
                                {{ ucfirst($past->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

@endif

@endsection