<?php
// Include your database connection here
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseID = $_POST['courseID'];
    $newCourseName = $_POST['new_course_name'];
    $newCourseDetails = $_POST['new_course_details'];

    // Update query for the selected course
    $stmt = $pdo->prepare("UPDATE courses SET courseName = :courseName, course_detail = :course_detail WHERE courseID = :courseID");
    $stmt->bindParam(':courseName', $newCourseName, PDO::PARAM_STR);
    $stmt->bindParam(':course_detail', $newCourseDetails, PDO::PARAM_STR);
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);

    // Execute the update
    if ($stmt->execute()) {
        // Redirect back to the form or show a success message
        header("Location: course_updated_success.php");
        exit;
    } else {
        echo 'Failed to update course details.';
    }
}
