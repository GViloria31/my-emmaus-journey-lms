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
            mkdir($certificateFolder, 0777, true); // Create folder if it doesn't exist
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

        // Generate a unique reference number
        do {
            $referenceNumber = sprintf('%04d-%04d', mt_rand(0, 9999), mt_rand(0, 9999));
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM certificates WHERE referenceNumber = :referenceNumber");
            $stmt->bindParam(':referenceNumber', $referenceNumber, PDO::PARAM_STR);
            $stmt->execute();
            $exists = $stmt->fetchColumn();
        } while ($exists > 0);

        // Get the current date
        $issueDate = date('F d, Y');

        // Generate certificate HTML content
        $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate of Completion</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Playfair Display", serif;
            background-color: #f3f4f6;
            padding: 0;
            margin: 0;
        }
        .certificate {
            width: 90%;
            max-width: 1000px;
            margin: 50px auto;
            border: 12px double #4CAF50;
            background: linear-gradient(135deg, #ffffff, #eaf5e9);
            text-align: center;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
            padding: 40px;
        }
        .certificate h1 {
            font-family: "Great Vibes", cursive;
            font-size: 3.5em;
            color: #2c3e50;
            margin: 20px 0;
        }
        .certificate h2 {
            font-size: 1.8em;
            color: #34495e;
            margin: 20px 0;
            text-transform: uppercase;
        }
        .certificate .name {
            font-size: 2.5em;
            font-weight: 700;
            margin: 30px 0;
            color: #1abc9c;
            font-family: "Playfair Display", serif;
            text-decoration: underline;
        }
        .certificate .course {
            font-size: 1.8em;
            margin: 20px 0;
            font-style: italic;
            color: #8e44ad;
        }
        .certificate p {
            font-size: 1.2em;
            color: #2c3e50;
            margin: 15px 0;
        }
        .certificate .reference {
            font-size: 1.1em;
            margin-top: 30px;
            color: #7f8c8d;
            font-style: italic;
        }
        .certificate .footer {
            margin-top: 40px;
            font-size: 1em;
            color: #95a5a6;
        }

        .seal {
            width: 120px;
            height: auto;
            position: absolute;
            bottom: -60px;
            right: -60px;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <h1>Certificate of Completion</h1>
        <h2>This Certificate is Proudly Presented To</h2>
        <div class="name">' . $userName . '</div>
        <p>For successfully completing the course</p>
        <div class="course">' . $courseName . '</div>
        <p>with excellence and dedication.</p>
        <div class="reference">Reference Code: <strong>' . $referenceNumber . '</strong></div>
        <div class="footer">
            <p>Issued by: The Mother of Perpetual Help Parish LMS</p>
            <p>Date: ' . $issueDate . '</p>
        </div>
    </div>
</body>
</html>';

        // Save the certificate HTML to a file
        file_put_contents($filePath, $html);

        // Insert certificate record in the database
        $stmt = $pdo->prepare("INSERT INTO certificates (personID, courseID, referenceNumber, filePath, issueDate) VALUES (:personID, :courseID, :referenceNumber, :filePath, NOW())");
        $stmt->bindParam(':personID', $data['personID'], PDO::PARAM_INT);
        $stmt->bindParam(':courseID', $data['courseID'], PDO::PARAM_INT);
        $stmt->bindParam(':referenceNumber', $referenceNumber, PDO::PARAM_STR);
        $stmt->bindParam(':filePath', $filePath, PDO::PARAM_STR);
        $stmt->execute();

        // Return success response
        echo json_encode(['status' => 'success', 'filePath' => $filePath, 'referenceNumber' => $referenceNumber]);

    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Missing necessary data: personID or courseID']);
}
?>
