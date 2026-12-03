<?php
// Copy this file to db.php and fill in your own database credentials.
// db.php is ignored by Git so real credentials are never committed.
$host   = "localhost";
$user   = "your_db_user";
$pass   = "your_db_password";
$dbname = "qr_menu";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Σφάλμα σύνδεσης: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
