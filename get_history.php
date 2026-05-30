<?php
// get_history.php - Ambil riwayat data untuk grafik
require_once 'config.php';
global $conn;

// Parameter: hours (berapa jam kebelakang), default 24 jam
$hours = isset($_GET['hours']) ? intval($_GET['hours']) : 24;

$sql = "SELECT suhu, kelembaban, relay_status, created_at 
        FROM sensor_data 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? HOUR)
        ORDER BY created_at ASC";
        
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $hours);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'suhu' => floatval($row['suhu']),
        'kelembaban' => floatval($row['kelembaban']),
        'relay' => intval($row['relay_status']),
        'waktu' => $row['created_at']
    ];
}

echo json_encode([
    'status' => 'success',
    'count' => count($data),
    'data' => $data
]);

$stmt->close();
$conn->close();
?>