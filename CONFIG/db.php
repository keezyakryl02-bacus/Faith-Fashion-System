<?php
// This is your Database Connection File
$host = "localhost:3307";
$user = "root";
$pass = "";
$dbname = "faith_fashion_db";

// Establishing the connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// If it fails, show the error
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
