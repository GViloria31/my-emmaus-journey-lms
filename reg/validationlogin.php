<?php
session_start();

// Check if the user is already logged in
if (isset($_SESSION['email'])) {
    header("Location: home.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and assign POST values to variables
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validate required fields
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Please fill in all required fields.";
        header("Location: login.php");
        exit();
    }

    // Validate email format
    if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format.";
        header("Location: login.php");
        exit();
    }

    // Validate password format (6-15 characters, letters and numbers only)
    if (!preg_match("/^[A-Za-z0-9]{6,15}$/", $password)) {
        $_SESSION['error'] = "Password must be 6-15 characters long and contain only letters and numbers.";
        header("Location: login.php");
        exit();
    }

    try {
        // Include database configuration
        require_once('reg/config.php');

        // Query to check if the user exists and fetch their registration status
        $sql = "SELECT EMAIL, PASSWORD_HASH, registered FROM person WHERE EMAIL = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Condition 1: Check if email, password, and registered = 1
        if ($user && password_verify($password, $user['PASSWORD_HASH']) && $user['registered'] == 1) {
            // Log the user in by storing their email in the session
            $_SESSION['email'] = $user['EMAIL'];
            header("Location: home.php");
            exit();
        }

        // Condition 2: Check if email or password is incorrect
        elseif (!$user || !password_verify($password, $user['PASSWORD_HASH'])) {
            // Invalid email or password
            $_SESSION['error'] = "Invalid email or password.";
            header("Location: login.php");
            exit();
        }

        // Condition 3: Check if email and password are correct, but registered = 0
        elseif ($user && password_verify($password, $user['PASSWORD_HASH']) && $user['registered'] == 0) {
            // Show modal and redirect back to login page
            $_SESSION['error'] = "Your account is not yet approved by the admin.";
            header("Location: login.php?waitingApproval=1");
            exit();
        }

    } catch (PDOException $e) {
        // Database error handling
        $_SESSION['error'] = 'Database error: ' . $e->getMessage();
        header("Location: login.php");
        exit();
    }
}
?>
