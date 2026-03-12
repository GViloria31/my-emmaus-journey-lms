<?php
session_start();
require('../reg/config.php');

// Check if the user is authenticated
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

$assessmentID = isset($_POST['assessmentID']) ? $_POST['assessmentID'] : '';
$answers = isset($_POST['answers']) ? $_POST['answers'] : [];

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve personID based on the authenticated user's email
    $stmt = $pdo->prepare("SELECT personID FROM person WHERE email = :email");
    $stmt->execute(['email' => $_SESSION['email']]);
    $personID = $stmt->fetchColumn();

    if (!$personID) {
        throw new Exception('Person ID not found for the authenticated user.');
    }

    // Fetch the correct answers
    $stmt = $pdo->prepare("SELECT questionID, answerText FROM questions WHERE assessmentID = :assessmentID");
    $stmt->bindParam(':assessmentID', $assessmentID, PDO::PARAM_INT);
    $stmt->execute();
    $correctAnswers = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // Returns associative array with questionID as key and answerText as value

    // Calculate the score
    $score = 0;
    foreach ($answers as $questionID => $userAnswer) {
        if (isset($correctAnswers[$questionID]) && trim($userAnswer) === trim($correctAnswers[$questionID])) {
            $score++;
        }
    }

    // Save the score to the database
    $stmt = $pdo->prepare("INSERT INTO user_scores (personID, assessmentID, score) VALUES (:personID, :assessmentID, :score)");
    $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
    $stmt->bindParam(':assessmentID', $assessmentID, PDO::PARAM_INT);
    $stmt->bindParam(':score', $score, PDO::PARAM_INT);
    $stmt->execute();

    // Return the score and total number of questions as a JSON response
    $totalQuestions = count($correctAnswers);
    echo json_encode(['score' => $score, 'total' => $totalQuestions]);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database Error: ' . $e->getMessage()]);
    exit;
}
?>
