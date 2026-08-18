@extends('admin.layouts.app')
@section('content')
@php
    $d = is_array($details ?? null) ? (object) $details : ($details ?? (object) []);
    $formatDate = fn ($value) => !empty($value) ? \Carbon\Carbon::parse($value)->format('D, M d Y, H:i:s') : '—';
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Cause Category Details</h4>
        <a href="{{ url('admin/master/cause-category/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">Details</h5>
                    <hr>

                    <div class="d-flex flex-wrap gap-3 py-3 border-bottom">
                        <div class="fw-medium" style="min-width:200px;">Name:</div>
                        <div>{{ $d->name ?? '—' }}</div>
                    </div>

                    <div class="d-flex flex-wrap gap-3 py-3 border-bottom">
                        <div class="fw-medium" style="min-width:200px;">Status:</div>
                        <div>{{ ($d->status ?? '') == 1 ? 'Active' : 'Inactive' }}</div>
                    </div>

                    @if (!empty($d->created_at))
                        <div class="d-flex flex-wrap gap-3 py-3 border-bottom">
                            <div class="fw-medium" style="min-width:200px;">Created:</div>
                            <div>{{ $formatDate($d->created_at) }}</div>
                        </div>
                    @endif

                    @if (!empty($d->updated_at))
                        <div class="d-flex flex-wrap gap-3 py-3">
                            <div class="fw-medium" style="min-width:200px;">Updated:</div>
                            <div>{{ $formatDate($d->updated_at) }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
