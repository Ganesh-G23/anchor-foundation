@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $modules = $modules ?? [];
    $permissionsByModule = $permissionsByModule ?? [];
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">Role</h4>
        <a href="{{ url('admin/role/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/role/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} Role</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="row g-4">
                            <div class="col-12 ajax-field">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $d->name ?? '') }}">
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
                    <div class="col-lg-8">
                        @include('admin.partials.permissions-table', [
                            'modules' => $modules,
                            'permissionsByModule' => $permissionsByModule,
                            'mode' => 'role',
                        ])
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary submit-button">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
@include('admin.partials.permissions-script')
<script>
    (function() {
        $(document).off('submit', '#ajax-form').on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            collectPermissionsPayload();
            clearAjaxErrors(this);
            const saveBtn = $(this).find('.submit-button');
            saveBtn.prop('disabled', true).text('Please wait...');

            $.post($(this).attr('action'), $(this).serializeArray(), function(res) {
                saveBtn.prop('disabled', false).text('Save');
                processAjaxResponse(res, 1000, $('#ajax-form'));
            }, 'json').fail(function() {
                saveBtn.prop('disabled', false).text('Save');
            });
        });
    })();
</script>
@endsection
