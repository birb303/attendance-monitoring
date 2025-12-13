<?php
require 'dompdf/autoload.inc.php'; 
require 'database.php'; 

use Dompdf\Dompdf;

if (isset($_POST['submit'])) {
    $sql = "SELECT a.SID AS student_id, CONCAT(s.lname, ', ', s.fname) AS name, s.year_section, a.status, a.time, a.date
            FROM tbl_attendance a
            JOIN student_tbl s ON a.SID = s.SID
            ORDER BY a.date DESC, a.time DESC";

    $result = $mysqli->query($sql);

    if (!$result) {
        die("Error fetching attendance records: " . $mysqli->error);
    }

    $html = '
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500;600;700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap");

        table {
            font-family: "Hind", sans-serif;
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            text-align: center;
        }
        table th, table td {
            padding: 8px 16px;
        }
        table th {
            background-color: #f44e92;
            color: #fff;
            font-size: 16px;
        }
        table td { 
            font-size: 14px;
        }
        tbody tr:nth-child(odd) {
            background-color: #f8f9fa;
        }

        tbody tr:nth-child(even) {
            background-color: #f8e2eb;
        }
        h1 {
            text-align: center;
            color: #f44e92;
            margin-bottom: 14px;
            font-family: "Montserrat", sans-serif;
        }
    </style>
    <h1>Attendance Records</h1>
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
        <tbody>';

    while ($row = $result->fetch_assoc()) {
        $html .= '
            <tr>
                <td>' . htmlspecialchars($row['student_id']) . '</td>
                <td>' . htmlspecialchars($row['name']) . '</td>
                <td>' . htmlspecialchars($row['year_section']) . '</td>
                <td>' . htmlspecialchars($row['status']) . '</td>
                <td>' . htmlspecialchars($row['time']) . '</td>
                <td>' . htmlspecialchars($row['date']) . '</td>
            </tr>';
        }
        $html .= '
        </tbody>
    </table>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait'); 
    $dompdf->render(); 
    $dompdf->stream("Attendance_Records.pdf");
}
?>
