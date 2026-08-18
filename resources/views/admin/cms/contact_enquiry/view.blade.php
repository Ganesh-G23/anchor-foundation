@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $phone = $d->phone ?? $d->mobile ?? null;
    $createdAt = !empty($d->created_at) ? date('D, M d Y, H:i:s', strtotime($d->created_at)) : null;
    $updatedAt = !empty($d->updated_at) ? date('D, M d Y, H:i:s', strtotime($d->updated_at)) : null;
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Contact Enquiry Details</h4>
        <a href="{{ url('admin/cms/contact-enquiry/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Enquiry Information</h5>
                </div>
                <div class="card-body p-0">
                    <div class="d-flex border-bottom px-3 py-3">
                        <div class="text-muted fw-medium" style="min-width:200px;">Name:</div>
                        <div>{{ $d->name ?? '—' }}</div>
                    </div>
                    <div class="d-flex border-bottom px-3 py-3">
                        <div class="text-muted fw-medium" style="min-width:200px;">Email:</div>
                        <div>
                            @if (!empty($d->email))
                                <a href="mailto:{{ $d->email }}" class="text-primary">{{ $d->email }}</a>
                            @else
                                —
                            @endif
                        </div>
                    </div>
                    <div class="d-flex border-bottom px-3 py-3">
                        <div class="text-muted fw-medium" style="min-width:200px;">Phone:</div>
                        <div>
                            @if (!empty($phone))
                                <a href="tel:{{ $phone }}" class="text-primary">{{ $phone }}</a>
                            @else
                                —
                            @endif
                        </div>
                    </div>
                    <div class="d-flex border-bottom px-3 py-3">
                        <div class="text-muted fw-medium" style="min-width:200px;">Message:</div>
                        <div class="flex-grow-1" style="white-space:pre-wrap;">{{ $d->message ?? '—' }}</div>
                    </div>
                    @if ($createdAt)
                        <div class="d-flex border-bottom px-3 py-3">
                            <div class="text-muted fw-medium" style="min-width:200px;">Created At:</div>
                            <div>{{ $createdAt }}</div>
                        </div>
                    @endif
                    @if ($updatedAt)
                        <div class="d-flex px-3 py-3">
                            <div class="text-muted fw-medium" style="min-width:200px;">Updated At:</div>
                            <div>{{ $updatedAt }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
