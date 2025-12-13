<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "admin") {
    header("location:login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - STUDENT MONITORING SYSTEM</title>
    <link rel="stylesheet" href="css/admin.css"> 
    <link rel="stylesheet" href="css/styles.css"> 
</head>
<body>

    <nav>
        <img class="logo" src="img/Logo.png" alt="ceu logo">
        <ul class="nav-list">
            <li>
                <a class="export" href="adminhome.php">
                    <img class="svg-dashboard" src="img/table.svg" alt="export"> Dashboard
                </a>
            </li>
            <li>
                <a class="students" href="studentData.php">
                    <img class="svg" src="img/student.svg" alt="user"> Students  
                </a>
            </li>
            <li>
                <a class="register" href="registration.php">
                    <img class="svg" src="img/user.svg" alt="user"> Registration
                </a>
            </li>
            <li>
                <form action="export-pdf.php" method="post">
                    <button type="submit" name="submit" class="export">
                        <img class="svg" src="img/download.svg" alt="export"> Export PDF
                    </button>
                </form>
            </li>
            <li>
                <a class="export" href="export-excel.php">
                    <img class="svg" src="img/download.svg" alt="export"> Export Excel
                </a>
            </li>
            <li>
                <a class="clear" href="javascript:void(0);" onclick="clearAttendanceTable()">
                    <img class="svg" src="img/warning.svg" alt="clear"> Clear table
                </a>
            </li>
        </ul>
        <a class="logout" href="logout.php">Logout
                <img class="svg-logout-blk" src="img/logout.svg" alt="logout"> 
        </a> 
    </nav>

    <main>
        <header>
            <h1 class="admin-header">ADMIN - STUDENT MONITORING SYSTEM</h1>
            <p>Hi there, <?= htmlspecialchars($_SESSION["username"]) ?>!</p>   
        </header>
        <section>
            <h1>Attendance Records</h1>
            <div class="table-container">
                <table id="attendanceTable">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Course, Year, & Section</th>
                            <th>Status</th>
                            <th>Time</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Rows populated by AJAX will go here -->
                    </tbody>
                </table>
            </div>
        </section>
        <img class="bg-ceu" src="img/bg-ceu-w.png" alt="ceu background">
    </main>

    <!-- JavaScript -->
    <script src="js/fetchAttendance.js"></script>
    <script src="js/clearAttendance.js"></script>
</body>
</html>


<!-- focus on Name, Student No., Yr&Sec, Time In & Time Out, Prof, Subject, -> Generate Report -->

<!-- Add features if my time pa Add and Delete students. -->