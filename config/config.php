<?php

$host = "sql113.infinityfree.com";
$user = "if0_43618250";
$pass = "192006182005";
$db   = "if0_43618250_internship_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed");
}

$conn->set_charset("utf8mb4");

?>