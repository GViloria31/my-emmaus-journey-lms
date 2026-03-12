<?php
require '../reg/config.php';

if (isset($_POST['lessonID']) && isset($_FILES['lessonScript'])) {
    $lessonID = $_POST['lessonID'];
    $lessonScript = $_FILES['lessonScript']['name'];

    // Define the directory where scripts will be saved
    $targetDir = "C:/xampp/htdocs/emmaus/uploads/";
    $targetFile = $targetDir . basename($lessonScript);

    // Check if the file was uploaded without any errors
    if (move_uploaded_file($_FILES['lessonScript']['tmp_name'], $targetFile)) {

        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Update the lessonScript field in the database
        $stmt = $pdo->prepare("UPDATE lesson SET lessonScript = :lessonScript WHERE lessonID = :lessonID");
        $stmt->bindParam(':lessonScript', $lessonScript, PDO::PARAM_STR);
        $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo "Script updated successfully!";
        } else {
            echo "Failed to update script in the database.";
        }
    } else {
        echo "Failed to upload script file.";
    }
} else {
    echo "Invalid request.";
}
?>
