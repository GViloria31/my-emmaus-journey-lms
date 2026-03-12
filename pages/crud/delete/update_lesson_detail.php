<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
    <form id="lesson-form" method="post" enctype="multipart/form-data">
    <div class="input-group mb-3">
            <label class="input-group-text" for="courseSelect">Course</label>
            <select class="form-select" id="courseSelect" name="course_name" required>
                <option value="">Select a course</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?= htmlspecialchars($course['courseName']) ?>"><?= htmlspecialchars($course['courseName']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input-group mb-3">
            <label class="input-group-text" for="courseSelect">Lesson</label>
            <select class="form-select" id="courseSelect" name="course_name" required>
                <option value="">Select a lesson</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?= htmlspecialchars($course['courseName']) ?>"><?= htmlspecialchars($course['courseName']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
</body>
</html>