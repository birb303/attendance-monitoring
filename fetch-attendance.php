<?php
header('Content-Type: application/json');

$mysqli = require __DIR__ . "/database.php";

if ($mysqli->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $mysqli->connect_error]));
}

$sql = "SELECT a.SID AS student_id, a.Date AS date, a.Time AS time, a.Status AS status, s.fname AS fname, s.lname AS lname, s.year_section AS year_section
        FROM tbl_attendance a
        JOIN student_tbl s ON a.UID = s.UID
        ORDER BY a.Date DESC, a.Time DESC";

$result = $mysqli->query($sql);
$attendanceData = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $attendanceData[] = [
            "student_id" => $row["student_id"],
            "name" => $row["lname"] . ", " . $row["fname"],
            "year_section" => $row["year_section"],
            "status" => $row["status"],
            "time" => $row["time"],
            "date" => $row["date"]
        ];
    }
}

echo json_encode($attendanceData);
$mysqli->close();
