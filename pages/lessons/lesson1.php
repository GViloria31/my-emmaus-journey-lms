<?php
session_start();
require('../../reg/config.php');

// Check if user is authenticated
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve personID based on authenticated user's email
    $sql = "SELECT personID FROM person WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $_SESSION['email']]);
    $personID = $stmt->fetchColumn();

    // Retrieve user's enrolled courses
    $sql = "SELECT uc.courseID, c.courseName, c.course_detail FROM user_course_progress uc JOIN courses c ON uc.courseID = c.courseID WHERE uc.personID = :personID AND uc.isEnrolled = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['personID' => $personID]);
    $enrolledCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <link href="./css/module.css" rel="stylesheet">
    <title>Learning Management System</title>
</head>
<style>
	.btn {
		background-color: #0B5ED7;
	}
	.btn:active {
		background-color: #0B5ED7;
	}
	.btn:hover {
		background-color: white;
		color: #0B5ED7;
	}
</style>
<body>
    <header>
<div class="container px-0">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
           
            <button 
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                   
                </ul>
            </div>
        </div>
    </nav>
</div>
<main>
<div class="cont" >
        <div class="color-overlay d-flex"></div>
    </div>
        </header>
    <div class="cont" style="background-image: url('./img/wall.webp');">
        <div class="color-overlay d-flex"></div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <a href="module1.php" class="card text-decoration-none">
                    <img src="img/lms1.jpg" alt="video" class="card-img-top img-fluid" style="padding: 20px;">
                    <div class="card-body text-center">
                    <button class="btn btn-success" data-module-id="12">LESSON 1: INTRODUCTION</button>
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <a href="#" class="card text-decoration-none">
                    <img src="img/lmslogo2.png" alt="video" class="card-img-top img-fluid" style="padding: 20px;">
                    <div class="card-body text-center">
                    <button class="btn btn-success" data-module-id="12">LESSON 2</button>
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <a href="#" class="card text-decoration-none">
                    <img src="img/lmslogo2.png" alt="video" class="card-img-top img-fluid" style="padding: 20px;">
                    <div class="card-body text-center">
                    <button class="btn btn-success" data-module-id="12">LESSON 3</button>
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <a href="#" class="card text-decoration-none">
                    <img src="img/lmslogo2.png" alt="video" class="card-img-top img-fluid" style="padding: 20px;">
                    <div class="card-body text-center">
                    <button class="btn btn-success" data-module-id="12">LESSON 4</button>
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <a href="#" class="card text-decoration-none">
                    <img src="img/lmslogo2.png" alt="video" class="card-img-top img-fluid" style="padding: 20px;">
                    <div class="card-body text-center">
                    <button class="btn btn-success" data-module-id="12">LESSON 5</button>
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <a href="#" class="card text-decoration-none">
                    <img src="img/lmslogo2.png" alt="video" class="card-img-top img-fluid" style="padding: 20px;">
                    <div class="card-body text-center">
                    <button class="btn btn-success" data-module-id="12">MODULE 1: ASSESSMENT</button>
                    </div>
                </a>
            </div>
        </div>
    </div>
</main>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmE3MYwIL5cMC2sOF5F6E7/xzciCZ5inHvq2E4IxHYWfHWpjwHl2jc" crossorigin="anonymous"></script>
</body>
</html>
