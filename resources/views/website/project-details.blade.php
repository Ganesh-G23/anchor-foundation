@extends('layouts.website')

@push('head')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.css"/>
@endpush
@push('libs')
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.umd.js"></script>
@endpush

@section('content')
@php
    $category = $project['category_name'] ?? $project['projectcategory']['name'] ?? $project['category']['name'] ?? $project['category'] ?? '—';
    $location = $project['location'] ?? $project['city'] ?? $project['address'] ?? '—';
    $dateVal = $project['start_date'] ?? $project['project_date'] ?? $project['created_at'] ?? null;
    $status = website_project_status($project, 'Ongoing');
    $client = $project['client_name'] ?? $project['client'] ?? $project['entity_name'] ?? $project['organization_name'] ?? '—';
    $description = $project['description'] ?? '';
    $shortDescription = $project['short_description'] ?? $project['sub_title'] ?? '';
@endphp
@include('partials.inner-hero', [
    'heroTitle' => 'Projects',
    'heroHeading' => $project['title'] ?? 'Past Projects',
])

<section class="project-details-page">

    <div class="container">

        <div class="project-content ps-0 pe-0 pt-5">

            <!-- Left -->
            <div class="project-left">

                <div class="project-image  project-image-main">

                    <img src="{{ website_pick_image($project['primary_image_path'] ?? null, $project['thambnail_image_path'] ?? null, $project['thumbnail_image_path'] ?? null, asset('images/comunity.jpg')) }}" class="img-fluid" alt="">

                    <div class="image-tag">
                        Featured Project
                    </div>

                </div>

            </div>

            <!-- Right -->

            <div class="project-right">

                <div class="project-info-card">

                    <h4>Project Information</h4>

                    <ul>

                        <li>
                            <span>Client</span>
                            {{ $client }}
                        </li>

                        <li>
                            <span>Category</span>
                            {{ $category }}
                        </li>

                        <li>
                            <span>Location</span>
                            {{ $location }}
                        </li>

                        <li>
                            <span>Date</span>
                            {{ website_format_long_date($dateVal) ?: '—' }}
                        </li>

                        <li>
                            <span>Status</span>
                            {{ $status }}
                        </li>

                    </ul>

                </div>

            </div>

        </div>


        <!-- Content -->

        <div class="project-description">

            <h2>{{ $project['title'] ?? 'Project' }}</h2>

            @if($shortDescription)
            <p>
                {{ website_strip_html($shortDescription) }}
            </p>
            @endif

            {!! website_cms($description) !!}

        </div>

    </div>

</section>


	<!-- Before & After Project Section -->
<section class="project-gallery-section">
    <div class="container">

        <!-- BEFORE PROJECT -->
        <div class="project-gallery-block">

            <div class="gallery-heading-row">
                <h3>Before Project</h3>

                <div class="gallery-nav before-nav">
                    <button class="gallery-prev" type="button">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <button class="gallery-next" type="button">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <div class="swiper projectSwiper beforeSwiper pb-5">
                <div class="swiper-wrapper">

                    @forelse($beforeImages as $index => $img)
                    @php $src = website_pick_image($img, asset('images/comunity.jpg')); @endphp
                    <div class="swiper-slide">
                        <a href="{{ $src }}"
                           data-fancybox="before-project"
                           data-caption="Before Project - Image {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}">
                            <div class="project-gallery-image">
                                <img src="{{ $src }}" alt="Before Project {{ $index + 1 }}">
                                <div class="gallery-overlay">
                                    <span>
                                        <i class="fa-solid fa-plus"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @empty
                    @endforelse

                </div>
            </div>
        </div>


        <!-- AFTER PROJECT -->
        <div class="project-gallery-block after-gallery mt-0">

            <div class="gallery-heading-row">
                <h3>After Project</h3>

                <div class="gallery-nav after-nav">
                    <button class="gallery-prev" type="button">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <button class="gallery-next" type="button">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <div class="swiper projectSwiper afterSwiper pb-0">
                <div class="swiper-wrapper">

                    @forelse($afterImages as $index => $img)
                    @php $src = website_pick_image($img, asset('images/comunity.jpg')); @endphp
                    <div class="swiper-slide">
                        <a href="{{ $src }}"
                           data-fancybox="after-project"
                           data-caption="After Project - Image {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}">
                            <div class="project-gallery-image">
                                <img src="{{ $src }}" alt="After Project {{ $index + 1 }}">
                                <div class="gallery-overlay">
                                    <span>
                                        <i class="fa-solid fa-plus"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @empty
                    @endforelse

                </div>
            </div>
        </div>

    </div>
</section>
@endsection
