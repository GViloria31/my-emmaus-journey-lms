<?php
require('../reg/config.php');

// Decode JSON data from request
$data = json_decode(file_get_contents('php://input'), true);

// Check if required data is provided
if (isset($data['personID']) && isset($data['courseID'])) {
    try {
        // Initialize database connection
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Define path for storing certificates
        $certificateFolder = 'certificates/';
        if (!file_exists($certificateFolder)) {
            mkdir($certificateFolder, 0777, true);  // Create folder if it doesn't exist
        }

        // Create a unique filename for the certificate
        $certificateFileName = 'certificate_' . $data['personID'] . '_' . $data['courseID'] . '.html';
        $filePath = $certificateFolder . $certificateFileName;

        // Fetch user's full name and course name
        $stmt = $pdo->prepare("SELECT CONCAT(UPPER(firstName), ' ', UPPER(lastName)) AS fullName FROM person WHERE personID = :personID");
        $stmt->bindParam(':personID', $data['personID'], PDO::PARAM_INT);
        $stmt->execute();
        $userName = $stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT courseName FROM courses WHERE courseID = :courseID");
        $stmt->bindParam(':courseID', $data['courseID'], PDO::PARAM_INT);
        $stmt->execute();
        $courseName = $stmt->fetchColumn();

        // Check if user or course data is not found
        if (!$userName || !$courseName) {
            throw new Exception('User or course not found.');
        }

        // Generate certificate HTML content
        $html = '
       <!DOCTYPE html>
<html>
<head>
    <style type="text/css">
        body, html { 
            margin: 0; 
            padding: 0; 
            height: 100%; 
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f0f0f0; /* Optional background color */
        }
        body {
            color: black;
            font-family: Georgia, serif;
            font-size: 24px;
            text-align: center;
        }
        .container {
            border: 20px solid tan;
            width: 1022px;
            height: 693px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .logo { 
            color: tan; 
            font-size: 32px; 
            font-weight: bold; 
        }
        .marquee { 
            color: tan; 
            font-size: 48px; 
            margin: 20px 0; 
        }
        .assignment { 
            margin: 20px 0; 
            font-size: 28px;
        }
        .person {
            border-bottom: 2px solid black;
            font-size: 32px;
            font-style: italic;
            margin: 20px auto;
            width: 60%;
            padding: 10px;
            text-align: center;
        }
        .reason { 
            margin: 20px 0; 
            font-size: 24px; 
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">An Organization</div>
        <div class="marquee">Certificate of Completion</div>
        <div class="assignment">This certificate is presented to</div>
        <div class="person">' . htmlspecialchars(strtoupper($userName)) . '</div>
        <div class="reason">For participating in the course: ' . htmlspecialchars($courseName) . '.</div>
    </div>
</body>
</html>
';

        // Save the certificate HTML to a file
        file_put_contents($filePath, $html);

        // Insert certificate record in the database
        $stmt = $pdo->prepare("INSERT INTO certificates (personID, courseID, filePath, issueDate) VALUES (:personID, :courseID, :filePath, NOW())");
        $stmt->bindParam(':personID', $data['personID'], PDO::PARAM_INT);
        $stmt->bindParam(':courseID', $data['courseID'], PDO::PARAM_INT);
        $stmt->bindParam(':filePath', $filePath, PDO::PARAM_STR);
        $stmt->execute();

        // Return success response
        echo json_encode(['status' => 'success', 'filePath' => $filePath]);

    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Missing necessary data: personID or courseID']);
}
?>
