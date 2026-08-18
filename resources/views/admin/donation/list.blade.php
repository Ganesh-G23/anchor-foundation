@extends('admin.layouts.app')
@section('content')
@php
    $rows = $rows ?? [];
    $filters = $filters ?? [];
    $page = (int) ($pagination['page'] ?? 1);
    $perPage = (int) ($pagination['per_page'] ?? 50);
    $total = (int) ($pagination['total'] ?? count($rows));
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Donation</h4>
        <a href="{{ url('admin/donation/create') }}" class="btn btn-primary btn-sm">
            <i class="icon-base ti tabler-plus me-1"></i> Create Offline Donation
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ url('admin/donation/list') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search Donor Name, Email, Phone"
                        value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Order Type</label>
                    <select name="order_type" class="form-select">
                        <option value="">All</option>
                        <option value="1" @selected(($filters['order_type'] ?? '') == '1')>Online</option>
                        <option value="2" @selected(($filters['order_type'] ?? '') == '2')>Offline</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="{{ url('admin/donation/list') }}" class="btn btn-label-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-heading">Total Donations</span>
                        <h4 class="mb-0 mt-1">₹{{ number_format((float) ($stack['total_amount'] ?? 0), 2) }}</h4>
                        <small class="text-muted">{{ number_format((int) ($stack['donation_count'] ?? 0)) }} donations</small>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-secondary">
                            <i class="icon-base ti tabler-calculator icon-26px"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Donation Number</th>
                            <th>Donor</th>
                            <th>Is Anonymous</th>
                            <th>Donation Type</th>
                            <th class="text-end">Amount</th>
                            <th>Order Type</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $index => $row)
                            @php
                                $row = (array) $row;
                                $typeId = (string) ($row['donation_type_id'] ?? '');
                                $donationType = ($donationTypeLabel ?? fn () => '—')($typeId);
                                $serial = $index + 1;
                            @endphp
                            <tr>
                                <td>{{ $serial }}</td>
                                <td>
                                    @if (!empty($row['id']))
                                        <a href="{{ url('admin/donation/view/' . $row['id']) }}" class="text-primary text-decoration-underline">{{ $row['donation_number'] ?? '—' }}</a>
                                    @else
                                        {{ $row['donation_number'] ?? '—' }}
                                    @endif
                                </td>
                                <td>
                                    @if (!empty($row['id']))
                                        <a href="{{ url('admin/donation/view/' . $row['id']) }}" class="text-body text-decoration-underline">
                                            <div class="fw-medium">{{ $row['donor_name'] ?? '—' }}</div>
                                        </a>
                                    @else
                                        <div class="fw-medium">{{ $row['donor_name'] ?? '—' }}</div>
                                    @endif
                                    <small class="text-muted">{{ $row['donor_email'] ?? '—' }}</small>
                                </td>
                                <td>{{ !empty($row['is_anonymous']) ? 'Yes' : 'No' }}</td>
                                <td>{{ $donationType }}</td>
                                <td class="text-end">₹ {{ number_format((float) ($row['donation_amount'] ?? 0), 2) }}</td>
                                <td>{{ ($row['order_type'] ?? '') == 1 ? 'Online' : (($row['order_type'] ?? '') == 2 ? 'Offline' : '—') }}</td>
                                <td>{{ !empty($row['created_at']) ? \Carbon\Carbon::parse($row['created_at'])->format('d/m/Y h:i A') : '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">No data found</td></tr>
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
