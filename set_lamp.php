<?php
// set_lamp.php - Mengontrol lampu (ON/OFF)
require_once 'config.php';
global $conn;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Harus menggunakan POST method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$lamp = isset($input['lamp']) ? intval($input['lamp']) : null;
$state = isset($input['state']) ? intval($input['state']) : null;

if ($lamp === null || $state === null) {
    echo json_encode(['status' => 'error', 'message' => 'Parameter tidak lengkap. Kirim: lamp, state']);
    exit;
}

if ($lamp < 1 || $lamp > 3) {
    echo json_encode(['status' => 'error', 'message' => 'Lamp harus 1, 2, atau 3']);
    exit;
}

// Update status lampu
$column = "lamp" . $lamp;
$sql = "UPDATE lamp_status SET $column = ? ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $state);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => "Lampu $lamp " . ($state ? "DINYALAKAN" : "DIMATIKAN"),
        'data' => [
            'lamp' => $lamp,
            'state' => $state
        ]
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mengontrol lampu']);
}

$stmt->close();
$conn->close();
?>