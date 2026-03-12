<?php
    require '../../../reg/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Lesson</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <form id="lesson-select-form">
            <div class="input-group mb-3">
                <label class="input-group-text" for="courseSelect">Select Course</label>
                <select class="form-select" id="courseSelect" name="courseID" required>
                    <option value="">Select a course</option>
                    <?php 
                    $pdo = new PDO($dsn, $user, $pass);  // Your existing PDO connection
                    $stmt = $pdo->query("SELECT courseID, courseName FROM courses");
                    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($courses as $course): ?>
                        <option value="<?= $course['courseID'] ?>"><?= htmlspecialchars($course['courseName']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="input-group mb-3">
                <label class="input-group-text" for="lessonSelect">Select Lesson</label>
                <select class="form-select" id="lessonSelect" name="lessonID" required>
                    <option value="">Select a lesson</option>
                </select>
            </div>

            <button type="button" id="confirmButton" class="btn btn-primary">Confirm</button>
        </form>
    </div>
        <!-- Div where the new form will be loaded -->
        <div id="lessonFormContainer"></div>
</div>

    <script>
        $(document).ready(function() {
			var button = document.getElementById('confirmButton')
            // Fetch lessons based on the course selection
            $('#courseSelect').on('change', function() {
                var courseID = $(this).val();
                if (courseID) {
                    $.ajax({
                        url: 'includes/fetch_lessons.php',  // Backend PHP to fetch lessons based on course
                        type: 'POST',
                        data: { courseID: courseID },
                        success: function(data) {
                            $('#lessonSelect').html(data);  // Update the lesson dropdown
                        // ...
                        }
                    });
                } else {
                    $('#lessonSelect').html('<option value="">Select a lesson</option>');
                }
            });

            // Redirect to the lesson update form on confirm
            $('#confirmButton').on('click', function() {
                var lessonID = $('#lessonSelect').val();
                if (lessonID) {
                    $.ajax({
                        url: 'includes/update_lesson_form.php',  // Load form for selected lesson
                        type: 'GET',
                        data: { lessonID: lessonID },
                        success: function(response) {
                            $('#lessonFormContainer').html(response);  // Load the form into the container
							button.style.display="none";
                        },
                        error: function() {
                            alert('Error loading form');
                        }
                    });
                } else {
                    alert('Please select a lesson.');
                }
            });
        });
    </script>
</body>
</html>
