<?php
include '../reg/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        foreach ($_POST as $key => $value) {
            // Validate input
            if (preg_match('/role-(\d+)/', $key, $matches)) {
                $personID = intval($matches[1]); // Extract personID
                $role = $value;

                // Validate role
                $validRoles = ['isUser', 'isLecturer', 'isManager'];
                if (!in_array($role, $validRoles, true)) {
                    continue; // Skip invalid roles
                }

                // Reset all roles for this user
                $stmt = $pdo->prepare("
                    UPDATE person 
                    SET isUser = 0, isLecturer = 0, isManager = 0
                    WHERE personID = :personID
                ");
                $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
                $stmt->execute();

                // Set the selected role to 1
                $stmt = $pdo->prepare("
                    UPDATE person 
                    SET $role = 1
                    WHERE personID = :personID
                ");
                $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
                $stmt->execute();
            }
        }

        echo json_encode(['success' => true, 'message' => 'Roles updated successfully']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>
