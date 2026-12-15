<?php
$dbhost ="localhost";
$dbuser = "optikraft";
$dbpass = "optikraft123";
$dbname = "optikraft_db";

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
if (!$conn){
    die ("Connection failed: " . mysqli_connect_error());
}

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
