<?php

$is_invalid = false;

$mysqli = require __DIR__ . "/database.php";

if($_SERVER["REQUEST_METHOD"]=="POST") {
    
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = sprintf("SELECT * FROM tbl_login WHERE 
                    username = '%s'", 
                    $mysqli->real_escape_string($_POST["username"]));
    
    $result = $mysqli->query($sql);

    $user = $result->fetch_assoc();

    if ($user) {

        if (password_verify($_POST["password"], $user["password_hash"])) {

            session_start();

            session_regenerate_id();

            $_SESSION["username"]=$username;  
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["usertype"] = $user["usertype"];

            if($user["usertype"]=="user")
            {   

                header("location:userhome.php");
                exit;
            }

            else if($user["usertype"]=="admin")
            {
            
                header("location:adminhome.php");
                exit;
            }
            
        }
    }

    $is_invalid = true;
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Monitoring</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <div class="login-card">
        <h1>Login Page</h1>
        <?php if (isset($is_invalid) && $is_invalid): ?>
            <p class="validation r">Invalid Login</p>
        <?php else: ?>
            <p class="validation">Enter your Credentials</p>
        <?php endif; ?>
        <form class="login-form" action="#" method="POST">
            <input type="text" name="username" id="username" placeholder="username"
                value="<?= htmlspecialchars($_POST['username'] ?? "") ?>">
            <input type="password" name="password" id="password" placeholder="password">        
            <button type="submit">Log in</button>         
            <p>Don’t have an account?<a href="signup.html"> Sign up</a></p>
        </form>
    </div>
    <img class="bg-ceu" src="img/bg-ceu-3.png" alt="ceu background">
</body>
</html>
