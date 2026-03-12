<?php
session_start();

require_once('../reg/config.php');
try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        // Validate required fields
        if (empty($username) || empty($password)) {
            echo '<script>
                alert("Please fill in all required fields.");
                window.location.href = "../home.php";
                </script>';
            exit();
        }

        // Validate email format
        if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
            echo '<script>
                alert("Invalid email format.");
                window.location.href = "../home.php";
                </script>';
            exit();
        }

        // Validate password (6-15 characters, letters and numbers only)
        if (!preg_match("/^[A-Za-z0-9]{6,15}$/", $password)) {
            echo '<script>
                alert("Password must be 6-15 characters long and contain only letters and numbers.");
                window.location.href = "../home.php";
                </script>';
            exit();
        }

        $sql = "SELECT email, password_hash, IsUser, IsLecturer, IsManager, IsAdmin FROM person WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = [
                'isUser' => $user['IsUser'],
                'isLecturer' => $user['IsLecturer'],
                'isManager' => $user['IsManager'],
                'isAdmin' => $user['IsAdmin']
            ];
            header("Location: ../home.php");
            exit();
        } else {
            echo '<script>
                alert("Invalid email or password.");
                window.location.href = "../home.php";
                </script>';
        }
    }
} catch (PDOException $e) {
    echo 'Database error: ' . $e->getMessage();
}
?>
