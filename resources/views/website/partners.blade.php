@extends('layouts.website')

@section('content')
@include('partials.inner-hero', ['heroTitle' => 'Our Partners'])

<section class="anchor-partners-section py-5">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-7 text-center">

                <span class="anchor-partner-subtitle">
                    Trusted Collaborations
                </span>

                <h2 class="anchor-partner-title">
                    Our Valued Partners
                </h2>

                <p class="anchor-partner-desc">
                    Together with our trusted partners, we are creating hope,
                    empowering communities, and making a meaningful impact in
                    the lives of cancer patients and their families.
                </p>

            </div>

        </div>

        <div class="row g-4 mt-2">

            @forelse($partners as $item)
            <div class="col-lg-3 col-md-4 col-6">

                <div class="anchor-partner-card">

                    <img src="{{ website_pick_image($item['logo_path'] ?? null, asset('images/partner.png')) }}" alt="" class="img-fluid">

                </div>

            </div>
            @empty
            @endforelse

        </div>

    </div>
</section>
@endsection
