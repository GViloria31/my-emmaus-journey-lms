<?php
require('../../reg/config.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>DELETE COURSE AND LESSONS</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
	<h2>DELETE COURSE AND LESSONS</h2>
    <form action="">
        <div class="input-group mb-3">
            <label class="input-group-text" for="updateSelect">Delete</label>
            <select class="form-select" id="updateSelect" name="update_name" required>
                <option value="">Select Delete</option>
                <option value="pages/crud/delete/delete_course_detail.php">Course </option>
                <option value="pages/crud/delete/delete_lesson_detail.php">Lesson </option>
                <option value="includes/del.php">Assessment </option>
            </select>
        </div>
    </form>
    <div class="container mt-4" id="update-dashboard">
        <!-- Dynamic content will be loaded here -->
        <div class="text-center my-4">
		
        </div>
    </div>

    <script>
    $(document).ready(function() {
        $('#updateSelect').change(function() {
            var page = $(this).val();
            if (page) {
                $('#update-dashboard').load(page, function(response, status, xhr) {
                    if (status == "error") {
                        $('#update-dashboard').html('<div class="alert alert-danger">Error loading page: ' + xhr.status + " " + xhr.statusText + '</div>');
                    }
                });
            }
        });
    });
    </script>
</body>
</html>
