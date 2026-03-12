<?php
require '../reg/config.php';

if (isset($_POST['courseID'])) {
    $courseID = $_POST['courseID'];

    // Create a PDO instance (or reuse existing connection)
    $pdo = new PDO($dsn, $user, $pass);

    // Fetch lessons based on the selected courseID
    $stmt = $pdo->prepare("SELECT lessonID, lessonName FROM lesson WHERE courseID = :courseID");
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $stmt->execute();
    $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($lessons) {
        // Generate the options dynamically for the lessons dropdown
        echo '<option value="">Select a lesson</option>';
        foreach ($lessons as $lesson) {
            echo '<option value="' . htmlspecialchars($lesson['lessonID']) . '">' . htmlspecialchars($lesson['lessonName']) . '</option>';
        }
    } else {
        // In case no lessons are found for the selected course
        echo '<option value="">No lessons available</option>';
    }
} else {
    // In case no courseID is passed
    echo '<option value="">Select a lesson</option>';
}
?>
