<?php
require('../reg/config.php');

// Start the session
session_start();

// Check if user is authenticated
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

// Fetch personID from the database using the email in session
$email = $_SESSION['email'];
$personID = null;

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch personID based on the email
    $stmt = $pdo->prepare("SELECT personID FROM person WHERE email = :email");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $person = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($person) {
        $personID = $person['personID'];
    } else {
        echo 'User not found.';
        exit;
    }

    // Get the lesson ID from the URL
    $lessonID = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    // Prepare the query to fetch lesson details
    $stmt = $pdo->prepare("SELECT lessonName, lessonVideo, lessonScript, lessonOrder, courseID FROM lesson WHERE lessonID = :lessonID");
    $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch the lesson details
    $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$lesson) {
        echo 'Lesson not found.';
        exit;
    }

    // Fetch the next lesson based on lessonOrder
    $courseID = $lesson['courseID'];
    $currentOrder = $lesson['lessonOrder'];

    $stmt = $pdo->prepare("
        SELECT lessonID 
        FROM lesson 
        WHERE courseID = :courseID AND lessonOrder > :currentOrder 
        ORDER BY lessonOrder ASC 
        LIMIT 1
    ");
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $stmt->bindParam(':currentOrder', $currentOrder, PDO::PARAM_INT);
    $stmt->execute();
    $nextLesson = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
    <title><?php echo htmlspecialchars($lesson['lessonName']); ?></title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-image: url('../assets/lol.png');
            margin: auto;
            width: 1270px;
            background-size: cover;
        }
        .main {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .section {
            width: 40%;
            height: 100%;
        }
    </style>
</head>
<body>
    <main>
        <div class="my-3 text-center">
            <h1><b><?php echo htmlspecialchars($lesson['lessonName']); ?></b></h1>
        </div>

        <div class="conta">
            <button class="btn" onclick="history.back()">Go Back</button>
        </div>
        <br>

        <section class="left section" style="float: left;">
            <video width="750" height="410" controls>
                <source src="<?php echo htmlspecialchars($lesson['lessonVideo']); ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </section>
        <section class="right section" style="float: right;">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Download Manuscript</h5>
                    <hr><br><br>
                </div>
            </div>
        </section>
        <br><br><br>
        <section class="right section" style="float: right; margin-top: 10px;">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Seminar Overview</h5>
                    <p class="card-text">
                        <iframe src="<?php echo htmlspecialchars($lesson['lessonScript']); ?>" title="Sample Manuscript" style="height: 70%; width: 100%; background-color: white;"></iframe>
                    </p>
                    <br>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
