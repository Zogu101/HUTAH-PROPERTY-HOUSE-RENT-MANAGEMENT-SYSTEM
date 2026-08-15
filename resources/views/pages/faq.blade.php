{{--
|--------------------------------------------------------------------------
| FAQ Page
|--------------------------------------------------------------------------
| File: resources/views/pages/faq.blade.php
| Route: GET /faq → name('faq')
|
| Uses the Homez accordion-style1 faq-page design.
| Two sections: Questions for Tenants + Questions for Landlords.
| Bootstrap accordion — one panel open at a time.
--}}
@extends('layouts.app')

@section('title', 'FAQs — Hutah')
@section('meta_description', 'Frequently asked questions about using Hutah — for tenants looking to rent and landlords managing properties.')

@section('content')

{{-- Breadcrumb --}}
<section class="breadcumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcumb-style1">
                    <h2 class="title">Frequently Asked Questions</h2>
                    <div class="breadcumb-list">
                        <a href="{{ url('/') }}">Home</a>
                        <a href="#">FAQ</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ Accordion --}}
<section class="our-faq pb90 pt-0">
    <div class="container">
        <div class="row wow fadeInUp" data-wow-delay="300ms">
            <div class="col-lg-10 mx-auto">

                {{-- ================================================
                     SECTION 1: Questions for Tenants
                ================================================ --}}
                <div class="ui-content mb-5">
                    <h4 class="title">Questions About Renting</h4>

                    <div class="accordion-style1 faq-page mb-4 mb-lg-5">
                        <div class="accordion" id="tenantFaq">

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="t1">
                                    <button class="accordion-button"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#tc1"
                                            aria-expanded="true">
                                        How do I find and apply for a property on Hutah?
                                    </button>
                                </h2>
                                <div id="tc1" class="accordion-collapse collapse show"
                                     data-parent="#tenantFaq">
                                    <div class="accordion-body">
                                        Browse available properties at <a href="{{ route('properties.index') }}">hutah.com/properties</a>.
                                        When you find a property you like, click "Apply Now". You'll need to
                                        create a free tenant account (or log in), fill in your personal and
                                        employment details, and submit your application. The landlord will
                                        review it and notify you of their decision.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="t2">
                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#tc2"
                                            aria-expanded="false">
                                        How do I pay rent on Hutah?
                                    </button>
                                </h2>
                                <div id="tc2" class="accordion-collapse collapse"
                                     data-parent="#tenantFaq">
                                    <div class="accordion-body">
                                        Once your application is approved and a lease is created, your rent
                                        payment records will appear in your tenant dashboard under "Rent Payments".
                                        Click "Pay Now" on any outstanding payment to be redirected to Paystack's
                                        secure payment page. After payment, a PDF receipt is automatically
                                        generated and saved to your account for download any time.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="t3">
                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#tc3"
                                            aria-expanded="false">
                                        Can I download my lease agreement?
                                    </button>
                                </h2>
                                <div id="tc3" class="accordion-collapse collapse"
                                     data-parent="#tenantFaq">
                                    <div class="accordion-body">
                                        Yes. Once your lease is created, you can download it as a PDF at any
                                        time from your dashboard under "My Lease". The document contains all
                                        the agreed terms including rent amount, payment frequency, start and
                                        end dates, and the landlord's details.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="t4">
                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#tc4"
                                            aria-expanded="false">
                                        How do I report a maintenance issue?
                                    </button>
                                </h2>
                                <div id="tc4" class="accordion-collapse collapse"
                                     data-parent="#tenantFaq">
                                    <div class="accordion-body">
                                        Go to your tenant dashboard and click "Maintenance", then "Report New Issue".
                                        Describe the problem, select the category and priority level, and attach
                                        photos if available. Your landlord will be notified immediately and can
                                        update the status as they address it. You'll receive notifications at
                                        each stage until the issue is resolved.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="t5">
                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#tc5"
                                            aria-expanded="false">
                                        What happens if I pay rent late?
                                    </button>
                                </h2>
                                <div id="tc5" class="accordion-collapse collapse"
                                     data-parent="#tenantFaq">
                                    <div class="accordion-body">
                                        You'll receive reminder notifications 7, 3, and 1 day before your rent
                                        is due, and again on the due date itself. If you miss the due date, your
                                        payment status changes to "Overdue" and a late penalty (set by your
                                        landlord) may be added to the total amount owed. Pay as soon as possible
                                        to avoid accumulating penalties.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="t6">
                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#tc6"
                                            aria-expanded="false">
                                        How do I message my landlord?
                                    </button>
                                </h2>
                                <div id="tc6" class="accordion-collapse collapse"
                                     data-parent="#tenantFaq">
                                    <div class="accordion-body">
                                        Once you have an active lease, a messaging thread with your landlord
                                        is automatically created. Go to your dashboard and click "Messages"
                                        to open the conversation. All messages are stored and can be referenced
                                        later — useful for keeping records of any agreements or notices.
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ================================================
                     SECTION 2: Questions for Landlords
                ================================================ --}}
                <div class="ui-content">
                    <h4 class="title">Questions About Listing & Managing Properties</h4>

                    <div class="accordion-style1 faq-page mb-4 mb-lg-5">
                        <div class="accordion" id="landlordFaq">

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="l1">
                                    <button class="accordion-button"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#lc1"
                                            aria-expanded="true">
                                        How do I list my property on Hutah?
                                    </button>
                                </h2>
                                <div id="lc1" class="accordion-collapse collapse show"
                                     data-parent="#landlordFaq">
                                    <div class="accordion-body">
                                        Register a free landlord account at <a href="{{ route('register') }}">hutah.com/register</a>.
                                        Once verified, go to your dashboard and click "Add Property". Fill in
                                        the property details (title, location, rent, amenities), upload at least
                                        one photo, then publish. Your listing will be visible to all visitors
                                        and registered tenants immediately.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="l2">
                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#lc2"
                                            aria-expanded="false">
                                        How does the application approval process work?
                                    </button>
                                </h2>
                                <div id="lc2" class="accordion-collapse collapse"
                                     data-parent="#landlordFaq">
                                    <div class="accordion-body">
                                        When a tenant applies for your property, you receive a notification.
                                        Go to "Applications" in your dashboard to review their profile,
                                        screening score, employment details, and message. You can approve,
                                        shortlist, or reject the application. When you approve one application,
                                        all other pending applications for the same property are automatically
                                        rejected and a lease is created for the approved tenant.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="l3">
                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#lc3"
                                            aria-expanded="false">
                                        How do I collect rent through Hutah?
                                    </button>
                                </h2>
                                <div id="lc3" class="accordion-collapse collapse"
                                     data-parent="#landlordFaq">
                                    <div class="accordion-body">
                                        When a lease is created, Hutah automatically generates rent payment
                                        records based on the agreed frequency (monthly, quarterly, etc.).
                                        Tenants pay through Paystack and the platform sends you a notification
                                        each time a payment is confirmed. You can view all payment history,
                                        overdue accounts, and download receipts from your dashboard.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="l4">
                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#lc4"
                                            aria-expanded="false">
                                        Can I charge for additional costs like electricity bills?
                                    </button>
                                </h2>
                                <div id="lc4" class="accordion-collapse collapse"
                                     data-parent="#landlordFaq">
                                    <div class="accordion-body">
                                        Yes. Go to "Invoices" in your dashboard and click "Create Invoice".
                                        Select the tenant's lease, enter the charge title (e.g. "February
                                        Electricity Bill"), amount, and due date. The tenant is notified
                                        immediately and can pay directly through the platform. A receipt is
                                        generated automatically after payment.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="l5">
                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#lc5"
                                            aria-expanded="false">
                                        What happens when a lease expires?
                                    </button>
                                </h2>
                                <div id="lc5" class="accordion-collapse collapse"
                                     data-parent="#landlordFaq">
                                    <div class="accordion-body">
                                        You will receive warning notifications 60 and 30 days before the
                                        lease expires. On the expiry date, the lease is automatically marked
                                        as "Expired" and the property becomes available again. You can renew
                                        the lease directly from the lease detail page, which creates a new
                                        1-year lease with updated rent terms and notifies the tenant.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="l6">
                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#lc6"
                                            aria-expanded="false">
                                        Is there a referral reward on Hutah?
                                    </button>
                                </h2>
                                <div id="lc6" class="accordion-collapse collapse"
                                     data-parent="#landlordFaq">
                                    <div class="accordion-body">
                                        Yes. Every user gets a unique referral code. When someone registers
                                        using your code and completes their first rent payment, you earn a
                                        credit that is automatically deducted from your next platform service
                                        fee. View your referral code and track your rewards from your profile
                                        page under "Referrals".
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Still have questions prompt --}}
                <div class="text-center mt40">
                    <p class="text fz16 mb20">
                        Still have questions? We're happy to help.
                    </p>
                    <a href="{{ route('contact') }}" class="ud-btn btn-thm bdrs60">
                        Contact Support <i class="fal fa-arrow-right-long"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="our-cta pt0">
    <div class="cta-banner bgc-f7 mx-auto maxw1600 pt120 pt60-md pb120 pb60-md
                 bdrs12 position-relative mx20-lg">
        <div class="img-box-5">
            <img class="img-1 spin-right"
                 src="{{ asset('assets/images/about/element-1.png') }}" alt="">
        </div>
        <div class="img-box-6">
            <img class="img-1 spin-left"
                 src="{{ asset('assets/images/about/element-1.png') }}" alt="">
        </div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-xl-6 wow fadeInLeft">
                    <div class="cta-style1">
                        <h2 class="cta-title">Ready to get started?</h2>
                        <p class="cta-text mb-0">
                            Join thousands of landlords and tenants managing their
                            rentals on Hutah today.
                        </p>
                    </div>
                </div>
                <div class="col-lg-5 col-xl-6 wow fadeInRight" data-wow-delay="300ms">
                    <div class="cta-btns-style1 d-block d-sm-flex
                                 align-items-center justify-content-lg-end">
                        @guest
                            <a href="{{ route('register') }}"
                               class="ud-btn btn-transparent mr30 mr0-xs">
                                Create Free Account <i class="fal fa-arrow-right-long"></i>
                            </a>
                            <a href="{{ route('properties.index') }}" class="ud-btn btn-dark">
                                Browse Properties
                            </a>
                        @else
                            <a href="{{ route('properties.index') }}" class="ud-btn btn-dark">
                                Browse Properties <i class="fal fa-arrow-right-long"></i>
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection  