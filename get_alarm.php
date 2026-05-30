<?php
// get_buzzer_status.php - Ambil status buzzer
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'iot_monitoring';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'DB Connection Failed: ' . $conn->connect_error]);
    exit;
}

// Cek apakah tabel buzzer_status ada
$checkTable = $conn->query("SHOW TABLES LIKE 'buzzer_status'");
if ($checkTable->num_rows == 0) {
    // Buat tabel jika belum ada
    $createTable = "CREATE TABLE IF NOT EXISTS buzzer_status (
        id INT AUTO_INCREMENT PRIMARY KEY,
        buzzer_state TINYINT(1) DEFAULT 0,
        mode VARCHAR(10) DEFAULT 'AUTO',
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $conn->query($createTable);
    
    // Insert data awal
    $conn->query("INSERT INTO buzzer_status (buzzer_state, mode) VALUES (0, 'AUTO')");
}

$sql = "SELECT buzzer_state, mode, updated_at FROM buzzer_status ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $data = $result->fetch_assoc();
    echo json_encode([
        'status' => 'success',
        'data' => [
            'buzzer_state' => intval($data['buzzer_state']),
            'mode' => $data['mode'],
            'updated_at' => $data['updated_at']
        ]
    ]);
} else {
    // Insert default jika tidak ada data
    $conn->query("INSERT INTO buzzer_status (buzzer_state, mode) VALUES (0, 'AUTO')");
    echo json_encode([
        'status' => 'success',
        'data' => [
            'buzzer_state' => 0,
            'mode' => 'AUTO',
            'updated_at' => date('Y-m-d H:i:s')
        ]
    ]);
}

$conn->close();
?>