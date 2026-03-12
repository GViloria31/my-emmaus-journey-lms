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

    // Retrieve the course name from POST data
    $courseName = $_POST['course_name'];
    
    // Retrieve the course ID based on the course name
    $stmt = $pdo->prepare("SELECT courseID FROM courses WHERE courseName = :courseName");
    $stmt->bindParam(':courseName', $courseName);
    $stmt->execute();
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        throw new Exception("Course not found.");
    }

    $courseID = $course['courseID'];

    // Get existing assessment ID
    $stmt = $pdo->prepare("SELECT assessmentID FROM assessments WHERE courseID = :courseID");
    $stmt->bindParam(':courseID', $courseID);
    $stmt->execute();
    $assessment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$assessment) {
        throw new Exception("No assessment found for this course.");
    }

    $assessmentID = $assessment['assessmentID'];

    // Check for submitted questions
    if (isset($_POST['questions'])) {
        $questions = $_POST['questions']; // Array of questions

        // Loop through the question and answer pairs and update them
        foreach ($questions as $question) {
            $questionText = $question['text'];
            $answerText = $question['answer'];

            // Update question in the database
            $stmt = $pdo->prepare("UPDATE questions SET questionText = :questionText, answerText = :answerText WHERE assessmentID = :assessmentID AND questionText = :questionText");
            $stmt->bindParam(':assessmentID', $assessmentID);
            $stmt->bindParam(':questionText', $questionText);
            $stmt->bindParam(':answerText', $answerText);
            $stmt->execute();
        }

        echo 'success'; // Return success response
    } else {
        throw new Exception("Question data not provided.");
    }
} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
} catch (Exception $e) {
    echo $e->getMessage();
}
?>
