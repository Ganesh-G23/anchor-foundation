@extends('layouts.website')

@section('content')
@include('partials.inner-hero', ['heroTitle' => 'Testimonials'])
<section class="testimonial-section">

<div class="container">

<div class="section-title">

<span>Testimonials</span>

<h2>What People Say About Us</h2>

<p>
Hear inspiring stories from families, volunteers and supporters whose lives have been touched by The Anchor Foundation.
</p>

</div>

<div class="row g-4">

@forelse($testimonials as $item)
@php $rating = min(5, max(0, (int) ($item['rating'] ?? 5))); @endphp
<div class="col-lg-4 col-md-6">

<div class="testimonial-card">

<div class="quote">

<i class="fa-solid fa-quote-right"></i>

</div>

<div class="rating">

@for($i = 0; $i < 5; $i++)
<i class="fas fa-star{{ $i < $rating ? '' : ' text-muted' }}"></i>
@endfor

</div>

<p class="testimonial-text">

{{ website_strip_html($item['description'] ?? '') }}

</p>

<div class="author">

<img src="{{ website_pick_image($item['image_path'] ?? null, asset('images/user.png')) }}">

<div>

<h5>{{ $item['name'] ?? 'Anonymous' }}</h5>

<small>{{ $item['designation'] ?? $item['role'] ?? ($item['type']['name'] ?? ($item['city'] ?? '')) }}</small>

</div>

</div>

</div>

</div>
@empty
<div class="col-12 text-center text-muted py-4">No testimonials available at the moment.</div>
@endforelse

</div>

</div>

</section>
@endsection
