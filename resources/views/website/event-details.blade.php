@extends('layouts.website')

@section('content')
@php
    $dayMonth = website_format_day_month($event['from_date'] ?? null);
    $rawTime = $event['from_time'] ?? $event['start_time'] ?? $event['event_time'] ?? $event['time'] ?? null;
    $timeLabel = $rawTime ? website_format_time($rawTime) : '';
    $categories = is_array($event['categories'] ?? null) ? $event['categories'] : [];
    $phone = $event['contact_mobile'] ?? $event['mobile'] ?? $event['phone'] ?? ($contactDetails['mobile'] ?? '+91 12345 67890');
    $email = $event['contact_email'] ?? $event['email'] ?? ($contactDetails['email'] ?? 'anchorfoundation@gmail.com');
    $shareUrl = url()->current();
    $paragraphs = website_html_paragraphs($event['description'] ?? $event['short_desc'] ?? '');
@endphp
@include('partials.inner-hero', ['heroTitle' => 'Events Details'])

<section class="anchor-event-details py-5">

    <div class="container">

        <div class="row g-5">

            <!-- Main Content -->

            <div class="col-lg-8">

                <div class="anchor-event-main">

                    <div class="anchor-event-image">

                        <img src="{{ website_pick_image($event['thumbnail_image_path'] ?? null, asset('images/comunity.jpg')) }}" class="img-fluid w-100" alt="">

                        <div class="anchor-date-badge">

                            <span>{{ $dayMonth['day'] ?: '--' }}</span>

                            <small>{{ $dayMonth['month'] }}</small>

                        </div>

                    </div>

                    <div class="anchor-event-meta">

                        <span>
                            <i class="fa-regular fa-calendar"></i>
                            {{ website_format_meta_date($event['from_date'] ?? null) }}
                        </span>

                        <span>
                            <i class="fa-regular fa-clock"></i>
                            {{ $timeLabel }}
                        </span>

                        <span>
                            <i class="fa-solid fa-location-dot"></i>
                            {{ $event['location'] ?? '' }}
                        </span>

                    </div>

                    <h2 class="anchor-event-title">

                        {{ $event['title'] ?? 'Event' }}

                    </h2>

                    @forelse($paragraphs as $paragraph)
                        {!! $paragraph !!}
                    @empty
                    @endforelse

                    <blockquote class="anchor-highlight">

                        "Small acts of kindness create big waves of hope."

                    </blockquote>

                    <div class="anchor-tags">

                        @forelse($categories as $cat)
                        <span>{{ is_array($cat) ? ($cat['name'] ?? '') : $cat }}</span>
                        @empty
                        @endforelse

                    </div>

                    <div class="anchor-share-box">

                        <strong>Share :</strong>

                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>

                        <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($event['title'] ?? '') }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>

                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>

                        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>

                    </div>

                </div>

            </div>

            <!-- Sidebar -->

            <div class="col-lg-4">

                <aside class="anchor-event-sidebar">

                    <div class="anchor-info-card">

                        <h4>Event Information</h4>

                        <ul>

                            <li>

                                <i class="fa-regular fa-calendar"></i>

                                <div>

                                    <small>Date</small>

                                    <strong>{{ website_format_long_date($event['from_date'] ?? null) ?: '—' }}</strong>

                                </div>

                            </li>

                            <li>

                                <i class="fa-regular fa-clock"></i>

                                <div>

                                    <small>Time</small>

                                    <strong>{{ $timeLabel ?: '—' }}</strong>

                                </div>

                            </li>

                            <li>

                                <i class="fa-solid fa-location-dot"></i>

                                <div>

                                    <small>Venue</small>

                                    <strong>{{ $event['location'] ?? '—' }}</strong>

                                </div>

                            </li>

                            <li>

                                <i class="fa-solid fa-user-group"></i>

                                <div>

                                    <small>Organizer</small>

                                    <strong>{{ $event['venue'] ?? 'The Anchor Foundation' }}</strong>

                                </div>

                            </li>

                        </ul>

                        <a href="{{ route('website.contact') }}" class="anchor-register-btn">

                            Register Now

                        </a>

                    </div>

                    <div class="anchor-contact-card">

                        <h5>Need Help?</h5>

                        <p>

                            Contact our team for event registration or additional information.

                        </p>

                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">

                            <i class="fa-solid fa-phone"></i>

                            {{ $phone }}

                        </a>

                        <a href="mailto:{{ $email }}">

                            <i class="fa-solid fa-envelope"></i>

                            {{ $email }}

                        </a>

                    </div>

                </aside>

            </div>

        </div>

    </div>

</section>
@endsection
