<?php
// Include your database connection here
require '../reg/config.php';

if (isset($_POST['courseID'])) {
    $courseID = $_POST['courseID'];

    // Prepare and execute query to fetch course details based on courseID
    $stmt = $pdo->prepare("SELECT courseName, course_detail FROM courses WHERE courseID = :courseID");
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch the course details
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the course details as JSON
    if ($course) {
        echo json_encode($course);
    } else {
        echo json_encode([]);
    }
} else {
    echo json_encode([]);
}
