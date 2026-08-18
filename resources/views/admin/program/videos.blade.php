@extends('admin.program.layout-detail')

@section('program_tab_content')
@php
    $rows = $rows ?? [];
    $filters = $filters ?? [];
    $page = (int) ($pagination['page'] ?? 1);
    $perPage = (int) ($pagination['per_page'] ?? 25);
    $total = (int) ($pagination['total'] ?? count($rows));
@endphp

<form method="GET" action="{{ url('admin/program/detail/' . ($program->id ?? '') . '/videos') }}" class="row g-3 align-items-end mb-4">
    <div class="col-md-4">
        <label class="form-label">Search</label>
        <input type="text" name="search" class="form-control" placeholder="Search Video"
            value="{{ $filters['search'] ?? '' }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="">All</option>
            <option value="1" @selected(($filters['status'] ?? '') === '1')>Active</option>
            <option value="0" @selected(($filters['status'] ?? '') === '0')>Inactive</option>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ url('admin/program/detail/' . ($program->id ?? '') . '/videos') }}" class="btn btn-label-secondary">Reset</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Video ID</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $row)
                @php
                    $row = (array) $row;
                    $isActive = (string) ($row['status'] ?? '0') === '1';
                @endphp
                <tr>
                    <td>{{ ($page - 1) * $perPage + $index + 1 }}</td>
                    <td>{{ $row['title'] ?? '—' }}</td>
                    <td>{{ $row['video_id'] ?? '—' }}</td>
                    <td>
                        @if ($isActive)
                            <span class="badge bg-label-success">Active</span>
                        @else
                            <span class="badge bg-label-secondary">Inactive</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No data found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($total > 0)
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
        <small class="text-muted">
            Showing {{ ($page - 1) * $perPage + 1 }}–{{ min($page * $perPage, $total) }} of {{ $total }}
        </small>
        @include('admin.partials.pagination', ['pagination' => $pagination ?? []])
    </div>
@endif
@endsection
