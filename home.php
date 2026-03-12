<?php
require('reg/validatehome.php');
?>

<?php
// Start session only if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in by checking the session
if (!isset($_SESSION['email'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

// User is logged in, continue with the page
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="css/style.css" rel="stylesheet">
    <title>Learning Management System</title>
    <style>
        .menu-item {
            cursor: pointer;
        }
        .search-box {
            flex-grow: 1;
            max-width: 300px;
            margin: auto;
        }
        body {
            background-image: url('assets/mom3.jpg'); 
            background-repeat: no-repeat;
            background-size: cover;
        }
        .nav-item {
           
            border-radius: 10px;
            margin-right: 10px;
        }
        .nav-item:hover {
            background-color: #46515c;
        }
		.back{
			background-color:#0463af;
		}
		
		@media(max-width: 768px) {
			#bot {

			}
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

<div class="contain px-0" style="position: fixed; top: 0; width: 100%; z-index: 100; border-radius: 50px; display: inline-block;" >
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand" href="home.php">
                <img src="assets/lmsray.png" width="40" height="40" alt="LMS" style="margin: auto;" id="homer">
                <span class="d-none">LMS SYSTEM</span>
            </a>
			<br>
            <form class="d-flex search-box" style="width: 35%;" >
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" id="searchInput">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
            </form>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (in_array('User', $roles)): ?>
						<li class="nav-item">
                            <span style="color: orange;" onclick="myFunction()" class="nav-link menu-item" data-page="includes/user_progress.php"><b>PROGRESS</b></span>
                        </li>
                        <li class="nav-item">
                            <span style="color: orange;" onclick="myFunction()" class="nav-link menu-item" data-page="pages/user-i/view_enrolled_courses.php"><b>MY COURSE</span>
                        </li>
                    <?php endif; ?>
                    <?php if (in_array('Lecturer', $roles)): ?>
                        <li class="nav-item">
                            <span style="color: orange;" class="nav-link menu-item" data-page="pages/lecturer-i/lecturer_interface.php"><b>LECTURER DASHBOARD</b></span>
                        </li>
                    <?php endif; ?>
                    <?php if (in_array('Manager', $roles)): ?>
                        <li class="nav-item">
                            <span style="color: orange;" class="nav-link menu-item" data-page="pages/manager-i/manager_interface.php"><b>MANAGER DASHBOARD</b></span>
                        </li>
                    <?php endif; ?>
                    <?php if (in_array('Admin', $roles)): ?>
                        <li class="nav-item">
                            <span style="color: orange;" class="nav-link menu-item" data-page="pages/admin-i/admin_interface.php"><b>ADMIN DASHBOARD</b></span>
                        </li>
                    <?php endif; ?>
                    <div class="dropdown">
                        <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php echo htmlspecialchars($user['email']); ?>
                        </a>
                        <ul class="dropdown-menu" style="width: 100%;">
                            <li class="nav-itema">
                                <span class="dropdown-item menu-item" onclick="myFunction()" data-page="pages/profile_content.php">Profile</span>
                            </li>
							<li>
                                <span class="dropdown-item menu-item" onclick="myFunction()" data-page="pages/about_us.php">About Us</span>
                            </li>
                            <li><a class="dropdown-item" href="logout.php" style="color: red;">Logout</a></li>
                        </ul>
                    </div>
                </ul>
            </div>
        </div>
    </nav>
</div>
<main>
<?php if (in_array('User', $roles)): ?>
<div class="container-xxl bg-primary p-0" id="headman">
        <div class="container-fluid header bg-white p-0" style="width: 100%;">
            <div class="row g-0 align-items-center flex-column-reverse flex-md-row">
                <div class="col-md-6 p-5 mt-lg-5">
                    <h1 class="display-5 animated fadeIn mb-4">Find A <span style="color: Blue">Connection</span> To your Faith</h1>
                    <p class="animated fadeIn mb-4 pb-2">Start learning today and partake in a multitude of
					seminars in our offered courses and lessons. </p>
                    <a href="#starter" class="btn btn-primary py-3 px-5 me-3 animated fadeIn">Get Started</a>
                </div>
                <div class="col-md-6 animated fadeIn">
                    <div class="owl-carousel header-carousel">
                        <div class="owl-carousel-item">
                            <img class="img-fluid" src="img/carousel-1.jpg" alt="">
                        </div>
                        <div class="owl-carousel-item">
                            <img class="img-fluid" src="img/carousel-2.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="back container-xxl py-5 text-white" id="headman">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                        <div class="about-img position-relative overflow-hidden p-5 pe-0">
                            <img class="img-fluid w-100" src="img/about.jpg">
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                        <h1 class="mb-4 text-white">Our Mother of Perpetual Help Parish</h1>
                        <p class="mb-4">Our Mother of Perpetual Help Parish, located in Mabini Homesite, Cabanatuan City, is the locale of the system and is our current provider of seminarians and their enlighteing lectures in the words of God.</p>
                        <h3 class="text-white"><i class="fa text-primary fa-check me-3"></i>In God We Trust</h3>
                        <h3 class="text-white"><i class="fa text-primary fa-check me-3"></i>Her Healing Hands</h3>
                        <h3 class="text-white"><i class="fa text-primary fa-check me-3"></i>We Live to Serve</h3>
                    </div>
                </div>
            </div>
        </div>
</div>

<?php endif; ?>
    <div class="cont" style="background-image: url('');">
        <div class="color-overlay d-flex"></div>
    </div><div id="starter"></div>
	<br>
	<br>
	<br>
	<br>



	<center><H2>
				<?php 
                if ($user['IsUser']) echo 'Welcome to the Learning Management System';
                if ($user['IsLecturer']) echo 'Welcome to the Learning Management System';
                if ($user['IsManager']) echo 'Content Management System';
                if ($user['IsAdmin']) echo 'Admin Dashboard';
                ?></H2></center>
	<hr class="newt">
	
    <div class="containa" id="dashboard">
	 <div class="contain">
	
    <!-- Dynamic content will be loaded here -->
	
	</div>
	</div>
	<!-- Footer Start -->
        <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn"  data-wow-delay="0.1s" id="asshole">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white mb-4">Get In Touch</h5>
                        <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Mabini Homesite, Cabanatuan City, Nueva Ecija</p>
                        <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>(044) 958 3808</p>
                        <p class="mb-2"><i class="fa fa-envelope me-3"></i>@DambanaCabanatuan</p>
						<br>
                        <div class="d-flex pt-2">
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light btn-social" href="https://www.facebook.com/DambanaCabanatuan/"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-6">
                        <h5 class="text-white mb-4">Photo Gallery</h5>
                        <div class="row g-2 pt-2">
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-1.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-2.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-3.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-4.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-5.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img class="img-fluid rounded bg-light p-1" src="img/property-6.jpg" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <img src="assets/Dio.png" height="230px;" width="200px;" id="bot" style="margin-left: 15px;">
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="copyright">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                            &copy; <a class="border-bottom" href="#">Emmaus.com</a>, All Right Reserved. 
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>
<!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <!-- Template Javascript -->
    <script src="js/main.js"></script>
<script>
$(document).ready(function() {
    // Check user role and determine which courses file to load
    const roles = <?php echo json_encode($roles); ?>;
    let coursesFile = 'includes/courses.php'; // Default for Enrollees

    if (roles.includes('Lecturer') || roles.includes('Manager') || roles.includes('Admin')) {
        coursesFile = 'includes/courses00.php'; // For Lecturer, Manager, and Admin
    }

    // Load courses initially
    loadCourses();

    // Handle search form submission
    $('form').on('submit', function(event) {
        event.preventDefault();
        const searchTerm = $('#searchInput').val();
        loadCourses(searchTerm);
    });

    // Function to load courses with optional search term
    function loadCourses(searchTerm = '') {
        $.ajax({
            url: coursesFile,
            type: 'GET',
            data: { search: searchTerm },
            success: function(response) {
                $('#dashboard').html(response);
            },
            error: function() {
                $('#dashboard').html('<p>There was an error loading the courses.</p>');
            }
        });
    }
});

</script>


<script src="js/home.js"></script>
<script>
function myFunction() {
  var x = document.getElementById("headman");
  if (x.style.display === "block") {
    x.style.display = "none";
  } else {
    x.style.display = "none";
  }
}
</script>
<script>
function myFunction() {
  var x = document.getElementById("asshole");
  if (x.style.display === "block") {
    x.style.display = "none";
  } else {
    x.style.display = "none";
  }
}
</script>
</body>
</html>
