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
    <link href="./css/home.css" rel="stylesheet">

    <title>Learning Management System</title>
</head>
<style>
		body {
			margin: 0; 
			padding: 0; 
			font-family: Arial, sans-serif; 
			background-image: url('../../assets/momm.jpg'); 
			margin: auto; 
			width:1270px; 
			background-size: 
			1370px;
			background-repeat: no-repeat;
			background-size: cover;
		}
</style>
<body>

<main>
    <div class="cont" >
        <div class="color-overlay d-flex"></div>
    </div>
    <div class="text-center my-4">
    </div>
    <div class="container">
        <h2><b>TAKING THE COURSE</b></h2>
        <div class="row">
            <div class="" style="width: 100%; height: 434px;" >
                <div class="card text-decoration-none">
                    <img src="img/tab.jpg" alt="video" class="card-img-top img-fluid" style="height: 300px;">
						<h3 class="card-title">COURSE NAME</h3>
							<div class="card text-decoration-none">
								<b>Course Description:<br></b>
								<!-- Heres Where Course Desc is Placed -->
								<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum congue viverra semper. Aenean libero ante, pharetra at purus a, vestibulum porttitor purus.								</p>
							</div><div class="card text-decoration-none">
								<b>Lesson Plan:<br></b>
								<!-- Heres Where the names of the Lessons are Placed -->
							</div>
                    <div class="card-body text-center">
					<button class="btn btn-success" style="margin-left: 85%; background-color: #0B5ED7;" data-module-id="1">Enroll Course</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-gtEjrD/SeCtmE3MYwIL5cMC2sOF5F6E7/xzciCZ5inHvq2E4IxHYWfHWpjwHl2jc" crossorigin="anonymous"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('.btn-success');
        buttons.forEach(button => {
            button.addEventListener('click', function() {
                if (this.innerText === 'Enroll Course') {
                    this.innerText = 'Take Lessons';
                } else if (this.innerText === 'Take Lessons') {
                    const moduleId = this.getAttribute('data-module-id');
                    window.location.href = 'lesson' + moduleId + '.php';
                }
            });
        });
    });
</script>
</body>
</html>
