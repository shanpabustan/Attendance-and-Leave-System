<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN DASHBOARD | Track IT</title>

    <!-- STYLES -->
    <link rel="stylesheet" href="upadmin.css">
    <!-- Bootstrap -->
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

                <div class="profile-containter">
                    <img id="profile-img" src="Adminprofile.png" alt="Profile Image">
                    <span>Admin</span>
                </div>

                <!-- end of profile -->
                <!-- navigations links -->
                <li>
                    <a href="upadminpanel.php">
                        <span class="icon">
                        <ion-icon name="logo-microsoft"></ion-icon>
                        </span>
                        <span class="title">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="upattendance.php">
                        <span class="icon">
                            <ion-icon name="person-circle"></ion-icon>
                        </span>
                        <span class="title">Attendance</span>
                    </a>
                </li>

                <li>
                    <a href="\New_Dashboard_Admin\upemployeelist.php">
                        <span class="icon">
                        <ion-icon name="people"></ion-icon>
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


                <li>
                    <a href="\landing page TRACK IT\index.html">
                        <span class="icon">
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
            <div class="main-title">
                <p class="font-weight-bold ">DASHBOARD</p>
            </div>

            <!-- CONTAINERS -->
            <div class="main-cards ">
                <div class="card bg-alert rounded">
                    <div class="card-inner ">
                        <a href="upemployeelist.php">
                            <p class="text-primary ">Employee</p>
                        </a>
                        <span class="icon">
                            <ion-icon name="people"></ion-icon>
                        </span>
                    </div>
                    <span class="text-primary font-weight-bold">15</span>
                </div>

                <div class="card">

                    <div class="card-inner ">
                        <a href="upattendance.php">
                            <p class="text-primary">Attendance</p>
                        </a>
                        <span class="icon">
                        <ion-icon name="person-circle"></ion-icon>
                        </span>

                    </div>
                    <span class="text-primary font-weight-bold">10</span>
                </div>
                <div class="card">
                    <div class="card-inner">
                        
                        <p class="text-primary">Manage Leaves</p>
                        <span class="icon">
                            <ion-icon name="paper-plane"></ion-icon>
                        </span>
                    </div>
                    <span class="text-primary font-weight-bold">2</span>
                </div>

                <div class="card bg-light">
                    <div class="card-inner">
                        <p class="text-primary">ADMIN</p>
                        <span class="material-icons-outlined text-red"></span>
                    </div>
                    <span class="text-primary font-weight-bold">2</span>
                </div>
            </div>
            <!-- END OF CONTAINERS -->

            <!-- calendar -->
            <div class="container col-sm-5 col-md-7 col-lg-12 mt-4">
                <div class="card">
                    <h3 class="card-header" id="monthAndYear"></h3>
                    <table class="table table-bordered table-responsive-sm" id="calendar">
                        <thead>
                            <tr>
                                <th>Sun</th>
                                <th>Mon</th>
                                <th>Tue</th>
                                <th>Wed</th>
                                <th>Thu</th>
                                <th>Fri</th>
                                <th>Sat</th>
                            </tr>
                        </thead>

                        <tbody id="calendar-body">

                        </tbody>
                    </table>

                    <div class="form-inline">

                        <button class="btn btn-outline-primary col-sm-5 ml-2" id="previous"
                            onclick="previous()">Previous</button>

                        <button class="btn btn-outline-primary col-sm-5" id="next" onclick="next()">Next</button>
                    </div>
                    <br />
                    <form class="form-inline">
                        <label class="lead mr-2 ml-2" for="month">Jump To: </label>
                        <select class="form-control col-sm-4" name="month" id="month" onchange="jump()">
                            <option value=0>Jan</option>
                            <option value=1>Feb</option>
                            <option value=2>Mar</option>
                            <option value=3>Apr</option>
                            <option value=4>May</option>
                            <option value=5>Jun</option>
                            <option value=6>Jul</option>
                            <option value=7>Aug</option>
                            <option value=8>Sep</option>
                            <option value=9>Oct</option>
                            <option value=10>Nov</option>
                            <option value=11>Dec</option>
                        </select>


                        <label for="year"></label><select class="form-control col-sm-4" name="year" id="year"
                            onchange="jump()">
                            <option value=1990>1990</option>
                            <option value=1991>1991</option>
                            <option value=1992>1992</option>
                            <option value=1993>1993</option>
                            <option value=1994>1994</option>
                            <option value=1995>1995</option>
                            <option value=1996>1996</option>
                            <option value=1997>1997</option>
                            <option value=1998>1998</option>
                            <option value=1999>1999</option>
                            <option value=2000>2000</option>
                            <option value=2001>2001</option>
                            <option value=2002>2002</option>
                            <option value=2003>2003</option>
                            <option value=2004>2004</option>
                            <option value=2005>2005</option>
                            <option value=2006>2006</option>
                            <option value=2007>2007</option>
                            <option value=2008>2008</option>
                            <option value=2009>2009</option>
                            <option value=2010>2010</option>
                            <option value=2011>2011</option>
                            <option value=2012>2012</option>
                            <option value=2013>2013</option>
                            <option value=2014>2014</option>
                            <option value=2015>2015</option>
                            <option value=2016>2016</option>
                            <option value=2017>2017</option>
                            <option value=2018>2018</option>
                            <option value=2019>2019</option>
                            <option value=2020>2020</option>
                            <option value=2021>2021</option>
                            <option value=2022>2022</option>
                            <option value=2023>2023</option>
                            <option value=2024>2024</option>
                            <option value=2025>2025</option>
                            <option value=2026>2026</option>
                            <option value=2027>2027</option>
                            <option value=2028>2028</option>
                            <option value=2029>2029</option>
                            <option value=2030>2030</option>
                        </select>
                    </form>
                </div>
            </div>
            <!-- end calendar -->
        </main>
    </div>
    <!-- END MAIN -->

    <!-- SCRIPT -->
    <script src="adminhover.js"></script>
    <script src="calendar.js"></script>

    <!-- ICONS -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>


</body>

</html>