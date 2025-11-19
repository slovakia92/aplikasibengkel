<?php
require 'config.php';
header('Content-Type: application/json');

// Ambil semua pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query('SELECT * FROM pelanggan ORDER BY id DESC');
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

// Tambah pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $nama = $conn->real_escape_string($input['nama']);
    $whatsapp = $conn->real_escape_string($input['whatsapp']);
    $kendaraan = $conn->real_escape_string($input['kendaraan']);
    $tanggal_service = $conn->real_escape_string($input['tanggal_service']);
    $pesan_custom = $conn->real_escape_string($input['pesan_custom']);
    $sql = "INSERT INTO pelanggan (nama, whatsapp, kendaraan, tanggal_service, pesan_custom) VALUES ('$nama', '$whatsapp', '$kendaraan', '$tanggal_service', '$pesan_custom')";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
    exit;
}

// Hapus pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str(file_get_contents('php://input'), $_DELETE);
    $id = intval($_DELETE['id']);
    $sql = "DELETE FROM pelanggan WHERE id=$id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
    exit;
}

// Edit pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = intval($input['id']);
    $nama = $conn->real_escape_string($input['nama']);
    $whatsapp = $conn->real_escape_string($input['whatsapp']);
    $kendaraan = $conn->real_escape_string($input['kendaraan']);
    $tanggal_service = $conn->real_escape_string($input['tanggal_service']);
    $pesan_custom = $conn->real_escape_string($input['pesan_custom']);
    $sql = "UPDATE pelanggan SET nama='$nama', whatsapp='$whatsapp', kendaraan='$kendaraan', tanggal_service='$tanggal_service', pesan_custom='$pesan_custom' WHERE id=$id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
    exit;
}
?>