<?php
require_once('../reg/config.php');

if (isset($_POST['email'])) {
    $email = htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8');
    
    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Check if the email exists in the database
        $sql = "SELECT COUNT(*) FROM person WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            // Email exists
            echo 'Email is already taken.';
        } else {
            // Email is available
            echo 'Email is available.';
        }
    } catch (PDOException $e) {
        echo 'Error: ' . $e->getMessage();
    }
}
?>
