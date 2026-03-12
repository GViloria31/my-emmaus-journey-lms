<?php
session_start();
require('../reg/config.php');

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
    exit;
}
?>

<div class="row">
    <?php foreach ($courses as $course): ?>
        <?php
        // Check if the user is already enrolled
        $stmt = $pdo->prepare("SELECT enrollmentID FROM enrollment WHERE personID = :personID AND courseID = :courseID");
        $stmt->execute(['personID' => $personID, 'courseID' => $course['courseID']]);
        $isEnrolled = $stmt->fetch();
        ?>
        <div class="col-md-3 mb-2" style="margin-bottom: 20px;">
            <div class="card rounded overflow-hidden">
                <img src="assets/cac.png" class="card-img-top" alt="Course Image">
                <div class="card-body">
					<h6 class="tracking-widest text-indigo-500 text-xs font-medium title-font" style="color: indigo;">COURSE</h6>
                    <h5 class="card-title"><?= htmlspecialchars($course['courseName']) ?></h5>
					<div style="text-overflow: ellipsis; white-space: nowrap;">
					<p class="leading-relaxed text-base" style="white-space: nowrap; overflow: hidden; max-width: 90ch; text-overflow: ellipsis;"><?= htmlspecialchars($course['course_detail']) ?></p>
					</div>
                    <?php if ($isEnrolled): ?>
                        <a style="float: right;" href="#starter" onclick="loadLessons(<?= htmlspecialchars($course['courseID']) ?>)" class="btn btn-primary view-course-btn">View Course</a>
                    <?php else: ?>
                        <a style="float: right;" href="#starter" onclick="showEnrollModal(<?= htmlspecialchars($course['courseID']) ?>)" class="btn btn-success enroll-course-btn">Enroll Course</a>
                    <?php endif; ?>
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

function showEnrollModal(courseID) {
    selectedCourseID = courseID;
    $('#enrollModal').modal('show');
}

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
function myFunction() {
  var x = document.getElementById("headman");
  if (x.style.display === "block") {
    x.style.display = "none";
  } else {
    x.style.display = "none";
  }
}
</script>
<script>
function myFunction() {
  var x = document.getElementById("asshole");
  if (x.style.display === "block") {
    x.style.display = "none";
  } else {
    x.style.display = "none";
  }
}
</script>
