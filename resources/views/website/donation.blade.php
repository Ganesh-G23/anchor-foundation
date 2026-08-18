@extends('layouts.website')

@push('styles')
<link href="{{ asset('css/donation.css') }}" rel="stylesheet" type="text/css">
@endpush

@section('content')
@php
    $title = $donation['title'] ?? $donation['name'] ?? 'Support the Engine Behind Every Campaign';
    $description = $donation['description'] ?? '';
    $titleParts = preg_split('/\s+/', trim($title)) ?: [];
    $titleLead = count($titleParts) > 2 ? implode(' ', array_slice($titleParts, 0, -2)) : '';
    $titleTail = count($titleParts) > 2 ? implode(' ', array_slice($titleParts, -2)) : $title;
@endphp
<section class="resource-section">

<!-- =====================================================
     HERO
===================================================== -->

<section class="donation-hero">

    <div class="container">

        <div class="row align-items-start g-5">

            <!-- LEFT -->
            <div class="col-lg-8">

                <div class="hero-content">

                    <div class="hero-tag">
                        <i class="fa-solid fa-heart"></i>
                        DIRECT SUPPORT
                    </div>

                    <h1 class="hero-title">
                        @if($titleLead)
                            {{ $titleLead }}
                            <span>{{ $titleTail }}</span>
                        @else
                            <span>{{ $title }}</span>
                        @endif
                    </h1>

                    <p class="hero-description">{{ website_strip_html($description) }}</p>

                    <div class="hero-stats">

                        <div class="hero-stat">
                            <i class="fa-solid fa-shield-halved"></i>
                            100% Transparent
                        </div>

                        <div class="hero-stat">
                            <i class="fa-solid fa-hand-holding-heart"></i>
                            Direct Support
                        </div>

                        <div class="hero-stat">
                            <i class="fa-solid fa-chart-line"></i>
                            Maximum Impact
                        </div>

                    </div>

                </div>

            </div>


            <!-- RIGHT DONATION CARD -->
            <div class="col-lg-4">

                <div class="donation-card-2">

                    <div class="donation-card-top">

                        <h5>
                            Yes! I would like to help
                        </h5>

                        <div class="secure-badge">
                            <i class="fa-solid fa-lock"></i>
                        </div>

                    </div>

                    <button class="donate-btn" type="button" onclick="window.location.href='{{ route('website.current-initiatives') }}'">
                        Donate Now
                    </button>

                    <div class="payment-text">
                        Card, Netbanking, UPI, Wallets
                    </div>

                    <div class="or-divider">
                        OR
                    </div>

                    <div class="qr-box">

                        <!-- Replace with your actual QR -->
                        <img
                            src="{{ asset('images/qr.png') }}"
                            class="qr-image"
                            alt="Donation QR Code"
                        >

                        <span class="generate-qr">
                            Generate QR
                        </span>

                    </div>

                    <div class="scan-title">
                        SCAN AND DONATE WITH ANY APP
                    </div>

                    <div class="payment-logos">
                        <span>Google Pay</span>
                        <span>PhonePe</span>
                        <span>Freecharge</span>
                        <span>BHIM</span>
                        <span>JioMoney</span>
                        <span>Mobikwik</span>
                        <span>Airtel</span>
                        <span>Amazon Pay</span>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     INTRODUCTION
===================================================== -->

