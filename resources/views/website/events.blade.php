@extends('layouts.website')

@section('content')
@include('partials.inner-hero', ['heroTitle' => 'Events'])

<section class="ngo-events-area py-5">
    <div class="container">

        <div class="ngo-heading text-center mb-5">
            <span class="ngo-tag">Upcoming Events</span>
            <h2>Be Part of Our Mission</h2>
            <p>
                Join our awareness programs, fundraising campaigns and community initiatives.
            </p>
        </div>

        <div class="row g-4">

            @forelse($events as $item)
            @php
                $dayMonth = website_format_day_month($item['from_date'] ?? null);
                $category = $item['category_name'] ?? $item['category']['name'] ?? $item['category'] ?? $item['event_type'] ?? $item['type'] ?? 'Charity';
                $time = $item['from_time'] ?? $item['start_time'] ?? $item['event_time'] ?? $item['time'] ?? '';
                $detailHref = !empty($item['slug']) ? route('website.event-details', $item['slug']) : route('website.events');
            @endphp
            <div class="col-lg-4 col-md-6">

                <article class="ngo-event-box">

                    <figure class="ngo-thumb">

                        <img src="{{ website_pick_image($item['thumbnail_image_path'] ?? null, asset('images/comunity.jpg')) }}" alt="">

                        <div class="ngo-date-box">
                            <strong>{{ $dayMonth['day'] ?: '--' }}</strong>
                            <span>{{ $dayMonth['month'] }}</span>
                        </div>

                        <div class="ngo-label">
                            {{ $category }}
                        </div>

                    </figure>

                    <div class="ngo-details">

                        <h3>
                            {{ $item['title'] ?? 'Event' }}
                        </h3>

                        <p>
                            {{ website_excerpt($item['short_desc'] ?? $item['short_description'] ?? $item['description'] ?? '') }}
                        </p>

                        <div class="ngo-meta">

                            <span>
                                <i class="fa-regular fa-calendar"></i>
                                {{ website_format_date($item['from_date'] ?? null) }}
                            </span>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                {{ $time }}
                            </span>

                            <span>
                                <i class="fa-solid fa-location-dot"></i>
                                {{ $item['location'] ?? '' }}
                            </span>

                        </div>

                        <div class="ngo-footer">

                            <a href="{{ $detailHref }}" class="ngo-btn">
                                Register Now
                            </a>

                            <a href="{{ $detailHref }}" class="ngo-link">
                                Read More
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                </article>

            </div>
            @empty
            <div class="col-12 text-center">
                <p>No events found.</p>
            </div>
            @endforelse

        </div>
    </div>
</section>
@endsection
