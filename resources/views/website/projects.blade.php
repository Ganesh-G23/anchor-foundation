@extends('layouts.website')

@section('content')
@include('partials.inner-hero', ['heroTitle' => $config['heroTitle']])

<section class="past-projects-sec py-5">
    <div class="container">

        <div class="section-title text-center mb-5">
            <span class="small-title">{{ $config['badgeLabel'] }}</span>
            <h2>{{ $config['sectionTitle'] }}</h2>
            <p>{{ $config['sectionDescription'] }}</p>
        </div>

        <div class="row g-4">

            @forelse($projects as $item)
            @php
                $status = website_project_status($item, $config['defaultStatus']);
                $progressWidth = in_array($status, ['Completed', 'Closed'], true) ? '100%' : '70%';
                $category = $item['category_name'] ?? $item['projectcategory']['name'] ?? $item['category']['name'] ?? $item['category'] ?? 'Project';
                $dateVal = $item['start_date'] ?? $item['created_at'] ?? $item['published_at'] ?? $item['date'] ?? null;
            @endphp
            <div class="col-lg-4 col-md-6">

                <div class="project-card">

                    <div class="project-image">

                        <img src="{{ website_pick_image($item['thambnail_image_path'] ?? null, $item['thumbnail_image_path'] ?? null, asset('images/comunity.jpg')) }}" class="img-fluid" alt="">

                        <span class="project-status">
                            {{ $status }}
                        </span>

                    </div>

                    <div class="project-content">

                        <div class="project-meta">

                            <span><i class="fa-regular fa-calendar"></i> {{ website_format_date($dateVal) }}</span>

                            <span><i class="fa-solid fa-folder-open"></i> {{ $category }}</span>

                        </div>

                        <h4>{{ $item['title'] ?? 'Project' }}</h4>

                        <p>
                            {{ website_excerpt($item['sub_title'] ?? $item['short_description'] ?? $item['description'] ?? '') }}
                        </p>

                        <div class="project-progress">

                            <div class="progress">

                                <div class="progress-bar" style="width:{{ $progressWidth }};">
                                    {{ $progressWidth }}
                                </div>

                            </div>

                        </div>

                        <a href="{{ !empty($item['slug']) ? route('website.project-details', $item['slug']) : ($type === 'current' ? route('website.current-projects') : route('website.past-projects')) }}" class="project-btn">
                            View Details
                            <i class="fa-solid fa-arrow-right"></i>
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
    </div>
</section>
@endsection
