<?php
// config.php - DB connection (edit username/password if needed)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';           // empty password by default in XAMPP
$DB_NAME = 'attendance_db';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($mysqli->connect_error) {
    die('DB Connection Error: ' . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
?>
