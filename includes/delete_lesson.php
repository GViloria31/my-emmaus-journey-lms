<?php
require('../../../reg/config.php'); // Adjust the path as needed
require('../../../vendor/autoload.php'); // Include Cloudinary PHP library

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lesson_id'])) {
        $lessonID = $_POST['lesson_id'];

        // Fetch the Cloudinary public ID of the lesson
        $stmt = $pdo->prepare("SELECT lessonVideo FROM lessons WHERE lessonID = :lessonID");
        $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
        $stmt->execute();
        $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$lesson) {
            echo json_encode(['status' => 'error', 'message' => 'Lesson not found.']);
            exit;
        }

        $lessonVideo = $lesson['lessonVideo']; // Assuming this contains the Cloudinary public ID

        // Delete the lesson record from the database
        $stmt = $pdo->prepare("DELETE FROM lessons WHERE lessonID = :lessonID");
        $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
        $stmt->execute();

        // Cloudinary Configuration
        Configuration::instance([
            'cloud' => [
                'cloud_name' => 'db7nbo3lk', // Your Cloudinary cloud name
                'api_key'    => '986724878193914', // Your Cloudinary API key
                'api_secret' => '1ZgglA_GZ7usj8P1bbG-oDTtGqc', // Your Cloudinary API secret
            ],
            'url' => [
                'secure' => true,
            ],
        ]);

        // Delete the file from Cloudinary
        try {
            $uploadApi = new UploadApi();
            $uploadApi->destroy($lessonVideo); // Use the public ID to delete the file
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Lesson deleted from database, but file deletion from Cloudinary failed: ' . $e->getMessage()]);
            exit;
        }

        echo json_encode(['status' => 'success', 'message' => 'Lesson deleted successfully.']);
        exit;
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
        exit;
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}
