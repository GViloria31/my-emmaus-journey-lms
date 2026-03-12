<?php
require '../reg/config.php';

if (isset($_GET['lessonID'])) {
    $lessonID = $_GET['lessonID'];

    // Fetch the lesson details from the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT lessonName, lessonScript FROM lesson WHERE lessonID = :lessonID");
    $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
    $stmt->execute();

    $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($lesson) {
        $lessonName = htmlspecialchars($lesson['lessonName']);
        $lessonScript = htmlspecialchars($lesson['lessonScript']);
    } else {
        echo "Lesson not found.";
        exit;
    }
} else {
    echo "Lesson ID not provided.";
    exit;
}
?>

<form id="lesson-update-form" method="post" action="includes/save_lesson.php">
    <div class="input-group mb-3">
        <label class="input-group-text" for="newLessonName">New Lesson Name</label>
        <input type="text" class="form-control" id="newLessonName" name="newLessonName" value="<?= $lessonName ?>" required>
    </div>

    <input type="hidden" name="lessonID" value="<?= $lessonID ?>">

    <button type="submit" class="btn btn-primary">Update Lesson</button>
</form>