<section class="section  pt-0">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-12">

                <div class="intro-card">

                    <h2>{{ $title }}</h2>

                    {!! website_cms($description) !!}

                    <p class="highlight-line">
                        Every day, families in crisis turn to THE ANCHOR with hope.
                    </p>

                    <ul class="content-list">
                        @forelse($additionalInfo as $item)
                            <li>
                                {{ is_string($item) ? $item : ($item['title'] ?? $item['name'] ?? $item['description'] ?? '') }}
                            </li>
                        @empty
                            <li>A widow needs surgery funds.</li>
                            <li>An orphan needs school fees.</li>
                            <li>A family needs disaster relief.</li>
                        @endforelse
                    </ul>

                    <p>
                        But before help reaches them an entire system
                        needs to work seamlessly.
                    </p>

                    <p class="highlight-line">
                        And that system's running because of you.
                    </p>

                    <a href="#" class="how-work-btn">
                        HOW THIS PLATFORM WORKS?
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <p class="mt-3">
                        When you donate to a campaign beneficiaries
                        receive the maximum amount possible.
                    </p>

                    <p>
                        The Anchor Foundation's transparent fee structure:
                    </p>

                    <ul class="content-list">

                        <li>
                            0% fee â†’ Life-threatening emergencies
                        </li>

                        <li>
                            5% fee â†’ Urgent medical/emergency cases
                        </li>

                        <li>
                            10% fee â†’ One-time causes
                        </li>

                        <li>
                            15% fee â†’ Recurring support programs
                        </li>

                    </ul>

                    <p>
                        This transparent model ensures your donation
                        creates maximum impact â€” while keeping the
                        platform sustainable.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ==========================================
     WHERE YOUR DIRECT DONATION GOES
========================================== -->

<section class="donation-tabs-section">
    <div class="container">

        <div class="section-label">
            TRANSPARENCY
        </div>

        <h2 class="section-title">
            Where your Direct Donation Goes
        </h2>

        <p class="section-description text-center">
            Every contribution helps strengthen the system behind every
            successful campaign. Here's how your support creates impact.
        </p>


        <!-- TAB BUTTONS -->
        <div class="donation-tabs-wrap">

            <ul class="nav donation-tabs" id="donationTabs" role="tablist">

                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link active"
                        id="infrastructure-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#infrastructure"
                        type="button"
                        role="tab">

                        Platform Infrastructure

                    </button>
                </li>


                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link"
                        id="outreach-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#outreach"
                        type="button"
                        role="tab">

                        Outreach & Verification

                    </button>
                </li>


                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link"
                        id="training-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#training"
                        type="button"
                        role="tab">

                        Team Training & Support

                    </button>
                </li>


                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link"
                        id="growth-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#growth"
                        type="button"
                        role="tab">

                        Growth & Innovation

                    </button>
                </li>


                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link"
                        id="operations-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#operations"
                        type="button"
                        role="tab">

                        Operations

                    </button>
                </li>

            </ul>


            <!-- TAB CONTENT -->
            <div class="tab-content donation-tab-content" id="donationTabsContent">


                <!-- TAB 1 -->
                <div
                    class="tab-pane fade show active"
                    id="infrastructure"
                    role="tabpanel">

                    <div class="tab-content-inner">

                        <div class="tab-icon">
                            <i class="fa-solid fa-server"></i>
                        </div>

                        <div>

                            <h4>
                                Platform Infrastructure
                            </h4>

                            <p>
                                Your support keeps the technology and
                                infrastructure running securely and reliably.
                            </p>

                            <ul>
                                <li>
                                    <i class="fa-solid fa-check"></i>

                                    Website maintenance and development
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Payment system security
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Secure donation processing
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Mobile app development
                                </li>
                            </ul>

                            <div class="tab-highlight">
                                100% Transparency. Zero Hidden Costs.
                            </div>

                        </div>

                    </div>

                </div>


                <!-- TAB 2 -->
                <div
                    class="tab-pane fade"
                    id="outreach"
                    role="tabpanel">

                    <div class="tab-content-inner">

                        <div class="tab-icon">
                            <i class="fa-solid fa-handshake-angle"></i>
                        </div>

                        <div>

                            <h4>
                                Outreach & Verification
                            </h4>

                            <p>
                                Your contribution helps us identify,
                                verify and reach families who genuinely
                                need support.
                            </p>

                            <ul>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Beneficiary verification
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Field-level outreach
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Campaign verification
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Community engagement
                                </li>
                            </ul>

                            <div class="tab-highlight">
                                Every case is reviewed before support reaches the beneficiary.
                            </div>

                        </div>

                    </div>

                </div>


                <!-- TAB 3 -->
                <div
                    class="tab-pane fade"
                    id="training"
                    role="tabpanel">

                    <div class="tab-content-inner">

                        <div class="tab-icon">
                            <i class="fa-solid fa-users-gear"></i>
                        </div>

                        <div>

                            <h4>
                                Team Training & Support
                            </h4>

                            <p>
                                A strong team ensures that every campaign
                                and every donation is handled responsibly.
                            </p>

                            <ul>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Staff training
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Support team development
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Campaign management
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Donor assistance
                                </li>
                            </ul>

                            <div class="tab-highlight">
                                Better trained teams create better outcomes.
                            </div>

                        </div>

                    </div>

                </div>


                <!-- TAB 4 -->
                <div
                    class="tab-pane fade"
                    id="growth"
                    role="tabpanel">

                    <div class="tab-content-inner">

                        <div class="tab-icon">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </div>

                        <div>

                            <h4>
                                Growth & Innovation
                            </h4>

                            <p>
                                Your support allows The Anchor Foundation
                                to expand its reach and introduce better
                                ways to create impact.
                            </p>

                            <ul>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Mobile application development
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    New city expansion
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    New support programs
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Technology improvements
                                </li>
                            </ul>

                            <div class="tab-highlight">
                                Helping the platform reach more families across India.
                            </div>

                        </div>

                    </div>

                </div>


                <!-- TAB 5 -->
                <div
                    class="tab-pane fade"
                    id="operations"
                    role="tabpanel">

                    <div class="tab-content-inner">

                        <div class="tab-icon">
                            <i class="fa-solid fa-gears"></i>
                        </div>

                        <div>

                            <h4>
                                Operations
                            </h4>

                            <p>
                                Operational support keeps the entire
                                foundation working smoothly every day.
                            </p>

                            <ul>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Staff and administration
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Verification and coordination
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Outreach operations
                                </li>

                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    Training and utilities
                                </li>
                            </ul>

                            <div class="tab-highlight">
                                Strong operations mean stronger impact.
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>


