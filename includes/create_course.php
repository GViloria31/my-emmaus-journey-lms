<?php
session_start();
require('../reg/config.php');

// Check if user is authenticated
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve personID based on authenticated user's email
    $sql = "SELECT personID FROM person WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $_SESSION['email']]);
    $personID = $stmt->fetchColumn();

    if (!$personID) {
        throw new Exception('Person ID not found for the authenticated user.');
    }

    // Validate and sanitize input
    if (!isset($_POST['course_name']) || empty($_POST['course_name']) ||
        !isset($_POST['course_detail']) || empty($_POST['course_detail'])) {
        throw new Exception('Course name and details are required.');
    }

    $courseName = $_POST['course_name'];
    $courseDetail = $_POST['course_detail'];

    // Check if the course name already exists
    $sql = "SELECT COUNT(*) FROM courses WHERE courseName = :courseName";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['courseName' => $courseName]);
    $courseExists = $stmt->fetchColumn();

    if ($courseExists) {
        throw new Exception('Course name already exists.');
    }

    // Insert new course into courses table
    $sql = "INSERT INTO courses (courseName, personID, course_detail) VALUES (:courseName, :personID, :courseDetail)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['courseName' => $courseName, 'personID' => $personID, 'courseDetail' => $courseDetail]);

    // Get the newly created courseID
    $courseID = $pdo->lastInsertId();

    echo 'success';

} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;

} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
    exit;
}
?>
