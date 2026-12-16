document.addEventListener("DOMContentLoaded", function () {
  fetchAttendance();

  // Refresh data every 5 seconds (optional)
  setInterval(fetchAttendance, 3000);
});

function fetchAttendance() {
  fetch("fetch-attendance.json")
    .then((response) => response.json())
    .then((data) => {
      const tableBody = document.querySelector("#attendanceTable tbody");
      tableBody.innerHTML = ""; // Clear existing rows

      data.forEach((row) => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
                    <td>${row.student_id}</td>
                    <td>${row.name}</td>
                    <td>${row.year_section}</td>
                    <td>${row.status}</td>
                    <td>${row.time}</td>
                    <td>${row.date}</td>
                `;
        tableBody.appendChild(tr);
      });
    })
    .catch((error) => console.error("Error fetching attendance data:", error));
}
