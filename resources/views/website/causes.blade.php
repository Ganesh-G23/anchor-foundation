@extends('layouts.website')

@section('content')
@include('partials.inner-hero', [
    'heroTitle' => 'All Causes',
    'heroHeading' => 'ALL CAUSES',
])

<section class="anchor-causes-section py-5">
    <div class="container">

        <div class="anchor-causes-filter mb-4">
            <form method="get" action="{{ route('website.causes') }}" class="anchor-causes-filter-form">
                <select name="category_id" class="anchor-causes-category-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                    <option value="{{ $category['id'] ?? '' }}" @selected(($selectedCategoryId ?? 0) === (int) ($category['id'] ?? 0))>
                        {{ $category['name'] ?? 'Category' }}
                    </option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="row g-4">
            @forelse($causes as $item)
            @php
                $target = website_cause_target_amount($item);
                $raised = (float) ($item['raised_amount'] ?? 0);
                $progress = $target > 0 ? min(100, ($raised / $target) * 100) : 0;
                $categories = $item['cause_application_categories'] ?? [];
                $firstCategory = is_array($categories) && count($categories) ? ($categories[0]['cause_category']['name'] ?? null) : null;
                $category = $firstCategory ?? 'Cause';
                $detailHref = !empty($item['slug']) ? route('website.cause-details', $item['slug']) : route('website.causes');
            @endphp
            <div class="col-lg-4 col-md-6">
                <div class="anchor-cause-card">
                    <div class="anchor-cause-image">
                        <img src="{{ website_pick_image($item['primary_image_path'] ?? null, $item['photos_path'][0] ?? null, asset('images/comunity.jpg')) }}" class="img-fluid" alt="{{ $item['name'] ?? 'Cause' }}">
                        <span class="anchor-cause-category-badge">{{ $category }}</span>
                    </div>

                    <div class="anchor-cause-body">
                        <h4>{{ $item['name'] ?? 'Cause' }}</h4>
                        <p>{{ website_excerpt($item['short_description'] ?? $item['description'] ?? '') }}</p>

                        <div class="anchor-cause-progress">
                            <div class="anchor-cause-progress-bar" style="width: {{ $progress }}%;"></div>
                        </div>

                        <div class="anchor-cause-stats">
                            <div class="anchor-cause-stat">
                                <strong>₹ {{ number_format($target, 2) }}</strong>
                                <span>Goals</span>
                            </div>
                            <div class="anchor-cause-stat">
                                <strong>₹ {{ number_format($raised, 2) }}</strong>
                                <span>Raised</span>
                            </div>
                        </div>

                        <a href="{{ $detailHref }}" class="anchor-cause-donate-btn">Donate Now</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted mb-0">No causes available at the moment.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
