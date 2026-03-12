<?php
require '../reg/config.php';
if (isset($_GET['courseID'])) {
    $courseID = intval($_GET['courseID']);
    
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Assuming $pdo is your PDO connection
    $stmt = $pdo->prepare("SELECT courseName, course_detail FROM courses WHERE courseID = :courseID");
    $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
    $stmt->execute();
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($course) {
        ?>
        <h3>Update Course: <?= htmlspecialchars($course['courseName']) ?></h3>
        <form id="update-course-form">
            <div class="mb-3">
                <label for="courseName" class="form-label">New Course Name</label>
                <input type="text" class="form-control" id="courseName" name="course_name" value="<?= htmlspecialchars($course['courseName']) ?>">
            </div>
            <div class="mb-3">
                <label for="courseDetail" class="form-label">New Course Detail</label>
                <textarea class="form-control" id="courseDetail" name="course_detail" rows="3"><?= htmlspecialchars($course['course_detail']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>

        <script>
            $('#update-course-form').on('submit', function(event) {
    event.preventDefault();
    var formData = $(this).serialize();

    $.ajax({
        url: 'includes/process_update_course.php',  // PHP file to handle the update
        method: 'POST',
        data: formData + '&courseID=<?= $courseID ?>',
        success: function(response) {
            var result = JSON.parse(response);
            if (result.status === 'success') {
                alert(result.message);  // Optional: show a success message
                window.location.href = 'home.php';  // Redirect to home.php
            } else {
                alert(result.message);  // Show error message if any
            }
        },
        error: function() {
            alert('Error updating the course.');
        }
    });
});

        </script>
        <?php
    } else {
        echo 'Course not found.';
    }
} else {
    echo 'Invalid Course ID.';
}
