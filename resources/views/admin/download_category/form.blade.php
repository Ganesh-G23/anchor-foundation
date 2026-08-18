@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Download Category</h4>
        <a href="{{ url('admin/master/download-category/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Download Category</h5>
                </div>
                <div class="card-body">
                    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/master/download-category/save') }}">
                        @csrf
                        @if ($isEdit)
                            <input type="hidden" name="id" value="{{ $d->id }}">
                        @endif
                        <div class="col-12 ajax-msg"></div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name', $d->name ?? '') }}">
                            <span class="ajax-error"></span>
                        </div>

                        <div class="mb-4 ajax-field">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="1" @selected(old('status', (string) ($d->status ?? '1')) === '1')>Active</option>
                                <option value="0" @selected(old('status', (string) ($d->status ?? '1')) === '0')>Inactive</option>
                            </select>
                            <span class="ajax-error"></span>
                        </div>

                        <button type="submit" class="btn btn-primary submit-button">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@include('admin.partials.ajax-form-script')
@endsection
