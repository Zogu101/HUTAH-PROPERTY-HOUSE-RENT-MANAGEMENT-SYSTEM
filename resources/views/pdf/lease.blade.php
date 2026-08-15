{{--
|--------------------------------------------------------------------------
| Lease Agreement PDF Template
|--------------------------------------------------------------------------
| This view is rendered by dompdf to generate the PDF lease agreement.
| Saved to: resources/views/pdf/lease.blade.php
|
| IMPORTANT NOTES FOR DOMPDF:
|   - Use inline CSS only — external stylesheets are not supported
|   - Avoid modern CSS features (flexbox, grid) — use tables for layout
|   - Use pt/mm for units, not rem/vh
|   - Keep images as base64 or skip them entirely
|   - isRemoteEnabled must be false for security (set in controller)
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Hutah Lease Agreement — {{ $lease->id }}</title>

    <style>
        /*
         * Base styles — dompdf uses a subset of CSS 2.1
         * Avoid: flexbox, grid, CSS variables, modern selectors
         */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: sans-serif;
            font-size: 11pt;
            color: #333;
            line-height: 1.6;
        }

        /*
         * Page padding — gives space from the PDF edges
         */
        .page {
            padding: 40px 50px;
        }

        /* Header logo + title area */
        .header {
            text-align: center;
            border-bottom: 3px solid #1a56db;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 22pt;
            color: #1a56db;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 10pt;
            color: #666;
        }

        /* Section headings */
        .section-title {
            font-size: 12pt;
            font-weight: bold;
            color: #1a56db;
            background: #f0f4ff;
            padding: 8px 12px;
            margin: 25px 0 15px;
            border-left: 4px solid #1a56db;
        }

        /* Two-column detail rows using table layout */
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .detail-table td {
            padding: 8px 12px;
            font-size: 10.5pt;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: top;
        }

        .detail-table td:first-child {
            color: #666;
            width: 40%;
            font-weight: normal;
        }

        .detail-table td:last-child {
            font-weight: bold;
            color: #222;
        }

        /* Status badge */
        .badge-active {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 9pt;
            font-weight: bold;
        }

        /* Divider line */
        .divider {
            border: none;
            border-top: 1px solid #e0e0e0;
            margin: 20px 0;
        }

        /* The legal terms / clauses section */
        .clause {
            margin-bottom: 15px;
        }

        .clause-num {
            font-weight: bold;
            color: #1a56db;
        }

        .clause p {
            margin-top: 5px;
            font-size: 10pt;
            color: #444;
        }

        /* Signature section at the bottom */
        .signature-section {
            margin-top: 40px;
            width: 100%;
        }

        .signature-box {
            display: inline-block;
            width: 45%;
            border-top: 1px solid #333;
            padding-top: 10px;
            margin-top: 50px;
        }

        .signature-label {
            font-size: 10pt;
            color: #666;
        }

        .signature-name {
            font-weight: bold;
            font-size: 11pt;
            color: #222;
        }

        /* Footer on each page */
        .pdf-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9pt;
            color: #999;
            border-top: 1px solid #e0e0e0;
            padding: 8px 0;
        }

        /* Important notice box */
        .notice-box {
            background: #fff8e1;
            border: 1px solid #f9a825;
            border-radius: 4px;
            padding: 12px 15px;
            margin: 15px 0;
            font-size: 10pt;
        }

        .amount-highlight {
            font-size: 14pt;
            font-weight: bold;
            color: #1a56db;
        }
    </style>
</head>
<body>

{{-- Fixed footer repeated on every page --}}
<div class="pdf-footer">
    Hutah Property Management Platform &nbsp;|&nbsp;
    Lease ID: #{{ $lease->id }} &nbsp;|&nbsp;
    Generated: {{ now()->format('d F Y') }}
</div>

