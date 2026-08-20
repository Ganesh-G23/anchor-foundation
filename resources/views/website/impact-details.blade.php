@extends('layouts.website')

@push('head')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.css"/>
@endpush
@push('libs')
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.umd.js"></script>
@endpush

@section('content')
@php
    $title = $impact['title'] ?? 'Impact Details';
    $location = $impact['location'] ?? '—';
    $publishDate = $impact['publish_date'] ?? $impact['created_at'] ?? null;
    $description = $impact['description'] ?? '';
    $shortDescription = $impact['short_description'] ?? '';
    $thankyouVideo = $impact['thankyou_video_path'] ?? null;
    $feedbackVideo = $impact['feedback_video_path'] ?? null;
    $completionPdf = $impact['completion_pdf_url'] ?? null;
    $thankyouYoutubeId = website_youtube_id($thankyouVideo);
    $feedbackYoutubeId = website_youtube_id($feedbackVideo);
@endphp
@include('partials.inner-hero', [
    'heroTitle' => $title,
    'heroHeading' => $title,
    'breadcrumbParent' => 'Our Impact',
    'breadcrumbParentUrl' => route('website.impact'),
])

<section class="impact-details-page py-5">

    <div class="container">

        <div class="impact-details-top mb-4">
            <a href="{{ route('website.impact') }}" class="impact-back-link">
                <i class="fa-solid fa-arrow-left"></i> Back to Our Impact
            </a>
        </div>

        <div class="row g-5">

            <div class="col-lg-8">

                <div class="impact-details-image mb-4">
                    <img src="{{ website_pick_image($impact['primary_image_path'] ?? null, asset('images/comunity.jpg')) }}" class="img-fluid w-100" alt="{{ $title }}">
                </div>

                <div class="impact-details-content">

                    <h2>{{ $title }}</h2>

                    @if($shortDescription)
                    <p class="impact-details-lead">{{ website_strip_html($shortDescription) }}</p>
                    @endif

                    {!! website_cms($description) !!}

                </div>

            </div>

            <div class="col-lg-4">

                <div class="impact-info-card">

                    <h4>Impact Information</h4>

                    <ul>
                        @if (!empty($impact['amount']))
                        <li>
                            <span>Amount</span>
                            ₹ {{ number_format((float) $impact['amount'], 2) }}
                        </li>
                        @endif

                        @if($location && $location !== '—')
                        <li>
                            <span>Location</span>
                            {{ $location }}
                        </li>
                        @endif

                        @if($publishDate)
                        <li>
                            <span>Published</span>
                            {{ website_format_long_date($publishDate) }}
                        </li>
                        @endif
                    </ul>

                    @if($completionPdf)
                    <a href="{{ $completionPdf }}" class="impact-pdf-btn" target="_blank" rel="noopener">
                        <i class="fa-solid fa-file-pdf"></i> View Completion Report
                    </a>
                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

@if(count($beforeImages) || count($afterImages))
<section class="project-gallery-section impact-gallery-section">
    <div class="container">

        @if(count($beforeImages))
        <div class="project-gallery-block">

            <div class="gallery-heading-row">
                <h3>Before</h3>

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

                    @foreach($beforeImages as $index => $img)
                    @php $src = website_pick_image($img, asset('images/comunity.jpg')); @endphp
                    <div class="swiper-slide">
                        <a href="{{ $src }}"
                           data-fancybox="before-impact"
                           data-caption="Before - Image {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}">
                            <div class="project-gallery-image">
                                <img src="{{ $src }}" alt="Before {{ $index + 1 }}">
                                <div class="gallery-overlay">
                                    <span>
                                        <i class="fa-solid fa-plus"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
        @endif

        @if(count($afterImages))
        <div class="project-gallery-block after-gallery mt-0">

            <div class="gallery-heading-row">
                <h3>After</h3>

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

                    @foreach($afterImages as $index => $img)
                    @php $src = website_pick_image($img, asset('images/comunity.jpg')); @endphp
                    <div class="swiper-slide">
                        <a href="{{ $src }}"
                           data-fancybox="after-impact"
                           data-caption="After - Image {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}">
                            <div class="project-gallery-image">
                                <img src="{{ $src }}" alt="After {{ $index + 1 }}">
                                <div class="gallery-overlay">
                                    <span>
                                        <i class="fa-solid fa-plus"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
        @endif

    </div>
</section>
@endif

@if($thankyouYoutubeId || $feedbackYoutubeId || ($thankyouVideo && !$thankyouYoutubeId) || ($feedbackVideo && !$feedbackYoutubeId))
<section class="impact-videos-section py-5">
    <div class="container">

        <div class="row g-4">

            @if($thankyouYoutubeId)
            <div class="col-lg-6">
                <div class="impact-video-card">
                    <h4>Thank You Video</h4>
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/{{ $thankyouYoutubeId }}" title="Thank You Video" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
            @elseif($thankyouVideo)
            <div class="col-lg-6">
                <div class="impact-video-card">
                    <h4>Thank You Video</h4>
                    <div class="ratio ratio-16x9">
                        <video controls class="w-100 h-100">
                            <source src="{{ $thankyouVideo }}">
                        </video>
                    </div>
                </div>
            </div>
            @endif

            @if($feedbackYoutubeId)
            <div class="col-lg-6">
                <div class="impact-video-card">
                    <h4>Feedback Video</h4>
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/{{ $feedbackYoutubeId }}" title="Feedback Video" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
            @elseif($feedbackVideo)
            <div class="col-lg-6">
                <div class="impact-video-card">
                    <h4>Feedback Video</h4>
                    <div class="ratio ratio-16x9">
                        <video controls class="w-100 h-100">
                            <source src="{{ $feedbackVideo }}">
                        </video>
                    </div>
                </div>
            </div>
            @endif

        </div>

    </div>
</section>
@endif
@endsection
