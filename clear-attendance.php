<?php
header('Content-Type: application/json');

$mysqli = require __DIR__ . "/database.php"; // Adjust path if needed

if ($mysqli->connect_error) {
    echo json_encode(["success" => false, "error" => $mysqli->connect_error]);
    exit;
}

// Delete all records from tbl_attendance
$sql = "DELETE FROM tbl_attendance";

if ($mysqli->query($sql) === TRUE) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $mysqli->error]);
}

$mysqli->close();
