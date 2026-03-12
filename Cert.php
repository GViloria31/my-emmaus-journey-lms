<?php
session_start();
require_once('reg/config.php');

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve person data based on the authenticated user's email
    $sql = "SELECT firstname, middlename, lastname FROM person WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $_SESSION['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo '<script>
            alert("User not found.");
            window.location.href = "login.php";
            </script>';
        exit();
    }

    // Retrieve course name (you may replace `courseID` with the specific course logic)
    $courseID = $_GET['course_id'] ?? '';
    $courseStmt = $pdo->prepare("SELECT courseName FROM courses WHERE courseID = :courseID");
    $courseStmt->execute(['courseID' => $courseID]);
    $course = $courseStmt->fetch(PDO::FETCH_ASSOC);
    $courseName = $course ? htmlspecialchars($course['courseName']) : 'Unknown Course';

} catch (PDOException $e) {
    echo 'Database error: ' . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <style type='text/css'>
        body, html {
            margin: 0;
            padding: 0;
        }
        body {
            color: black;
            display: table;
            font-family: Georgia, serif;
            font-size: 24px;
            text-align: center;
        }
        .container {
            border: 20px solid tan;
            width: 750px;
            height: 563px;
            display: table-cell;
            vertical-align: middle;
        }
        .logo {
            color: tan;
        }
        .marquee {
            color: tan;
            font-size: 48px;
            margin: 20px;
        }
        .assignment {
            margin: 20px;
        }
        .person {
            border-bottom: 2px solid black;
            font-size: 32px;
            font-style: italic;
            margin: 20px auto;
            width: 400px;
        }
        .reason {
            margin: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            Our Mother of Perpetual Help
        </div>

        <div class="marquee">
            Certificate of Completion
        </div>

        <div class="assignment">
            This certificate is presented to
        </div>

        <div class="person">
            <h2>
                <?php echo strtoupper(htmlspecialchars($user['firstname'] . ' ' . $user['middlename'] . ' ' . $user['lastname'])); ?>
            </h2>
        </div>

        <div class="reason">
            For participating and giving their<br/>
            all in the course: <?php echo $courseName; ?>.
        </div>
    </div>
</body>
</html>
