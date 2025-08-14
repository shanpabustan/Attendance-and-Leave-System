<?php
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve'])) {
        // Handle approval logic
        $emp_id = $_POST['emp_id'];
        $updateQuery = "UPDATE leaveform SET status = 'Approved' WHERE emp_id = $emp_id";
        mysqli_query($con, $updateQuery);
    } elseif (isset($_POST['decline'])) {
        // Handle decline logic
        $emp_id = $_POST['emp_id'];
        $updateQuery = "UPDATE leaveform SET status = 'Declined' WHERE emp_id = $emp_id";
        mysqli_query($con, $updateQuery);
    }
}

        // Fetch leave requests with different statuses
        $queryPending = "SELECT emp_id, fname, ltype, sdate, edate, reason, status FROM leaveform WHERE status = 'Pending' ORDER BY emp_id ASC";
        $resultPending = mysqli_query($con, $queryPending);

        $queryApproved = "SELECT emp_id, fname, ltype, sdate, edate, reason, status FROM leaveform WHERE status = 'Approved' ORDER BY emp_id ASC";
        $resultApproved = mysqli_query($con, $queryApproved);

        $queryDeclined = "SELECT emp_id, fname, ltype, sdate, edate, reason, status FROM leaveform WHERE status = 'Declined' ORDER BY emp_id ASC";
        $resultDeclined = mysqli_query($con, $queryDeclined);
        ?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> MANAGE LEAVES | Track IT</title>

    <!-- STYLES -->
    <link rel="stylesheet" href="upadmin.css">
    <!-- bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
        integrity="<KEY>" crossorigin="anonymous">



</head>


