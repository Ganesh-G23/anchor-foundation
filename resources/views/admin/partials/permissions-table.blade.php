@php
    $modules = $modules ?? [];
    $permissionsByModule = $permissionsByModule ?? [];
    $mode = $mode ?? 'role';
    $permissionFields = ['can_create', 'can_read', 'can_update', 'can_delete', 'can_import', 'can_export'];
    $permissionLabels = ['Can Create', 'Can Read', 'Can Update', 'Can Delete', 'Can Import', 'Can Export'];
@endphp
<div class="table-responsive">
    <table class="table table-bordered table-sm permissions-table" id="permissions-table">
        <thead>
            <tr>
                <th>Module</th>
                @foreach ($permissionLabels as $label)
                    <th class="text-center">{{ $label }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($modules as $module)
                @php
                    $module = (array) $module;
                    $moduleId = (int) ($module['id'] ?? 0);
                    $permission = (array) ($permissionsByModule[$moduleId] ?? []);
                @endphp
                @if ($moduleId)
                    <tr class="perm-row" data-module-id="{{ $moduleId }}">
                        <td>{{ $module['name'] ?? '—' }}</td>
                        @foreach ($permissionFields as $field)
                            @php
                                $moduleAllows = $mode === 'role' || !empty($module[$field]);
                                $checked = (int) ($permission[$field] ?? 0) === 1;
                            @endphp
                            <td class="text-center">
                                @if ($moduleAllows)
                                    <input type="checkbox"
                                        class="form-check-input perm-check"
                                        data-module-id="{{ $moduleId }}"
                                        data-perm="{{ $field }}"
                                        @checked($checked)>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</div>
<input type="hidden" name="permissions" id="permissions_payload" value="">
