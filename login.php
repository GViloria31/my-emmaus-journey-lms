<?php
session_start();

// Check if user is already logged in and redirect to home.php
if (isset($_SESSION['email'])) {
    header("Location: home.php");
    exit();
}

if (isset($_GET['waitingApproval']) && $_GET['waitingApproval'] == 1) {
    echo '<script type="text/javascript">
            window.onload = function() {
                alert("Your account is not yet approved by the admin.");
            };
          </script>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">    
	<link rel="stylesheet" href="css/login.css">
    <title>Login</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        background-image: url('assets/imam.jpg');
        margin: auto;
		width: 100%;
        background-size: cover;
        background-repeat: no-repeat;
        color: white;
		
    }
	#floa{
		  margin-right: 130px;
		  margin-top: 60px;
		  float: right;

	  }
	  
	.invalid-feedback{
		
	}
	@media(max-width: 768px) {
      #homer  {
            display:none;
		
   }
   	  body{
		 background-size: cover;
		background-repeat: no-repeat;
	  }
	  #floa{
		  width: 100%;
		  margin-top: -30px;
		  margin-right: 0px;
	  }
	  #plo{
		  width: 200px;
		  height: 205px;
	  }
 }
</style>
<body>
    <br><br>
    <img src="assets/slider.png" width="655" style="float:left;" id="homer">
    <div id="floa">
    <div class="container justify-content-center">
    <div class="row justify-content-center">
            <div class="col-md-5">
                <center><img src="assets/lmsray.png" class="img-fluid" alt="Centered Image" style="text-shadow: 10px;" id="plo"></center>
            </div>
    </div>
    </div>
    <div class="container mt-3" style=" max-width: 350px;">
        <div class="row justify-content-center">
            <div class="col-md-7" style="width: 100%;">
                    <div class="card-body" > 
                        <h2 class="text-center">LOG IN</h2><hr>
                        <form method="POST" action="includes/process.login.php" class="needs-validation" novalidate>
                            <div class="form-group">
                                <label for="username" class="form-label">Email:</label>
                                <input type="email" name="username" class="form-control" id="username" pattern="^[A-Za-z0-9@.]+$" required>
                                <div class="invalid-feedback">
                                    <p>Please enter a valid email address.</p>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="password" class="form-label">Password:</label>
                                <input type="password" name="password" class="form-control" pattern="^[A-Za-z0-9]{6,15}$" required>
                                <div class="invalid-feedback">
                                    <p>Password must be 6-15 characters long and contain only letters and numbers.</p>
                                </div>
                            </div><br>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-md-4 custom-btn rounded-pill" style="background-color: #24A0ED;">Login</button>
                            </div>
                        </form>
                    </div>
            </div>
        </div>
    </div>
    <center><small class="d-block mt-2">Don't have an account? <a style="color: lime;" href="register.php"> Create one</a></small><center>
		<br>
	<br>
	<br>
    </div>


    <script>
        (function() {
            'use strict';

            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Check if the waitingApproval session variable is set, if so show the alert
        <?php if (isset($_SESSION['waitingApproval']) && $_SESSION['waitingApproval'] == true): ?>
            alert("Your account is not yet approved by the admin.");
            <?php unset($_SESSION['waitingApproval']); ?>
        <?php endif; ?>
    </script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
