@extends('layouts.website')

@section('content')
@include('partials.inner-hero', ['heroTitle' => $config['heroTitle']])

<section class="anchor-initiative-section py-5">

    <div class="container">

        <!-- Heading -->

        <div class="row justify-content-center mb-5">

            <div class="col-lg-8 text-center">

                <span class="anchor-initiative-subtitle">
                    {{ $config['badgeLabel'] }}
                </span>

                <h2 class="anchor-initiative-title">
                    {{ $config['sectionTitle'] }}
                </h2>

                <p class="anchor-initiative-desc">
                    {{ $config['sectionDescription'] }}
                </p>

            </div>

        </div>

        <div class="row g-4">

            @forelse($initiatives as $item)
            @php
                $progress = min(100, max(0, (float) ($item['progress'] ?? $item['progress_percent'] ?? $item['completion_percent'] ?? $config['progressDefault'] ?? 0)));
                $category = $item['category_name'] ?? $item['category']['name'] ?? $item['category'] ?? $item['type'] ?? 'Initiative';
            @endphp
            <div class="col-lg-4 col-md-6">

                <div class="anchor-initiative-card">

                    <div class="anchor-initiative-image">

                        <img src="{{ website_pick_image($item['image_path'] ?? null, asset('images/comunity.jpg')) }}" class="img-fluid" alt="">

                        <span class="anchor-initiative-badge">
                            {{ $category }}
                        </span>

                    </div>

                    <div class="anchor-initiative-body">

                        <h4>
                            {{ $item['title'] ?? 'Initiative' }}
                        </h4>

                        <p>
                            {{ website_excerpt($item['short_description'] ?? $item['long_description'] ?? $item['description'] ?? '') }}
                        </p>

                        <div class="anchor-initiative-progress">

                            <div class="anchor-progress-bar" style="width: {{ $progress }}%;"></div>

                        </div>

                        <div class="anchor-initiative-counter">

                            <span><strong>{{ $item['project_count'] ?? 0 }}</strong> Projects</span>

                            <span><strong>{{ $item['activeimpact_count'] ?? $item['active_impact_count'] ?? 0 }}+</strong> Impacts</span>

                        </div>

                        <a href="{{ !empty($item['slug']) ? route('website.initiative-details', $item['slug']) : ($type === 'past' ? route('website.past-initiatives') : route('website.current-initiatives')) }}" class="anchor-initiative-btn">
                            Contribute Now
                        </a>

                    </div>

                </div>

            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">{{ $config['emptyMessage'] }}</p>
            </div>
            @endforelse

        </div>

        <!-- Bottom CTA -->

        <div class="row mt-5">

            <div class="col-lg-6 mb-4">

                <div class="anchor-help-box">

                    <h3>How You Can Help</h3>

                    <p>
                        Your support helps us expand our initiatives and reach
                        more families in need.
                    </p>

                    <a href="{{ route('website.donation') }}">Donate Now</a>

                </div>

            </div>

            <div class="col-lg-6 mb-4">

                <div class="anchor-help-box">

                    <h3>Partner With Us</h3>

                    <p>
                        Join hands with us to create a brighter future through
                        compassion and community action.
                    </p>

                    <a href="{{ route('website.contact') }}">Contact Us</a>

                </div>

            </div>

        </div>

    </div>
</section>
@endsection
