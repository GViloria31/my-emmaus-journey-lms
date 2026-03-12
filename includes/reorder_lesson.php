<?php
require('../reg/config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reorder Lessons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
</head>
<body>
<div class="container">
    <h2>Select Course to Re Order Lesson</h2>
    <div class="input-group mb-3">
        <label class="input-group-text" for="courseSelect">Select Course</label>
        <select class="form-select" id="courseSelect" name="course_name">
            <option value="">Select a course</option>
            <?php
            $pdo = new PDO($dsn, $user, $pass);
            $stmt = $pdo->query("SELECT courseID, courseName FROM courses");
            $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($courses as $course): ?>
                <option value="<?= htmlspecialchars($course['courseID']) ?>"><?= htmlspecialchars($course['courseName']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button id="confirmBtn" class="btn btn-primary">Confirm</button>

    <h3>Lessons</h3>
    <ul id="lessonList" class="list-group"></ul>
    <button id="saveOrderBtn" class="btn btn-success" style="display: none;">Save Order</button>
</div>

<script>
    $(document).ready(function() {
        $('#confirmBtn').click(function() {
            var selectedCourseId = $('#courseSelect').val();
            if (selectedCourseId) {
                $.ajax({
                    url: 'includes/get_lessons.php',  // Ensure this path is correct
                    method: 'POST',
                    data: { courseID: selectedCourseId },
                    success: function(response) {
                        $('#lessonList').html(response);
                        $('#saveOrderBtn').show();  // Show save button

                        // Initialize Sortable.js
                        new Sortable(document.getElementById('lessonList'), {
                            animation: 150,
                            onEnd: function(evt) {
                                console.log('New order: ', evt);
                            }
                        });
                    },
                    error: function() {
                        alert('Error loading lessons');
                    }
                });
            } else {
                alert('Please select a course');
            }
        });

        // Save order functionality
        $('#saveOrderBtn').click(function() {
            var lessonOrder = [];
            $('#lessonList li').each(function() {
                lessonOrder.push($(this).data('id'));  // Assuming each li has data-id attribute set to lesson ID
            });

            // AJAX call to save the order
            $.ajax({
                url: 'includes/save_order.php',  // Create this script to handle saving order
                method: 'POST',
                data: { order: lessonOrder },
                success: function() {
                    alert('Order saved successfully!');
                },
                error: function() {
                    alert('Error saving order');
                }
            });
        });
    });
</script>
</body>
</html>
