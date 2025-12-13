<?php
    require 'database.php'; // Include the mysqli database connection

    session_start();

    if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "admin") {
        header("location:login.php");
        exit;
    }

    // Get UID from the URL
    $UID = isset($_GET['UID']) ? $_GET['UID'] : null;

    if ($UID) {
        // Prepare SQL query using mysqli
        $stmt = $mysqli->prepare("SELECT * FROM student_tbl WHERE UID = ?");
        if ($stmt) {
            $stmt->bind_param("s", $UID);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_assoc();
            $stmt->close();

            if (!$data) {
                // If no data found, redirect or show an error
                echo "No student found with UID: " . htmlspecialchars($UID);
                exit;
            }
        } else {
            // If prepare failed, show an error
            echo "Database query failed.";
            exit;
        }
    } else {
        // Redirect if UID is missing
        header("Location: studentData.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Data</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/student-edit.css">
</head>

<body>
    <nav>
        <img class="logo" src="img/Logo.png" alt="ceu logo">
        <ul class="nav-list">
            <li>
                <a class="export" href="adminhome.php">
                    <img class="svg-dashboard" src="img/table-pink.svg" alt="export"> Dashboard
                </a>
            </li>
            <li>
                <a class="students" href="studentData.php">
                    <img class="svg" src="img/student-pink.svg" alt="user"> Students  
                </a>
            </li>
            <li>
                <a class="register" href="registration.php">
                    <img class="svg" src="img/user-pink.svg" alt="user"> Registration
                </a>
            </li>
        </ul>
        <a class="logout" href="logout.php">
            <img class="svg-logout" src="img/logout-pink.svg" alt="logout"> Logout
        </a>
    </nav>

    <section class="wrapper">		        
        <h1>Student Edit Details</h1>
        <form action="studentEditTb.php?UID=<?php echo htmlspecialchars($UID); ?>" method="post">
            <div class="input-box UID">
                <div class="input-field">
                    <input name="UID" type="text" value="<?php echo htmlspecialchars($data['UID']); ?>" readonly>
                </div>
            </div>

            <div class="input-box">
                <div class="input-field">
                    <input name="SID" type="text" value="<?php echo htmlspecialchars($data['SID']); ?>" required>
                </div>              
                <div class="input-field">
                    <input name="fname" type="text" value="<?php echo htmlspecialchars($data['fname']); ?>" required>
                </div>
                <div class="input-field">
                    <input name="lname" type="text" value="<?php echo htmlspecialchars($data['lname']); ?>" required>         
                </div>
                <div class="input-field">
                    <input name="year_section" type="text" value="<?php echo htmlspecialchars($data['year_section']); ?>" required>
                </div>
            </div>
            <button type="submit" class="btn">Update</button>
            <!-- <a class="btn" href="studentData.php">Back</a> -->
        </form>  
        
    </section> 	
</body>
</html>
