<?php
// Database connection
require('../reg/config.php');

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch all courses to populate the dropdown
    $stmtCourses = $pdo->query("SELECT courseID, courseName FROM courses");
    $courses = $stmtCourses->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Delete Assessment and Questions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h2>Delete Assessment and Questions</h2>
        <div class="alert alert-info d-none" id="alertMessage"></div>
        <form id="deleteForm">
            <div class="input-group mb-3">
                <label class="input-group-text" for="courseSelect">Course</label>
                <select class="form-select" id="courseSelect" name="course_id" required>
                    <option value="">Select a course</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= htmlspecialchars($course['courseID']) ?>"><?= htmlspecialchars($course['courseName']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmModal">Delete Assessment and Questions</button>
        </form>
    </div>

    <!-- Modal Confirmation -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete assessments and questions for the selected course?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $('#confirmDelete').on('click', function() {
            var courseID = $('#courseSelect').val();
            if (courseID) {
                $.ajax({
                    url: 'includes/delete_assessment.php', // A separate PHP file to handle deletion
                    type: 'POST',
                    data: { course_id: courseID },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#alertMessage').text(response.message).removeClass('d-none').addClass('alert-success');
                            location.reload(); // Reload the page to update the course list
                        } else {
                            $('#alertMessage').text(response.message).removeClass('d-none').addClass('alert-danger');
                        }
                    },
                    error: function() {
                        $('#alertMessage').text('An error occurred while deleting the assessments and questions.')
                            .removeClass('d-none').addClass('alert-danger');
                    }
                });
            } else {
                alert('Please select a course to delete.');
            }
            $('#confirmModal').modal('hide'); // Hide the modal after the action
        });
    </script>
</body>
</html>
