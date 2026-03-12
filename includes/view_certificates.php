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
    // Establish PDO connection
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch certificates from the database for the logged-in user
    $stmt = $pdo->prepare("SELECT c.filePath, cr.courseName, c.issueDate
                           FROM certificates c
                           JOIN courses cr ON c.courseID = cr.courseID
                           WHERE c.personID = :personID
                           ORDER BY c.issueDate DESC");
    $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch the results
    $certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);

}  catch (PDOException $e) {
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
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Certificates</title>
    <link rel="stylesheet" href="styles.css"> <!-- Add your CSS file here -->
</head>
<body>
    <div class="container">
        <h1>Your Certificates</h1>

        <?php if (!empty($certificates)): ?>
            <div class="certificates-list">
                <?php foreach ($certificates as $certificate): ?>
                    <div class="certificate">
                        <h3><?php echo htmlspecialchars($certificate['courseName']); ?></h3>
                        <p>Issued on: <?php echo date('F j, Y', strtotime($certificate['issueDate'])); ?></p>
                        <a href="<?php echo htmlspecialchars($certificate['filePath']); ?>" target="_blank">View Certificate</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>You don't have any certificates yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>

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