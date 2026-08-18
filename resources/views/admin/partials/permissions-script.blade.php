<script>
    (function() {
        const permissionFields = ['can_create', 'can_read', 'can_update', 'can_delete', 'can_import', 'can_export'];

        window.collectPermissionsPayload = function() {
            const permissions = [];
            const moduleIds = [];

            $('.perm-row').each(function() {
                const moduleId = parseInt($(this).data('module-id'), 10);
                if (!moduleId || moduleIds.includes(moduleId)) {
                    return;
                }
                moduleIds.push(moduleId);

                const permission = { module_id: moduleId };
                permissionFields.forEach(function(field) {
                    permission[field] = 0;
                });

                $(this).find('.perm-check:checked').each(function() {
                    const field = $(this).data('perm');
                    if (field) {
                        permission[field] = 1;
                    }
                });

                permissions.push(permission);
            });

            $('#permissions_payload').val(JSON.stringify(permissions));
            return permissions;
        };

        window.applyPermissionsToTable = function(permissions) {
            $('.perm-check').prop('checked', false);

            (permissions || []).forEach(function(permission) {
                const moduleId = permission.module_id;
                permissionFields.forEach(function(field) {
                    if (parseInt(permission[field], 10) === 1) {
                        $('.perm-check[data-module-id="' + moduleId + '"][data-perm="' + field + '"]').prop('checked', true);
                    }
                });
            });
        };

        $(document).on('submit', '#ajax-form', function() {
            if ($('#permissions_payload').length) {
                collectPermissionsPayload();
            }
        });
    })();
</script>
