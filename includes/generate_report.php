<?php
// generate_report.php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}

// Include external configuration file
require('../reg/config.php');

// Database connection
try {
    $conn = new PDO($dsn, $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Fetch all courses
$sql = "SELECT courseName, courseID FROM courses";
$stmt = $conn->query($sql);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch statistics for each course
$stats = [];

// Total users enrolled
$sql = "SELECT COUNT(*) AS total_enrolled 
        FROM person 
        WHERE IsUser = 1 AND registered = 1";
$stmt = $conn->query($sql);
$stats['total_enrolled'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_enrolled'];

// Course-wise enrollment
$course_enrollment = [];
foreach ($courses as $course) {
    $sql = "SELECT COUNT(enrollment.courseID) AS enrolled
            FROM enrollment
            JOIN person ON enrollment.personID = person.personID
            WHERE enrollment.courseID = :courseID AND person.IsUser = 1 AND person.registered = 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['courseID' => $course['courseID']]);
    $enrolled = $stmt->fetch(PDO::FETCH_ASSOC)['enrolled'];
    $course_enrollment[] = [
        'courseName' => $course['courseName'],
        'enrolled' => $enrolled
    ];
}
$stats['course_enrollment'] = $course_enrollment;

// Average completion rate per course
$completion_rate = [];
foreach ($courses as $course) {
    $sql = "SELECT AVG(tracking.lastCompletedLessonID IS NOT NULL) * 100 AS completion_rate
            FROM tracking
            WHERE tracking.courseID = :courseID";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['courseID' => $course['courseID']]);
    $rate = $stmt->fetch(PDO::FETCH_ASSOC)['completion_rate'];
    $completion_rate[] = [
        'courseName' => $course['courseName'],
        'completion_rate' => $rate !== null ? $rate : 0 // Default to 0 if no data
    ];
}
$stats['completion_rate'] = $completion_rate;

// Average assessment scores
$average_scores = [];
foreach ($courses as $course) {
    $sql = "SELECT AVG(assessment_scores.score) AS average_score
            FROM assessment_scores
            JOIN assessments ON assessment_scores.assessmentID = assessments.assessmentID
            WHERE assessments.courseID = :courseID";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['courseID' => $course['courseID']]);
    $score = $stmt->fetch(PDO::FETCH_ASSOC)['average_score'];
    $average_scores[] = [
        'courseName' => $course['courseName'],
        'average_score' => $score !== null ? $score : 0 // Default to 0 if no data
    ];
}
$stats['average_scores'] = $average_scores;

$conn = null;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Report</title>
</head>
<style>
	table{
		width: 100%;
	}
	section{
		width:100%;
	}
</style>
<body>
    <h1>LMS Statistics Report</h1>

    <section>
        <h2>Total Users Enrolled</h2>
        <p><?= htmlspecialchars($stats['total_enrolled']) ?> users</p>
    </section>

    <section>
        <h2>Course-Wise Enrollment</h2>
        <table border="1">
            <thead>
                <tr>
                    <th>Course Name</th>
                    <th>Number of Enrolled Users</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['course_enrollment'] as $course): ?>
                    <tr>
                        <td><?= htmlspecialchars($course['courseName']) ?></td>
                        <td><?= htmlspecialchars($course['enrolled']) ?> users</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Average Completion Rates</h2>
        <table border="1">
            <thead>
                <tr>
                    <th>Course Name</th>
                    <th>Completion Rate (%)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['completion_rate'] as $course): ?>
                    <tr>
                        <td><?= htmlspecialchars($course['courseName']) ?></td>
                        <td><?= number_format($course['completion_rate'], 2) ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Average Assessment Scores</h2>
        <table border="1">
            <thead>
                <tr>
                    <th>Course Name</th>
                    <th>Average Score</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['average_scores'] as $course): ?>
                    <tr>
                        <td><?= htmlspecialchars($course['courseName']) ?></td>
                        <td><?= number_format($course['average_score'], 2) ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</body>
</html>
