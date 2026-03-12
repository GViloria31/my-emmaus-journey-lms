<?php
require('../reg/config.php');

// Set the timezone to Manila, Philippines (Asia/Manila)
date_default_timezone_set('Asia/Manila');

// Get the JSON input
$data = json_decode(file_get_contents('php://input'), true);

$personID = $data['personID'];
$assessmentID = $data['assessmentID'];
$score = $data['score'];
$totalQuestions = $data['totalQuestions'];
$scoreDate = date('Y-m-d H:i:s'); // Current date and time in Manila timezone

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if a record already exists for this person and assessment
    $stmt = $pdo->prepare("SELECT * FROM assessment_scores WHERE personID = :personID AND assessmentID = :assessmentID");
    $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
    $stmt->bindParam(':assessmentID', $assessmentID, PDO::PARAM_INT);
    $stmt->execute();
    $existingRecord = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingRecord) {
        // If record exists, update the entire row, including scoreDate
        $stmt = $pdo->prepare("UPDATE assessment_scores SET score = :score, totalQuestions = :totalQuestions, scoreDate = :scoreDate WHERE personID = :personID AND assessmentID = :assessmentID");
    } else {
        // If no record exists, insert a new one
        $stmt = $pdo->prepare("INSERT INTO assessment_scores (personID, assessmentID, score, totalQuestions, scoreDate) VALUES (:personID, :assessmentID, :score, :totalQuestions, :scoreDate)");
    }

    $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
    $stmt->bindParam(':assessmentID', $assessmentID, PDO::PARAM_INT);
    $stmt->bindParam(':score', $score, PDO::PARAM_INT);
    $stmt->bindParam(':totalQuestions', $totalQuestions, PDO::PARAM_INT);
    $stmt->bindParam(':scoreDate', $scoreDate, PDO::PARAM_STR); // Bind scoreDate as a string
    $stmt->execute();

    // Check if a certificate exists for the assessment and user
    $stmt = $pdo->prepare("SELECT * FROM certificates WHERE personID = :personID AND assessmentID = :assessmentID");
    $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
    $stmt->bindParam(':assessmentID', $assessmentID, PDO::PARAM_INT);
    $stmt->execute();
    $certificateExists = $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;

    // Return response
    echo json_encode([
        'certificateExists' => $certificateExists
    ]);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Database Error: ' . $e->getMessage()]);
}
