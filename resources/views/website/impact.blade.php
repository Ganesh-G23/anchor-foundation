@extends('layouts.website')

@section('content')
@include('partials.inner-hero', ['heroTitle' => 'Our Impact', 'heroHeading' => 'Our Impact'])

<section class="impact-list-section py-5">
    <div class="container">
        <div class="row g-4">

            @forelse($impacts as $item)
            @php
                $detailHref = !empty($item['id']) ? route('website.impact-details', $item['id']) : route('website.impact');
            @endphp
            <div class="col-lg-4 col-md-6">

                <article class="impact-card">

                    <a href="{{ $detailHref }}" class="impact-card-image">
                        <img src="{{ website_pick_image($item['primary_image_path'] ?? null, asset('images/comunity.jpg')) }}" class="img-fluid" alt="{{ $item['title'] ?? 'Impact' }}">
                    </a>

                    <div class="impact-card-body">

                        <h3>{{ $item['title'] ?? 'Impact' }}</h3>

                        <p>{{ website_excerpt($item['short_description'] ?? $item['description'] ?? '') }}</p>

                        @if (!empty($item['amount']))
                        <div class="impact-card-amount">
                            ₹ {{ number_format((float) $item['amount'], 2) }}
                        </div>
                        @endif

                        <a href="{{ $detailHref }}" class="impact-read-btn">Read More</a>

                    </div>

                </article>

            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted mb-0">No impact stories available at the moment.</p>
            </div>
            @endforelse

        </div>
    </div>
</section>
@endsection
