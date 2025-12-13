<!-- IF NOT JAVASCRIPT -->


<?php
    require 'database.php';

    // Initialize UID
    $UID = 0;

    // Check if UID is provided in the GET request
    if (!empty($_GET['UID'])) {
        $UID = $_GET['UID'];
    }

    // Handle POST request to delete the record
    if (!empty($_POST)) {
        // Retrieve UID from POST request
        $UID = $_POST['UID'];

        // Prepare and execute the delete query using mysqli
        $stmt = $mysqli->prepare("DELETE FROM student_tbl WHERE UID = ?");
        if ($stmt) {
            $stmt->bind_param("s", $UID);

            if ($stmt->execute()) {
                // Redirect to studentData.php after successful deletion
                header("Location: studentData.php");
                exit;
            } else {
                echo "Error deleting record: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Error preparing the statement: " . $mysqli->error;
        }

        // Close the database connection
        $mysqli->close();
    }
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student Data</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <div class="">
            <div class="row">
                <h3 align="center">Delete Student Data</h3>
            </div>

            <form class="form-horizontal" action="studentDelete.php" method="post">
                <!-- Pass UID to the form via a hidden input -->
                <input type="hidden" name="UID" value="<?php echo htmlspecialchars($UID); ?>" />
                <p class="alert alert-error">Are you sure you want to delete this record?</p>
                <div class="form-actions">
                    <button type="submit" class="btn btn-danger">Yes</button>
                    <a class="btn" href="studentData.php">No</a>
                </div>
            </form>
        </div>
    </div> 
</body>
</html>
