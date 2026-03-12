<?php
require '../reg/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lessonID = $_POST['lessonID'];
    $newLessonName = $_POST['newLessonName'];
    $newLessonDetails = $_POST['newLessonDetails'];

    // Update the lesson in the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("UPDATE lesson SET lessonName = :newLessonName, lessonScript = :newLessonDetails WHERE lessonID = :lessonID");
    $stmt->bindParam(':newLessonName', $newLessonName);
    $stmt->bindParam(':newLessonDetails', $newLessonDetails);
    $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);

    if ($stmt->execute()) {
        header('Location: ../home.php');  // Redirect to home after successful update
        exit;
    } else {
        echo "Error updating lesson.";
    }
}
?>
