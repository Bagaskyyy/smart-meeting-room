<?php
// config.php - Konfigurasi Database
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$host = 'localhost';
$user = 'root';
$password = '';  // XAMPP default kosong
$database = 'iot_monitoring';

$conn = new mysqli($host, $user, $password, $database, 3307);

if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'DB Connection Failed: ' . $conn->connect_error]));
}

// Set timezone ke Indonesia
date_default_timezone_set('Asia/Jakarta');
?>