<!-- =====================================================
     WITHOUT / WITH SUPPORT
===================================================== -->

<section class="section comparison-section">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-6">

                <div class="comparison-box">

                    <h4>
                        <i class="fa-solid fa-circle-xmark"></i>
                        WITHOUT OPERATIONAL SUPPORT?
                    </h4>

                    <ul class="content-list">

                        <li>
                            Campaigns will slow down.
                        </li>

                        <li>
                            Verification will be delayed.
                        </li>

                        <li>
                            Outreach will stall.
                        </li>

                        <li>
                            The trust system will weaken.
                        </li>

                    </ul>

                    <p class="highlight-line">
                        And a family that needs help today â€”
                        cannot afford to wait until tomorrow.
                    </p>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="comparison-box">

                    <h4>
                        <i class="fa-solid fa-circle-check"></i>
                        WITH YOUR SUPPORT?
                    </h4>

                    <ul class="content-list">

                        <li>
                            Campaigns run seamlessly.
                        </li>

                        <li>
                            Donors receive excellent service.
                        </li>

                        <li>
                            Impact scales across India.
                        </li>

                        <li>
                            New programs launch
                            (mobile app, skill training, expanded outreach).
                        </li>

                    </ul>

                    <p class="highlight-line">
                        This isn't just "operational cost."
                        This is the FOUNDATION on which the entire
                        impact system stands.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     TRUST
===================================================== -->

