@extends('admin.layouts.app')

@section('content')
@php
    $rows = $rows ?? [];
    $filters = $filters ?? [];
    $page = (int) ($pagination['page'] ?? 1);
    $perPage = (int) ($pagination['per_page'] ?? 25);
    $total = (int) ($pagination['total'] ?? count($rows));
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Newsletter Subscribers</h4>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ url('admin/newsletter/list') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Search by email</label>
                    <input type="text" name="search" class="form-control" placeholder="Search email"
                        value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="{{ url('admin/newsletter/list') }}" class="btn btn-label-secondary">Reset</a>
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
                            <th>Email</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $index => $row)
                            @php $row = (array) $row; @endphp
                            <tr>
                                <td>{{ ($page - 1) * $perPage + $index + 1 }}</td>
                                <td>{{ $row['email'] ?? '—' }}</td>
                                <td>{{ !empty($row['created_at']) ? \Carbon\Carbon::parse($row['created_at'])->format('M d, Y h:i A') : '—' }}</td>
                                <td>
                                    @if (!empty($row['id']))
                                        <button type="button" class="btn btn-sm btn-icon btn-label-danger btn-delete"
                                            data-url="{{ url('admin/newsletter/delete/' . $row['id']) }}" title="Delete">
                                            <i class="icon-base ti tabler-trash"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No subscribers found</td></tr>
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
