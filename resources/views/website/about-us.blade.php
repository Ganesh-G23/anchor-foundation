@extends('layouts.website')

@section('content')
@php
    $paragraphs = website_html_paragraphs($aboutus['description'] ?? '');
    $firstParagraph = $paragraphs[0] ?? '';
    $restParagraphs = array_slice($paragraphs, 1);
@endphp
@include('partials.inner-hero', ['heroTitle' => 'About Us'])

<section class="about-section py-5">
<div class="container">

<div class="row align-items-center g-5">

<div class="col-lg-5">

<div class="image-box">

<img src="{{ website_pick_image($aboutus['image_path'] ?? null, asset('images/comunity.jpg')) }}" class="img-fluid" alt="">

<div class="experience">
<h3>Since</h3>
<h2>2023</h2>
</div>

</div>

</div>

<div class="col-lg-7">

<h6 class="text-primary fw-bold">
ABOUT FOUNDATION
</h6>

<h2 class="fw-bold">
{{ $aboutus['title'] ?? 'Overview' }}
</h2>

{!! $firstParagraph ?: website_cms($aboutus['description'] ?? '') !!}






</div>
<div class="col-lg-12 mt-3">

@forelse($restParagraphs as $paragraph)
{!! $paragraph !!}
@empty
@endforelse
</div>



</div>

</div>
</section>

<section class="vision-mission py-5 pt-0">

<div class="container">

<div class="row g-4">

<div class="col-md-6">

<div class="info-card">

<div class="icon">
<img width="40" height="40" src="https://img.icons8.com/pastel-glyph/64/surprise--v2.png" alt="surprise--v2" class="invert">
</div>

<h2 class="fw-bold">{{ $aboutus['title1'] ?? 'Vision' }}</h2>

{!! website_cms($aboutus['description1'] ?? '') !!}

</div>

</div>

<div class="col-md-6">

<div class="info-card">

<div class="icon">
<img width="40" height="40" src="https://img.icons8.com/ios/50/accuracy--v1.png" alt="accuracy--v1" class="invert">
</div>

<h2 class="fw-bold">{{ $aboutus['title2'] ?? 'Mission' }}</h2>

{!! website_cms($aboutus['description2'] ?? '') !!}

</div>

</div>

</div>

</div>

</section>
@endsection
