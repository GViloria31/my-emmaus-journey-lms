<?php
require '../reg/config.php';

$pdo = new PDO($dsn, $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the course ID and details from the form submission
    $courseID = isset($_POST['courseID']) ? intval($_POST['courseID']) : 0;
    $courseName = isset($_POST['course_name']) ? trim($_POST['course_name']) : '';
    $courseDetail = isset($_POST['course_detail']) ? trim($_POST['course_detail']) : '';

    if ($courseID && $courseName && $courseDetail) {
        try {
            // Assuming $pdo is your PDO connection
            $stmt = $pdo->prepare("UPDATE courses SET courseName = :courseName, course_detail = :course_detail WHERE courseID = :courseID");
            $stmt->bindParam(':courseName', $courseName, PDO::PARAM_STR);
            $stmt->bindParam(':course_detail', $courseDetail, PDO::PARAM_STR);
            $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
            $stmt->execute();

            // After a successful update, return a success response and redirect
            echo json_encode(['status' => 'success', 'message' => 'Course updated successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Please provide valid input.']);
    }
}
