<?php
// get_lamp_status.php - Ambil status semua lampu
require_once 'config.php';
global $conn;

$sql = "SELECT lamp1, lamp2, lamp3, updated_at FROM lamp_status ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    echo json_encode([
        'status' => 'success',
        'data' => [
            'lamp1' => intval($data['lamp1']),
            'lamp2' => intval($data['lamp2']),
            'lamp3' => intval($data['lamp3']),
            'updated_at' => $data['updated_at']
        ]
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Belum ada data']);
}

$conn->close();
?>