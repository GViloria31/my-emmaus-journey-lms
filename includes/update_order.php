<?php
session_start();
require('../reg/config.php');

// Check if user is authenticated
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

try {
    // Get the posted JSON data
    $data = json_decode(file_get_contents('php://input'), true);

    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Update the lesson order
    foreach ($data as $item) {
        $sql = "UPDATE lesson SET lessonOrder = :order WHERE lessonID = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'order' => $item['order'],
            'id' => $item['id']
        ]);
    }

    echo 'success';
} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
}
