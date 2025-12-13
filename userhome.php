<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "user") {
    header("location:login.php");
    exit;
}

$mysqli = require __DIR__ . "/database.php";


$sql = "SELECT * FROM tbl_login WHERE id = {$_SESSION['user_id']}";
$result = $mysqli->query($sql);

if (!$result) {
    echo "Error executing query: " . $mysqli->error;
    exit;
}

$user = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="css/styles.css"> 
    <link rel="stylesheet" href="css/user.css">
</head>
<body>
    <nav>
        <img class="logo" src="img/Logo.png" alt="ceu logo">
        <ul class="nav-list">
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
        </ul>
        <a class="logout" href="logout.php">
            <img class="svg-logout" src="img/logout.svg" alt="logout"> Logout
        </a>
    </nav>

    <main>
        <header>
            <h1>USER - STUDENT MONITORING SYSTEM</h1>
            <?php if (isset($user)): ?>
                <p>Welcome, <?= htmlspecialchars($user["username"]) ?></p>
            <?php endif; ?>
        </header>
        <section>
            <h1>Attendance Records</h1>
            <div class="table-container">
                <table id="attendanceTable">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Year & Section</th>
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
    </main>

    <!-- Link to external JavaScript file -->
    <script src="js/fetchAttendance.js"></script>
</body>
</html>