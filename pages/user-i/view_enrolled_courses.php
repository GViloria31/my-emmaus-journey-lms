<?php
session_start();
require('../../reg/config.php');

// Check if user is logged in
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

    // Retrieve user's enrolled courses
    $stmt = "
        SELECT c.courseID, c.courseName, c.course_detail 
        FROM courses c 
        JOIN enrollment e ON c.courseID = e.courseID 
        WHERE e.personID = :personID";  // No filter on status
    $stmt = $pdo->prepare($stmt);
    $stmt->execute(['personID' => $personID]);
    $enrolledCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
}
?>
<!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
<div class="row">
    <?php foreach ($enrolledCourses as $course): ?>
        <div class="col-md-3 mb-2">
            <div class="card">
                <img src="assets/cac.png" class="card-img-top" alt="Course Image">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($course['courseName']) ?></h5>
                    <a style="float: right;" href="#" onclick="loadLessons(<?= htmlspecialchars($course['courseID']) ?>)" class="btn btn-primary view-course-btn">View Course</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Enroll Confirmation Modal -->
<div class="modal fade" id="enrollModal" tabindex="-1" aria-labelledby="enrollModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="enrollModalLabel">Enroll in Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to enroll in this course?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmEnroll">Enroll</button>
            </div>
        </div>
    </div>
</div>

<script>
let selectedCourseID = null;

$('#confirmEnroll').on('click', function() {
    $.ajax({
        url: 'includes/enroll.php',
        type: 'POST',
        data: { personID: <?= json_encode($personID) ?>, courseID: selectedCourseID },
        success: function(response) {
            if (response === 'success') {
                alert('You have successfully enrolled in the course.');
                location.reload();  // Reload the page to update the button
            } else {
                alert('Error enrolling in the course.');
            }
        },
        error: function() {
            alert('An error occurred while enrolling.');
        }
    });
});

function loadLessons(courseID) {
    $.ajax({
        url: 'includes/lessons.php',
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
<script> 
  var x = document.getElementById("headman");
  if (x.style.display === "block") {
    x.style.display = "none";
  } else {
    x.style.display = "none";
  }

</script>