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
    <h4 class="mb-4">Transaction</h4>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ url('admin/transaction/list') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control"
                        placeholder="Search Transaction ID, Donor Name, Email, Phone"
                        value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Payment Status</label>
                    <select name="payment_status" class="form-select">
                        <option value="">All</option>
                        <option value="0" @selected(($filters['payment_status'] ?? '') === '0')>Pending</option>
                        <option value="1" @selected(($filters['payment_status'] ?? '') === '1')>Success</option>
                        <option value="2" @selected(($filters['payment_status'] ?? '') === '2')>Failed</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="{{ url('admin/transaction/list') }}" class="btn btn-label-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Order Number</th>
                            <th>Payment ID</th>
                            <th class="text-end">Amount</th>
                            <th>Payment Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $index => $row)
                            @php $row = (array) $row; @endphp
                            <tr>
                                <td>{{ ($page - 1) * $perPage + $index + 1 }}</td>
                                <td>{{ $row['order_number'] ?? '—' }}</td>
                                <td>{{ $row['transaction_id'] ?? '—' }}</td>
                                <td class="text-end">₹{{ number_format((float) ($row['donation_amount'] ?? 0), 2) }}</td>
                                <td>@include('admin.partials.payment-status-badge', ['status' => $row['payment_status'] ?? ''])</td>
                                <td>{{ !empty($row['created_at']) ? \Carbon\Carbon::parse($row['created_at'])->format('d/m/Y h:i A') : '—' }}</td>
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
