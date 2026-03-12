<?php
require('../../../reg/config.php');  // Adjust path if needed

$pdo = new PDO($dsn, $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Deletion logic when request is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
    $courseID = $_POST['course_id'];

    try {
        $pdo->beginTransaction(); // Start transaction

        // Delete the course (ON DELETE CASCADE should handle lessons)
        $deleteCourse = $pdo->prepare('DELETE FROM courses WHERE courseID = :courseID');
        $deleteCourse->bindParam(':courseID', $courseID, PDO::PARAM_INT);

        if ($deleteCourse->execute()) {
            $pdo->commit();
            echo json_encode(['status' => 'success', 'message' => 'Course and its associated lessons have been deleted successfully.']);
        } else {
            $pdo->rollBack();
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete the course.']);
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course and Lessons</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <!-- Course selection form -->
        <form id="delete-course-form" method="post">
            <div class="input-group mb-3">
                <label class="input-group-text" for="courseSelect">Course</label>
                <select class="form-select" id="courseSelect" name="course_id" required>
                    <option value="">Select a course</option>
                    <!-- Populate with PHP -->
                    <?php
                    // Fetch courses from the database
                    $courses = $pdo->query('SELECT * FROM courses')->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($courses as $course): ?>
                        <option value="<?= htmlspecialchars($course['courseID']) ?>"><?= htmlspecialchars($course['courseName']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                Delete Course and Lessons
            </button>
        </form>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this course and all its lessons? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Handle the delete confirmation
        $('#confirmDelete').on('click', function() {
            var courseID = $('#courseSelect').val(); // Get the selected course ID

            if (courseID) {
                $.ajax({
                    url: 'pages/crud/delete/delete_course_detail.php', // Send the request to the current PHP file
                    type: 'POST',
                    data: { course_id: courseID },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            alert(response.message);
                            location.reload(); // Refresh the page after deletion
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while deleting the course.');
                    }
                });
            } else {
                alert('Please select a course.');
            }
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.1.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
