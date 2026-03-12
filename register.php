<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">    
    <link rel="stylesheet" href="css/register.css">
    <link href="css/register.css" rel="stylesheet">
</head>
<style>
    body {
        background-image: url('assets/imam.jpg'); 
        background-repeat: no-repeat;
        background-size: cover;
    }
</style>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body">
                        <img src="assets/lmsr.png" class="img-fluid" alt="Image" style="margin-left: 25px; width: 60px; height: 50px; float: left;"> 
                        <h2 class="card-title text-center mb-4">Registration Form</h2>
                        <hr>
                        <form method="POST" action="includes/process.registration.php" class="needs-validation" novalidate>
                            <!-- Last Name -->
                            <div class="mb-1 row">
                                <label for="lastName" class="col-md-4 col-form-label form-label-left">Last Name:</label>
                                <div class="col-md-8">
                                    <input type="text" name="lastName" class="form-control" id="lastName" required>
                                    <div class="invalid-feedback">Please provide a last name.</div>
                                </div>
                            </div>
                            
                            <!-- First Name -->
                            <div class="mb-1 row">
                                <label for="firstName" class="col-md-4 col-form-label form-label-left">First Name:</label>
                                <div class="col-md-8">
                                    <input type="text" name="firstName" class="form-control" id="firstName" required>
                                    <div class="invalid-feedback">Please provide a first name.</div>
                                </div>
                            </div>
                            
                            <!-- Middle Name -->
                            <div class="mb-1 row">
                                <label for="middleName" class="col-md-4 col-form-label form-label-left">Middle Name:</label>
                                <div class="col-md-8">
                                    <input type="text" name="middleName" class="form-control" id="middleName">
                                </div>
                            </div>
                            
                            <!-- Gender -->
                            <div class="mb-1 row">
                                <label class="col-md-4 col-form-label form-label-left">Gender:</label>
                                <div class="col-md-8">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="male" value="male" required>
                                        <label class="form-check-label" for="male">Male</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="female" value="female" required>
                                        <label class="form-check-label" for="female">Female</label>
                                    </div>
                                    <div class="invalid-feedback">Please select your gender.</div>
                                </div>
                            </div>
                            
                            <!-- Birth Date -->
                            <div class="mb-1 row">
                                <label for="birthdate" class="col-md-4 col-form-label form-label-left">Birth Date:</label>
                                <div class="col-md-8">
                                    <input type="date" name="birthdate" class="form-control" id="birthdate" required>
                                    <div class="invalid-feedback">Please provide a valid birthdate.</div>
                                </div>
                            </div>
                            
                            <!-- Email -->
                            <div class="mb-1 row">
                                <label for="email" class="col-md-4 col-form-label form-label-left">Email:</label>
                                <div class="col-md-8">
                                    <input type="email" name="email" class="form-control" id="email" required>
                                    <div class="invalid-feedback">Please provide a valid email.</div>
                                </div>
                            </div>
                            <!-- Email Availability Check -->
                            <div id="emailStatus"></div>

                            <!-- Mailing Address -->
                            <div class="mb-1 row">
                                <label for="mailingAddress" class="col-md-4 col-form-label form-label-left">Mailing Address:</label>
                                <div class="col-md-8">
                                    <input type="text" name="mailingAddress" class="form-control" id="mailingAddress" required>
                                    <div class="invalid-feedback">Please provide your mailing address.</div>
                                </div>
                            </div>

                            <!-- Parish Dropdown -->
                            <div class="mb-1 row">
                                <label for="parish" class="col-md-4 col-form-label form-label-left">Parish:</label>
                                <div class="col-md-8">
                                    <select name="parish" class="form-control" id="parish" required>
                                        <option value="">Select Parish</option>
                                        <option value="Our Mother of Perpetual Help Parish(Mabini Homesite)">Our Mother of Perpetual Help Parish (Mabini Homesite)</option>
                                        <option value="Sto. Nino Parish Church(Kapitan Pepe)">Sto. Nino Parish Church (Kapitan Pepe)</option>
                                        <option value="St. Joseph, Husband of Mary Parish Church(Bangad)">St. Joseph, Husband of Mary Parish Church (Bangad)</option>
                                        <option value="St. Vincent Ferrer(Mayapyap)">St. Vincent Ferrer (Mayapyap)</option>
                                    </select>
                                    <div class="invalid-feedback">Please select your parish.</div>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-1 row">
                                <label for="password" class="col-md-4 col-form-label form-label-left">Password:</label>
                                <div class="col-md-8">
                                    <input type="password" name="password" class="form-control" id="password" pattern="[A-Za-z0-9]{6,15}" required>
                                    <div id="passwordFeedback" class="form-text text-muted"></div>
                                    <div class="invalid-feedback">Password must be 6-15 characters long and contain only letters and numbers.</div>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-1 row">
                                <label for="confirmPassword" class="col-md-4 col-form-label form-label-left">Confirm Password:</label>
                                <div class="col-md-8">
                                    <input type="password" name="confirmPassword" class="form-control" id="confirmPassword" required>
                                    <div id="confirmPasswordFeedback" class="form-text text-muted"></div>
                                    <div class="invalid-feedback">Please confirm your password.</div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary custom-btn">Register</button>
                                <small class="d-block mt-2">Already have an account? <a href="login.php">Login</a></small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="js/register.js"></script>

    <!-- AJAX to check if email is already taken -->
    <script>
 const emailInput = document.getElementById('email');
const emailStatus = document.getElementById('emailStatus');

emailInput.addEventListener('input', function() {
    const email = emailInput.value;

    if (email.length > 0) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'includes/check_email.php', true);  // Keep as POST
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (xhr.status === 200) {
                emailStatus.innerHTML = xhr.responseText;
            }
        };
        xhr.send('email=' + encodeURIComponent(email));  // Send as POST
    } else {
        emailStatus.innerHTML = '';
    }
});

    </script>
</body>
</html>
