<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';

Auth::requireLogin();

$method = $_SERVER['REQUEST_METHOD'];
$input = getInput();
$db = getDB();

if ($method === 'GET') {
    $customer_id = (int)($_GET['customer_id'] ?? 0);
    
    if ($customer_id > 0) {
        // Get vehicles by customer
        $stmt = $db->prepare("SELECT id, customer_id, vehicle_name, plate_number, type, last_service_date, service_interval_days, created_at FROM vehicles WHERE customer_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        // Get all vehicles with customer info
        $sql = "SELECT v.id, v.customer_id, v.vehicle_name, v.plate_number, v.type, v.last_service_date, v.service_interval_days, v.created_at, c.name as customer_name 
                FROM vehicles v 
                JOIN customers c ON v.customer_id = c.id 
                ORDER BY v.created_at DESC";
        $result = $db->query($sql);
    }

    $vehicles = [];
    while ($row = $result->fetch_assoc()) {
        // Calculate next service date
        if ($row['last_service_date']) {
            $row['next_service_date'] = DateHelper::addDays($row['last_service_date'], $row['service_interval_days']);
            $row['days_until_service'] = DateHelper::daysUntil($row['next_service_date']);
            $row['is_overdue'] = $row['days_until_service'] < 0;
        }
        $vehicles[] = $row;
    }

    Response::success($vehicles, 'Data kendaraan berhasil diambil');
}

if ($method === 'POST' && isset($input['action'])) {
    $action = $input['action'];

    // Add Vehicle
    if ($action === 'add') {
        $customer_id = (int)($input['customer_id'] ?? 0);
        $vehicle_name = sanitize($input['vehicle_name'] ?? '');
        $plate_number = sanitize($input['plate_number'] ?? '');
        $type = sanitize($input['type'] ?? '');
        $last_service_date = sanitize($input['last_service_date'] ?? '');
        $service_interval_days = (int)($input['service_interval_days'] ?? 30);

        if ($customer_id === 0) {
            Response::error('Customer ID tidak valid', 400);
        }

        if (!Validator::required($vehicle_name)) {
            Response::error('Nama kendaraan tidak boleh kosong', 400);
        }

        if (!Validator::required($plate_number)) {
            Response::error('Nomor polisi tidak boleh kosong', 400);
        }

        if (!Validator::inArray($type, ['mobil', 'motor'])) {
            Response::error('Jenis kendaraan harus mobil atau motor', 400);
        }

        if (!Validator::dateFormat($last_service_date)) {
            Response::error('Format tanggal servis tidak valid (gunakan YYYY-MM-DD)', 400);
        }

        if (!Validator::integer($service_interval_days) || $service_interval_days <= 0) {
            Response::error('Interval servis harus angka positif', 400);
        }

        // Check if customer exists
        $checkStmt = $db->prepare("SELECT id FROM customers WHERE id = ?");
        $checkStmt->bind_param("i", $customer_id);
        $checkStmt->execute();
        if ($checkStmt->get_result()->num_rows === 0) {
            Response::error('Pelanggan tidak ditemukan', 404);
        }

        $stmt = $db->prepare("INSERT INTO vehicles (customer_id, vehicle_name, plate_number, type, last_service_date, service_interval_days) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssi", $customer_id, $vehicle_name, $plate_number, $type, $last_service_date, $service_interval_days);

        if ($stmt->execute()) {
            $id = $db->lastInsertId();
            
            // Create initial reminder
            $next_service_date = DateHelper::addDays($last_service_date, $service_interval_days);
            $reminderStmt = $db->prepare("INSERT INTO reminders (vehicle_id, schedule_date, status) VALUES (?, ?, 'UPCOMING')");
            $reminderStmt->bind_param("is", $id, $next_service_date);
            $reminderStmt->execute();

            Response::success(['id' => $id], 'Kendaraan berhasil ditambahkan', 201);
        } else {
            Response::error('Gagal menambahkan kendaraan: ' . $db->getError(), 500);
        }
    }

    // Edit Vehicle
    if ($action === 'edit') {
        $id = (int)($input['id'] ?? 0);
        $vehicle_name = sanitize($input['vehicle_name'] ?? '');
        $plate_number = sanitize($input['plate_number'] ?? '');
        $type = sanitize($input['type'] ?? '');
        $last_service_date = sanitize($input['last_service_date'] ?? '');
        $service_interval_days = (int)($input['service_interval_days'] ?? 30);

        if ($id === 0) {
            Response::error('ID kendaraan tidak valid', 400);
        }

        if (!Validator::required($vehicle_name)) {
            Response::error('Nama kendaraan tidak boleh kosong', 400);
        }

        if (!Validator::required($plate_number)) {
            Response::error('Nomor polisi tidak boleh kosong', 400);
        }

        if (!Validator::inArray($type, ['mobil', 'motor'])) {
            Response::error('Jenis kendaraan harus mobil atau motor', 400);
        }

        if (!Validator::dateFormat($last_service_date)) {
            Response::error('Format tanggal servis tidak valid (gunakan YYYY-MM-DD)', 400);
        }

        if (!Validator::integer($service_interval_days) || $service_interval_days <= 0) {
            Response::error('Interval servis harus angka positif', 400);
        }

        $stmt = $db->prepare("UPDATE vehicles SET vehicle_name = ?, plate_number = ?, type = ?, last_service_date = ?, service_interval_days = ? WHERE id = ?");
        $stmt->bind_param("ssssii", $vehicle_name, $plate_number, $type, $last_service_date, $service_interval_days, $id);

        if ($stmt->execute()) {
            if ($db->affectedRows() > 0) {
                // Update reminders
                $next_service_date = DateHelper::addDays($last_service_date, $service_interval_days);
                $updateReminder = $db->prepare("UPDATE reminders SET schedule_date = ? WHERE vehicle_id = ? AND status = 'UPCOMING'");
                $updateReminder->bind_param("si", $next_service_date, $id);
                $updateReminder->execute();

                Response::success(null, 'Kendaraan berhasil diupdate');
            } else {
                Response::error('Kendaraan tidak ditemukan', 404);
            }
        } else {
            Response::error('Gagal mengupdate kendaraan: ' . $db->getError(), 500);
        }
    }

    // Delete Vehicle
    if ($action === 'delete') {
        $id = (int)($input['id'] ?? 0);

        if ($id === 0) {
            Response::error('ID kendaraan tidak valid', 400);
        }

        $stmt = $db->prepare("DELETE FROM vehicles WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            if ($db->affectedRows() > 0) {
                Response::success(null, 'Kendaraan berhasil dihapus');
            } else {
                Response::error('Kendaraan tidak ditemukan', 404);
            }
        } else {
            Response::error('Gagal menghapus kendaraan: ' . $db->getError(), 500);
        }
    }

    // Get single vehicle
    if ($action === 'get') {
        $id = (int)($input['id'] ?? 0);

        if ($id === 0) {
            Response::error('ID kendaraan tidak valid', 400);
        }

        $stmt = $db->prepare("SELECT id, customer_id, vehicle_name, plate_number, type, last_service_date, service_interval_days, created_at FROM vehicles WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $vehicle = $result->fetch_assoc();

        if ($vehicle) {
            if ($vehicle['last_service_date']) {
                $vehicle['next_service_date'] = DateHelper::addDays($vehicle['last_service_date'], $vehicle['service_interval_days']);
                $vehicle['days_until_service'] = DateHelper::daysUntil($vehicle['next_service_date']);
                $vehicle['is_overdue'] = $vehicle['days_until_service'] < 0;
            }
            Response::success($vehicle);
        } else {
            Response::error('Kendaraan tidak ditemukan', 404);
        }
    }
}

Response::error('Invalid request', 400);
?>