<body>
    <!-- NAVIGATIONS -->
    <div class="container">
        <div class="navigation">
            <ul>
                <li>
                    <a href="upadminpanel.php">
                        <span class="icon">
                            <ion-icon name="search"></ion-icon>
                        </span>
                        <span class="title">Track IT</span>
                    </a>
                </li>


                <!-- profile -->
                <div class="profile-container">
                    <img id="profile-img" src="Adminprofile.png" alt="Profile Image">
                    <span>Admin</span>
                </div>
                <!-- end of profile -->
                <li>
                    <a href="upadminpanel.php">
                        <span class="icon">
                            <ion-icon name="person-circle"></ion-icon>
                        </span>
                        <span class="title">DASHBOARD</span>
                    </a>
                </li>

                <li>
                    <a href="upemployeelist.php">
                        <span class="icon">
                            <ion-icon name="calendar-clear"></ion-icon>
                        </span>
                        <span class="title">Employee</span>
                    </a>
                </li>
                <li>
                    <a href="upattendance.php">
                        <span class="icon">
                            <ion-icon name="calendar-clear"></ion-icon>
                        </span>
                        <span class="title">Attendance</span>
                    </a>
                </li>

                <li>
                    <a href="upmanageleave.php">
                        <span class="icon">
                            <ion-icon name="paper-plane"></ion-icon>
                        </span>
                        <span class="title">Manage Leaves</span>
                    </a>
                </li>

                <li>
                    <a href="\landing page TRACK IT\index.html" >
                        <span class="icon" id="logout">
                            <ion-icon name="log-out-outline"></ion-icon>
                        </span>
                        <span class="title">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <!-- END NAVIGATIONS -->

    <!-- MAIN -->
        <main>
        <div class="main">
        <div class="topbar">
            <!-- ... your topbar content ... -->
        </div>
        <main>
            <div class="main-title m-2 mt-5">
                <h1><span role="status">Manage Leaves</span></h1>
                <div>
                    <input class="border border-primary rounded-pill" type="text" id="searchInput"
                        onkeyup="filterTable()" placeholder="Search...">
                </div>
            </div>
                <!-- PENDING LEAVES TABLE -->
                <div class="table-container m-2 mt-5">
                    <h2>Pending Leave Requests</h2>
                    <table class="table table-bordered  table-success table-striped m-2" id="pendingTable">
                        <!-- ... table header ... -->

                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Full Name</th>
                                <th>Leave Type</th>
                                <th>Starting Date</th>
                                <th>Ending Date</th>
                                <th>Reason</th>
                                <th>Current Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                                <?php
                                // Display pending leave requests
                                if ($resultPending->num_rows > 0) {
                                    while ($row = $resultPending->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>{$row['emp_id']}</td>";
                                        echo "<td>{$row['fname']}</td>";
                                        echo "<td>{$row['ltype']}</td>";
                                        echo "<td>{$row['sdate']}</td>";
                                        echo "<td>{$row['edate']}</td>";
                                        echo "<td>{$row['reason']}</td>";
                                        echo "<td>{$row['status']}</td>";
                                        echo "<td>
                                                <form method='post'>
                                                    <input type='hidden' name='emp_id' value='{$row['emp_id']}' />
                                                    <input type='submit' name='approve' value='Approve' />
                                                    <input type='submit' name='decline' value='Decline' />
                                                </form>
                                            </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='8'>No pending leave requests found</td></tr>";
                                }
                                ?>
                    </tbody>
                    </table>
                </div>

                <!-- APPROVED LEAVES TABLE -->
                <div class="table-container m-2 mt-5">
                    <h2>Approved Leave Requests</h2>
                    <table class="table table-bordered  table-success table-striped m-2" id="approvedTable">
                        <!-- ... table header ... -->
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Full Name</th>
                                <th>Leave Type</th>
                                <th>Starting Date</th>
                                <th>Ending Date</th>
                                <th>Reason</th>
                                <th>Current Status</th>
                                
                            </tr>
                        </thead>
                        
                        
                        <tbody>
                            <?php
                            // Display approved leave requests
                            if ($resultApproved->num_rows > 0) {
                                while ($row = $resultApproved->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>{$row['emp_id']}</td>";
                                    echo "<td>{$row['fname']}</td>";
                                    echo "<td>{$row['ltype']}</td>";
                                    echo "<td>{$row['sdate']}</td>";
                                    echo "<td>{$row['edate']}</td>";
                                    echo "<td>{$row['reason']}</td>";
                                    echo "<td>{$row['status']}</td>";
                                    // You can add additional columns or modify the existing ones if needed
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>No approved leave requests found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- DECLINED LEAVES TABLE -->
                <div class="table-container m-2 mt-5">
                    <h2>Declined Leave Requests</h2>
                    <table class="table table-bordered  table-success table-striped m-2" id="declinedTable">
                        <!-- ... table header ... -->
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Full Name</th>
                                <th>Leave Type</th>
                                <th>Starting Date</th>
                                <th>Ending Date</th>
                                <th>Reason</th>
                                <th>Current Status</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Display declined leave requests
                            if ($resultDeclined->num_rows > 0) {
                                while ($row = $resultDeclined->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>{$row['emp_id']}</td>";
                                    echo "<td>{$row['fname']}</td>";
                                    echo "<td>{$row['ltype']}</td>";
                                    echo "<td>{$row['sdate']}</td>";
                                    echo "<td>{$row['edate']}</td>";
                                    echo "<td>{$row['reason']}</td>";
                                    echo "<td>{$row['status']}</td>";
                                    // You can add additional columns or modify the existing ones if needed
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>No declined leave requests found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </di    v>
                    </main>
                </div>
            
         
    <!-- END MAIN -->

    <!-- SCRIPT -->

    <script src="adminhover.js"></script>
    <script>
    function filterTable() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("searchInput");
    filter = input.value.toUpperCase();
    table = document.getElementById("myTable");
    tr = table.getElementsByTagName("tr");

    for (i = 0; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td")[0]; // Change index to the column you want to filter (0-indexed)
        if (td) {
            txtValue = td.textContent || td.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
} </script>

    <!-- ICONS -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>

    
</body>

</html>