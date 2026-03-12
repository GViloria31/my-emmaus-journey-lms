<?php
require '../../../reg/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Lesson Script</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <form id="script-select-form">
            <div class="input-group mb-3">
                <label class="input-group-text" for="courseSelect">Select Course</label>
                <select class="form-select" id="courseSelect" name="courseID" required>
                    <option value="">Select a course</option>
                    <?php 
                    // Fetch courses from the database
                    $pdo = new PDO($dsn, $user, $pass);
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
        
        <!-- Container for dynamically loaded update form -->
        <div id="scriptFormContainer"></div>
    </div>

    <script>
        $(document).ready(function() {
			var button = document.getElementById('confirmButton')
            // Fetch lessons based on course selection
            $('#courseSelect').on('change', function() {
                var courseID = $(this).val();
                if (courseID) {
                    $.ajax({
                        url: 'includes/fetch_lessons.php',
                        type: 'POST',
                        data: { courseID: courseID },
                        success: function(data) {
                            $('#lessonSelect').html(data);
                        }
                    });
                } else {
                    $('#lessonSelect').html('<option value="">Select a lesson</option>');
                }
            });

            // Load the form for updating the script using AJAX
            $('#confirmButton').on('click', function() {
                var lessonID = $('#lessonSelect').val();
                if (lessonID) {
                    $.ajax({
                        url: 'includes/update_script_form.php',
                        type: 'GET',
                        data: { lessonID: lessonID },
                        success: function(response) {
                            $('#scriptFormContainer').html(response);  // Load the update form dynamically
							button.style.display="none";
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
