<?php
require('../../reg/config.php'); // Include your database connection
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Course and Lesson</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>UPDATE COURSE AND LESSONS</h2>
    <form action="">
        <div class="input-group mb-3">
            <label class="input-group-text" for="updateSelect">Update</label>
            <select class="form-select" id="updateSelect" name="update_name" required>
                <option value="">Select update</option>
                <option value="pages/crud/update/update_course_detail.php">Course Details</option>
                <option value="pages/crud/update/update_lesson_detail.php">Lesson Details</option>
                <option value="pages/crud/update/update_video_detail.php">Video Details</option>
                <option value="pages/crud/update/update_manuscript.php">Manuscript</option>
                <option value="includes/reorder_lesson.php">Re Order Lessons</option>
                <option value="includes/update_assessment.php">Assessment</option>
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
