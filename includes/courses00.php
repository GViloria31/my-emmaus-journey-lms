<?php
session_start();
require('../reg/config.php');

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$userEmail = $_SESSION['email'];

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch personID based on the logged-in user's email
    $stmt = $pdo->prepare("SELECT personID FROM person WHERE EMAIL = :email");
    $stmt->execute(['email' => $userEmail]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        session_destroy(); // Destroy session if user not found
        header("Location: login.php");
        exit();
    }

    $personID = $user['personID']; // Get personID

    $searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

    // Retrieve courses with optional search term
    if ($searchTerm) {
        $stmt = $pdo->prepare("SELECT courseID, courseName, course_detail FROM courses WHERE courseName LIKE :searchTerm");
        $stmt->execute(['searchTerm' => '%' . $searchTerm . '%']);
    } else {
        $stmt = $pdo->query("SELECT courseID, courseName, course_detail FROM courses");
    }

    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit();
}
?>

<div class="row">
    <?php foreach ($courses as $course): ?>
        <div class="col-md-3 mb-2">
            <div class="card">
                <img src="assets/cac.png" class="card-img-top" alt="Course Image">
                <div class="card-body">
					<h6 class="tracking-widest text-indigo-500 text-xs font-medium title-font" style="color: indigo;">COURSE</h6>
                    <h5 class="card-title"><?= htmlspecialchars($course['courseName']) ?></h5>
					<div style="text-overflow: ellipsis; white-space: nowrap;">
					<p class="leading-relaxed text-base" style="white-space: nowrap; overflow: hidden; max-width: 90ch; text-overflow: ellipsis;"><?= htmlspecialchars($course['course_detail']) ?></p>
					</div>
                    <a style="float: right;" href="#" onclick="loadLessons(<?= htmlspecialchars($course['courseID']) ?>)" class="btn btn-primary view-course-btn">View Course</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
function loadLessons(courseID) {
    $.ajax({
        url: 'includes/lessons00.php',
        type: 'GET',
        data: { course_id: courseID },  // Pass the selected course ID
        success: function(response) {
            $('#dashboard').html(response);
        },
        error: function() {
            $('#dashboard').html('<p>There was an error loading the lessons.</p>');
        }
    });
}
</script>
