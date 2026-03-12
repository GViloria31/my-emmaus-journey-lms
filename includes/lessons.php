<?php
session_start();
require('../reg/config.php');

// Check if user is authenticated
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$courseID = isset($_GET['course_id']) ? $_GET['course_id'] : ''; // Get course ID from the GET request

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve personID based on authenticated user's email
    $stmt = $pdo->prepare("SELECT personID FROM person WHERE email = :email");
    $stmt->execute(['email' => $_SESSION['email']]);
    $personID = $stmt->fetchColumn();

    if (!$personID) {
        throw new Exception('Person ID not found for the authenticated user.');
    }

    // Count total lessons in the course
    $totalLessonsStmt = $pdo->prepare("SELECT COUNT(*) FROM lesson WHERE courseID = :courseID");
    $totalLessonsStmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $totalLessonsStmt->execute();
    $totalLessons = $totalLessonsStmt->fetchColumn();

    // Count completed lessons for this user in the course
    $completedLessonsStmt = $pdo->prepare("SELECT COUNT(*) FROM progress WHERE personID = :personID AND lessonID IN (SELECT lessonID FROM lesson WHERE courseID = :courseID) AND completionStatus = 1");
    $completedLessonsStmt->bindParam(':personID', $personID, PDO::PARAM_INT);
    $completedLessonsStmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $completedLessonsStmt->execute();
    $completedLessons = $completedLessonsStmt->fetchColumn();

    // Check if all lessons are completed
    $isAssessmentUnlocked = ($completedLessons == $totalLessons);

    // Retrieve lessons
    $stmt = $pdo->prepare("SELECT lessonID, lessonName, lessonOrder FROM lesson WHERE courseID = :courseID ORDER BY lessonOrder ASC");
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $stmt->execute();
    $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retrieve assessments
    $assessmentStmt = $pdo->prepare("SELECT assessmentID, assessmentName FROM assessments WHERE courseID = :courseID");
    $assessmentStmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $assessmentStmt->execute();
    $assessments = $assessmentStmt->fetchAll(PDO::FETCH_ASSOC);

    // Check for certificate
    $certificateStmt = $pdo->prepare("SELECT filePath FROM certificates WHERE personID = :personID AND courseID = :courseID");
    $certificateStmt->bindParam(':personID', $personID, PDO::PARAM_INT);
    $certificateStmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $certificateStmt->execute();
    $certificate = $certificateStmt->fetchColumn();

} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
}
?>

<div class="row">
    <?php if (empty($lessons)): ?>
        <div class="col-12">
            <p>No lessons found.</p>
        </div>
    <?php else: ?>
        <?php foreach ($lessons as $lesson): ?>
            <div class="col-md-3 mb-2">
                <div class="card">
                    <img src="assets/pile.jpg" class="card-img-top" alt="Lesson Image">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($lesson['lessonName']) ?></h5>
                        <?php if ($lesson['lessonOrder'] <= $completedLessons + 1): ?>
                            <a href="includes/module.php?id=<?= urlencode($lesson['lessonID']) ?>" class="btn btn-primary">View Lesson</a>
                        <?php else: ?>
                            <button class="btn btn-secondary" disabled>Locked</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="row">
    <?php if (empty($assessments)): ?>
        <div class="col-12">
            <!-- No assessments available -->
        </div>
    <?php else: ?>
        <?php foreach ($assessments as $assessment): ?>
            <div class="col-md-3 mb-2">
                <div class="card">
                    <img src="assets/test.jpg" class="card-img-top" alt="Assessment Image">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($assessment['assessmentName']) ?></h5>
                        <?php if ($isAssessmentUnlocked): ?>
                            <a href="includes/assessmentpage.php?id=<?= urlencode($assessment['assessmentID']) ?>" class="btn btn-primary">View Assessment</a>
                        <?php else: ?>
                            <button class="btn btn-secondary" disabled>Locked</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Certificate Card with Download Button -->
<div class="row">
    <?php if ($certificate): ?>
        <div class="col-md-3 mb-2">
            <div class="card">
                <img src="assets/certer.jpg" class="card-img-top" alt="Certificate Image">
                <div class="card-body">
                    <h5 class="card-title">Certificate of Completion</h5>
                    <a href="includes/<?= htmlspecialchars($certificate) ?>" class="btn btn-success" target="_blank">View Certificate</a>
                    <a href="includes/download_certificate.php?personID=<?= urlencode($personID) ?>&courseID=<?= urlencode($courseID) ?>" class="btn btn-info">Download Certificate</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
