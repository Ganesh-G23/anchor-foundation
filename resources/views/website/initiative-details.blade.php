@extends('layouts.website')

@push('head')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.css"/>
@endpush
@push('libs')
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.umd.js"></script>
@endpush

@section('content')
@include('partials.inner-hero', ['heroTitle' => 'Initiative Details'])

<section class="initiative-details-section py-5">
    <div class="container">

        <div class="row g-4">

            <!-- Left Content -->
            <div class="col-lg-8">

                <div class="initiative-details-card">

                    <div class="initiative-content">

                        <h2 class="initiative-title">
                            {{ $initiative['title'] ?? 'Initiative' }}
                        </h2>

                        <p class="initiative-short-desc">
                            {{ website_strip_html($initiative['short_description'] ?? '') }}
                        </p>

                    </div>

                    <div class="initiative-main-image">

                        <img src="{{ website_pick_image($initiative['image_path'] ?? null, asset('images/comunity.jpg')) }}" class="img-fluid" alt="">

                    </div>

                    <!-- Stats -->

                    <div class="row g-3 mt-2">

                        <div class="col-md-4">

                            <div class="initiative-stat-box">

                                <h6>Donations Collected</h6>

                                <h3>{{ $collected }}</h3>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="initiative-stat-box">

                                <h6>Donations Utilized</h6>

                                <h3>{{ $utilized }}</h3>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="initiative-stat-box">

                                <h6>Amount In Hand</h6>

                                <h3>{{ $inHand }}</h3>

                            </div>

                        </div>

                    </div>

                    <a href="#donationModal" class="initiative-support-btn" data-bs-toggle="modal" data-bs-target="#donationModal">
                        Support This Initiative
                    </a>

                    <div class="initiative-description">

                        {!! website_cms($initiative['long_description'] ?? $initiative['description'] ?? '') !!}

                    </div>

                    <!-- Related Projects -->

                    <div class="initiative-projects mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>Projects Under This Initiative</h3>

        <div class="initiative-slider-nav">

            <div class="initiative-prev">
                <i class="fa-solid fa-arrow-left"></i>
            </div>

            <div class="initiative-next">
                <i class="fa-solid fa-arrow-right"></i>
            </div>

        </div>

    </div>

    <div class="swiper initiativeProjectSlider">

        <div class="swiper-wrapper">

            @forelse($relatedProjects as $item)
            <div class="swiper-slide">

                <div class="initiative-project-card">

                    <img src="{{ website_pick_image($item['thambnail_image_path'] ?? null, $item['thumbnail_image_path'] ?? null, $item['primary_image_path'] ?? null, asset('images/comunity.jpg')) }}" alt="">

                    <div class="initiative-project-body">

                        <h5>{{ $item['title'] ?? 'Project' }}</h5>

                        <span>{{ $item['sub_title'] ?? $item['category_name'] ?? $item['category']['name'] ?? '' }}</span>

                        <a href="{{ !empty($item['slug']) ? route('website.project-details', $item['slug']) : '#' }}">Read More</a>

                    </div>

                </div>

            </div>
            @empty
            @endforelse

        </div>

    </div>

</div>

                </div>

            </div>

            <!-- Right Sidebar -->

            <div class="col-lg-4">

                <div class="initiative-sidebar">
					<div class="d-flex justify-content-between align-content-center align-items-center">
                    <h4>Donate</h4>

                    <span class="initiative-supporter">
                        {{ $supporters }} Supporters
                    </span>
