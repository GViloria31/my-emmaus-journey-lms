<?php
require '../reg/config.php';

if (isset($_POST['courseID'])) {
    $courseID = $_POST['courseID'];

    // Create a PDO instance (or reuse existing connection)
    $pdo = new PDO($dsn, $user, $pass);

    // Fetch lessons based on the selected courseID
    $stmt = $pdo->prepare("SELECT lessonID, lessonName FROM lesson WHERE courseID = :courseID ORDER BY lessonOrder");
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $stmt->execute();
    $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($lessons) {
        // Generate the list items for the lessons
        foreach ($lessons as $lesson) {
            echo '<li class="list-group-item" data-id="' . htmlspecialchars($lesson['lessonID']) . '">'
                . htmlspecialchars($lesson['lessonName']) . '</li>';
        }
    } else {
        // In case no lessons are found for the selected course
        echo '<li class="list-group-item">No lessons available</li>';
    }
} else {
    // In case no courseID is passed
    echo '<li class="list-group-item">Select a course to see lessons</li>';
}
?>
