<?php
/*     accounts

    user account
        user@gmail.com
        user123
    lecturer account
        lecturer@gmail.com
        lecturer123
    manager account
        manager@gmail.com
        manager123
    admin account
        admin@gmail.com
        admin123
*/


/*  progress front end
    
    move the registration form landscape.

*/

/*  progress map
    
    create table in database that can store path of the file restricted to mp4 and text file for transcript
    add the view function of all topics in the course menu
    add the view function of all lessons in the topic menu
    add the watch function of all video in the lesson menu and transcript

    -- add function in the lecturer menu that can add files, store it and record the path in the database
    -- add function in the lecturer and manager menu that can edit the files (reupload the video and transcript, edit the title)
*/


<?php
// Database connection
require('../reg/config.php');

$message = '';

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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
    $courseID = intval($_POST['course_id']);
    try {
        // Retrieve assessmentID(s) based on courseID
        $stmtAssessmentIDs = $pdo->prepare("SELECT assessmentID FROM assessments WHERE courseID = :courseID");
        $stmtAssessmentIDs->bindParam(':courseID', $courseID, PDO::PARAM_INT);
        $stmtAssessmentIDs->execute();
        $assessmentIDs = $stmtAssessmentIDs->fetchAll(PDO::FETCH_COLUMN);

        if ($assessmentIDs) {
            // Delete from questions table using assessmentIDs
            $stmtDeleteQuestions = $pdo->prepare("DELETE FROM questions WHERE assessmentID IN (" . implode(',', $assessmentIDs) . ")");
            $stmtDeleteQuestions->execute();
        }

        // Delete from assessments table based on courseID
        $stmtDeleteAssessments = $pdo->prepare("DELETE FROM assessments WHERE courseID = :courseID");
        $stmtDeleteAssessments->bindParam(':courseID', $courseID, PDO::PARAM_INT);

        if ($stmtDeleteAssessments->execute()) {
            $message = "Successfully deleted assessments and questions for the selected course.";
        } else {
            $message = "Error deleting assessments and questions. Please try again.";
        }
    } catch (PDOException $e) {
        $message = 'Database error: ' . $e->getMessage();
    }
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
        <?php if (!empty($message)): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form id="deleteForm" method="post">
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
                    <button type="submit" class="btn btn-danger" form="deleteForm">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
