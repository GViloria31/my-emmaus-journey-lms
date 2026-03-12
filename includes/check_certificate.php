<?php
require('../reg/config.php');

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['personID']) && isset($data['courseID'])) {
    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("SELECT certificateID FROM certificates WHERE personID = :personID AND courseID = :courseID");
        $stmt->bindParam(':personID', $data['personID'], PDO::PARAM_INT);
        $stmt->bindParam(':courseID', $data['courseID'], PDO::PARAM_INT);
        $stmt->execute();

        $exists = $stmt->rowCount() > 0;
        echo json_encode(['exists' => $exists]);

    } catch (PDOException $e) {
        echo json_encode(['exists' => false]);
    }
}
?>
