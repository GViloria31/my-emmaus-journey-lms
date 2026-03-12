<?php
require('../reg/config.php');

// Start the session
session_start();

// Check if user is authenticated
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

// Fetch personID from the database using the email in session
$email = $_SESSION['email'];
$personID = null; // Initialize personID

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch personID based on the email
    $stmt = $pdo->prepare("SELECT personID FROM person WHERE email = :email");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $person = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($person) {
        $personID = $person['personID'];
    } else {
        echo 'User not found.';
        exit;
    }

    // Get the lesson ID from the URL
    $lessonID = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    // Prepare the query to fetch lesson details
    $stmt = $pdo->prepare("SELECT lessonName, lessonVideo, lessonScript, lessonOrder, courseID FROM lesson WHERE lessonID = :lessonID");
    $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch the lesson details
    $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$lesson) {
        echo 'Lesson not found.';
        exit;
    }

    // Fetch the next lesson based on lessonOrder
    $courseID = $lesson['courseID'];
    $currentOrder = $lesson['lessonOrder'];

    $stmt = $pdo->prepare("
        SELECT lessonID 
        FROM lesson 
        WHERE courseID = :courseID AND lessonOrder > :currentOrder 
        ORDER BY lessonOrder ASC 
        LIMIT 1
    ");
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $stmt->bindParam(':currentOrder', $currentOrder, PDO::PARAM_INT);
    $stmt->execute();
    $nextLesson = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if the lesson has already been completed by this user
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM progress WHERE lessonID = :lessonID AND personID = :personID AND completionStatus = 1");
    $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
    $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
    $stmt->execute();
    $completedCount = $stmt->fetchColumn();

} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
    <title><?php echo htmlspecialchars($lesson['lessonName']); ?></title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('../assets/opr.jpg');
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .main-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .main-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
        }

        .next-button {
            padding: 12px 40px;
            font-size: 18px;
            border-radius: 50px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
			float: right;
        }

        .next-button:hover {
            background-color: #45a049;
        }

        .btn-back {
            font-size: 14px;
            color: #fff;
            background-color: #007bff;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            transition: background-color 0.3s ease;
        }

        .btn-back:hover {
            background-color: #0056b3;
        }

        .video-section,
        .download-section,
        .overview-section {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
        }

        .video-section video {
            width: 100%;
            border-radius: 8px;
            height: auto;
        }

        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            padding: 20px;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 500;
            color: #333;
        }

        .card-text {
            font-size: 1rem;
            color: #555;
        }

        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            max-width: 450px;
            width: 100%;
        }

        .modal-buttons button {
            margin: 10px;
        }

        /* Media Queries for Responsiveness */
        @media (max-width: 768px) {
            .main-header h1 {
                font-size: 2rem;
            }

            .next-button {
                font-size: 15px;
            }

            .container {
                padding: 10px;
            }

            .video-section,
            .download-section,
            .overview-section {
                margin-bottom: 10px;
            }
        }

        @media (max-width: 576px) {
            .main-header h1 {
                font-size: 1.8rem;
            }

            .next-button {
                font-size: 14px;
                padding: 10px 30px;
            }

            .btn-back {
                font-size: 12px;
                padding: 8px 16px;
            }

            video {
                width: 100%;
                height: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="main-header">
            <h1 style="color: black;"><b><?php echo htmlspecialchars($lesson['lessonName']); ?></b></h1>
        </div>

        <!-- Go Back Button Section -->
        <div class="conta">
            <button class="btn-back" onclick="history.back()" style="font-size: 15px;">Go Back</button>
		<?php if ($completedCount == 0): ?>
            <button class="next-button" onclick="showCustomModal()" style="font-size: 15px;display: none;">Next</button>
        <?php else: ?>
            <button class="next-button" onclick="goToNextLesson()" style="font-size: 15px;display: none;">Next</button>
        <?php endif; ?>
        </div>
		<br>

        <!-- Main Content Sections -->
        <div class="row">
            <!-- Video Section -->
            <div class="col-md-7 video-section">
                <video id="lessonVideo" controls>
                    <source src="<?php echo htmlspecialchars($lesson['lessonVideo']); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
			<div>
            <h2 style="color: black;"><?php echo htmlspecialchars($lesson['lessonName']); ?></h2>
			
			</div>
            </div>

            <!-- Download Manuscript Section -->
            <div class="col-md-5 download-section">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Download Manuscript</h5>
                        <a href="<?php echo htmlspecialchars($lesson['lessonScript']); ?>" download>
                            <button class="btn-back" style="width:100%">
                                <i class="fa fa-download"></i> Download
                            </button>
                        </a>
                    </div>
                </div>
				<div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Seminar Overview</h5>
                        <iframe src="<?php echo htmlspecialchars($lesson['lessonScript']); ?>" style="width:100%; height:300px;" frameborder="0"></iframe>
                    </div>
                </div>
            </div>
        </div>

    <!-- Custom Modal -->
    <div class="custom-modal" id="customModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); justify-content: center; align-items: center;">
        <div class="modal-content" style="background-color: #fff; padding: 20px; border-radius: 5px; text-align: center; width: 300px;">
            <h5>Confirm Progress</h5>
            <p>Are you sure you want to mark this lesson as completed?</p>
            <div class="modal-buttons">
                <button onclick="closeCustomModal()">Cancel</button>
                <button onclick="saveProgress()">Confirm</button>
            </div>
        </div>
    </div>

    <script>
        // Show the custom modal
        function showCustomModal() {
            document.getElementById('customModal').style.display = 'flex';
        }

        // Close the custom modal
        function closeCustomModal() {
            document.getElementById('customModal').style.display = 'none';
        }

        // Save the progress
        function saveProgress() {
            const lessonID = <?php echo json_encode($lessonID); ?>; // Get lessonID from PHP
            const personID = <?php echo json_encode($personID); ?>; // Get personID from PHP
            
            // Make an AJAX request to save progress
            fetch('save_progress.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ lessonID: lessonID, personID: personID })
            })
            .then(response => response.json())
            .then(data => {
                // Check if the response indicates success
                if (data.success) {
                    alert('Progress saved successfully!');
                    goToNextLesson(); // Go to the next lesson after saving
                } else {
                    alert('Failed to save progress: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while saving progress: ' + error.message);
            });

            // Close the modal after saving progress
            closeCustomModal();
        }

        // Redirect to the next lesson
        function goToNextLesson() {
            const nextLessonID = <?php echo json_encode($nextLesson ? $nextLesson['lessonID'] : null); ?>; // Get next lesson ID
            if (nextLessonID) {
                // Redirect to the next lesson
                window.location.href = 'module.php?id=' + nextLessonID; // Redirect to the next lesson
            } else {
                alert('You have completed all lessons in this course.You are now eligible to take the assessment'); // If no next lesson
            }
        }
    </script>
	<script>
    document.addEventListener("DOMContentLoaded", function() {
        const video = document.getElementById("lessonVideo");
        const nextButtons = document.querySelectorAll(".next-button");

        // Add an event listener to detect when the video ends
        video.addEventListener("ended", function() {
            // Show all buttons with the class "next-button"
            nextButtons.forEach(button => {
                button.style.display = "inline-block";
            });
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const video = document.getElementById("lessonVideo");
        const nextButtons = document.querySelectorAll(".next-button");
        let lastValidTime = 0; // Track the last valid playback position

        // Add event listener to prevent skipping
        video.addEventListener("timeupdate", function () {
            if (video.currentTime > lastValidTime + 1) {
                // If the user tries to skip, reset to the last valid time
                video.currentTime = lastValidTime;
            } else {
                // Update the last valid time
                lastValidTime = video.currentTime;
            }
        });

        // Show buttons when the video ends
        video.addEventListener("ended", function () {
            nextButtons.forEach(button => {
                button.style.display = "inline-block"; // Make the buttons visible
            });
        });

        // Prevent controls like fast-forward
        video.addEventListener("play", function () {
            lastValidTime = video.currentTime; // Reset the last valid time on play
        });
    });
</script>

</body>
</html>
