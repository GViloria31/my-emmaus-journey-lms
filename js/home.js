$(document).ready(function() {
    $('.menu-item').click(function() {
        var page = $(this).data('page');
        $('#dashboard').load(page, function(response, status, xhr) {
            if (status === "success") {
                if (page === "course_content.php") {
                    $.ajax({
                        url: 'additional_content.php',
                        method: 'GET',
                        success: function(data) {
                            $('#dashboard').append(data);
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error("Error loading additional content: " + textStatus);
                        }
                    });
                }
            } else {
                console.error("Error loading page: " + xhr.status + " " + xhr.statusText);
            }
        });
    });

    $('.crud-button').click(function() {
        var page = $(this).data('page');
        $('#crud-content').load(page, function(response, status, xhr) {
            if (status === "success") {
                $('#crud-form').submit(function(e) {
                    e.preventDefault();
                    var formData = $(this).serialize();
                    $.ajax({
                        url: page.replace('.php', '_submit.php'),
                        method: 'POST',
                        data: formData,
                        success: function(data) {
                            $('#crud-content').html(data);
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error("Error performing action: " + textStatus);
                        }
                    });
                });
            } else {
                console.error("Error loading CRUD content: " + xhr.status + " " + xhr.statusText);
            }
        });
    });
});

$(document).ready(function() {
    $('.menu-item').click(function() {
        var page = $(this).data('page');
        $('#dashboard').load(page, function(response, status, xhr) {
            if (status !== "success") {
                console.error("Error loading page: " + xhr.status + " " + xhr.statusText);
            }
        });
    });

    
});