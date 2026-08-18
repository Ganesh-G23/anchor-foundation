@extends('admin.layouts.app')

@section('content')
@php
    $d = $details ?? (object) [];
    $isEdit = !empty($d->id);
    $modules = $modules ?? [];
    $roles = $roles ?? [];
    $permissionsByModule = $permissionsByModule ?? [];
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0">User</h4>
        <a href="{{ url('admin/user/list') }}" class="btn btn-label-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back
        </a>
    </div>

    <form id="ajax-form" method="POST" action="{{ $formAction ?? url('admin/user/save') }}">
        @csrf
        @if ($isEdit)
            <input type="hidden" name="id" value="{{ $d->id }}">
        @endif
        <div class="col-12 ajax-msg"></div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ $isEdit ? 'Edit' : 'Add' }} User</h5>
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
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email', $d->email ?? '') }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-12 ajax-field">
                                <label class="form-label">Role</label>
                                <select class="form-select" name="role_id" id="user_role_id">
                                    <option value="">None</option>
                                    @foreach ($roles as $role)
                                        @php
                                            $roleId = (int) (is_array($role) ? ($role['id'] ?? 0) : ($role->id ?? 0));
                                            $roleName = is_array($role) ? ($role['name'] ?? '') : ($role->name ?? '');
                                        @endphp
                                        @if ($roleId)
                                            <option value="{{ $roleId }}" @selected((string) old('role_id', (string) ($d->role_id ?? '')) === (string) $roleId)>{{ $roleName }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <span class="ajax-error"></span>
                            </div>

                            @if (!$isEdit)
                                <div class="col-12 ajax-field">
                                    <label class="form-label">Password</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" class="form-control" name="password" id="user_password" placeholder="············">
                                        <span class="input-group-text cursor-pointer password-toggle">
                                            <i class="icon-base ti tabler-eye-off"></i>
                                        </span>
                                    </div>
                                    <span class="ajax-error"></span>
                                </div>
                            @endif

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
                            'mode' => 'user',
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
@include('admin.partials.ajax-form-script')
@include('admin.partials.permissions-script')
<script>
    (function() {
        const getRoleUrl = @json(url('admin/role/get'));

        $('#user_role_id').on('change', function() {
            const roleId = $(this).val();
            if (!roleId) {
                applyPermissionsToTable([]);
                return;
            }

            $.get(getRoleUrl + '/' + roleId, function(res) {
                if (res.success && res.data && res.data.permissions) {
                    applyPermissionsToTable(res.data.permissions);
                }
            }, 'json');
        });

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
