@extends('layouts.website')

@section('content')
@include('partials.inner-hero', ['heroTitle' => 'Resources'])

<section class="resource-section py-5">

<div class="container">

<div class="text-center mb-5">
<span class="resource-subtitle">{{ $categoryName }}</span>
<h2 class="resource-title">Resources Library</h2>
<p class="resource-desc">
Browse brochures, reports, newsletters and important documents.
</p>
</div>

<div class="row g-4">

@forelse($resources as $item)
@php
    $file = $item['file_path'] ?? '#';
    $category = $item['download_category']['name'] ?? $item['category_name'] ?? $categoryName;
@endphp
<div class="col-lg-4 col-md-6">

<div class="resource-card">

<img src="{{ website_pick_image($item['image_path'] ?? null, asset('images/team.jpg')) }}" class="img-fluid" alt="">

<div class="resource-overlay">

<span class="resource-category">
{{ $category }}
</span>

<h4>{{ $item['title'] ?? 'Resource' }}</h4>

<p>
{{ website_strip_html($item['short_description'] ?? $item['description'] ?? $item['long_description'] ?? '') }}
</p>

<a href="{{ $file }}"
@if(!empty($item['file_path'])) download @endif
class="resource-download">

<i class="fa-solid fa-download"></i>

Download PDF

</a>

</div>

</div>

</div>
@empty
@endforelse

</div>

</div>

</section>
@endsection
