@extends('layouts.website')

@section('content')
@php
    $videoPath = $cause['video_path'] ?? null;
    $videoYoutubeId = website_youtube_id($cause['video'] ?? $videoPath);
    $qrImage = !empty($cause['qr_image_path']) ? $cause['qr_image_path'] : asset('images/qr.png');
@endphp
@include('partials.inner-hero', [
    'heroTitle' => 'Cause Details',
    'breadcrumbParent' => 'Causes',
    'breadcrumbParentUrl' => route('website.causes'),
])

<section class="initiative-details-section py-5">
    <div class="container">

        <div class="row g-4">

            <div class="col-lg-8">

                <div class="initiative-details-card">

                    <div class="initiative-content">

                        <h2 class="initiative-title">
                            {{ $cause['name'] ?? 'Cause' }}
                        </h2>

                        <p class="initiative-short-desc">
                            {{ website_strip_html($cause['short_description'] ?? '') }}
                        </p>

                    </div>

                    <div class="initiative-main-image">

                        <img src="{{ website_pick_image($cause['primary_image_path'] ?? null, $photos[0] ?? null, asset('images/comunity.jpg')) }}" class="img-fluid" alt="{{ $cause['name'] ?? 'Cause' }}">

                    </div>

                    <div class="row g-3 mt-2">

                        <div class="col-md-4">

                            <div class="initiative-stat-box">

                                <h6>Amount Raised</h6>

                                <h3>₹ {{ number_format($raised, 2) }}</h3>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="initiative-stat-box">

                                <h6>Goals</h6>

                                <h3>₹ {{ number_format($target, 2) }}</h3>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="initiative-stat-box">

                                <h6>Supporters</h6>

                                <h3>{{ $supporters }}</h3>

                            </div>

                        </div>

                    </div>

                    <a href="#donationModal" class="initiative-support-btn" data-bs-toggle="modal" data-bs-target="#donationModal">
                        Support This Cause
                    </a>

                    <div class="initiative-description">

                        {!! website_cms($cause['description'] ?? '') !!}

                    </div>

                    @if(count($photos))
                    <div class="initiative-projects mt-5">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <h3>Cause Gallery</h3>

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

                                @foreach($photos as $index => $img)
                                @php $src = website_pick_image($img, asset('images/comunity.jpg')); @endphp
                                <div class="swiper-slide">

                                    <div class="initiative-project-card">

                                        <img src="{{ $src }}" alt="{{ ($cause['name'] ?? 'Cause') . ' - Image ' . ($index + 1) }}">

                                    </div>

                                </div>
                                @endforeach

                            </div>

                        </div>

                    </div>
                    @endif

                </div>

            </div>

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

                        <img src="{{ $qrImage }}" class="img-fluid" alt="Donate QR">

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

                @if($videoYoutubeId || ($videoPath && !$videoYoutubeId))
                <div class="cause-details-video mt-4">

                    <h4 class="mb-3">Cause Video</h4>

                    <div class="impact-video-card">
                        <div class="ratio ratio-16x9">
                            @if($videoYoutubeId)
                            <iframe src="https://www.youtube.com/embed/{{ $videoYoutubeId }}" title="{{ $cause['name'] ?? 'Cause Video' }}" allowfullscreen></iframe>
                            @else
                            <video controls class="w-100 h-100">
                                <source src="{{ $videoPath }}">
                            </video>
                            @endif
                        </div>
                    </div>

                </div>
                @endif

            </div>

        </div>

    </div>
</section>

<div class="modal fade donation-modal" id="donationModal" tabindex="-1"
     data-donation-id="{{ $cause['id'] ?? '' }}"
     data-donation-type-id="1"
     data-initiate-url="{{ route('website.donations.initiate') }}"
     data-verify-razorpay-url="{{ route('website.donations.verify-razorpay') }}"
     data-verify-cashfree-url="{{ route('website.donations.verify-cashfree') }}"
     data-redirect-url="{{ route('website.donation') }}">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h3>Make a Secure Donation</h3>
                    <small>Support this Cause</small>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="modal-body">

                <form id="donation-form" onsubmit="return false;">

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
