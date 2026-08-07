<?php
$host = 'localhost';
$user = 'root';$password = ''; // Default XAMPP password is empty
$database = 'afristaff_db';$port = 3307; // Explicitly targeting port 3307

$conn = mysqli_connect($host, $user,$password, $database,$port);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>