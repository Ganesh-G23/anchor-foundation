<script>
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    $(document).on('click', '.btn-delete', function() {
        if (!confirm('Are you sure you want to delete this record?')) {
            return;
        }
        const url = $(this).data('url');
        $.post(url, { _token: csrfToken }, function(res) {
            processAjaxResponse(res, 800);
        }, 'json');
    });
</script>
