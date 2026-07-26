<?php
$host = 'localhost';
$db_user = 'root';      // Default username for XAMPP
$db_pass = 'Lavish@9571';          // Default password for XAMPP (leave blank)
$db_name = 'flashofast';

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>