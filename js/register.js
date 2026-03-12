(function() {
    'use strict';

    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                // Parish validation
                var parish = document.getElementById('parish');
                if (parish.value === "") {
                    parish.setCustomValidity("Please select your parish.");
                } else {
                    parish.setCustomValidity("");
                }

                // General form validation
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);

    var password = document.getElementById('password');
    var confirmPassword = document.getElementById('confirmPassword');
    var passwordFeedback = document.getElementById('passwordFeedback');
    var confirmPasswordFeedback = document.getElementById('confirmPasswordFeedback');

    function validatePassword() {
        var passwordPattern = /^[A-Za-z0-9]{6,15}$/;
        if (passwordPattern.test(password.value)) {
            passwordFeedback.textContent = '';
            password.setCustomValidity('');
        } else {
            passwordFeedback.textContent = 'Password must be 6-15 characters long and contain only letters and numbers.';
            password.setCustomValidity('Invalid');
        }
    }

    function validateConfirmPassword() {
        if (password.value === confirmPassword.value) {
            confirmPasswordFeedback.textContent = 'Passwords match.';
            confirmPasswordFeedback.classList.add('text-success');
            confirmPasswordFeedback.classList.remove('text-danger');
            confirmPassword.setCustomValidity('');
        } else {
            confirmPasswordFeedback.textContent = 'Passwords do not match.';
            confirmPasswordFeedback.classList.add('text-danger');
            confirmPasswordFeedback.classList.remove('text-success');
            confirmPassword.setCustomValidity('Invalid');
        }
    }

    password.addEventListener('input', validatePassword);
    confirmPassword.addEventListener('input', validateConfirmPassword);
})();
