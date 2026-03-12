<?php
require '../reg/config.php';
require '../vendor/autoload.php'; // Include Cloudinary's PHP SDK

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

if (isset($_POST['lessonID']) && isset($_FILES['lessonVideo'])) {
    $lessonID = $_POST['lessonID'];

    // Cloudinary Configuration
    Configuration::instance([
        'cloud' => [
            'cloud_name' => 'db7nbo3lk',
            'api_key'    => '986724878193914',
            'api_secret' => '1ZgglA_GZ7usj8P1bbG-oDTtGqc'
        ],
        'url' => [
            'secure' => true
        ]
    ]);

    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Fetch the current video URL from the database
        $stmt = $pdo->prepare("SELECT lessonVideo FROM lesson WHERE lessonID = :lessonID");
        $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
        $stmt->execute();
        $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$lesson) {
            throw new Exception("Lesson not found.");
        }

        // Extract current video URL
        $currentVideoUrl = $lesson['lessonVideo'];
        $currentPublicId = null;

        if (!empty($currentVideoUrl)) {
            // Extract the public ID from the URL if the video exists
            $parsedUrl = parse_url($currentVideoUrl, PHP_URL_PATH);
            $segments = explode('/', $parsedUrl);
            $currentPublicId = str_replace('.mp4', '', end($segments)); // Assuming the video file is .mp4
        }

        // Upload new video to Cloudinary
        $newVideoFile = $_FILES['lessonVideo']['tmp_name'];
        $newPublicId = "lessons/videos/lesson_$lessonID";

        $uploadApi = new UploadApi();
        $uploadResult = $uploadApi->upload($newVideoFile, [
            'resource_type' => 'video',
            'public_id'     => $newPublicId,
            'overwrite'     => true
        ]);

        $newVideoUrl = $uploadResult['secure_url'];

        // Update the lessonVideo field in the database with the new video URL
        $updateStmt = $pdo->prepare("UPDATE lesson SET lessonVideo = :lessonVideo WHERE lessonID = :lessonID");
        $updateStmt->bindParam(':lessonVideo', $newVideoUrl, PDO::PARAM_STR);
        $updateStmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);

        if ($updateStmt->execute()) {
            echo "Video updated successfully!";
        } else {
            throw new Exception("Failed to update video in the database.");
        }

        // Optional: Remove old video from Cloudinary after successful update
        if ($currentPublicId) {
            $uploadApi->destroy($currentPublicId, ['resource_type' => 'video']);
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>
