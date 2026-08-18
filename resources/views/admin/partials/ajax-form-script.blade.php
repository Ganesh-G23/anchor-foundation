<script>
    $(document).on('submit', '#ajax-form', function(e) {
        e.preventDefault();
        clearAjaxErrors();
        const _this = $(this);
        const saveBtn = _this.find('.submit-button');
        saveBtn.prop('disabled', true).text('Saving...');
        $.post(_this.attr('action'), _this.serializeArray(), function(res) {
            saveBtn.prop('disabled', false).text('Save');
            processAjaxResponse(res, 1000, _this);
        }, 'json').fail(function() {
            saveBtn.prop('disabled', false).text('Save');
        });
    });
</script>
