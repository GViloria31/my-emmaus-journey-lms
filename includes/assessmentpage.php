<?php
session_start();
require('../reg/config.php');

// Check if the user is authenticated
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

// Fetch personID based on session email
$email = $_SESSION['email'];
try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch personID from the person table
    $stmt = $pdo->prepare("SELECT personID FROM person WHERE email = :email");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $personID = $stmt->fetchColumn();

    if (!$personID) {
        throw new Exception('User not found.');
    }

    // Retrieve assessmentID from URL
    $assessmentID = isset($_GET['id']) ? $_GET['id'] : '';

    // Retrieve questions and options for the assessment
    $stmt = $pdo->prepare("SELECT questionID, questionText, answerText, optionA, optionB, optionC, optionD FROM questions WHERE assessmentID = :assessmentID");
    $stmt->bindParam(':assessmentID', $assessmentID, PDO::PARAM_INT);
    $stmt->execute();
    $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$questions) {
        throw new Exception('No questions found for this assessment.');
    }

    // Retrieve courseID from the assessment table
    $stmt = $pdo->prepare("SELECT courseID FROM assessments WHERE assessmentID = :assessmentID");
    $stmt->bindParam(':assessmentID', $assessmentID, PDO::PARAM_INT);
    $stmt->execute();
    $courseID = $stmt->fetchColumn();

    if (!$courseID) {
        throw new Exception('Course ID not found for this assessment.');
    }
} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Assessment</h1>
        <form id="assessmentForm">
            <input type="hidden" name="assessmentID" value="<?= htmlspecialchars($assessmentID) ?>">
            <?php foreach ($questions as $index => $question): ?>
                <div class="mb-3">
                    <h5>Question <?= $index + 1 ?>: <?= htmlspecialchars($question['questionText']) ?></h5>
                    
                    <!-- Multiple choice radio buttons -->
                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="answers[<?= $question['questionID'] ?>]" value="<?= $question['optionA'] ?>" required>
                        <label class="form-check-label"><?= htmlspecialchars($question['optionA']) ?></label>
                    </div>
                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="answers[<?= $question['questionID'] ?>]" value="<?= $question['optionB'] ?>" required>
                        <label class="form-check-label"><?= htmlspecialchars($question['optionB']) ?></label>
                    </div>
                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="answers[<?= $question['questionID'] ?>]" value="<?= $question['optionC'] ?>" required>
                        <label class="form-check-label"><?= htmlspecialchars($question['optionC']) ?></label>
                    </div>
                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="answers[<?= $question['questionID'] ?>]" value="<?= $question['optionD'] ?>" required>
                        <label class="form-check-label"><?= htmlspecialchars($question['optionD']) ?></label>
                    </div>
                </div>
            <?php endforeach; ?>
            <button type="button" class="btn btn-success" onclick="checkAnswers()">Submit Answers</button>
        </form>
    </div>

    <!-- Modal to show score -->
    <div class="modal fade" id="scoreModal" tabindex="-1" aria-labelledby="scoreModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="scoreModalLabel">Your Score</h5>
                    <button type="button" class="btn-close" onclick="redirectToHome()" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="scoreText"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="redirectToHome()">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let scorePercentage = 0;
        let certificateExists = false;

        function checkAnswers() {
            const form = document.getElementById('assessmentForm');
            const formData = new FormData(form);
            const answers = {};
            for (const [key, value] of formData.entries()) {
                if (key.startsWith('answers[')) {
                    const questionID = key.match(/\d+/)[0];
                    answers[questionID] = value.trim();
                }
            }

            const correctAnswers = <?= json_encode(array_column($questions, 'answerText', 'questionID')) ?>;
            let score = 0;
            let totalQuestions = Object.keys(correctAnswers).length;

            for (const questionID in answers) {
                if (answers[questionID] === correctAnswers[questionID]) {
                    score++;
                }
            }

            scorePercentage = (score / totalQuestions) * 100;
            const scoreText = `You scored ${score} out of ${totalQuestions}. Percentage: ${scorePercentage}%`;
            document.getElementById('scoreText').textContent = scoreText;

            // Fetch certificate status from the server
            fetch('check_certificate.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ personID: <?= json_encode($personID) ?>, courseID: <?= json_encode($courseID) ?> })
            })
            .then(response => response.json())
            .then(data => {
                certificateExists = data.exists;
                new bootstrap.Modal(document.getElementById('scoreModal')).show();
            });
        }

        function redirectToHome() {
            if (certificateExists) {
                alert("You already have a certificate for this course.");
            } else {
                if (scorePercentage >= 80) {
                    generateCertificate();
                    alert("You passed the assessment! Your certificate is generated.");
                } else {
                    alert("You failed the assessment.");
                }
            }
            window.location.href = '../home.php';
        }

        function generateCertificate() {
            fetch('generate_certificate.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    personID: <?= json_encode($personID) ?>,
                    assessmentID: <?= json_encode($assessmentID) ?>,
                    courseID: <?= json_encode($courseID) ?>
                })
            });
        }
    </script>
</body>
</html>
