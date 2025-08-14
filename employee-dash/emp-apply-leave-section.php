<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employeeID = $_POST["employeeID"];
    $fullName = $_POST["fullName"];
    $startDate = $_POST["startDate"];
    $endDate = $_POST["endDate"];
    $leaveType = $_POST["leaveType"];
    $reason = $_POST["reason"];

    // Perform the database insertion
    $sql = "INSERT INTO leaveform (emp_id, fname, sdate, edate, ltype, reason) VALUES ('$employeeID', '$fullName', '$startDate', '$endDate', '$leaveType', '$reason')";

    if (mysqli_query($con, $sql)) {
        echo "Form submitted successfully";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }
}

    mysqli_close($con);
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
                    <h2>Apply Leave</h2>
                </div>
            </div>
            <div class="clock">
                <span id="datetime"><ion-icon name="alarm"></ion-icon></span>
            </div>
        </div>

        <!-- LEAVE APPLICATION FORM SECTION -->
        <div class="apply-for-leave-section">
        <h2>Leave Application Form</h2>
            <div class="leave-form">
                <form id="leaveForm">
                    <div class="first-row">
                        <label for="employeeID">Employee ID:</label>
                        <input type="text" id="employeeID" name="employeeID" placeholder="Enter your Employee ID" required>

                        <label for="fullName">Full Name:</label>
                        <input type="text" id="fullName" name="fullName" placeholder="Enter your Full Name" required>
                    </div>

                    <div class="second-row">
                        <label for="startDate">Start Date:</label>
                        <input type="date" id="startDate" name="startDate" placeholder="Select Start Date" required>

                        <label for="endDate">End Date:</label>
                        <input type="date" id="endDate" name="endDate" placeholder="Select End Date" required>
                    </div>

                    <div class="third-row">
                        <label for="leaveType">Leave Type:</label>
                        <select id="leaveType" name="leaveType" placeholder="Select Leave Type" required>
                            <option value="" disabled selected>Select Leave Type</option>
                            <option value="Casual Leave">Casual Leave</option>
                            <option value="Sick Leave">Sick Leave</option>
                            <option value="Personal Leave">Personal Leave</option>
                            <option value="Religious Leave">Religious Holidays</option>
                            <option value="Paternal/Paternal Leave">Maternal/Paternal Leave</option>
                            <option value="Bereavement Leave">Bereavement Leave</option>
                            <option value="Unpaid Leave">Unpaid Leave</option>
                        </select>
                    </div>

                    <div class="fourth-row">
                        <label for="reason">Reason for Leaving:</label>
                        <textarea id="reason" name="reason" rows="4" placeholder="Enter the reason for your leave" required></textarea>
                    </div>
                    <div class="submitbutton">
                        <button type="button" onclick="openConfirmationModal()">Submit</button>
                    </div>

                <!-- MODAL APPLY FOR LEAVE SECTION -->
                    <div id="confirmationModal" class="leave-modal">
                        <div class="leave-modal-content">
                                <p>Are you sure you want to submit your application?</p>
                            <div class="leave-modal-button-container">
                                <button onclick="submitLeaveForm()">Yes</button>
                                <button onclick="closeConfirmationModal()">No</button>
                            </div>
                        </div>
                    </div>
                </form>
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
    <script src="emp-apply-leave.js"></script>

    <!-- ICONS -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>


</body>
</html>