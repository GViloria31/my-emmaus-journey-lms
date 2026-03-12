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

    if (isset($_POST['course_name'])) {
        $courseName = $_POST['course_name'];

        // Get the course ID based on the course name
        $stmt = $pdo->prepare("SELECT courseID FROM courses WHERE courseName = :courseName");
        $stmt->bindParam(':courseName', $courseName);
        $stmt->execute();
        $course = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($course) {
            $courseID = $course['courseID'];

            // Fetch the assessment based on course ID
            $stmt = $pdo->prepare("SELECT assessmentID FROM assessments WHERE courseID = :courseID");
            $stmt->bindParam(':courseID', $courseID);
            $stmt->execute();
            $assessment = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($assessment) {
                $assessmentID = $assessment['assessmentID'];

                // Fetch existing questions for the assessment
                $stmt = $pdo->prepare("SELECT questionID, questionText, answerText FROM questions WHERE assessmentID = :assessmentID");
                $stmt->bindParam(':assessmentID', $assessmentID);
                $stmt->execute();
                $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Generate the HTML for questions
                foreach ($questions as $question) {
                    // Unique IDs for each question and answer input based on questionID
                    $questionID = $question['questionID']; // Use questionID for uniqueness
                    $answerID = 'answer_' . $questionID;

                    echo '<div class="mb-3">';
                    echo '<label for="question_' . $questionID . '" class="form-label">Question</label>';
                    echo '<input type="text" class="form-control" id="question_' . $questionID . '" name="questions[' . $questionID . '][text]" value="' . htmlspecialchars($question['questionText']) . '" required>';
                    echo '</div>';
                    echo '<div class="mb-3">';
                    echo '<label for="' . $answerID . '" class="form-label">Answer</label>';
                    echo '<input type="text" class="form-control" id="' . $answerID . '" name="questions[' . $questionID . '][answer]" value="' . htmlspecialchars($question['answerText']) . '" required>';
                    echo '<input type="hidden" name="questions[' . $questionID . '][old_text]" value="' . htmlspecialchars($question['questionText']) . '">'; // Old question text for update
                    echo '</div>';
                }
            } else {
                echo 'No assessment found for this course.';
            }
        } else {
            echo 'Course not found.';
        }
    }
} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
}
