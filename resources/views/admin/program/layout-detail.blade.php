@extends('admin.layouts.app')

@section('content')
@php
    $program = $program ?? (object) [];
    $activeTab = $activeTab ?? 'overview';
    $programId = $program->id ?? '';
    $isActive = (string) ($program->status ?? '0') === '1';
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Program Details</h4>
        <a href="{{ url('admin/program/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-label-secondary">
                    <h5 class="mb-0">Program Information</h5>
                    <small class="text-muted">View and manage program details</small>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item">
                            <small class="text-muted d-block mb-1">Name</small>
                            <div>{{ $program->name ?? '—' }}</div>
                        </div>
                        <div class="list-group-item">
                            <small class="text-muted d-block mb-1">Playlist ID</small>
                            <div>{{ $program->playlist_id ?? '—' }}</div>
                        </div>
                        <div class="list-group-item">
                            <small class="text-muted d-block mb-1">Description</small>
                            <div class="text-muted">{!! $program->description ?: '—' !!}</div>
                        </div>
                        <div class="list-group-item">
                            <small class="text-muted d-block mb-1">Status</small>
                            @if ($isActive)
                                <span class="badge bg-label-success">Active</span>
                            @else
                                <span class="badge bg-label-secondary">Inactive</span>
                            @endif
                        </div>
                        @if (!empty($program->created_at))
                            <div class="list-group-item">
                                <small class="text-muted d-block mb-1">Created At</small>
                                <div>{{ \Carbon\Carbon::parse($program->created_at)->format('D, M d Y, H:i:s') }}</div>
                            </div>
                        @endif
                        @if (!empty($program->updated_at))
                            <div class="list-group-item">
                                <small class="text-muted d-block mb-1">Updated At</small>
                                <div>{{ \Carbon\Carbon::parse($program->updated_at)->format('D, M d Y, H:i:s') }}</div>
                            </div>
                        @endif
                    </div>
                </div>
                @if (!empty($program->image_path))
                    <div class="card-body border-top">
                        <img src="{{ $program->image_path }}" alt="{{ $program->name ?? 'Program' }}" class="img-fluid rounded border">
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header pb-0">
                    <ul class="nav nav-tabs card-header-tabs">
                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'overview' ? 'active' : '' }}"
                                href="{{ url('admin/program/detail/' . $programId) }}">Overview</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'videos' ? 'active' : '' }}"
                                href="{{ url('admin/program/detail/' . $programId . '/videos') }}">Videos</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    @yield('program_tab_content')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
