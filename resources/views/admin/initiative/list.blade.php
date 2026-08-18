@extends('admin.layouts.app')
@section('content')
@php
    $rows = $rows ?? [];
    $filters = $filters ?? [];
    $page = (int) ($pagination['page'] ?? 1);
    $perPage = (int) ($pagination['per_page'] ?? 12);
    $total = (int) ($pagination['total'] ?? count($rows));
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Initiatives</h4>
        <a href="{{ url('admin/initiatives/add') }}" class="btn btn-primary btn-sm">
            <i class="icon-base ti tabler-plus me-1"></i> Add
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ url('admin/initiatives/list') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search Name, Description"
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
                    <a href="{{ url('admin/initiatives/list') }}" class="btn btn-label-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="col-12 ajax-msg"></div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Image</th>
                            <th>Created At</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $index => $row)
                            @php
                                $row = (array) $row;
                                $imagePath = $row['image_path'] ?? '';
                                if (empty($imagePath) && !empty($row['image'])) {
                                    $imagePath = asset('storage/uploads/ourinitiatives/' . $row['image']);
                                }
                                $createdAt = $row['created_at'] ?? '';
                            @endphp
                            <tr>
                                <td>{{ ($page - 1) * $perPage + $index + 1 }}</td>
                                <td>
                                    @if (!empty($row['id']))
                                        <a href="{{ url('admin/initiatives/edit/' . $row['id']) }}" class="fw-semibold text-heading">
                                            {{ $row['title'] ?? '—' }}
                                        </a>
                                    @else
                                        {{ $row['title'] ?? '—' }}
                                    @endif
                                </td>
                                <td>
                                    @if (!empty($imagePath))
                                        <img src="{{ $imagePath }}" alt="{{ $row['title'] ?? 'Initiative' }}" width="50" height="50" class="rounded object-fit-cover">
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if (!empty($createdAt))
                                        {{ \Carbon\Carbon::parse($createdAt)->format('d/m/Y h:i A') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>@include('admin.partials.status-badge', ['status' => $row['status'] ?? ''])</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon btn-label-secondary" data-bs-toggle="dropdown">
                                            <i class="icon-base ti tabler-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            @if (!empty($row['id']))
                                                <li>
                                                    <a class="dropdown-item" href="{{ url('admin/initiatives/edit/' . $row['id']) }}">Edit</a>
                                                </li>
                                                <li>
                                                    <button type="button" class="dropdown-item text-danger btn-delete"
                                                        data-url="{{ url('admin/initiatives/delete/' . $row['id']) }}">Delete</button>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No data found</td></tr>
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
        </div>
    </div>
</div>
@endsection
@section('scripts')
@include('admin.partials.delete-script')
@endsection
