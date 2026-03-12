<?php
    require '../../../reg/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h2>Select Course to Update</h2>
    <div class="input-group mb-3">
        <label class="input-group-text" for="courseSelect">Select Course</label>
        <select class="form-select" id="courseSelect" name="course_name">
            <option value="">Select a course</option>
            <?php
            // Assuming connection is established
            $pdo = new PDO($dsn, $user, $pass);  // Your existing PDO connection
            $stmt = $pdo->query("SELECT courseID, courseName FROM courses");
            $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($courses as $course): ?>
                <option value="<?= htmlspecialchars($course['courseID']) ?>"><?= htmlspecialchars($course['courseName']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button style="display:block;" id="confirmBtn" class="btn btn-primary" onclick() >Confirm</button>
    
    <!-- Div where the new form will be loaded -->
    <div id="courseFormContainer"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#confirmBtn').click(function() {
			var button = document.getElementById('confirmBtn')
			
            var selectedCourseId = $('#courseSelect').val();
            if (selectedCourseId) {
                $.ajax({
                    url: 'includes/update_course_form.php',  // The new page that will handle updating
                    method: 'GET',
                    data: { courseID: selectedCourseId },
                    success: function(response) {
                        // Load the form into the div
                        $('#courseFormContainer').html(response);
						button.style.display="none";
                    },
                    error: function() {
                        alert('Error loading the form.');
                    }
                });
            } else {
                alert('Please select a course');
            }
        });
    });
</script>
</body>
</html>
