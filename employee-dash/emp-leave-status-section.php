<?php
include "connect.php";

// Start session
session_start();

// Initialize $result outside of the if block
$result = null;
// Check if the employee number is set in the session
if(isset($_SESSION['empno'])) 
    // Get the employee number from the session
    $empno = $_SESSION['empno'];
// Assuming you set the emp_id when the user logs in
$_SESSION['emp_id'] = $empno;

// Check if employee_id is stored in the session
if (isset($_SESSION['emp_id'])) {
    $employee_id = mysqli_real_escape_string($con, $_SESSION['emp_id']);
    $query = "SELECT * FROM leaveform WHERE emp_id = '$employee_id'";
    $result = mysqli_query($con, $query);

    // Check for errors in the query
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }
} else {
    // Handle the case when employee_id is not found in the session
    echo "Employee ID not found in the session";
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

    <!-- BOOTSTRAP -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous"> -->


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
                    <h2>Leave Status</h2>
                </div>
            </div>
            <div class="clock">
                <span id="datetime"><ion-icon name="alarm"></ion-icon></span>
            </div>
        </div>

             
        
        <!-- LEAVE STATUS SECTION -->
    <div class="leave-status-section">
        <h2>Leave Status</h2>
        
        <div class="table-container">
        <table class="table table-bordered table-success table-striped m-2" id="myLeaveTable">
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Leave Type</th>
                    <th>Starting Date</th>
                    <th>Ending Date</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Check if $result is a valid result set
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$row['emp_id']}</td>";
                        echo "<td>{$row['ltype']}</td>";
                        echo "<td>{$row['sdate']}</td>";
                        echo "<td>{$row['edate']}</td>";
                        echo "<td>{$row['reason']}</td>";
                        echo "<td>{$row['status']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No leave records found</td></tr>";
                }
                ?>
            </tbody>
        </table>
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


        <!-- LEAVE STATUS SECTION -->
        


    </div>    

    <!-- SCRIPT -->
    <script src="emp.js"></script>
    <script src="emp-apply-leave.js"></script>

    <!-- ICONS -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

</body>
</html>