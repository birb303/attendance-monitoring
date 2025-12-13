<?php

$config = require __DIR__ . "/config.php";

$mysqli = new mysqli($config["host"], $config["user"], $config["password"], $config["db"]);

if($mysqli ->connect_errno) { 
    die("Connection Error: ". $mysqli ->connect_error) ;
}

return $mysqli;
?>