<section class="trust-section">

    <div class="container">

        <div class="trust-box">

            <h3>
				Why Trust the anchor Foundation with Direct Donations ?
            </h3>

            <ul class="trust-list">

                <li>
                    <i class="fa-solid fa-square-check"></i>
                    Tiered fee structure â€” from 0% to 15% based on cause urgency.
                </li>

                <li>
                    <i class="fa-solid fa-square-check"></i>
                    Financial reports â€” publicly available.
                </li>

                <li>
                    <i class="fa-solid fa-square-check"></i>
                    100% campaign-level transparency â€” track every rupee.
                </li>

                <li>
                    <i class="fa-solid fa-square-check"></i>
                    Islamic compliance â€” Zakat-eligible pathways clearly marked.
                </li>

                <li>
                    <i class="fa-solid fa-square-check"></i>
                    Registered Foundation + Pvt Ltd structure â€” full legal accountability.
                </li>

            </ul>

            <strong class="d-block mt-3">
                We have nothing to hide. We have everything to show.
            </strong>

        </div>

    </div>

</section>


<!-- =====================================================
     SUPPORT PLANS
===================================================== -->

<section class="section plans-section">

    <div class="container">

        <div class="section-label">
            Become a Supporter
        </div>

        <h2 class="section-title">
			Why Trust the anchor Foundation with Direct Donations ?
        </h2>

        <div class="row g-3">

            <div class="col-md-6 col-lg-3">

                <div class="plan-card">

                    <div class="plan-name">
                        Supporter â€”
                    </div>

                    <div class="plan-price">
                        â‚¹500/month
                    </div>

                    <p>
                        Keep 5 campaigns running smoothly
                    </p>

                </div>

            </div>


            <div class="col-md-6 col-lg-3">

                <div class="plan-card">

                    <div class="plan-name">
                        Partner â€”
                    </div>

                    <div class="plan-price">
                        â‚¹2,000/month
                    </div>

                    <p>
                        Enable 1 week of full operations
                    </p>

                </div>

            </div>


            <div class="col-md-6 col-lg-3">

                <div class="plan-card featured">

                    <div class="plan-name">
                        Champion â€”
                    </div>

                    <div class="plan-price">
                        â‚¹5,000/month
                    </div>

                    <p>
                        Fund 1 month of a team member's work
                    </p>

                </div>

            </div>


            <div class="col-md-6 col-lg-3">

                <div class="plan-card">

                    <div class="plan-name">
                        Platinum Partner â€”
                    </div>

                    <div class="plan-price">
                        â‚¹10,000/month
                    </div>

                    <p>
                        Name recognition + quarterly impact call with leadership
                    </p>

                </div>

            </div>

        </div>

        <div class="plans-note">
            One-time or monthly. Small or large. Every contribution counts.
        </div>

    </div>

</section>


<!-- =====================================================
     SADAQAH JARIYAH
===================================================== -->

<section class="quote-section" style="
    padding-bottom: 0;">

    <div class="container">
<p class="section-label mb-3">
            The Prophet Muhammad said:
        </p>

         <h2 class="section-title">
            The Power of Ongoing Charity
        </h2>

        
        <div class="quote-box">

            <div class="quote-icon">
                <i class="fa-solid fa-quote-left"></i>
            </div>

            <blockquote>
                "When a person dies, their deeds come to an end except for three:
                ongoing charity - Sadaqah Jariyah"
            </blockquote>

            <cite>
                (Sahih Muslim)
            </cite>

        </div>

    </div>

</section>


<!-- =====================================================
     YOUR SUPPORT
===================================================== -->

<section class="section pt-5 pb-0">

    <div class="container">

        <div class="support-grid">

            <div class="support-box">

                <h4>
                    WHEN YOU SUPPORT THE ANCHOR FOUNDATIONâ€”
                    YOU'RE NOT JUST RUNNING A PLATFORM.
                </h4>

                <p>
                    You are:
                </p>

                <ul class="content-list">

                    <li>
                        Helping thousands of widows receive support
                    </li>

                    <li>
                        Enabling hundreds of orphans to continue their education
                    </li>

                    <li>
                        Ensuring lakhs of rupees are delivered safely
                    </li>

                </ul>

                <strong>
                    Every case. Every donation. Every success story.
                </strong>

            </div>


            <div class="support-box">

                <h4>
                    YOUR SUPPORT IS PART OF IT.
                </h4>

                <ul class="content-list">

                    <li>
                        This is ongoing charity.
                    </li>

                    <li>
                        This is lasting impact.
                    </li>

                </ul>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     WHY NOW
