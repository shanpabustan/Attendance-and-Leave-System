<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMPLOYEE LIST | Track IT</title>

    <!-- STYLES -->
    <link rel="stylesheet" href="upadmin.css">
    <!-- bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
        integrity="<KEY>" crossorigin="anonymous">


</head>
<!-- for ADMIN DASHBOARD -->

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


                <!-- PROFILE -->
                    <div class="profile-container">
                        <img id="profile-img" src="Adminprofile.png" alt="Profile Image">
                       <span>Admin</span>
            
                         
                    </div>
                <!-- END OF PROFILE -->

                <li>
                    <a href="upadminpanel.php">
                        <span class="icon">
                            <ion-icon name="person-circle"></ion-icon>
                        </span>
                        <span class="title">Dashboard</span>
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
                    <a href="\New_Dashboard_Admin\upemployeelist.php">
                        <span class="icon">
                            <ion-icon name="calendar-clear"></ion-icon>
                        </span>
                        <span class="title">Employee</span>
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
                    <a href="\landing page TRACK IT\index.html">
                        <span class="icon" id="logout">
                            <ion-icon name="log-out-ou>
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
    <div class="main">
        <div class="topbar">
            <div class="toggle">
                <ion-icon name="menu"></ion-icon>
            </div>
            <div class="clock">
            <span id="datetime"><ion-icon name="alarm"></ion-icon></span>
            </div>
        </div>
        <main>
            <div class="main-title m-2 mt-5">
                <h1>EMPLOYEE LIST</h1>
                <div>
                    <input class="border border-primary rounded-pill" type="text" id="searchInput"
                        onkeyup="filterTable()" placeholder="Search...">
                </div>
            </div>
            <!-- EMPLOYEE table -->
            <div class="table-container m-2 mt-5">
                <table class="table table-bordered  table-success table-striped m-2" id="myTable">

                <thead>
                        <tr>
                            <th scope="col">Employee ID</th>
                            <th scope="col">First Name</th>
                            <th scope="col">Last Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Gender</th>
                        </tr>
                    </thead>

                <tbody>
                    <?php
                        include "connect.php";

                        $sql= "SELECT * FROM `signup`";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>

                    <tr>
                        <td><?php echo $row['employee_number']?></td>
                        <td><?php echo $row['fname']?></td>
                        <td><?php echo $row['lname']?></td>
                        <td><?php echo $row['email']?></td>
                        <td><?php echo $row['gender']?></td>
                        
                    </tr>
                    <?php
                        }
                    ?>
                </tbody>       
                </table>
            </div>
            <!-- end employee table -->
        </main>
    </div>
    <!-- END MAIN -->
    

    <!-- SCRIPT -->
    <!-- filter table -->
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
}


</script>
<!-- end of filter table -->

    <script src="adminhover.js"></script>

 


    <!-- ICONS -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <!-- bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>


</body>

</html>