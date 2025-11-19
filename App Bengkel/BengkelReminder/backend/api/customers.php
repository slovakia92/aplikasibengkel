<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';

Auth::requireLogin();

$method = $_SERVER['REQUEST_METHOD'];
$input = getInput();
$db = getDB();

if ($method === 'GET') {
    // Get all customers
    $sql = "SELECT id, name, phone, email, created_at FROM customers ORDER BY created_at DESC";
    $result = $db->query($sql);
    
    $customers = [];
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
    
    Response::success($customers, 'Data pelanggan berhasil diambil');
}

if ($method === 'POST' && isset($input['action'])) {
    $action = $input['action'];

    // Add Customer
    if ($action === 'add') {
        $name = sanitize($input['name'] ?? '');
        $phone = sanitize($input['phone'] ?? '');
        $email = sanitize($input['email'] ?? '');

        if (!Validator::required($name)) {
            Response::error('Nama pelanggan tidak boleh kosong', 400);
        }

        if (!Validator::required($phone)) {
            Response::error('Nomor WhatsApp tidak boleh kosong', 400);
        }

        if (!Validator::phone($phone)) {
            Response::error('Format nomor WhatsApp tidak valid', 400);
        }

        if (!empty($email) && !Validator::email($email)) {
            Response::error('Format email tidak valid', 400);
        }

        $stmt = $db->prepare("INSERT INTO customers (name, phone, email) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $phone, $email);

        if ($stmt->execute()) {
            $id = $db->lastInsertId();
            Response::success(['id' => $id], 'Pelanggan berhasil ditambahkan', 201);
        } else {
            Response::error('Gagal menambahkan pelanggan: ' . $db->getError(), 500);
        }
    }

    // Edit Customer
    if ($action === 'edit') {
        $id = (int)($input['id'] ?? 0);
        $name = sanitize($input['name'] ?? '');
        $phone = sanitize($input['phone'] ?? '');
        $email = sanitize($input['email'] ?? '');

        if ($id === 0) {
            Response::error('ID pelanggan tidak valid', 400);
        }

        if (!Validator::required($name)) {
            Response::error('Nama pelanggan tidak boleh kosong', 400);
        }

        if (!Validator::required($phone)) {
            Response::error('Nomor WhatsApp tidak boleh kosong', 400);
        }

        if (!Validator::phone($phone)) {
            Response::error('Format nomor WhatsApp tidak valid', 400);
        }

        if (!empty($email) && !Validator::email($email)) {
            Response::error('Format email tidak valid', 400);
        }

        $stmt = $db->prepare("UPDATE customers SET name = ?, phone = ?, email = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $phone, $email, $id);

        if ($stmt->execute()) {
            if ($db->affectedRows() > 0) {
                Response::success(null, 'Pelanggan berhasil diupdate');
            } else {
                Response::error('Pelanggan tidak ditemukan', 404);
            }
        } else {
            Response::error('Gagal mengupdate pelanggan: ' . $db->getError(), 500);
        }
    }

    // Delete Customer
    if ($action === 'delete') {
        $id = (int)($input['id'] ?? 0);

        if ($id === 0) {
            Response::error('ID pelanggan tidak valid', 400);
        }

        $stmt = $db->prepare("DELETE FROM customers WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            if ($db->affectedRows() > 0) {
                Response::success(null, 'Pelanggan berhasil dihapus');
            } else {
                Response::error('Pelanggan tidak ditemukan', 404);
            }
        } else {
            Response::error('Gagal menghapus pelanggan: ' . $db->getError(), 500);
        }
    }

    // Get single customer
    if ($action === 'get') {
        $id = (int)($input['id'] ?? 0);

        if ($id === 0) {
            Response::error('ID pelanggan tidak valid', 400);
        }

        $stmt = $db->prepare("SELECT id, name, phone, email, created_at FROM customers WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $customer = $result->fetch_assoc();

        if ($customer) {
            Response::success($customer);
        } else {
            Response::error('Pelanggan tidak ditemukan', 404);
        }
    }
}

Response::error('Invalid request', 400);
?>
