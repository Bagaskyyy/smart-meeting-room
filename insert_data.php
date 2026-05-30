<?php
// insert_data.php - Menerima data dari ESP32 (UPDATED dengan MQ-2)
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Harus menggunakan POST method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if ($input) {
    $suhu = isset($input['suhu']) ? floatval($input['suhu']) : null;
    $kelembaban = isset($input['kelembaban']) ? floatval($input['kelembaban']) : null;
    $relay = isset($input['relay']) ? intval($input['relay']) : null;
    $totalOrang = isset($input['total_orang']) ? intval($input['total_orang']) : 0;
    $asapValue = isset($input['asap_value']) ? intval($input['asap_value']) : 0;
    $asapStatus = isset($input['asap_status']) ? intval($input['asap_status']) : 0;
} else {
    $suhu = isset($_POST['suhu']) ? floatval($_POST['suhu']) : null;
    $kelembaban = isset($_POST['kelembaban']) ? floatval($_POST['kelembaban']) : null;
    $relay = isset($_POST['relay']) ? intval($_POST['relay']) : null;
    $totalOrang = isset($_POST['total_orang']) ? intval($_POST['total_orang']) : 0;
    $asapValue = isset($_POST['asap_value']) ? intval($_POST['asap_value']) : 0;
    $asapStatus = isset($_POST['asap_status']) ? intval($_POST['asap_status']) : 0;
}

if ($suhu === null || $kelembaban === null || $relay === null) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    exit;
}

$sql = "INSERT INTO sensor_data (suhu, kelembaban, relay_status, total_orang, asap_value, asap_status) 
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ddiiii", $suhu, $kelembaban, $relay, $totalOrang, $asapValue, $asapStatus);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Data tersimpan',
        'data' => [
            'suhu' => $suhu,
            'kelembaban' => $kelembaban,
            'relay' => $relay,
            'total_orang' => $totalOrang,
            'asap_value' => $asapValue,
            'asap_status' => $asapStatus
        ]
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>