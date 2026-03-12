<?php
require('../reg/config.php');
$data = json_decode(file_get_contents("php://input"), true);
$personID = $data['personID'];
$assessmentID = $data['assessmentID'];

// Fetch score and total questions
$stmt = $pdo->prepare("SELECT score, totalQuestions FROM assessment_scores WHERE personID = :personID AND assessmentID = :assessmentID");
$stmt->execute(['personID' => $personID, 'assessmentID' => $assessmentID]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if ($result) {
    echo json_encode(['success' => true, 'score' => $result['score'], 'totalQuestions' => $result['totalQuestions']]);
} else {
    echo json_encode(['success' => false, 'error' => 'Score not found']);
}
?>
