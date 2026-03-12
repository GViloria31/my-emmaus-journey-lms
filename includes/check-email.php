<?php
require_once('../reg/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);

    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM person WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $emailExists = $stmt->fetchColumn() > 0;
        echo $emailExists ? 'in use' : 'available';
    } catch (PDOException $e) {
        echo 'error';
    }
}
?>
