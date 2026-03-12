<?php
require '../reg/config.php';

if (isset($_GET['lessonID'])) {
    $lessonID = $_GET['lessonID'];

    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    // Fetch the existing lesson details
    $stmt = $pdo->prepare("SELECT lessonVideo FROM lesson WHERE lessonID = :lessonID");
    $stmt->bindParam(':lessonID', $lessonID, PDO::PARAM_INT);
    $stmt->execute();
    $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($lesson) {
?>
        <form id="video-update-form" method="post" enctype="multipart/form-data">
            <div class="input-group mb-3">
                <label class="input-group-text" for="lessonVideo">Current Video</label>
                <input disabled type="text" class="form-control" value="<?= htmlspecialchars($lesson['lessonVideo']) ?>">
            </div>

            <div class="input-group mb-3">
                <label class="input-group-text" for="lessonVideo">New Video</label>
                <input type="file" class="form-control" id="lessonVideo" name="lessonVideo" required>
            </div>

            <button type="submit" class="btn btn-primary">Update Video</button>
        </form>

        <script>
            $('#video-update-form').on('submit', function(event) {
                event.preventDefault();

                var formData = new FormData(this);
                formData.append('lessonID', <?= $lessonID ?>);

                $.ajax({
                    url: 'includes/save_video.php',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        alert(data);  // Show success message
                        window.location.href = 'home.php';  // Redirect to home
                    }
                });
            });
        </script>
<?php
    } else {
        echo "No lesson found.";
    }
}
?>
