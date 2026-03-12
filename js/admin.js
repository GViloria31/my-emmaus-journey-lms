$(document).ready(function() {
    $('.crud-button').click(function() {
        var page = $(this).data('page');
        $('#crud-content').load(page, function(response, status, xhr) {
            if (status == "error") {
                $('#crud-content').html('<div class="alert alert-danger">Error loading page: ' + xhr.status + " " + xhr.statusText + '</div>');
            }
        });
    });
});
