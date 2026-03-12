<?php
session_start(); // Start the session
require('../reg/config.php');

// Check if the email is set in the session
if (!isset($_SESSION['email'])) {
    echo json_encode(['success' => false, 'message' => 'User is not logged in']);
    exit;
}

$email = $_SESSION['email']; // Fetch email from the session

// Get lessonID from the input data
$inputData = json_decode(file_get_contents('php://input'), true);
$lessonID = $inputData['lessonID'] ?? null; 

if (!$lessonID) {
    echo json_encode(['success' => false, 'message' => 'Lesson ID is required']);
    exit;
}

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch the personID based on the email
    $stmt = $pdo->prepare("SELECT personID FROM person WHERE email = :email");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    $person = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$person) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }

    $personID = $person['personID']; // Get personID from the fetched result

    // Fetch the courseID based on the lessonID
    $stmt = $pdo->prepare("SELECT courseID FROM lesson WHERE lessonID = :lessonID");
    $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
    $stmt->execute();
    
    $course = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$course) {
        echo json_encode(['success' => false, 'message' => 'Course not found']);
        exit;
    }

    $courseID = $course['courseID']; // Get courseID from the fetched result

    // Insert or update the progress in the progress table
    $stmt = $pdo->prepare("INSERT INTO progress (personID, lessonID, completionStatus, completionDate) 
                            VALUES (:personID, :lessonID, 1, NOW()) 
                            ON DUPLICATE KEY UPDATE completionStatus = 1, completionDate = NOW()");
    $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
    $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
    $stmt->execute();

    // Insert or update the tracking table
    $stmt = $pdo->prepare("
        INSERT INTO tracking (personID, courseID, lastCompletedLessonID)
        VALUES (:personID, :courseID, :lessonID)
        ON DUPLICATE KEY UPDATE lastCompletedLessonID = :lessonID
    ");
    $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
    $stmt->execute();

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>