</div>
                    <a href="#" class="initiative-donate-btn" data-bs-toggle="modal" data-bs-target="#donationModal">
                        Donate Now
                    </a>

                    <p class="initiative-payment">
                        Card, Net Banking, UPI, Wallets
                    </p>

                    <div class="initiative-divider">
                        OR
                    </div>

                    <div class="initiative-qr">

                        <img src="{{ asset('images/qr.png') }}" class="img-fluid" alt="QR">

                    </div>

                    <h6 class="mt-4 text-center">
                        Scan & Donate With Any App
                    </h6>

                    <div class="initiative-payment-icons">

                    <div class="scan-payment-apps">

    <div class="payment-item">
        <img src="{{ asset('images/p-1.png') }}" alt="Google Pay">
    </div>

    <div class="payment-item">
        <img src="{{ asset('images/p-2.png') }}" alt="PhonePe">
    </div>

    <div class="payment-item">
        <img src="{{ asset('images/p-3.png') }}" alt="Paytm">
    </div>

    <div class="payment-item">
        <img src="{{ asset('images/p-7.png') }}" alt="BHIM UPI">
    </div>

    <div class="payment-item">
        <img src="{{ asset('images/p-6.png') }}" alt="Amazon Pay">
    </div>

    <div class="payment-item">
        <img src="{{ asset('images/p-8.png') }}" alt="MobiKwik">
    </div>

    <div class="payment-item">
        <img src="{{ asset('images/p-4.png') }}" alt="Freecharge">
    </div>

    <div class="payment-item">
        <img src="{{ asset('images/p-5.png') }}" alt="Airtel Money">
    </div>

</div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- Donation Modal -->
<div class="modal fade donation-modal" id="donationModal" tabindex="-1"
     data-donation-id="{{ $initiative['id'] ?? '' }}"
     data-initiate-url="{{ route('website.donations.initiate') }}"
     data-verify-razorpay-url="{{ route('website.donations.verify-razorpay') }}"
     data-verify-cashfree-url="{{ route('website.donations.verify-cashfree') }}"
     data-redirect-url="{{ route('website.donation') }}">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h3>Make a Secure Donation</h3>
                    <small>Support our Initiative</small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="modal-body">

                <form id="donation-form" onsubmit="return false;">
                <!-- Amount -->
                <div class="amount-box">

                    @foreach([500, 1000, 2000, 5000] as $amt)
                    <button type="button" class="amount-btn{{ $amt === 500 ? ' active' : '' }}" data-amount="{{ $amt }}">₹{{ $amt }}</button>
                    @endforeach

                </div>

                <div class="mt-3">
                    <input type="number" name="amount" class="form-control" placeholder="Enter Custom Amount" value="500">
                </div>

                <div class="row mt-4">

                    <div class="col-md-6 mb-3">
                        <label>Name *</label>
                        <input type="text" name="donor_name" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email *</label>
                        <input type="email" name="donor_email" class="form-control">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Mobile Number *</label>
                        <input type="text" name="donor_contact" class="form-control">
                    </div>

                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="is_anonymous" value="1">

                    <label class="form-check-label">
                        Make my contribution anonymous
                    </label>
                </div>

                <h6 class="mb-3">Select Payment Method</h6>
                <input type="hidden" name="payment_method" value="upi">

                <div class="payment-option active" data-method="upi" role="button">

                    <div>
                        <i class="fa-solid fa-qrcode"></i>
                        UPI / Scan QR Code
                    </div>

                    <i class="fa-solid fa-circle-check"></i>

                </div>

                <div class="payment-option" data-method="all" role="button">

                    <div>
                        <i class="fa-solid fa-credit-card"></i>
                        Credit Card / Debit Card / Net Banking
                    </div>

                    <i class="fa-solid fa-angle-right"></i>

                </div>

                <button type="button" class="btn donate-btn w-100 mt-4" data-donate-submit>
                    Select Amount To Continue
                </button>

                <div class="terms">
                    By continuing you agree to our
                    <a href="{{ route('website.terms') }}" target="_blank" rel="noreferrer">Terms of Service</a> &
                    <a href="{{ route('website.privacy') }}" target="_blank" rel="noreferrer">Privacy Policy</a>
                </div>
                </form>

            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/donation.js') }}"></script>
@endpush
