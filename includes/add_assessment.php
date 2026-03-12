<?php
// Start the session and connect to the database
session_start();
require('../reg/config.php');

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get the course name from the POST data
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

    // Check if an assessment already exists for this course
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM assessments WHERE courseID = :courseID");
    $stmt->bindParam(':courseID', $courseID);
    $stmt->execute();
    $assessmentCount = $stmt->fetchColumn();

    if ($assessmentCount > 0) {
        throw new Exception("An assessment already exists for this course. Only one assessment is allowed per course.");
    }

    // Insert the assessment into the assessments table
    $assessmentName = 'Assessment for ' . $_POST['course_name']; // Modify this as needed
    $stmt = $pdo->prepare("INSERT INTO assessments (courseID, assessmentName) VALUES (:courseID, :assessmentName)");
    $stmt->bindParam(':courseID', $courseID);
    $stmt->bindParam(':assessmentName', $assessmentName);
    $stmt->execute();

    // Get the ID of the newly created assessment
    $assessmentID = $pdo->lastInsertId();

    // Process each question and insert it into the questions table
    if (isset($_POST['questions'])) {
        foreach ($_POST['questions'] as $i => $question) {
            $questionText = $question['questionText'];
            $optionA = strtolower($question['options'][1]);  // Ensure lowercase
            $optionB = strtolower($question['options'][2]);
            $optionC = strtolower($question['options'][3]);
            $optionD = strtolower($question['options'][4]);
            $answerText = strtolower($question['answerText']);  // Ensure lowercase

            // Insert question with the auto-incremented assessmentID
            $sql = "INSERT INTO questions (assessmentID, questionText, answerText, optionA, optionB, optionC, optionD) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$assessmentID, $questionText, $answerText, $optionA, $optionB, $optionC, $optionD]);
        }

        // Success message
        echo "Assessment and questions created successfully!";
    } else {
        echo "No questions provided!";
    }

} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
