<?php
    // Clear UIDContainer on page load
    $Write="<?php $" . "UIDresult=''; " . "echo $" . "UIDresult;" . " ?>";
    file_put_contents('UIDContainer.php', $Write);


    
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
    <title>Students</title>
    <link rel="stylesheet" href="css/styles.css"> 
    <link rel="stylesheet" href="css/student-data.css">
    <link rel="stylesheet" href="css/delete-modal.css">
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
        </ul>
        <a class="logout" href="logout.php">
            <img class="svg-logout" src="img/logout.svg" alt="logout"> Logout
        </a>
    </nav>

    <main>
        <header >
            <h1 class="student-header">REGISTERED STUDENTS</h1>
        </header>
        <section>
            <h3>Student Data</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>UID</th>
                            <th>Student ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Course, Year, & Section</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        include 'database.php'; // Include the mysqli database connection
                        $sql = 'SELECT * FROM student_tbl ORDER BY fname ASC';
                        $result = $mysqli->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>'. htmlspecialchars($row['UID']) . '</td>';
                                echo '<td>'. htmlspecialchars($row['SID']) . '</td>';
                                echo '<td>'. htmlspecialchars($row['fname']) . '</td>';
                                echo '<td>'. htmlspecialchars($row['lname']) . '</td>';
                                echo '<td>'. htmlspecialchars($row['year_section']) . '</td>';
                                echo '<td>';
                                echo '<a class="btn btn-success" href="studentEdit.php?UID=' . htmlspecialchars($row['UID']) . '">Edit</a>';
                                echo ' ';
                                echo '<button class="btn btn-danger delete-btn" data-uid="' . htmlspecialchars($row['UID']) . '">Delete</button>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="6">No records found.</td></tr>';
                        }
                        $mysqli->close(); // Close the database connection
                    ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <!-- Modal for Delete Student-->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h3>Confirm Delete</h3>
            <p>Are you sure you want to delete this student?</p>
            <form id="deleteForm" action="studentDelete.php" method="post">
                <input type="hidden" name="UID" id="modalUID">
                <button type="submit" class="btn btn-yes">Yes</button>
                <button type="button" class="btn btn-no" id="closeModal">No</button>
            </form>
        </div>
    </div>
<script src="js/studentDelete.js"></script>
</body>
</html>
