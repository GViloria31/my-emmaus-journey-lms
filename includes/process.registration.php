<?php

require_once('../reg/config.php');

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Function to sanitize and validate input data
        function sanitizeInput($data) {
            return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
        }

        // Validate password length
        function validatePassword($password) {
            $minLength = 6;
            $maxLength = 15;
            $passwordLength = strlen($password);
            return ($passwordLength >= $minLength && $passwordLength <= $maxLength);
        }

        // Sanitize and assign POST data to variables
        $lastName = sanitizeInput($_POST['lastName']);
        $firstName = sanitizeInput($_POST['firstName']);
        $middleName = sanitizeInput($_POST['middleName'] ?? '');
        $gender = sanitizeInput($_POST['gender']);
        $birthDate = $_POST['birthdate']; // No need to sanitize, ensure valid date format
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirmPassword'];

        // Capture the parish
        $parish = sanitizeInput($_POST['parish']);  // New field for parish

        // Check password length
        if (!validatePassword($password)) {
            echo '<script>
                alert("Password must be between 6 and 15 characters long.");
                window.location.href = "../register.php";
                </script>';
            exit();
        }

        // Validate passwords match
        if ($password !== $confirmPassword) {
            echo '<script>
                alert("Passwords do not match.");
                window.location.href = "../register.php";
                </script>';
            exit();
        }

        // Hash the password
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Role ID assignment (assuming IsUser is default and set in the database)
        $roleID = 1; // Assuming IsUser role

        // Concatenate full name (sanitized data)
        $userName = sanitizeInput("$firstName $middleName $lastName");

        // SQL statement with bind parameters
        $sql = "INSERT INTO person (email, password_hash, firstname, lastname, middlename, gender, birthdate, IsUser, IsLecturer, IsManager, IsAdmin, parish)
                VALUES (:email, :passwordHash, :firstName, :lastName, :middleName, :gender, :birthDate, :isUser, :isLecturer, :isManager, :isAdmin, :parish)";

        // Prepare the SQL statement
        $stmt = $pdo->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':passwordHash', $passwordHash);
        $stmt->bindParam(':firstName', $firstName);
        $stmt->bindParam(':lastName', $lastName);
        $stmt->bindParam(':middleName', $middleName);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':birthDate', $birthDate);
        $stmt->bindParam(':parish', $parish);  // Bind the parish value

        // Bind role flags based on $roleID
        $isUser = ($roleID == 1) ? 1 : 0;
        $isLecturer = ($roleID == 2) ? 1 : 0;
        $isManager = ($roleID == 3) ? 1 : 0;
        $isAdmin = ($roleID == 4) ? 1 : 0;

        $stmt->bindParam(':isUser', $isUser);
        $stmt->bindParam(':isLecturer', $isLecturer);
        $stmt->bindParam(':isManager', $isManager);
        $stmt->bindParam(':isAdmin', $isAdmin);

        // Execute the query
        if ($stmt->execute()) {
            echo '<script>
                alert("Registration successful!");
                window.location.href = "../login.php";
                </script>';
        } else {
            echo '<script>
                alert("Registration failed. Please try again.");
                window.location.href = "../register.php";
                </script>';
        }
    }
} catch (PDOException $e) {
    echo '<script>
        alert("Database error: ' . $e->getMessage() . '");
        window.location.href = "../register.php";
        </script>';
}
?>
