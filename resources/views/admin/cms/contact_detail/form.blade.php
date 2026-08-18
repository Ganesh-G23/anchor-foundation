@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Contact Detail</h4>
        <a href="{{ url('admin/cms/contact-detail/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/cms/contact-detail/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email', $d->email ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Mobile</label>
                                <input type="text" class="form-control" name="mobile" value="{{ old('mobile', $d->mobile ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="3">{{ old('address', $d->address ?? '') }}</textarea>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Latitude</label>
                                <input type="text" class="form-control" name="latitude" value="{{ old('latitude', $d->latitude ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-md-6 ajax-field">
                                <label class="form-label">Longitude</label>
                                <input type="text" class="form-control" name="longitude" value="{{ old('longitude', $d->longitude ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-12 ajax-field">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="1" @selected(old('status', (string) ($d->status ?? '1')) === '1')>Active</option>
                                    <option value="0" @selected(old('status', (string) ($d->status ?? '1')) === '0')>Inactive</option>
                                </select>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary submit-button mt-4">Save</button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
@include('admin.partials.ajax-form-script')
@endsection
