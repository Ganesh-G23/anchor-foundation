@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $createdAt = !empty($d->created_at) ? date('D, M d Y, H:i:s', strtotime($d->created_at)) : '—';
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">User Details</h4>
        <div class="d-flex gap-2">
            <a href="{{ url('admin/user/edit/' . ($d->id ?? '')) }}" class="btn btn-primary btn-sm">
                <i class="icon-base ti tabler-edit me-1"></i> Edit
            </a>
            <a href="{{ url('admin/user/list') }}" class="btn btn-label-secondary btn-sm">
                <i class="icon-base ti tabler-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Details</h5>
                </div>
                <div class="card-body p-0">
                    <div class="d-flex border-bottom px-3 py-3">
                        <div class="text-muted" style="min-width:200px;">Name:</div>
                        <div>{{ $d->name ?? '—' }}</div>
                    </div>
                    <div class="d-flex border-bottom px-3 py-3">
                        <div class="text-muted" style="min-width:200px;">Phone:</div>
                        <div>{{ $d->phone ?? '—' }}</div>
                    </div>
                    <div class="d-flex border-bottom px-3 py-3">
                        <div class="text-muted" style="min-width:200px;">Email:</div>
                        <div>{{ $d->email ?? '—' }}</div>
                    </div>
                    <div class="d-flex px-3 py-3">
                        <div class="text-muted" style="min-width:200px;">Created:</div>
                        <div>{{ $createdAt }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
