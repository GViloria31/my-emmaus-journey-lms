<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lessonID = isset($_POST['lessonID']) ? intval($_POST['lessonID']) : 0;
    $lessonName = isset($_POST['lessonName']) ? trim($_POST['lessonName']) : '';

    if ($lessonID && $lessonName) {
        try {
            $stmt = $pdo->prepare("UPDATE lesson SET lessonName = :lessonName, WHERE lessonID = :lessonID");
            $stmt->bindParam(':lessonName', $lessonName, PDO::PARAM_STR);
            $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
            $stmt->execute();

            echo json_encode(['status' => 'success', 'message' => 'Lesson updated successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Please provide valid input.']);
    }
}
