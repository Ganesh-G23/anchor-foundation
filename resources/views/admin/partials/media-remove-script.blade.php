<script>
(function() {
    if (window.__adminMediaRemoveBound) {
        return;
    }
    window.__adminMediaRemoveBound = true;

    window.renderMediaPreview = function(previewSelector, hiddenSelector, innerHtml) {
        var $preview = $(previewSelector);
        if (!$preview.length) {
            return;
        }

        $preview.html(
            '<div class="media-preview-wrap position-relative d-inline-block border rounded p-1">' +
                innerHtml +
                '<button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-media-item" ' +
                    'style="line-height:1;padding:2px 6px;" data-target="' + hiddenSelector + '" data-preview="' + previewSelector + '">×</button>' +
            '</div>'
        );
    };

    window.renderMediaImagePreview = function(previewSelector, hiddenSelector, src, alt, imgStyle) {
        renderMediaPreview(
            previewSelector,
            hiddenSelector,
            '<img src="' + src + '" alt="' + (alt || 'Preview') + '" style="' + (imgStyle || 'max-height:120px;') + '" class="rounded">'
        );
    };

    window.renderMediaLinkPreview = function(previewSelector, hiddenSelector, href, label) {
        renderMediaPreview(
            previewSelector,
            hiddenSelector,
            '<a href="' + href + '" target="_blank" class="btn btn-sm btn-label-primary">' + (label || 'View file') + '</a>'
        );
    };

    $(document).on('click', '.remove-gallery-item', function() {
        $(this).closest('.gallery-item').remove();
    });

    $(document).on('click', '.remove-media-item', function() {
        var target = $(this).data('target');
        var preview = $(this).data('preview');

        if (target) {
            $(target).val('');
        }
        if (preview) {
            $(preview).empty();
        }
    });
})();
</script>
