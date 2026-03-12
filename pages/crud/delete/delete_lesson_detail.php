<?php
require('../../../reg/config.php');  // Adjust path if needed

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch courses from the database
    $stmt = $pdo->query("SELECT courseID, courseName FROM courses"); // Make sure your table name is correct
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo 'Database error: ' . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Lesson</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <form id="lesson-form" method="post" enctype="multipart/form-data">
            <div class="input-group mb-3">
                <label class="input-group-text" for="courseSelect">Course</label>
                <select class="form-select" id="courseSelect" name="course_id" required>
                    <option value="">Select a course</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= htmlspecialchars($course['courseID']) ?>"><?= htmlspecialchars($course['courseName']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group mb-3">
                <label class="input-group-text" for="lessonSelect">Lesson</label>
                <select class="form-select" id="lessonSelect" name="lesson_id" required>
                    <option value="">Select a lesson</option>
                    <!-- Lessons will be populated based on the selected course -->
                </select>
            </div>
            <button type="button" class="btn btn-danger" id="deleteLessonBtn" data-bs-toggle="modal" data-bs-target="#deleteLessonModal">Delete Lesson</button>
        </form>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="deleteLessonModal" tabindex="-1" aria-labelledby="deleteLessonModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteLessonModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this lesson?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteLesson">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        var lessonID; // Variable to store the lesson ID to delete

        // Populate lessons based on selected course
        $('#courseSelect').on('change', function() {
            var courseID = $(this).val();
            $('#lessonSelect').empty().append('<option value="">Select a lesson</option>'); // Clear previous lessons

            if (courseID) {
                $.ajax({
                    url: 'includes/fetch_lessons.php', // This will return lesson options based on the selected course
                    type: 'POST',
                    data: { courseID: courseID }, // Use 'courseID' as per your existing code
                    dataType: 'html', // Expecting HTML response for options
                    success: function(data) {
                        $('#lessonSelect').append(data); // Append the options directly to the lessonSelect
                    },
                    error: function() {
                        alert('An error occurred while fetching lessons.');
                    }
                });
            }
        });

        // Store lesson ID on button click
        $('#deleteLessonBtn').on('click', function() {
            lessonID = $('#lessonSelect').val(); // Get the selected lesson ID
        });

        // Handle deletion confirmation
        $('#confirmDeleteLesson').on('click', function() {
            if (lessonID) {
                $.ajax({
                    url: 'includes/delete_lesson.php', // A separate PHP file to handle lesson deletion
                    type: 'POST',
                    data: { lesson_id: lessonID },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            alert(response.message);
                            location.reload(); // Reload the page to update lesson list
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while deleting the lesson.');
                    }
                });
            } else {
                alert('Please select a lesson to delete.');
            }
            $('#deleteLessonModal').modal('hide'); // Hide the modal after the action
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
