<?php
session_start();
require('../reg/config.php'); // Database configuration
require '../vendor/autoload.php'; // Include Cloudinary SDK

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

if (!isset($_SESSION['email'])) {
    echo "Session expired. Please log in again.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseID = $_POST['course_id'];  // Corrected to use course_id
    $lessonName = $_POST['lesson_name'];

    // Fetch course name for custom naming
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->prepare("SELECT courseName FROM courses WHERE courseID = ?");
    $stmt->execute([$courseID]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$course) {
        echo "Course not found.";
        exit;
    }

    $courseName = $course['courseName']; // Retrieve course name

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
        // -------------------- Upload Video to Cloudinary --------------------
        if (!empty($_FILES['video_file']['tmp_name'])) {
            $videoFile = $_FILES['video_file'];

            // Validate file type
            if ($videoFile['type'] !== 'video/mp4') {
                throw new Exception('Invalid video file type. Only MP4 is allowed.');
            }

            // Create a custom public ID using course name and lesson name
            $videoPublicId = 'lessons/videos/' . $courseName . '-' . $lessonName . '-video';

            $cloudinaryVideo = (new UploadApi())->upload($videoFile['tmp_name'], [
                'resource_type' => 'video',
                'public_id'     => $videoPublicId,
                'overwrite'     => true // If the file already exists, overwrite it
            ]);
            $videoUrl = $cloudinaryVideo['secure_url'];
        } else {
            throw new Exception('Video file is required.');
        }

        // -------------------- Upload Text File to Cloudinary --------------------
        if (!empty($_FILES['text_file']['tmp_name'])) {
            $textFile = $_FILES['text_file'];

            // Validate file type
            if ($textFile['type'] !== 'text/plain') {
                throw new Exception('Invalid text file type. Only TXT is allowed.');
            }

            // Create a custom public ID using course name and lesson name
            $textFilePublicId = 'lessons/texts/' . $courseName . '-' . $lessonName . '-script';

            // Enforce the .txt extension by appending the extension
            $filePath = $textFile['tmp_name'];
            $fileExtension = '.txt';  // Force the extension as .txt

            // Upload the text file as a 'raw' file (not as a temporary file)
            $cloudinaryText = (new UploadApi())->upload($filePath, [
                'resource_type' => 'raw',  // This specifies that it's a raw file (such as .txt)
                'public_id'     => $textFilePublicId,
                'overwrite'     => true, // If the file already exists, overwrite it
                'format'        => 'txt'  // Explicitly set the file format to txt
            ]);
            $textFileUrl = $cloudinaryText['secure_url'];
        } else {
            throw new Exception('Text file is required.');
        }

        // -------------------- Save to Database --------------------
        $stmt = $pdo->prepare("INSERT INTO lesson (lessonName, courseID, lessonVideo, lessonScript) VALUES (?, ?, ?, ?)");
        $stmt->execute([$lessonName, $courseID, $videoUrl, $textFileUrl]);

        // Return success response
        echo 'success';

    } catch (Exception $e) {
        // Return error message
        echo "Error: " . $e->getMessage();
    }
}
?>
