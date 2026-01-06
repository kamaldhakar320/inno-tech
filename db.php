<?php
// db.php
$servername = "localhost";
$username = "root"; // Default XAMPP username
$password = "8208";     // Default XAMPP password
$dbname = "electronics_shop";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start(); // Start session to track login status
?>