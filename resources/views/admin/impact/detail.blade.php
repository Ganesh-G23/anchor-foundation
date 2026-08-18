@extends('admin.layouts.app')

@section('content')
@php
    $d = $impact ?? (object) [];
    $donationTypeLabel = match ((int) ($d->donation_type_id ?? 0)) {
        1 => 'Cause',
        2 => 'Initiative',
        3 => 'Project',
        default => '—',
    };
    $beforeImagesPath = $d->before_images_path ?? [];
    $afterImagesPath = $d->after_images_path ?? [];
    $isPublished = (string) ($d->is_published ?? '0') === '1';
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Impact Details</h4>
        <div class="d-flex gap-2">
            <a href="{{ url('admin/impact/list') }}" class="btn btn-label-secondary btn-sm">
                <i class="icon-base ti tabler-arrow-left me-1"></i> Back
            </a>
            @if (!empty($d->id))
                <a href="{{ url('admin/impact/edit?id=' . $d->id) }}" class="btn btn-primary btn-sm">
                    <i class="icon-base ti tabler-edit me-1"></i> Edit
                </a>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Basic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Title</small>
                            <div class="fw-semibold">{{ $d->title ?? '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Donation Type</small>
                            <div>{{ $donationTypeLabel }}</div>
                        </div>
                        @if (!empty($d->amount))
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">Amount</small>
                                <div class="fw-semibold text-primary">₹ {{ number_format((float) $d->amount, 2) }}</div>
                            </div>
                        @endif
                        @if (!empty($d->location))
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">Location</small>
                                <div>{{ $d->location }}</div>
                            </div>
                        @endif
                        @if (!empty($d->publish_date))
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">Publish Date</small>
                                <div>{{ \Carbon\Carbon::parse($d->publish_date)->format('d M Y') }}</div>
                            </div>
                        @endif
                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Status</small>
                            @if ($isPublished)
                                <span class="badge bg-label-success">Published</span>
                            @else
                                <span class="badge bg-label-secondary">Draft</span>
                            @endif
                        </div>
                        @if (!empty($d->created_at))
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">Created At</small>
                                <div>{{ \Carbon\Carbon::parse($d->created_at)->format('d M Y, h:i A') }}</div>
                            </div>
                        @endif
                    </div>

                    @if (!empty($d->completion_pdf_url))
                        <div class="mt-4">
                            <a href="{{ $d->completion_pdf_url }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="icon-base ti tabler-download me-1"></i> Download PDF
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            @if (!empty($d->short_description))
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Short Description</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0 text-muted">{{ $d->short_description }}</p>
                    </div>
                </div>
            @endif

            @if (!empty($d->description))
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Description</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-muted">{!! $d->description !!}</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            @if (!empty($d->primary_image_path))
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Primary Image</h5>
                    </div>
                    <div class="card-body">
                        <img src="{{ $d->primary_image_path }}" alt="Primary" class="img-fluid rounded border">
                    </div>
                </div>
            @endif

            @if (!empty($beforeImagesPath))
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Before Images</h5>
                    </div>
                    <div class="card-body d-flex flex-wrap gap-2">
                        @foreach ($beforeImagesPath as $imageUrl)
                            <img src="{{ $imageUrl }}" alt="Before" style="height:80px;width:80px;object-fit:cover;" class="rounded border">
                        @endforeach
                    </div>
                </div>
            @endif

            @if (!empty($afterImagesPath))
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">After Images</h5>
                    </div>
                    <div class="card-body d-flex flex-wrap gap-2">
                        @foreach ($afterImagesPath as $imageUrl)
                            <img src="{{ $imageUrl }}" alt="After" style="height:80px;width:80px;object-fit:cover;" class="rounded border">
                        @endforeach
                    </div>
                </div>
            @endif

            @if (!empty($d->thankyou_video_path))
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Thank You Video</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ $d->thankyou_video_path }}" target="_blank" class="btn btn-sm btn-label-primary">Preview video</a>
                    </div>
                </div>
            @endif

            @if (!empty($d->feedback_video_path))
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Feedback Video</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ $d->feedback_video_path }}" target="_blank" class="btn btn-sm btn-label-primary">Preview video</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
