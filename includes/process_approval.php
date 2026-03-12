<?php
include '../reg/config.php';

$response = ['success' => false];

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $personID = $_POST['personID'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        // Approve user by setting 'registered' to true
        $query = "UPDATE person SET registered = 1 WHERE personID = :personID";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
        $stmt->execute();
        $response['success'] = true;
    } elseif ($action === 'decline') {
        // Delete user from 'person' table
        $query = "DELETE FROM person WHERE personID = :personID";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
        $stmt->execute();
        $response['success'] = true;
    }
} catch (PDOException $e) {
    $response['error'] = $e->getMessage();
}

echo json_encode($response);
exit();
