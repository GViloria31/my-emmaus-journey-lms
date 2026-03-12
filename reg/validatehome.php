<?php
session_start();

// Check if user is not logged in, redirect to login page
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Include database configuration
require_once('config.php');

// Validate user credentials
try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve user information based on session email and check registration status
    $sql = "SELECT * FROM person WHERE EMAIL = :email AND registered = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $_SESSION['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        session_destroy(); // Destroy session to log out invalid user
        header("Location: login.php?waitingApproval=1");  // Show modal for waiting approval
        exit();
    }
    

    // Determine user roles
    $roles = [];
    if ($user['IsUser']) $roles[] = 'User';
    if ($user['IsLecturer']) $roles[] = 'Lecturer';
    if ($user['IsManager']) $roles[] = 'Manager';
    if ($user['IsAdmin']) $roles[] = 'Admin';

    // Retrieve courses
    $stmt = $pdo->query("SELECT courseName FROM courses");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo 'Database error: ' . $e->getMessage();
    exit();
}
