<?php
// set_alarm.php - Mengontrol alarm/buzzer
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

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
    echo json_encode(['status' => 'error', 'message' => 'DB Connection Failed']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Harus menggunakan POST method']);
    $conn->close();
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON input']);
    $conn->close();
    exit;
}

$state = isset($input['state']) ? intval($input['state']) : null;
$mode = isset($input['mode']) ? $input['mode'] : 'MANUAL';

if ($state === null) {
    echo json_encode(['status' => 'error', 'message' => 'Parameter state tidak ada']);
    $conn->close();
    exit;
}

// Cek tabel
$checkTable = $conn->query("SHOW TABLES LIKE 'buzzer_status'");
if ($checkTable->num_rows == 0) {
    $conn->query("CREATE TABLE buzzer_status (
        id INT AUTO_INCREMENT PRIMARY KEY,
        buzzer_state TINYINT(1) DEFAULT 0,
        mode VARCHAR(10) DEFAULT 'AUTO',
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    $conn->query("INSERT INTO buzzer_status (buzzer_state, mode) VALUES (0, 'AUTO')");
}

// Update status
$sql = "UPDATE buzzer_status SET buzzer_state = ?, mode = ? ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $state, $mode);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => $state ? "Alarm DINYALAKAN" : "Alarm DIMATIKAN",
        'data' => ['state' => $state, 'mode' => $mode]
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mengontrol alarm']);
}

$stmt->close();
$conn->close();
?>