@extends('layouts.website')

@section('content')
@php
    $name = $founder['name'] ?? 'Kartik';
    $designation = $founder['designation'] ?? 'Founder';
@endphp
@include('partials.inner-hero', ['heroTitle' => 'Founder Message'])
<section class="founder-section py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5">
        <div class="founder-image"> <img src="{{ website_pick_image($founder['image_path'] ?? null, asset('images/kartik.jpg')) }}" class="img-fluid" alt="Founder">
          <div class="badge-box"> <span>{{ $designation }}</span>
            <h4>{{ $name }}</h4>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="founder-card">
          <h6 class="text-primary fw-semibold mb-2"> A Message From Our Founder </h6>
          <h2> Together We Can Anchor Hope </h2>
          @forelse(website_html_paragraphs($founder['description'] ?? '') as $paragraph)
            {!! $paragraph !!}
          @empty
          @endforelse
          <hr>
          <div class="row align-items-center">
            <div class="col-md-6">
              <h4 class="mb-1"> {{ $name }} </h4>
              <span class="designation"> {{ $designation }} </span> </div>
            <div class="col-md-6 text-md-end">
              <div class="contact">
                <div> <i class="fa fa-phone"></i> {{ $founder['phone'] ?? '' }} </div>
                <div> <i class="fa fa-envelope"></i> {{ $founder['email'] ?? '' }} </div>
              </div>
              <div class="social"> <a href="{{ $founder['facebook_url'] ?? '#' }}"><i class="fab fa-facebook-f"></i></a> <a href="{{ $founder['linkedin_url'] ?? '#' }}"><i class="fab fa-linkedin-in"></i></a> <a href="{{ $founder['instagram_url'] ?? '#' }}"><i class="fab fa-instagram"></i></a> <a href="{{ $founder['twitter_url'] ?? '#' }}"><i class="fab fa-x-twitter"></i></a> </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
