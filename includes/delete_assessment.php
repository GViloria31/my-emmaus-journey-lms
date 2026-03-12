<?php
// Include your database configuration
require('../reg/config.php');

header('Content-Type: application/json'); // Setting the response content type to JSON

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
    $courseID = intval($_POST['course_id']);
    $response = [];

    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Start a transaction
        $pdo->beginTransaction();

        // Retrieve all assessment IDs based on courseID
        $stmtAssessmentIDs = $pdo->prepare("SELECT assessmentID FROM assessments WHERE courseID = :courseID");
        $stmtAssessmentIDs->bindParam(':courseID', $courseID, PDO::PARAM_INT);
        $stmtAssessmentIDs->execute();
        $assessmentIDs = $stmtAssessmentIDs->fetchAll(PDO::FETCH_COLUMN);

        if ($assessmentIDs) {
            // Delete from questions table using the retrieved assessment IDs
            $stmtDeleteQuestions = $pdo->prepare("DELETE FROM questions WHERE assessmentID IN (" . implode(',', $assessmentIDs) . ")");
            $stmtDeleteQuestions->execute();
        }

        // Delete from assessments table using courseID
        $stmtDeleteAssessments = $pdo->prepare("DELETE FROM assessments WHERE courseID = :courseID");
        $stmtDeleteAssessments->bindParam(':courseID', $courseID, PDO::PARAM_INT);
        $stmtDeleteAssessments->execute();

        // Commit the transaction
        $pdo->commit();

        $response['status'] = 'success';
        $response['message'] = 'Successfully deleted assessments and questions for the selected course.';
    } catch (PDOException $e) {
        // Roll back the transaction if something failed
        $pdo->rollBack();
        $response['status'] = 'error';
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request.';
}

// Send the response in JSON format
echo json_encode($response);
