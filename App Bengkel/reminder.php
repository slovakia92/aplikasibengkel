<?php
require 'config.php';
header('Content-Type: application/json');

// Ambil semua reminder
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query('SELECT r.*, p.nama AS nama_pelanggan FROM reminder r JOIN pelanggan p ON r.pelanggan_id = p.id ORDER BY r.id DESC');
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

// Tambah reminder
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $pelanggan_id = intval($input['pelanggan_id']);
    $jadwal = $conn->real_escape_string($input['jadwal']);
    $status = $conn->real_escape_string($input['status']);
    $waktu_kirim = $conn->real_escape_string($input['waktu_kirim']);
    $sql = "INSERT INTO reminder (pelanggan_id, jadwal, status, waktu_kirim) VALUES ($pelanggan_id, '$jadwal', '$status', '$waktu_kirim')";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
    exit;
}
?>