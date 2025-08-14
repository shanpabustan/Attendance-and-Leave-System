<?php
$success = false;
$email_exists = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'connect.php';
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $gender = $_POST['gender'];

    $sql = "SELECT * FROM `signup` WHERE email = '$email'";
    $result = mysqli_query($con, $sql);

    if ($result) {
        $num = mysqli_num_rows($result);

        if ($num > 0) {
            $email_exists = true;
        } else {
            // Generate a random employee number
            $employee_number = rand(10000, 99999);

            $sql = "INSERT INTO `signup` (fname, lname, email, pass, gender, employee_number) 
                    VALUES ('$firstname', '$lastname', '$email', '$password', '$gender', '$employee_number')";

            $result = mysqli_query($con, $sql);

            if ($result) {
                $success = true;
            } else {
                die(mysqli_error($con));
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an Employee Account</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>
<div class="alert-container">
        <?php 
        if ($email_exists):
            echo '<div class="alert alert-danger alert-dismissible" role="alert">
                <strong>Sorry :(</strong> Account is already exist
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        endif;

        if ($success):
            echo '<div class="alert alert-success alert-dismissible" role="alert">
                <strong>Success! </strong> Account creation is Successful :)
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        endif;
        ?>
    </div>
     <section>
            <div class = "wave wave1"></div>
            <div class = "wave wave2"></div>
            <div class = "wave wave3"></div>
            <div class = "wave wave4"></div>
        </section>
    <div class="main">
        <div class="signup">
            <h2> Create an Employee Account</h2>
            <p>It's quick and easy</p>

            <form name="signupForm" method="POST" action="signup.php" onsubmit="return validateForm()">
                <label>First Name</label>
                <i class="far fa-user">
                    <input type="text" name="fname" placeholder="Juan">
                </i>

                <label>Last Name</label>
                <i class="far fa-user">
                    <input type="text" name="lname" placeholder="Pedro">
                </i>

                <label>Email</label>
                <i class="fas fa-address-card">
                    <input type="text" name="email" placeholder="Track-IT@gmail.com">
                </i>

                <label>Password</label>
                <i class="fas fa-unlock-alt">
                    <div class="hide">
                        <input type="password" name="password" placeholder="******" id="pass" oninput="this.setCustomValidity('');">
                        <img id="pass-icons" class="iconss" src="eye-off.svg" onclick="TogglePassVisibility('pass')" alt="">
                    </div>
                </i>
                <p id="password-strength-message"></p> <!-- Unique ID for password strength -->

                <label>Confirm Password</label>
                <i class="fas fa-unlock-alt">
                    <div class="hide">
                        <input type="password" name="cpassword" placeholder="******" id="confirm-pass" oninput="this.setCustomValidity('');">
                        <img id="confirm-pass-icons" class="iconss" src="eye-off.svg" onclick="TogglePassVisibility('confirm-pass')" alt="">
                    </div>
                </i>
                <p id="confirm-password-strength-message"></p>
        

        <!-- Radio buttons for gender-->
        <div class="gender-radio">
            <label>Gender</label>
            <div class="radio-group">
                <input type="radio" name="gender" id="male" value="Male">
                <label for="male">Male</label>

                <input type="radio" name="gender" id="female" value="Female">
                <label for="female">Female</label>

                <input type="radio" name="gender" id="other" value="Other">
                <label for="other">Other</label>
            </div>
        </div>

        <a href="\signin(LOGIN)\employee\signin.php">Already have an
            account ?</a>
        <button type="submit" name="signup">Sign up</button>
        </form>
    </div>
    <div class="pic"></div>
    </div>

    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="successModalLabel">Congratulations! Account creation is successful</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Make sure to secure or take a screenshoot of your employee number</p>
                <p><b>Your employee number is: <?php echo $employee_number; ?></b></p>
                <p>Have a great day ahead! :)</p>
            </div>
        </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha384-XuoF/6qWHzAdRExMSbKTf1HzW8LfK2L1dDxjPLfubpfP6W8H1Lz+5l5/dJd3sNJ2" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-rKoy2d3p/TYsVpUd9pvCzpksMpCZ+pAfeZ+G3L+mAAnexE2LCn4aa70ryJdJSQRU" crossorigin="anonymous"></script>
    <script>

        function TogglePassVisibility(id) {
            var passwordField = document.getElementById(id);
            var passwordIcon = document.querySelector(`#${id} ~ .iconss`);

            if (passwordField.type === "password") {
                passwordField.type = "text";
                passwordIcon.src = "eye.svg";
            } else {
                passwordField.type = "password";
                passwordIcon.src = "eye-off.svg";
            }
        }

        // oninput event handler for password input
        document.getElementById('pass').addEventListener('input', function() {
            var password = this.value;
            var passwordStrength = checkPasswordStrength(password);
            displayPasswordStrength(passwordStrength, "password-strength-message");
        });

        // oninput event handler for confirm password input
        document.getElementById('confirm-pass').addEventListener('input', function() {
            var confirmPassword = this.value;
            var confirmPasswordStrength = checkPasswordStrength(confirmPassword);
            displayPasswordStrength(confirmPasswordStrength, "confirm-password-strength-message");
        });

        function validateForm() {
        var fname = document.forms["signupForm"]["fname"].value;
        var lname = document.forms["signupForm"]["lname"].value;
        var email = document.forms["signupForm"]["email"].value;
        var password = document.forms["signupForm"]["password"].value;
        var cpassword = document.forms["signupForm"]["cpassword"].value;
        var genderRadios = document.getElementsByName("gender");
        var genderChecked = false;

        // Check password strength
        var passwordStrength = checkPasswordStrength(password);
        displayPasswordStrength(passwordStrength, "password-strength-message");

        // Check confirm password strength
        var confirmPasswordStrength = checkPasswordStrength(cpassword);
        displayPasswordStrength(confirmPasswordStrength, "confirm-password-strength-message");

        // Validate First Name and Last Name (should only contain letters with spaces)
        var nameRegex = /^[a-zA-Z\s]+$/;
        if (!nameRegex.test(fname) || !nameRegex.test(lname)) {
            showAlert("First Name and Last Name should only contain letters", "danger");
            return false;
        }

        // Validate Email
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showAlert("Invalid email address", "danger");
            return false;
        }

        // Validate Password (length between 4 and 16 characters)
        if (password.length < 4 || password.length > 16) {
            showAlert("Password should be between 4 and 16 characters", "danger");
            return false;
        }

        // Validate Password and Confirm Password match
        if (password !== cpassword) {
            showAlert("Passwords don't match", "danger");
            return false;
        }

        // Check if at least one gender option is selected
        for (var i = 0; i < genderRadios.length; i++) {
            if (genderRadios[i].checked) {
                genderChecked = true;
                break;
            }
        }

        if (!genderChecked) {
            showAlert("Please select a gender", "danger");
            return false;
        }

        return true;
    }

        function checkPasswordStrength(password) {
        var strength = 0;

        // Check if the password contains at least one lowercase letter
        if (/[a-z]/.test(password)) {
            strength += 1;
        }

        // Check if the password contains at least one uppercase letter
        if (/[A-Z]/.test(password)) {
            strength += 1;
        }

        // Check if the password contains at least one number
        if (/[0-9]/.test(password)) {
            strength += 1;
        }

        // Check if the password contains at least one special character
        if (/[^a-zA-Z0-9]/.test(password)) {
            strength += 1;
        }

        return strength;
    }

    function displayPasswordStrength(strength, elementId) {
        var strengthMessage = document.getElementById(elementId);

        switch (strength) {
            case 0:
                strengthMessage.innerHTML = "";
                break;
            case 1:
                strengthMessage.innerHTML = "Password Strength: Fair";
                break;
            case 2:
                strengthMessage.innerHTML = "Password Strength: Good";
                break;
            case 3:
                strengthMessage.innerHTML = "Password Strength: Better";
                break;
            case 4:
                strengthMessage.innerHTML = "Password Strength: Best";
                break;
            default:
                strengthMessage.innerHTML = "";
                break;
        }
    }

    function showAlert(message, type) {
        var alertContainer = document.querySelector('.alert-container');
        var alertElement = document.createElement('div');
        alertElement.classList.add('alert', 'alert-' + type, 'alert-dismissible', 'fade', 'show');
        alertElement.innerHTML = '<strong>' + message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        alertContainer.appendChild(alertElement);

        setTimeout(function () {
            alertElement.remove(); 
        }, 5000);
    }

    $(document).ready(function () {
        <?php if ($success): ?>
            // Show the success modal with animation
            $('#successModal').modal('show');
        <?php endif; ?>
    });

    </script>

</body>
</html>