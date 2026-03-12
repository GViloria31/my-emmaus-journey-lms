<?php
session_start();
require('../reg/config.php');

// Check if the user is authenticated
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

    // Retrieve personID based on the authenticated user's email
    $stmt = $pdo->prepare("SELECT personID FROM person WHERE email = :email");
    $stmt->execute(['email' => $_SESSION['email']]);
    $personID = $stmt->fetchColumn();

    if (!$personID) {
        throw new Exception('Person ID not found for the authenticated user.');
    }

    // Prepare the query to get lessons based on courseID and order them
    $stmt = $pdo->prepare("SELECT lessonID, lessonName, lessonOrder FROM lesson WHERE courseID = :courseID ORDER BY lessonOrder ASC");
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $stmt->execute();
    $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Prepare the query to get assessment based on courseID
    $stmt = $pdo->prepare("SELECT assessmentID, assessmentName FROM assessments WHERE courseID = :courseID");
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $stmt->execute();
    $assessments = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
        <?php
        foreach ($lessons as $lesson):
            $lessonID = $lesson['lessonID'];
            $lessonName = htmlspecialchars($lesson['lessonName']);
            ?>
            <div class="col-md-3 mb-2">
                <div class="card">
                    <img src="assets/pile.jpg" class="card-img-top" alt="Lesson Image">
                    <div class="card-body">
                        <h5 class="card-title"><?= $lessonName ?></h5>
                        <a style="float: right;" href="includes/module00.php?id=<?= urlencode($lessonID) ?>" class="btn btn-primary view-lesson-btn">View Lesson</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="row">
    <?php if (empty($assessments)): ?>
        <div class="col-12">
            <p>No assessments found.</p>
        </div>
    <?php else: ?>
        <?php
        foreach ($assessments as $assessment):
            $assessmentID = $assessment['assessmentID'];
            $assessmentName = htmlspecialchars($assessment['assessmentName']);
            ?>
            <div class="col-md-3 mb-2">
                <div class="card">
                    <img src="assets/pile.jpg" class="card-img-top" alt="Assessment Image">
                    <div class="card-body">
                        <h5 class="card-title"><?= $assessmentName ?></h5>
                        <a style="float: right;" href="includes/assessmentpage00.php?id=<?= urlencode($assessmentID) ?>" class="btn btn-primary view-assessment-btn">View Assessment</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
