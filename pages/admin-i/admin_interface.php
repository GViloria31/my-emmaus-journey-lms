<?php
require('../../reg/validatehome.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="css/style.css" rel="stylesheet">
		<title>Admin Interface</title>
    <style>
        .menu-item, .crud-button {
            cursor: pointer;
        }
        .search-box {
            flex-grow: 1;
            max-width: 300px;
            margin: auto;
        }
    </style>
	 <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<main>
	<div style = "background: white; padding: 20px; border-radius: 10px; float: left; margin: 20px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);" >
	<center><h2>Users Menu</h2></center>
	<hr>
            <div class="col-12">
                <button style="width: 270px;" class="btn btn-outline-secondary crud-button" data-page="includes/user_approval.php">Registrations</button><br><br>
				<button style="width: 270px;" class="btn btn-outline-secondary crud-button" data-page="includes/user_course_progress.php">Users Progress</button><br><br>
				<button style="width: 270px;" class="btn btn-outline-secondary crud-button" data-page="includes/roles.php">User Roles</button><br><br>
				<button style="width: 270px;" class="btn btn-outline-secondary crud-button" data-page="includes/generate_report.php">Report</button><br><br>
				<center><h2>Options</h2></center><hr>
                <button style="width: 270px;" class="btn btn-outline-secondary crud-button" data-page="pages/crud/createcourse.php">Create Course</button><br><br>
                <button style="width: 270px;" class="btn btn-outline-secondary crud-button" data-page="pages/crud/createlesson.php">Create Lesson</button><br><br>
                <button style="width: 270px;" class="btn btn-outline-secondary crud-button" data-page="includes/assessment.php">Create Assessment</button><br><br>
                <button style="width: 270px;" class="btn btn-outline-secondary crud-button" data-page="pages/crud/update_detail.php">Update</button><br><br>
                <button style="width: 270px;" class="btn btn-outline-secondary crud-button" data-page="pages/crud/delete.php">Delete</button><br><br>
            </div>
        </div>
    <div style = "width: 70%; background: white; padding: 20px; border-radius: 10px; float: right; margin: 15px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);" class="conta mt-4">
        <div class="row mt-4">
            <div class="col-12" id="crud-content">
                <!-- CRUD forms and content will be loaded here -->
            </div>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<script src="js/admin.js" ></script>
<script>
    $(document).ready(function() {
    $('.crud-button').click(function() {
        var page = $(this).data('page');
        $('#crud-content').load(page, function(response, status, xhr) {
            if (status == "error") {
                $('#crud-content').html('<div class="alert alert-danger">Error loading page: ' + xhr.status + " " + xhr.statusText + '</div>');
            }
        });
    });
});
  var x = document.getElementById("asshole");
  if (x.style.display === "block") {
    x.style.display = "none";
  } else {
    x.style.display = "none";
  }
</script>
</body>
</html>
