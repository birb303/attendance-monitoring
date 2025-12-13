<!-- student data edit tb -->
<?php
    require 'database.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get the UID from URL and form POST data
        $UID = isset($_GET['UID']) ? $_GET['UID'] : null;
        $SID = $_POST['SID'];
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $year_section = $_POST['year_section'];

        // Check if UID is provided
        if ($UID) {
            // Prepare update statement
            $stmt = $mysqli->prepare("UPDATE student_tbl SET SID = ?, fname = ?, lname = ?, year_section = ? WHERE UID = ?");
            $stmt->bind_param("sssss", $SID, $fname, $lname, $year_section, $UID);

            if ($stmt->execute()) {
                // Redirect back to the data listing page
                header("Location: studentData.php");
            } else {
                echo "Error updating record: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "No UID specified.";
        }
    }
?>
