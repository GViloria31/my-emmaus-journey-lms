<?php
session_start();
require('../reg/config.php');

// Check if user is authenticated (if necessary)
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Query to get all users with IsUser = 1, their enrolled courses, lessons completed, and courses completed
    $stmt = $pdo->prepare("
        SELECT 
            p.personID,
            p.email,
            CONCAT(p.firstname, ' ', p.middlename, ' ', p.lastname) AS fullName,
            c.courseID,
            c.courseName,
            COUNT(DISTINCT l.lessonID) AS totalLessons,
            COUNT(DISTINCT pr.lessonID) AS completedLessons,
            IF(COUNT(DISTINCT l.lessonID) = COUNT(DISTINCT pr.lessonID), 1, 0) AS courseCompleted
        FROM person p
        LEFT JOIN enrollment e ON p.personID = e.personID
        LEFT JOIN courses c ON e.courseID = c.courseID
        LEFT JOIN lesson l ON c.courseID = l.courseID
        LEFT JOIN progress pr ON l.lessonID = pr.lessonID AND pr.personID = p.personID
        WHERE p.IsUser = 1
        GROUP BY p.personID, c.courseID
        ORDER BY p.lastname, p.firstname, c.courseName
    ");
    $stmt->execute();
    $userCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Course Progress</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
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
<body>
<div class="container mt-5">
    <h2 class="mb-4">User Course Progress</h2>
    
    <?php if (empty($userCourses)): ?>
        <p>No user course data available.</p>
    <?php else: ?>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Person ID</th>
                    <th>Email</th>
                    <th>User</th>
                    <th>Course</th>
                    <th>Lessons Completed</th>
                    <th>Total Lessons</th>
                    <th>Course Completed</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $currentUser = null;
                foreach ($userCourses as $row): 
                    // Check if we are moving to a new user for row formatting
                    if ($currentUser !== $row['personID']) {
                        $currentUser = $row['personID'];
                        echo "<tr class='table-primary'><td colspan='7'><strong>{$row['personID']} - {$row['email']} - {$row['fullName']}</strong></td></tr>";
                    }
                ?>
                    <tr>
                        <td></td> <!-- Empty cell for user row grouping -->
                        <td></td> <!-- Empty cell for user row grouping -->
                        <td></td> <!-- Empty cell for user row grouping -->
                        <td><?= htmlspecialchars($row['courseName']) ?></td>
                        <td><?= htmlspecialchars($row['completedLessons']) ?></td>
                        <td><?= htmlspecialchars($row['totalLessons']) ?></td>
                        <td>
                            <?php 
                            if (is_null($row['courseID'])) {
                                echo "<span class='badge bg-secondary'>N/A</span>";
                            } else {
                                echo $row['courseCompleted'] ? "<span class='badge bg-success'>Yes</span>" : "<span class='badge bg-secondary'>No</span>";
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-XK4+Z9uAFL2D8LzhG4iYHJzA6YO+XPRf3PyViXD8z78JOhOwDf5CwKqIpHPQuL1k" crossorigin="anonymous"></script>
</body>
</html>
