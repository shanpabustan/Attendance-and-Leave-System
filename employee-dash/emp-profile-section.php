<?php
session_start();

include "connect.php";

// Check if the employee number is set in the session
if(isset($_SESSION['empno'])) {
    // Get the employee number from the session
    $empno = $_SESSION['empno'];

    $sql = "SELECT * FROM signup WHERE employee_number = ? LIMIT 1";
    
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $empno);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch the data
    if ($row = $result->fetch_assoc()) {
        $firstname = $row["fname"];
        $lastname = $row["lname"];
        $gender = $row["gender"];
        $email = $row["email"];

        // Close the statement
        $stmt->close();
        $con->close();
    } 
} else {
    
    exit(); // Optional: stop execution if employee number is not set in the session
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard | Track IT</title>

    <!-- STYLES -->
    <link rel="stylesheet" href="emp.css">

</head>

<body>
    <!-- NAVIGATIONS -->
    <div class="container">
        <div class="navigation">
            <ul>
                <li>
                    <a href="#">
                        <span class="icon">
                            <ion-icon name="search"></ion-icon>
                        </span>
                        <span class="logo-name">Track IT</span>
                    </a>
                </li>

                <li>
                    <a href="\employee-dash\emp-profile-section.php">
                        <span class="icon">
                            <ion-icon name="person-circle"></ion-icon>
                        </span>
                        <span class="title">Profile</span>
                    </a>
                </li>
                
                <li>
                    <a href="\employee-dash\emp-attendance-section.php">
                        <span class="icon">
                            <ion-icon name="calendar-clear"></ion-icon>
                        </span>
                        <span class="title">Attendance</span>
                    </a>
                </li>

                <li>
                    <a href="\employee-dash\emp-apply-leave-section.php">
                        <span class="icon">
                            <ion-icon name="paper-plane"></ion-icon>
                        </span>
                        <span class="title">Apply Leave</span>
                    </a>
                </li>
                
                <li>
                    <a href="\employee-dash\emp-leave-status-section.php">
                        <span class="icon">
                            <ion-icon name="checkmark-circle"></ion-icon>
                        </span>
                        <span class="title">Leave Status</span>
                    </a>
                </li>
                
                <li>
                    <a href="#" onclick="openLogoutConfirmationModal()">
                        <span class="icon" id="logout">
                            <ion-icon name="log-out-outline"></ion-icon>
                        </span>
                        <span class="title">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- MAIN -->
    <div class="main">
        <div class="topbar">
            <div class="toggle-and-page-name">
                <div class="toggle">
                    <ion-icon name="menu"></ion-icon>
                </div>
                <div class="page-name">
                   <h2>Profile</h2>
                </div>
            </div>
            <div class="clock">
                <span id="datetime"><ion-icon name="alarm"></ion-icon></span>
            </div>
        </div>

        <!-- WELCOME BACK -->
        <div class="profile-container">
            <div class="welcome-container">
                <div class="image-container">
                    <img src="\employee-dash\profilepic.png" alt="img">
                </div>
                <div class="name-container">
                    <h2>Welcome back,</h2>
                    <h1><?php echo $firstname . ' ' . $lastname; ?></h1>
                    <p>We're glad to see you again!</p>
                </div>
            </div>
        </div>

        <!--  EMPLOYEE INFORMATION -->
        <div class="info-container">
            <div class="first-list">
                <ul>
                    <li>Full Name</li>
                    <li>Employee ID</li>
                    <li>Gender</li>
                    <li>Email</li>
                </ul>
            </div>
            <div class="second-list">
                 <ul>
                 <li><?php echo $firstname . ' ' . $lastname; ?></li>
                    <li><?php echo $empno;?></li>
                    <li><?php echo $gender;?></li>
                    <li><?php echo $email;?></li>
                </ul>   
            </div>
        </div>
    </div>

      <!-- MODAL LOGOUT SECTION -->
      <div id="logoutConfirmationModal" class="leave-modal">
        <div class="leave-modal-content">
            <p>Are you sure you want to logout?</p>
            <div class="leave-modal-button-container">
                <a href = "\landing page TRACK IT\index.html">
                    <button onclick="logout()">Yes</button>
                </a>
                <button onclick="closeLogoutConfirmationModal()">No</button>
            </div>
        </div>
    </div>

    
    <!-- SCRIPT -->
    <script src="emp.js"></script>

    <!-- ICONS -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>


</body>
</html>