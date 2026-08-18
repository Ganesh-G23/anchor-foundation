@extends('layouts.website')

@section('content')
@php
    $mapSrc = 'https://www.google.com/maps?q=Mumbai&output=embed';
    if (!empty($info['latitude']) && !empty($info['longitude'])) {
        $mapSrc = 'https://www.google.com/maps?q=' . $info['latitude'] . ',' . $info['longitude'] . '&output=embed';
    } elseif (!empty($info['address'])) {
        $mapSrc = 'https://www.google.com/maps?q=' . urlencode($info['address']) . '&output=embed';
    }
    $socials = website_social_urls($websiteSettings ?? [], $info);
@endphp
@include('partials.inner-hero', ['heroTitle' => 'Contact Us'])

<section class="anchor-contact-section py-5">

<div class="container">

<div class="text-center mb-5">

<span class="anchor-contact-subtitle">
Contact Us
</span>

<h2 class="anchor-contact-title">
Let's Make A Difference Together
</h2>

<p class="anchor-contact-desc">
We're here to answer your questions, support your initiatives, and help you connect with The Anchor Foundation.
</p>

</div>

<div class="row g-5">

<!-- Contact Form -->

<div class="col-lg-7">

<div class="anchor-contact-form-box">

<h4 class="mb-4">
Send Us a Message
</h4>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if($errors->any())
<div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('website.contact.store') }}">
@csrf

<div class="row">

<div class="col-md-6 mb-4">

<input type="text" name="name" value="{{ old('name') }}" class="form-control anchor-input" placeholder="Your Name" required>

</div>

<div class="col-md-6 mb-4">

<input type="email" name="email" value="{{ old('email') }}" class="form-control anchor-input" placeholder="Email Address" required>

</div>

<div class="col-md-6 mb-4">

<input type="text" name="phone" value="{{ old('phone') }}" class="form-control anchor-input" placeholder="Phone Number" required>

</div>

<div class="col-md-6 mb-4">

<input type="text" name="subject" value="{{ old('subject') }}" class="form-control anchor-input" placeholder="Subject">

</div>

<div class="col-12 mb-4">

<textarea name="message" class="form-control anchor-input anchor-textarea" rows="6" placeholder="Write your message..." required>{{ old('message') }}</textarea>

</div>

<div class="col-12">

<button class="anchor-send-btn" type="submit">

<i class="fa-solid fa-paper-plane"></i>

Send Message

</button>

</div>
</div>
</form>

</div>

</div>

<!-- Contact Info -->

<div class="col-lg-5">

<div class="anchor-contact-card">

<div class="anchor-contact-item">

<div class="anchor-contact-icon">

<i class="fa-solid fa-location-dot ms-2"></i>

</div>

<div>

<h5>Office Address</h5>

<p>
{{ $info['address'] ?? '' }}
</p>

</div>

</div>

<div class="anchor-contact-item">

<div class="anchor-contact-icon">

<i class="fa-solid fa-phone"></i>

</div>

<div>

<h5>Phone</h5>

<p>
{{ $info['mobile'] ?? $info['phone'] ?? '' }}
</p>

</div>

</div>

<div class="anchor-contact-item">

<div class="anchor-contact-icon">

<i class="fa-solid fa-envelope"></i>

</div>

<div>

<h5>Email</h5>

<p>
{{ $info['email'] ?? '' }}
</p>

</div>

</div>

<div class="anchor-contact-item">

<div class="anchor-contact-icon">

<i class="fa-solid fa-clock"></i>

</div>

<div>

<h5>Working Hours</h5>

<p>
{{ $info['working_hours'] ?? $info['working_hour'] ?? $info['hours'] ?? '-' }}
</p>

</div>

</div>

<div class="anchor-social-links">

<a href="{{ $socials['facebook'] ?: '#' }}"><i class="fab fa-facebook-f"></i></a>

<a href="{{ $socials['instagram'] ?: '#' }}"><i class="fab fa-instagram"></i></a>

<a href="{{ $socials['linkedin'] ?: '#' }}"><i class="fab fa-linkedin-in"></i></a>

<a href="{{ $socials['youtube'] ?: '#' }}"><i class="fab fa-youtube"></i></a>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- MAP -->

<section class="anchor-map-section">

<iframe
src="{{ $mapSrc }}"
allowfullscreen=""
loading="lazy">
</iframe>

</section>
@endsection
