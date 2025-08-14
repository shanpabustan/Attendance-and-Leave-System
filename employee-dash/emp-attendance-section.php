<?php
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employeeID = $_POST['employeeID'];
    $fullName = $_POST['fullName'];
    $action = $_POST['action'];
    $dateTime = $_POST['dateTime'];

    // Check if the table exists to prevent SQL injection
    $tableName = ($action === 'Time In') ? 'timein' : 'timeout';

    $sql = "INSERT INTO $tableName (emp_id, fname, date_time) VALUES ('$employeeID', '$fullName', '$dateTime')";
    
    if (mysqli_query($con, $sql)) {
        echo 'success';
    } else {
        echo 'error';
    }

    mysqli_close($con);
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
                   <h2>Daily Attendance</h2>
                </div>
            </div>
            <div class="clock">
                <span id="datetime"><ion-icon name="alarm"></ion-icon></span>
            </div>
        </div>
    
    <!-- ATTENDANCE -->
    <div class="attendance-section">
        <div id="attendance-container">
            <div id="attendance-message">Hi, would you like to?</div>
            <button id="timeInBtn" class="attendance-button" onclick="showModal('Time In')">Time In</button>
            <button id="timeOutBtn" class="attendance-button" onclick="showModal('Time Out')">Time Out</button>
        </div>
    </div>

    <!-- MODAL -->
    <div id="timeModal" class="attendance-modal">
        <div class="attendance-modal-content">
            <span id="closeModalBtn" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle"></h2>
            <form id="attendanceForm">
                <label for="employeeID">Employee ID:</label>
                <input type="text" placeholder = "Enter your Employee ID" id="employeeID" required><br>

                <label for="fullName">Full Name:</label>
                <input type="text" placeholder = "Enter your Full Name" id="fullName" required><br>

                <label for="dateTime">Date and Time:</label>
                <input type="text" id="dateTime" value="" readonly><br>

                <button type="button" onclick="submitForm()">Submit</button>
            </form>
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