<div class="page">

    {{-- ================================================================
         HEADER
    ================================================================ --}}
    <div class="header">
        <h1>HUTAH</h1>
        <p>Property & House Rent Management Platform</p>
        <p style="font-size:14pt; font-weight:bold; color:#333; margin-top:10px;">
            TENANCY AGREEMENT
        </p>
        <p style="font-size:10pt; color:#666;">
            Lease Reference: #{{ $lease->id }} &nbsp;|&nbsp;
            Status: <span class="badge-active">{{ strtoupper($lease->status) }}</span>
        </p>
    </div>

    {{-- ================================================================
         PARTIES TO THE AGREEMENT
    ================================================================ --}}
    <div class="section-title">PARTIES TO THIS AGREEMENT</div>

    <table class="detail-table">
        <tr>
            <td>LANDLORD (Lessor)</td>
            <td>{{ $lease->landlord->name }}</td>
        </tr>
        <tr>
            <td>Landlord Email</td>
            <td>{{ $lease->landlord->email }}</td>
        </tr>
        @if($lease->landlord->phone)
        <tr>
            <td>Landlord Phone</td>
            <td>{{ $lease->landlord->phone }}</td>
        </tr>
        @endif
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>TENANT (Lessee)</td>
            <td>{{ $lease->tenant->name }}</td>
        </tr>
        <tr>
            <td>Tenant Email</td>
            <td>{{ $lease->tenant->email }}</td>
        </tr>
        @if($lease->tenant->phone)
        <tr>
            <td>Tenant Phone</td>
            <td>{{ $lease->tenant->phone }}</td>
        </tr>
        @endif
    </table>

    {{-- ================================================================
         PROPERTY DETAILS
    ================================================================ --}}
    <div class="section-title">PROPERTY DETAILS</div>

    <table class="detail-table">
        <tr>
            <td>Property Name</td>
            <td>{{ $lease->property->title }}</td>
        </tr>
        <tr>
            <td>Property Type</td>
            <td>{{ $lease->property->property_type }}</td>
        </tr>
        <tr>
            <td>Full Address</td>
            <td>{{ $lease->property->address }}</td>
        </tr>
        <tr>
            <td>City / Area</td>
            <td>{{ $lease->property->city }}</td>
        </tr>
        <tr>
            <td>State</td>
            <td>{{ $lease->property->state }}</td>
        </tr>
        <tr>
            <td>Bedrooms</td>
            <td>
                {{ $lease->property->bedrooms == 0
                    ? 'Self-Contained'
                    : $lease->property->bedrooms . ' bedroom(s)' }}
            </td>
        </tr>
        <tr>
            <td>Bathrooms</td>
            <td>{{ $lease->property->bathrooms }} bathroom(s)</td>
        </tr>
    </table>

    {{-- ================================================================
         FINANCIAL TERMS
    ================================================================ --}}
    <div class="section-title">FINANCIAL TERMS</div>

    <table class="detail-table">
        <tr>
            <td>Rent Amount</td>
            <td>
                <span class="amount-highlight">
                    ₦{{ number_format($lease->rent_amount, 2) }}
                </span>
                per {{ str_replace('_', ' ', $lease->rent_frequency) }}
            </td>
        </tr>
        <tr>
            <td>Payment Frequency</td>
            <td>{{ ucfirst(str_replace('_', ' ', $lease->rent_frequency)) }}</td>
        </tr>
        @if($lease->caution_deposit)
        <tr>
            <td>Caution / Security Deposit</td>
            <td>
                ₦{{ number_format($lease->caution_deposit, 2) }}
                ({{ $lease->caution_paid ? 'PAID' : 'OUTSTANDING' }})
            </td>
        </tr>
        @endif
        @if($lease->property->service_charge)
        <tr>
            <td>Service Charge</td>
            <td>₦{{ number_format($lease->property->service_charge, 2) }} per period</td>
        </tr>
        @endif
        @if($lease->property->late_penalty_type)
        <tr>
            <td>Late Payment Penalty</td>
            <td>
                @if($lease->property->late_penalty_type === 'percentage')
                    {{ $lease->property->late_penalty_value }}% of rent per week
                @else
                    ₦{{ number_format($lease->property->late_penalty_value, 2) }} per week
                @endif
            </td>
        </tr>
        @endif
    </table>

    {{-- ================================================================
         LEASE DURATION
    ================================================================ --}}
    <div class="section-title">LEASE DURATION</div>

    <table class="detail-table">
        <tr>
            <td>Commencement Date</td>
            <td>{{ $lease->start_date->format('d F Y') }}</td>
        </tr>
        <tr>
            <td>Expiry Date</td>
            <td>{{ $lease->end_date->format('d F Y') }}</td>
        </tr>
        <tr>
            <td>Duration</td>
            <td>
                {{ $lease->start_date->diffInMonths($lease->end_date) }} months
                ({{ $lease->start_date->diffInDays($lease->end_date) }} days)
            </td>
        </tr>
        <tr>
            <td>Lease Status</td>
            <td>{{ strtoupper($lease->status) }}</td>
        </tr>
    </table>

    {{-- ================================================================
         TERMS AND CONDITIONS
    ================================================================ --}}
    <div class="section-title">TERMS AND CONDITIONS</div>

    <div class="clause">
        <span class="clause-num">1. RENT PAYMENT</span>
        <p>
            The Tenant agrees to pay the sum of
            <strong>₦{{ number_format($lease->rent_amount, 2) }}</strong>
            {{ str_replace('_', ' ', $lease->rent_frequency) }} as rent for the above-described property.
            Rent shall be due on the dates specified in the payment schedule and shall be paid
            through the Hutah platform using the approved payment methods.
        </p>
    </div>

    <div class="clause">
        <span class="clause-num">2. LATE PAYMENT</span>
        <p>
            @if($lease->property->late_penalty_type)
                If rent is not paid by the due date, a penalty of
                @if($lease->property->late_penalty_type === 'percentage')
                    <strong>{{ $lease->property->late_penalty_value }}%</strong> of the monthly rent
                @else
                    <strong>₦{{ number_format($lease->property->late_penalty_value, 2) }}</strong>
                @endif
                shall be charged for each week the payment remains outstanding.
            @else
                The Tenant is required to pay rent promptly on the due dates. Continued failure
                to pay rent may result in termination of this tenancy agreement.
            @endif
        </p>
    </div>

    <div class="clause">
        <span class="clause-num">3. CAUTION DEPOSIT</span>
        <p>
            @if($lease->caution_deposit)
                A caution/security deposit of
                <strong>₦{{ number_format($lease->caution_deposit, 2) }}</strong>
                has been paid. This deposit shall be refunded at the end of the tenancy,
                subject to deductions for any damages beyond normal wear and tear.
            @else
                No caution deposit is required under this agreement.
            @endif
        </p>
    </div>

    <div class="clause">
        <span class="clause-num">4. PROPERTY USE</span>
        <p>
            The Tenant shall use the property solely for residential purposes and shall not
            sublet, assign, or transfer this tenancy without the prior written consent of the Landlord.
            The Tenant shall maintain the property in good condition and report any maintenance
            issues promptly through the Hutah platform.
        </p>
    </div>

    <div class="clause">
        <span class="clause-num">5. TERMINATION</span>
        <p>
            This agreement shall automatically expire on <strong>{{ $lease->end_date->format('d F Y') }}</strong>.
            Either party may terminate this agreement early by submitting a termination request
            through the Hutah platform with adequate notice as agreed between parties.
        </p>
    </div>

    @if($lease->property->rules)
    <div class="clause">
        <span class="clause-num">6. HOUSE RULES</span>
        <p>{{ $lease->property->rules }}</p>
    </div>
    @endif

    <div class="clause">
        <span class="clause-num">7. GOVERNING LAW</span>
        <p>
            This tenancy agreement is governed by the laws of the Federal Republic of Nigeria.
            Any disputes arising from this agreement shall first be resolved through the
            Hutah dispute resolution system before escalating to any legal proceedings.
        </p>
    </div>

    {{-- Notice Box --}}
    <div class="notice-box">
        <strong>Important Notice:</strong>
        This document was generated electronically by the Hutah platform.
        Both parties have agreed to the terms of this lease through the platform.
        This document serves as the official lease agreement for the tenancy described above.
    </div>

    {{-- ================================================================
         SIGNATURES
    ================================================================ --}}
    <div class="section-title">SIGNATURES</div>

    <p style="font-size:10pt; color:#555; margin-bottom:10px;">
        By signing below (or by having accepted the terms digitally through the Hutah platform),
        both parties confirm their agreement to all the terms stated in this document.
    </p>

    {{-- Two-column signature layout using table --}}
    <table style="width:100%; margin-top:30px;">
        <tr>
            <td style="width:48%; vertical-align:bottom; padding-right:20px;">
                <div style="border-top:2px solid #333; padding-top:10px; margin-top:50px;">
                    <p class="signature-name">{{ $lease->landlord->name }}</p>
                    <p class="signature-label">LANDLORD (Lessor)</p>
                    <p class="signature-label">Date: ___________________</p>
                </div>
            </td>
            <td style="width:4%;"></td>
            <td style="width:48%; vertical-align:bottom;">
                <div style="border-top:2px solid #333; padding-top:10px; margin-top:50px;">
                    <p class="signature-name">{{ $lease->tenant->name }}</p>
                    <p class="signature-label">TENANT (Lessee)</p>
                    <p class="signature-label">Date: ___________________</p>
                </div>
            </td>
        </tr>
    </table>

    {{-- Document footer --}}
    <hr class="divider" style="margin-top:40px;">
    <p style="text-align:center; font-size:9pt; color:#999;">
        This lease agreement was generated on {{ now()->format('d F Y \a\t g:i A') }}
        by the Hutah Property Management Platform.
        Lease Reference: #{{ $lease->id }}
    </p>

</div>
</body>
</html>