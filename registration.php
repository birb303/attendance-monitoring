<?php
    // Initialize UIDContainer to an empty state on page load
    $Write = "<?php $" . "UIDresult=''; " . "echo $" . "UIDresult;" . " ?>";
    file_put_contents('UIDContainer.php', $Write);

    session_start();
    if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "admin") {
      header("location:login.php");
      exit;
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Student Registration Form</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/registration.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Add jQuery -->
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
            Logout
            <img class="svg-logout" src="img/logout-pink.svg" alt="logout"> 
        </a>
    </nav>

    <section class="wrapper">
      <form action="insertDB.php" method="post"> <!-- Corrected action attribute -->
        <h1>Student Registration</h1>
        <div class="input-field">
            <textarea name="UID" id="getUID" placeholder="please tag your card" rows="1" cols="7" required></textarea>
        </div>

        <div class="input-box">
          <div class="input-field">
            <input type="text" name="SID" placeholder="student id" required />
          </div>
          <div class="input-field">
            <input type="text" name="fname" placeholder="first name" required />
          </div>
          <div div class="input-field">
            <input type="text" name="lname" placeholder="last name" required />
          </div>
          <div class="input-field">
            <input type="text" name="year_section" placeholder="year & section" required />
          </div> 
        </div>
        <button type="submit" class="btn">Register</button>
      </form>
    </section>
    <script>
        $(document).ready(function() {
            // Load UID from UIDContainer.php and update every 500 ms
            $("#getUID").load("UIDContainer.php");
            setInterval(function() {
                $("#getUID").load("UIDContainer.php");
            }, 500);
        });
    </script>
  </body>
</html>
