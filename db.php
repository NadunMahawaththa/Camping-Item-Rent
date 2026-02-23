<?php
$host = "localhost";
$user = "root";     // XAMPP default user
$pass = "";         // XAMPP default password blank
$dbname = "camprent"; // Oyage database eka

// Database ekata connect wenawa
$conn = new mysqli($host, $user, $pass, $dbname);

// Connection eka check karanawa
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>