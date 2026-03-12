<?php
require('../reg/config.php');

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch courses
    $stmt = $pdo->query("SELECT courseName FROM courses");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Generate options as HTML
    foreach ($courses as $course) {
        echo '<option value="' . htmlspecialchars($course['courseName']) . '">' . htmlspecialchars($course['courseName']) . '</option>';
    }
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
