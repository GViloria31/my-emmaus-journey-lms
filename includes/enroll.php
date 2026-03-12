<?php
// enroll.php
require('../reg/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $personID = $_POST['personID'];
    $courseID = $_POST['courseID'];

    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Insert new enrollment record
        $stmt = $pdo->prepare("INSERT INTO enrollment (personID, courseID, status) VALUES (:personID, :courseID, 0)");
        $stmt->execute(['personID' => $personID, 'courseID' => $courseID]);

        echo 'success';
    } catch (PDOException $e) {
        echo 'error';
    }
}
