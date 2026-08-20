@extends('layouts.website')

@section('content')
@php
    $homeInitiatives = !empty($initiatives) ? $initiatives : ($websiteSettings['home_slider_initiatives'] ?? []);
    $featuredInitiative = $homeInitiatives[0] ?? [];
    $secondInitiative = $homeInitiatives[1] ?? [];
    $galleryImage = data_get($homeInitiatives, '0.image_path') ?: ($featuredEvent['thumbnail_image_path'] ?? null);
    $banners = count($desktopBanners) ? $desktopBanners : $mobileBanners;
@endphp
<div class="top-banner-section">
  <div class="container">
	  <div id="carouselExampleIndicators" class="carousel slide">
  <!--<div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>-->
  <div class="carousel-inner">
    @forelse($banners as $index => $banner)
    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
      <img src="{{ $banner['file_path'] ?? $banner['file'] ?? asset('images/banner-1.jpg') }}" class="d-block w-100" alt="{{ $banner['label'] ?? '...' }}">
    </div>
    @empty
    <div class="carousel-item active">
      <img src="{{ asset('images/banner-1.jpg') }}" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('images/banner-2.jpg') }}" class="d-block w-100" alt="...">
    </div>
    @endforelse
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>



  </div>
</div>
<section class="events-section py-5">
  <div class="container">
    <div class="row g-4">

      <!-- Quick Fundraise -->
      <div class="col-lg-4"> <a href="{{ route('website.donation') }}" class="creative-card fundraise-card"> <img src="{{ asset('images/team.jpg') }}" alt="">
        <div class="card-content"> <span class="small-title"> Join Our Team </span>
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h4>Quick Fundraise</h4>
            </div>
            <span class="arrow"> → </span> </div>
        </div>
        </a> </div>

      <!-- Gallery -->
      <div class="col-lg-4"> <a href="{{ route('website.gallery') }}" class="creative-card gallery-card"> <img src="{{ website_pick_image($galleryImage, asset('images/tree.jpg')) }}" alt="">
        <div class="gallery-overlay">
          <div class="gallery-badge"> Gallery </div>
          <div class="gallery-btn"> View Photos → </div>
        </div>
        </a> </div>

      <!-- Donation -->
      <div class="col-lg-4">
        <div class="donation-card">
          <div class="icon-circle"> 💚 </div>
          <h2>₹30</h2>
          <h4>Donation Campaign</h4>
          <p> Every contribution makes a difference. </p>
          <a href="{{ route('website.donation') }}" class="btn btn-success rounded-pill px-4"> Donate Now </a> </div>
      </div>

      <!-- Large Event -->
      <div class="col-lg-7"> <a href="{{ !empty($featuredEvent['slug']) ? route('website.event-details', $featuredEvent['slug']) : route('website.events') }}" class="creative-card event-large"> <img src="{{ website_pick_image($featuredEvent['thumbnail_image_path'] ?? null, asset('images/comunity.jpg')) }}" alt="">
        <div class="event-content"> <span class="badge bg-success mb-3"> Upcoming Event </span>
          <h2> {{ $featuredEvent['title'] ?? 'In every community there are individuals who face challenges.' }} </h2>
          <p> {{ $featuredEvent['location'] ?? 'Khar Road' }} </p>
        </div>
        </a> </div>

      <!-- Right Side -->
      <div class="col-lg-5">
        <div class="row g-4">
          <div class="col-12"> <a href="{{ !empty($featuredInitiative['slug']) ? route('website.initiative-details', $featuredInitiative['slug']) : route('website.current-initiatives') }}" class="creative-card side-card"> <img src="{{ website_pick_image($featuredInitiative['image_path'] ?? null, asset('images/volunteers.jpg')) }}" alt="">
            <div class="side-content"> <span class="badge bg-success "> Initiative </span>
              <h5> {{ $featuredInitiative['title'] ?? 'Our volunteers play a vital role in every project.' }} </h5>
            </div>
            </a> </div>
          <div class="col-12"> <a href="{{ !empty($secondInitiative['slug']) ? route('website.initiative-details', $secondInitiative['slug']) : route('website.current-initiatives') }}" class="creative-card side-card"> <img src="{{ website_pick_image($secondInitiative['image_path'] ?? null, asset('images/volunteers.jpg')) }}" alt="">
            <div class="side-content"> <span class="badge bg-success "> Initiative </span>
              <h5> {{ $secondInitiative['title'] ?? 'Explore our latest community initiatives.' }} </h5>
            </div>
            </a> </div>
        </div>
      </div>
    </div>
  </div>
</section>



<section class="testimonial-section py-5 pt-0" >

<div class="container">

<div class="text-center mb-5">
    <h6 class="text-primary fw-bold">OUR TESTIMONIALS</h6>
    <h2 class="fw-bold">What They're Talking About Us</h2>
</div>

<div class="swiper testimonialSwiper">

<div class="swiper-wrapper">

@forelse($testimonials as $item)
<div class="swiper-slide">

<div class="testimonial-card">

<div class="quote-icon">
<i class="fas fa-quote-right"></i>
</div>

<div class="client">
<img src="{{ website_pick_image($item['image_path'] ?? null, asset('images/user.png')) }}">

<div class="client-info">
<h5 class="mb-0">{{ $item['name'] ?? 'Anonymous' }}</h5>
<span>{{ $item['city'] ?? $item['designation'] ?? '' }}</span>
</div>

</div>

<p>
{{ website_strip_html($item['description'] ?? '') }}
</p>

</div>

</div>
@empty
@endforelse

</div>



    <!-- Pagination -->
    <div class="swiper-pagination"></div>

</div>

</div>

</section>

<!-- ========================= -->
<!-- PARTNERS -->
<!-- ========================= -->

<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">
<h6 class="text-primary fw-bold">OUR PARTNERS</h6>
<h2 class="fw-bold">Trusted By Our Partners</h2>
</div>

<div class="swiper partnerSwiper" style="padding-bottom: 0px;">

<div class="swiper-wrapper">

@forelse($partners as $item)
<div class="swiper-slide">
<div class="partner-box">
<img src="{{ website_pick_image($item['logo_path'] ?? null, asset('images/partner.png')) }}" class="img-fluid">
</div>
</div>
@empty
<div class="swiper-slide">
<div class="partner-box">
<img src="{{ asset('images/partner.png') }}" class="img-fluid">
</div>
</div>
@endforelse

</div>

</div>

</div>

</section>


<section class="footer-cta">

    <div class="container">

        <div class="cta-box">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <span>Let's Make an Impact Together</span>

                    <h2>
                        Your Small Contribution Can Change <br>Someone's Life.
                    </h2>

                    <p>
                        Join The Anchor Foundation by donating, volunteering,
                        or partnering with us to create a better tomorrow.
                    </p>

                </div>

                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

                    <a href="{{ route('website.donation') }}" class="btn btn-primary me-2">
                        Donate Now
                    </a>

                    <a href="{{ route('website.contact') }}" class="btn btn-outline-primary">
                        Become Volunteer
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>
@endsection
