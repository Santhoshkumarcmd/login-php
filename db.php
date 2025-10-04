<?php
$host = 'localhost';
$port = 3306; // default MySQL port
$db = 'users'; // your database name
$user = 'root'; // your MySQL username
$pass = 'AAbb44@*'; // your MySQL password

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>