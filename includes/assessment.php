<?php
session_start();
require('../reg/config.php');

// Check if user is authenticated
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}

try {
    // Connect to the database
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve courses
    $stmt = $pdo->query("SELECT courseName FROM courses");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo 'Database Error: ' . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Assessment</title>
</head>
<body>
<div class="container mt-5">
    <h2>CREATE NEW ASSESSMENT</h2>
    <form id="assessment-form" method="post" action="includes/add_assessment.php">
        <div class="input-group mb-3">
            <label class="input-group-text" for="courseSelect">Course</label>
            <select class="form-select" id="courseSelect" name="course_name" required>
                <option value="">Select a course</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?= htmlspecialchars($course['courseName']) ?>"><?= htmlspecialchars($course['courseName']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Dropdown to select number of question-answer pairs -->
        <div class="mb-3">
            <label for="numberOfPairs" class="form-label">Number of Question-Answer Pairs</label>
            <select class="form-select" id="numberOfPairs" name="numberOfPairs" required>
                <option value="">Select number of pairs</option>
                <option value="5">5</option>
                <option value="10">10</option>
            </select>
        </div>

        <!-- Container for dynamically added question and answer input fields -->
        <div id="questions-container"></div>

        <button type="submit" class="btn btn-primary mt-3">Submit</button>
    </form>
</div>

<script>
document.getElementById('numberOfPairs').addEventListener('change', function() {
    const numberOfPairs = parseInt(this.value);
    const container = document.getElementById('questions-container');

    // Clear previous input fields
    container.innerHTML = '';

    // Generate input fields based on selected number of pairs
    for (let i = 1; i <= numberOfPairs; i++) {
        const questionGroup = document.createElement('div');
        questionGroup.className = 'mb-3';

        // Question Text Input
        const questionLabel = document.createElement('label');
        questionLabel.textContent = `Question ${i}: `;
        const questionInput = document.createElement('input');
        questionInput.type = 'text';
        questionInput.className = 'form-control';
        questionInput.name = `questions[${i}][questionText]`;
        questionInput.placeholder = `Enter Question ${i}`;
        questionInput.required = true;
        
        // Option Inputs
        const optionsGroup = document.createElement('div');
        optionsGroup.className = 'mb-3';

        for (let j = 1; j <= 4; j++) {
            const optionInput = document.createElement('input');
            optionInput.type = 'text';
            optionInput.className = 'form-control';
            optionInput.name = `questions[${i}][options][${j}]`;
            optionInput.placeholder = `Enter Option ${j}`;
            optionInput.required = true;
            
            // Event listener to make sure options are lowercase
            optionInput.addEventListener('input', function() {
                this.value = this.value.toLowerCase();
            });

            optionsGroup.appendChild(optionInput);
        }

        // Answer Text Input (for the correct answer)
        const correctAnswerGroup = document.createElement('div');
        correctAnswerGroup.className = 'mb-3';
        const correctAnswerInput = document.createElement('input');
        correctAnswerInput.type = 'text';
        correctAnswerInput.className = 'form-control';
        correctAnswerInput.name = `questions[${i}][answerText]`;
        correctAnswerInput.placeholder = 'Enter the correct answer text';
        correctAnswerInput.required = true;

        // Event listener to make sure the answer is lowercase
        correctAnswerInput.addEventListener('input', function() {
            this.value = this.value.toLowerCase();
        });

        questionGroup.appendChild(questionLabel);
        questionGroup.appendChild(questionInput);
        questionGroup.appendChild(optionsGroup);
        questionGroup.appendChild(correctAnswerGroup);
        questionGroup.appendChild(correctAnswerInput);

        container.appendChild(questionGroup);
    }
});
</script>

</body>
</html>
