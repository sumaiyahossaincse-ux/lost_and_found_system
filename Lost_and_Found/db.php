<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "lost_and_found_db";

// Variable nam oboshshoi $conn hote hobe
$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>