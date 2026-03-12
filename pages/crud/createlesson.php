<?php
session_start();
require('../../reg/config.php');

// Check if user is authenticated
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve courses (including courseID)
    $stmt = $pdo->query("SELECT courseID, courseName FROM courses");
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
    <title>Create New Lesson</title>
</head>

<body>
<div class="container">
    <h2>Create New Lesson</h2>
    <form id="lesson-form" method="post" enctype="multipart/form-data">
        <div class="input-group mb-3">
            <label class="input-group-text" for="courseSelect">Course</label>
            <select class="form-select" id="courseSelect" name="course_name" required>
                <option value="">Select a course</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?= htmlspecialchars($course['courseID']) ?>" data-name="<?= htmlspecialchars($course['courseName']) ?>">
                        <?= htmlspecialchars($course['courseName']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="lessonName" class="form-label">Lesson Name</label>
            <input type="text" class="form-control" id="lessonName" name="lesson_name" required>
        </div>
        <div class="mb-3">
            <label for="videoFile" class="form-label">MP4 Video Upload</label>
            <input class="form-control" type="file" id="videoFile" name="video_file" accept="video/mp4" required>
        </div>
        <div class="mb-3">
            <label for="textFile" class="form-label">Text File Upload</label>
            <input class="form-control" type="file" id="textFile" name="text_file" accept="text/plain" required>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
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
                Lesson added successfully!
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
document.getElementById('lesson-form').addEventListener('submit', function(event) {
    event.preventDefault();

    const formData = new FormData(this);

    // Get the selected courseID from the dropdown
    const courseSelect = document.getElementById('courseSelect');
    const selectedOption = courseSelect.options[courseSelect.selectedIndex];
    const courseID = selectedOption.value;  // Fetch courseID from the value of selected option

    // Append the courseID to the formData
    formData.append('course_id', courseID);

    fetch('includes/add_lesson.php', {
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
