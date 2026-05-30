<?php
// get_latest.php - Ambil data terbaru (UPDATED dengan MQ-2)
require_once 'config.php';

$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 1;

if ($limit == 1) {
    $sql = "SELECT suhu, kelembaban, relay_status, total_orang, asap_value, asap_status, created_at 
            FROM sensor_data 
            ORDER BY created_at DESC 
            LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode([
            'status' => 'success',
            'data' => [
                'suhu' => floatval($data['suhu']),
                'kelembaban' => floatval($data['kelembaban']),
                'relay' => intval($data['relay_status']),
                'relay_status' => $data['relay_status'] == 1 ? 'NYALA' : 'MATI',
                'total_orang' => intval($data['total_orang']),
                'asap_value' => intval($data['asap_value']),
                'asap_status' => intval($data['asap_status']),
                'asap_status_text' => $data['asap_status'] == 1 ? 'TERDETEKSI' : 'NORMAL',
                'last_update' => $data['created_at']
            ]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Belum ada data']);
    }
} else {
    $sql = "SELECT id, suhu, kelembaban, relay_status, total_orang, asap_value, asap_status, created_at 
            FROM sensor_data 
            ORDER BY created_at DESC 
            LIMIT $limit";
    $result = $conn->query($sql);
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'id' => $row['id'],
            'suhu' => floatval($row['suhu']),
            'kelembaban' => floatval($row['kelembaban']),
            'relay' => intval($row['relay_status']),
            'total_orang' => intval($row['total_orang']),
            'asap_value' => intval($row['asap_value']),
            'asap_status' => intval($row['asap_status']),
            'waktu' => $row['created_at']
        ];
    }
    
    echo json_encode(['status' => 'success', 'data' => $data]);
}

$conn->close();
?>