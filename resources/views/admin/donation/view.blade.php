@extends('admin.layouts.app')
@section('content')
@php
    $d = is_array($details ?? null) ? (object) $details : ($details ?? (object) []);
    $donor = is_array($d->donor ?? null) ? (object) ($d->donor) : ($d->donor ?? null);
    $order = is_array($d->order ?? null) ? (object) ($d->order) : ($d->order ?? null);
    $isAnonymous = !empty($d->is_anonymous);
    $donationType = $donationTypeLabel ?? '—';
    $formatMoney = fn ($amount) => '₹' . number_format((float) ($amount ?? 0), 2);
    $formatDate = fn ($value) => !empty($value) ? \Carbon\Carbon::parse($value)->format('d M Y, h:i A') : '—';
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Donation Information</h4>
        <a href="{{ url('admin/donation/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-3 mb-2">
                <div class="col-md-6 fw-medium">Donor Name:</div>
                <div class="col-md-6">
                    {{ $isAnonymous ? 'Anonymous' : ($d->donor_name ?? $donor->donor_name ?? '—') }}
                </div>
            </div>

            @unless ($isAnonymous)
                <div class="row g-3 mb-2">
                    <div class="col-md-6 fw-medium">Donor Email:</div>
                    <div class="col-md-6">{{ $d->donor_email ?? $donor->donor_email ?? '—' }}</div>
                </div>

                <div class="row g-3 mb-2">
                    <div class="col-md-6 fw-medium">Donor Contact:</div>
                    <div class="col-md-6">{{ $d->donor_contact ?? $donor->donor_contact ?? '—' }}</div>
                </div>

                @if (!empty($donor?->address1))
                    <div class="row g-3 mb-2">
                        <div class="col-md-6 fw-medium">Address:</div>
                        <div class="col-md-6">
                            {{ trim(($donor->address1 ?? '') . (!empty($donor->address2) ? ', ' . $donor->address2 : '')) ?: '—' }}
                        </div>
                    </div>
                @endif

                @if (!empty($donor?->city))
                    <div class="row g-3 mb-2">
                        <div class="col-md-6 fw-medium">City:</div>
                        <div class="col-md-6">{{ $donor->city }}</div>
                    </div>
                @endif

                @if (!empty($donor?->state))
                    <div class="row g-3 mb-2">
                        <div class="col-md-6 fw-medium">State:</div>
                        <div class="col-md-6">{{ $donor->state }}</div>
                    </div>
                @endif

                @if (!empty($donor?->pincode))
                    <div class="row g-3 mb-2">
                        <div class="col-md-6 fw-medium">Pincode:</div>
                        <div class="col-md-6">{{ $donor->pincode }}</div>
                    </div>
                @endif

                @if (!empty($donor?->country))
                    <div class="row g-3 mb-2">
                        <div class="col-md-6 fw-medium">Country:</div>
                        <div class="col-md-6">{{ $donor->country }}</div>
                    </div>
                @endif
            @endunless

            <hr class="my-4">

            <div class="row g-3 mb-2">
                <div class="col-md-6 fw-medium">Is Anonymous:</div>
                <div class="col-md-6">{{ $isAnonymous ? 'Yes' : 'No' }}</div>
            </div>

            @if (!empty($donor?->created_at))
                <div class="row g-3 mb-2">
                    <div class="col-md-6 fw-medium">Created At:</div>
                    <div class="col-md-6">{{ $formatDate($donor->created_at) }}</div>
                </div>
            @endif

            <hr class="my-4">

            <div class="row g-3 mb-2">
                <div class="col-md-6 fw-medium">Donation Number:</div>
                <div class="col-md-6">{{ $d->donation_number ?? '—' }}</div>
            </div>

            <div class="row g-3 mb-2">
                <div class="col-md-6 fw-medium">Order Number:</div>
                <div class="col-md-6">{{ $order->order_number ?? '—' }}</div>
            </div>

            <div class="row g-3 mb-2">
                <div class="col-md-6 fw-medium">Order Type:</div>
                <div class="col-md-6">
                    {{ ($d->order_type ?? '') == 1 ? 'Online' : (($d->order_type ?? '') == 2 ? 'Offline' : '—') }}
                </div>
            </div>

            <div class="row g-3 mb-2">
                <div class="col-md-6 fw-medium">Donation Type:</div>
                <div class="col-md-6">{{ $donationType }}</div>
            </div>

            <div class="row g-3 mb-2">
                <div class="col-md-6 fw-medium">Donation Amount:</div>
                <div class="col-md-6">{{ $formatMoney($d->donation_amount ?? null) }}</div>
            </div>

            <div class="row g-3 mb-2">
                <div class="col-md-6 fw-medium">Payment Gateway Charges:</div>
                <div class="col-md-6">{{ $formatMoney($d->payment_gateway_charges ?? 0) }}</div>
            </div>

            <div class="row g-3 mb-2">
                <div class="col-md-6 fw-medium">Panel Charges:</div>
                <div class="col-md-6">{{ $formatMoney($d->panel_charges ?? 0) }}</div>
            </div>

            <div class="row g-3 mb-2">
                <div class="col-md-6 fw-medium">Total Amount:</div>
                <div class="col-md-6">{{ $formatMoney($d->total_amount ?? null) }}</div>
            </div>

            <hr class="my-4">

            <div class="row g-3 mb-2">
                <div class="col-md-6 fw-medium">Transaction ID:</div>
                <div class="col-md-6">{{ $order->transaction_id ?? '—' }}</div>
            </div>

            @if (!empty($d->comment) || !empty($order?->comment))
                <div class="row g-3 mb-2">
                    <div class="col-md-6 fw-medium">Comment:</div>
                    <div class="col-md-6">{{ $d->comment ?? $order->comment ?? '—' }}</div>
                </div>
            @endif

            <hr class="my-4">

            <div class="row g-3">
                <div class="col-md-6 fw-medium">Created At:</div>
                <div class="col-md-6">{{ $formatDate($d->created_at ?? null) }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
