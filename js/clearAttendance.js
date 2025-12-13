function clearAttendanceTable() {
  if (confirm("Are you sure you want to clear all attendance records?")) {
    fetch("clear-attendance.php", {
      method: "POST",
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          alert(
            "All attendance records have been cleared. Ready for the next class!"
          );
          // Optionally refresh the table display
          fetchAttendance(); // Assuming this refreshes the table
        } else {
          alert("Error clearing attendance records.");
        }
      })
      .catch((error) => console.error("Error:", error));
  }
}
