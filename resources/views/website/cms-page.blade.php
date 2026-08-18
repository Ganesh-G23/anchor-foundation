@extends('layouts.website')

@section('content')
@php
    $title = $page['title'] ?? $fallbackTitle;
    $youtubeVideoId = website_youtube_id($page['youtube_video_url'] ?? null);
    $hasVideo = $youtubeVideoId || !empty($page['video_path']);
    $imageSrc = $page['image_path'] ?? '';
@endphp
@include('partials.inner-hero', ['heroTitle' => $fallbackTitle, 'heroHeading' => $title])

<section class="about-section py-5">
  <div class="container">
    <div class="row g-4">
      <div class="{{ $hasVideo ? 'col-lg-8' : 'col-lg-12' }}">
        @if($imageSrc)
          <img src="{{ $imageSrc }}" alt="{{ $title }}" class="img-fluid mb-4">
        @endif
        {!! website_cms($page['description'] ?? '') !!}
      </div>
      @if($hasVideo)
        <div class="col-lg-4">
          <h5 class="fw-bold mb-3">Related Video</h5>
          <div class="ratio ratio-16x9">
            @if($youtubeVideoId)
              <iframe src="https://www.youtube.com/embed/{{ $youtubeVideoId }}" title="{{ $title }} Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            @else
              <video controls class="w-100 rounded">
                <source src="{{ $page['video_path'] }}" type="video/mp4">
              </video>
            @endif
          </div>
        </div>
      @endif
    </div>
  </div>
</section>
@endsection
