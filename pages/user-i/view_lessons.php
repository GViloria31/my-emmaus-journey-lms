<?php
require('../../reg/config.php');

$courseID = isset($_GET['courseID']) ? $_GET['courseID'] : '';

if (!$courseID) {
    echo 'Invalid Course ID.';
    exit;
}

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve lessons for the given course
    $stmt = $pdo->prepare("SELECT lessonID, lessonName, lesson_detail FROM lessons WHERE courseID = :courseID");
    $stmt->execute(['courseID' => $courseID]);
    $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retrieve course name for display
    $stmt = $pdo->prepare("SELECT courseName FROM courses WHERE courseID = :courseID");
    $stmt->execute(['courseID' => $courseID]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        echo 'Invalid Course ID.';
        exit;
    }

} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
}
?>

<div class="text-center my-4">
    <h2><?= htmlspecialchars($course['courseName']) ?></h2>
</div>
<div class="row">
    <?php foreach ($lessons as $lesson): ?>
        <div class="col-md-3 mb-3">
            <div class="card">
                <img src="assets/sample-lesson-image.jpg" class="card-img-top" alt="Lesson Image">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($lesson['lessonName']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($lesson['lesson_detail']) ?></p>
                    <a href="#" class="btn btn-primary">View Lesson</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
