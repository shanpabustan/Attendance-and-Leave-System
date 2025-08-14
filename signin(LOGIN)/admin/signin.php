<?php
session_start();

$login=0;
$invalid=0;

if ($_SERVER['REQUEST_METHOD']=='POST') {
    include 'connect.php';

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM `admin` WHERE email=? and pass=?";

    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $email, $password);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($result) {
        $num = mysqli_num_rows($result);

        if ($num > 0) { 
            $login=1;
            $_SESSION['email']=$email;
            header('location:\New_Dashboard_Admin\upadminpanel.php');
        } else {
            $invalid=1;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Log-in</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>

<body>

<div class="alert-container">
        <?php 
        if ($login):
            echo '<div class="alert alert-success alert-dismissible">';
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            echo 'Successfully logged in.';
            echo '</div>';
        elseif ($invalid):
            echo '<div class="alert alert-danger alert-dismissible">';
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            echo 'Invalid email or password.';
            echo '</div>';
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
        <div class="pic"></div>

        <div class="signin">
            <h1> Welcome!</h1>
            <p>Sign into your admin account</p>

            <form method="POST" action="signin.php">
                <label>Email</label>
                <i class="fa-solid fa-user">
                    <input type="email" name="email" placeholder="Track-IT@gmail.com" required="">
                </i>

                <label>Password</label>
                <i class="fa-solid fa-unlock-alt">
                    <div class="hide">
                        <input type="Password" name="password" placeholder="******" required="" id = "mata">
                        <img id="log-togglePassword" class="iconss" src="eye-off.svg"
                            onclick="logTogglePasswordVisibility()" alt="">
                    </div>
                </i>

                <!-- <a href="\signup(CREATE ACCOUNT)\signup.php">Create
                    an Account</a> -->
                    <button type="submit" name="signin"> Sign in</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-rKoy2d3p/TYsVpUd9pvCzpksMpCZ+pAfeZ+G3L+mAAnexE2LCn4aa70ryJdJSQRU" crossorigin="anonymous"></script>

    <script>
        function logTogglePasswordVisibility() {
            var logPasswordInput = document.getElementById('mata');
            var logTogglePasswordIcon = document.getElementById('log-togglePassword');

            if (logPasswordInput.type === "password") {
                logPasswordInput.type = "text";
                logTogglePasswordIcon.src = "eye.svg";
            } else {
                logPasswordInput.type = "password";
                logTogglePasswordIcon.src = "eye-off.svg";
            }
        }
    </script>
</body>

</html>