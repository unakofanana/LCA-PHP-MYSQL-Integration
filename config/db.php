<?php
$host = 'localhost';
$user = 'root';
$password = 'Pascali123$$'; 
$database = 'afristaff_db';
$port = 3307; // Required port

$conn = mysqli_connect($host, $user, $password, $database, $port);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>