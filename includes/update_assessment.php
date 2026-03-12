<?php
session_start();
require('../reg/config.php');

// Check if user is authenticated
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve courses
    $stmt = $pdo->query("SELECT courseName FROM courses");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Assessment</title>
</head>
<body>
<div class="container mt-5">
    <h2>UPDATE ASSESSMENT</h2>
    <form id="update-assessment-form" method="post" action="includes/process_update_assessment.php">
        <div class="input-group mb-3">
            <label class="input-group-text" for="courseSelect">Course</label>
            <select class="form-select" id="courseSelect" name="course_name" required>
                <option value="">Select a course</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?= htmlspecialchars($course['courseName']) ?>"><?= htmlspecialchars($course['courseName']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Container for dynamically added question and answer input fields -->
        <div id="questions-container"></div>

        <button type="submit" class="btn btn-primary mt-3">Update Assessment</button>
    </form>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="successModalLabel">Success</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Assessment updated successfully!
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="goHomeBtn">Go to Home</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('courseSelect').addEventListener('change', function() {
    const courseName = this.value;
    const container = document.getElementById('questions-container');
    container.innerHTML = ''; // Clear previous input fields

    if (courseName) {
        // Fetch assessment questions based on selected course
        $.post('includes/fetch_assessment.php', { course_name: courseName }, function(data) {
            // Append received HTML directly into the container
            container.innerHTML = data;
        })
        .fail(function() {
            alert('Error fetching questions.');
        });
    }
});

document.getElementById('update-assessment-form').addEventListener('submit', function(event) {
    event.preventDefault();

    const formData = new FormData(this); // Collect all form data

    fetch('includes/process_update_assessment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        if (data === 'success') {
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();

            document.getElementById('goHomeBtn').addEventListener('click', function() {
                window.location.href = 'home.php';
            });
        } else {
            alert('Error: ' + data);
        }
    })
    .catch(error => alert('An error occurred: ' + error.message));
});
</script>
</body>
</html>
