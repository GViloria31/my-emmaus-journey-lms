<?php
require '../../../reg/config.php';

if (isset($_POST['courseID'])) {
    $courseID = $_POST['courseID'];

    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT videoID, videoTitle FROM videos WHERE courseID = :courseID");
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $stmt->execute();

    $videos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($videos) {
        echo '<option value="">Select a video</option>';
        foreach ($videos as $video) {
            echo '<option value="' . htmlspecialchars($video['videoID']) . '">' . htmlspecialchars($video['videoTitle']) . '</option>';
        }
    } else {
        echo '<option value="">No videos found</option>';
    }
} else {
    echo '<option value="">Invalid request</option>';
}
?>
