<!-- insertDB -->

<?php
    require 'database.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get the posted values from the form
        $UID = $_POST['UID'];
        $SID = $_POST['SID'];
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $year_section = $_POST['year_section'];

        // Prepare and execute the insert statement using mysqli
		$stmt = $mysqli->prepare("INSERT INTO ipt_db.student_tbl (UID, SID, fname, lname, year_section) VALUES (?, ?, ?, ?, ?)");

        if ($stmt) {
            $stmt->bind_param("sssss", $UID, $SID, $fname, $lname, $year_section);

            if ($stmt->execute()) {
                // Redirect to the student data page on success
                header("Location: studentData.php");
                exit;
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Error preparing the statement: " . $mysqli->error;
        }

        $mysqli->close();
    }
?> 
