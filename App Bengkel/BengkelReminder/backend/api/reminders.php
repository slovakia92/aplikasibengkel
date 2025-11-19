<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';

Auth::requireLogin();

$method = $_SERVER['REQUEST_METHOD'];
$input = getInput();
$db = getDB();

if ($method === 'GET') {
    $limit = (int)($_GET['limit'] ?? 50);
    $offset = (int)($_GET['offset'] ?? 0);

    // Get reminders with vehicle and customer info
    $sql = "SELECT r.id, r.vehicle_id, r.schedule_date, r.status, r.notification_type, 
                   v.plate_number, v.vehicle_name, c.name as customer_name, c.phone, c.email,
                   r.created_at, r.sent_at
            FROM reminders r
            JOIN vehicles v ON r.vehicle_id = v.id
            JOIN customers c ON v.customer_id = c.id
            ORDER BY r.created_at DESC
            LIMIT ? OFFSET ?";
    
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    $reminders = [];
    while ($row = $result->fetch_assoc()) {
        $reminders[] = $row;
    }

    Response::success($reminders, 'Data reminder berhasil diambil');
}

if ($method === 'POST' && isset($input['action'])) {
    $action = $input['action'];

    // Get reminders by status
    if ($action === 'by_status') {
        $status = sanitize($input['status'] ?? 'UPCOMING');
        
        $stmt = $db->prepare("SELECT r.id, r.vehicle_id, r.schedule_date, r.status, 
                             v.plate_number, v.vehicle_name, c.name as customer_name
                             FROM reminders r
                             JOIN vehicles v ON r.vehicle_id = v.id
                             JOIN customers c ON v.customer_id = c.id
                             WHERE r.status = ?
                             ORDER BY r.schedule_date ASC");
        $stmt->bind_param("s", $status);
        $stmt->execute();
        $result = $stmt->get_result();

        $reminders = [];
        while ($row = $result->fetch_assoc()) {
            $reminders[] = $row;
        }

        Response::success($reminders);
    }
}

Response::error('Invalid request', 400);
?>
