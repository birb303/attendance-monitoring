<?php
header("Content-Type: application/xls");
header("Content-Disposition: attachment; filename=attendance_records.xls");
header("Pragma: no-cache");
header("Expires: 0");

$mysqli = require __DIR__ . "/database.php";

// Start the output for the Excel file
$output = "";

$output .= "
    <table>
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
";


// Fetch data from the database
$query = "SELECT a.SID AS student_id, s.fname, s.lname, s.year_section, a.status, a.time, a.date
          FROM tbl_attendance a
          JOIN student_tbl s ON a.SID = s.SID
          ORDER BY a.date DESC, a.time DESC";

$result = $mysqli->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $output .= "
            <tr>
                <td>" . htmlspecialchars($row["student_id"]) . "</td>
                <td>" . htmlspecialchars($row["fname"]) . " " . htmlspecialchars($row["lname"]) . "</td>
                <td>" . htmlspecialchars($row["year_section"]) . "</td>
                <td>" . htmlspecialchars($row["status"]) . "</td>
                <td>" . htmlspecialchars($row["time"]) . "</td>
                <td>" . htmlspecialchars($row["date"]) . "</td>
            </tr>
        ";
    }
}

$output .= "
        </tbody>
    </table>
";

echo $output;
$mysqli->close();
?>
