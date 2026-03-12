<?php
require '../reg/config.php';

if (isset($_GET['lessonID'])) {
    $lessonID = $_GET['lessonID'];

    try {
        // Establish a database connection
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Fetch lesson details including the current script from 'lesson' table
        $stmt = $pdo->prepare("SELECT lessonName, lessonScript FROM lesson WHERE lessonID = :lessonID");
        $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
        $stmt->execute();
        $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($lesson) {
            ?>
            <div class="container mt-4">
                <h4>Update Script for Lesson: <?= htmlspecialchars($lesson['lessonName']) ?></h4>

                <!-- Show the current manuscript -->
                <div class="input-group mb-3">
                    <label class="input-group-text" for="currentLessonScript">Current Script</label>
                    <input disabled type="text" class="form-control" value="<?= htmlspecialchars($lesson['lessonScript']) ?>">
                </div>

                <!-- Form to upload a new script -->
                <form id="update-script-form" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="lessonScript" class="form-label">Upload New Script</label>
                        <input type="file" class="form-control" id="lessonScript" name="lessonScript" accept=".pdf,.docx,.txt" required>
                    </div>

                    <input type="hidden" name="lessonID" value="<?= htmlspecialchars($lessonID) ?>">
                    <button type="submit" class="btn btn-primary">Update Script</button>
                </form>
            </div>

            <script>
                $('#update-script-form').on('submit', function(event) {
                    event.preventDefault();
                    var formData = new FormData(this);

                    $.ajax({
                        url: 'includes/save_script_update.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            alert(response);
                            window.location.href = 'home.php';  // Redirect to home after successful update
                        }
                    });
                });
            </script>
            <?php
        } else {
            echo 'Lesson not found or no script available.';
        }
    } catch (PDOException $e) {
        echo 'Database error: ' . $e->getMessage();
    }
} else {
    echo 'No lesson selected.';
}
?>