===================================================== -->

<section class="section pt-5">

    <div class="container">

        <div class="why-now">

            <h3>
                WHY NOW?
            </h3>

            <div class="row g-4">

                <div class="col-lg-6">

                    <div class="why-item">

                        <h5>
                            Immediate Critical Need
                        </h5>

                        <p>
                            â‚¹7,00,000 â€” Website development & technology upgrades
                            (Security enhancements, mobile app development,
                            payment gateway optimization)
                        </p>

                    </div>

                </div>


                <div class="col-lg-6">

                    <div class="why-item">

                        <h5>
                            Monthly Operational Requirement
                        </h5>

                        <p>
                            â‚¹2,00,000/month â€” Ongoing operations
                            (Staff, verification, outreach, training, utilities)
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     IMPACT
===================================================== -->

<section class="section impact-section">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-6">

                <div class="impact-box">

                    <h4>
                        Without This Support
                    </h4>

                    <ul>

                        <li>
                            <i class="fa-solid fa-square-check"></i>
                            Staff positions at risk
                        </li>

                        <li>
                            <i class="fa-solid fa-square-check"></i>
                            New programs delayed
                        </li>

                        <li>
                            <i class="fa-solid fa-square-check"></i>
                            Outreach limited to current cities only
                        </li>

                        <li>
                            <i class="fa-solid fa-square-check"></i>
                            Mobile app launch postponed
                        </li>

                    </ul>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="impact-box">

                    <h4>
                        With Your Support
                    </h4>

                    <ul>

                        <li>
                            <i class="fa-solid fa-square-check"></i>
                            Expand to new cities by March 2026
                        </li>

                        <li>
                            <i class="fa-solid fa-square-check"></i>
                            Build mobile app for real-time tracking
                        </li>

                        <li>
                            <i class="fa-solid fa-square-check"></i>
                            Launch skill training programs for beneficiaries
                        </li>

                        <li>
                            <i class="fa-solid fa-square-check"></i>
                            Scale impact 3x by year-end
                        </li>

                    </ul>

                </div>

            </div>

        </div>


        <div class="impact-note">
            The gap is real. | The need is urgent. | The impact is waiting.
        </div>


        <div class="row ">

            <div class="col-lg-12">

                <ul class="content-list">

                    <li>
                        Instant payment confirmation
                    </li>

                    <li>
                        Cause impact updates via email
                    </li>

                    <li>
                        100% secure payment gateway
                    </li>

                </ul>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     BIG PICTURE
===================================================== -->

<section class="section pt-5 pb-5">

    <div class="container">

        <div class="big-picture">

            <h3>
                THE BIG PICTURE
            </h3>

            <p>
                <strong>
                    When you donate to one widow â€” one family is saved.
                </strong>
            </p>

            <p>
                <strong>
                    When you donate to The Anchor Foundationâ€”
                    thousands of families receive help.
                </strong>
            </p>

            <p class="mb-0">
                This is multiplication. |
                This is strategic giving. |
                This is smart charity.
            </p>

        </div>

    </div>

</section>


<!-- =====================================================
     FINAL CTA
===================================================== -->

<section class="final-cta">

    <div class="container">

        <h2>
            Be the foundation.
        </h2>

        <p>
            Support the system. Scale the impact.
        </p>

        <a href="{{ route('website.current-initiatives') }}" class="final-donate-btn">

            <i class="fa-solid fa-hand-holding-heart"></i>

            Donate today.

        </a>

    </div>

</section>

</section>	

@endsection
