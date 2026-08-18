@extends('layouts.website')

@push('head')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.css"/>
@endpush
@push('libs')
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.umd.js"></script>
@endpush

@section('content')
@include('partials.inner-hero', ['heroTitle' => 'Gallery'])

<section class="anchor-gallery-area py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="anchor-gallery-tag">
                Our Gallery
            </span>

            <h2 class="anchor-gallery-heading">
                Moments That Inspire Hope
            </h2>

            <p class="anchor-gallery-text">
                A glimpse of our initiatives, community support, health camps,
                awareness programs and memorable moments.
            </p>

        </div>

        <div class="row g-4">

            @forelse($items as $item)
            @php
                $src = website_pick_image($item['thumbnail_image'] ?? null, $item['thumbnail_image_path'] ?? null, $item['image_path'] ?? null, $item['image'] ?? null, asset('images/team.jpg'));
            @endphp
            <div class="col-lg-4 col-md-6">

                <div class="anchor-gallery-box">

    <a href="{{ $src }}"
       data-fancybox="gallery"
       data-caption="{{ $item['title'] ?? '' }}">

        <img src="{{ $src }}" alt="">

        <div class="anchor-gallery-overlay">

            <div class="anchor-gallery-icon">
                <i class="fa-solid fa-plus"></i>
            </div>

        </div>

    </a>

</div>

            </div>
            @empty
            @endforelse

        </div>

    </div>
</section>
@endsection
