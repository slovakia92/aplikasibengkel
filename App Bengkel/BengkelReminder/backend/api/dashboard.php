<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';

Auth::requireLogin();

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

if ($method === 'GET') {
    // Count customers
    $customerResult = $db->query("SELECT COUNT(*) as total FROM customers");
    $customerCount = $customerResult->fetch_assoc()['total'];

    // Count vehicles
    $vehicleResult = $db->query("SELECT COUNT(*) as total FROM vehicles");
    $vehicleCount = $vehicleResult->fetch_assoc()['total'];

    // Count reminders sent
    $reminderResult = $db->query("SELECT COUNT(*) as total FROM reminders WHERE status = 'SENT'");
    $reminderSentCount = $reminderResult->fetch_assoc()['total'];

    // Count failed reminders
    $failedResult = $db->query("SELECT COUNT(*) as total FROM reminders WHERE status = 'FAILED'");
    $failedCount = $failedResult->fetch_assoc()['total'];

    // Get upcoming services (next 7 days)
    $today = DateHelper::today();
    $nextWeek = DateHelper::addDays($today, 7);
    
    $upcomingSQL = "SELECT v.id, v.vehicle_name, v.plate_number, c.name as customer_name, c.phone,
                    DATE_ADD(v.last_service_date, INTERVAL v.service_interval_days DAY) as next_service_date
                    FROM vehicles v
                    JOIN customers c ON v.customer_id = c.id
                    WHERE DATE_ADD(v.last_service_date, INTERVAL v.service_interval_days DAY) BETWEEN ? AND ?
                    ORDER BY next_service_date ASC";
    
    $stmt = $db->prepare($upcomingSQL);
    $stmt->bind_param("ss", $today, $nextWeek);
    $stmt->execute();
    $upcomingResult = $stmt->get_result();
    
    $upcomingServices = [];
    while ($row = $upcomingResult->fetch_assoc()) {
        $upcomingServices[] = $row;
    }

    // Get overdue services
    $overdueSQL = "SELECT v.id, v.vehicle_name, v.plate_number, c.name as customer_name, c.phone,
                   DATE_ADD(v.last_service_date, INTERVAL v.service_interval_days DAY) as next_service_date
                   FROM vehicles v
                   JOIN customers c ON v.customer_id = c.id
                   WHERE DATE_ADD(v.last_service_date, INTERVAL v.service_interval_days DAY) < ?
                   ORDER BY next_service_date ASC";
    
    $stmt = $db->prepare($overdueSQL);
    $stmt->bind_param("s", $today);
    $stmt->execute();
    $overdueResult = $stmt->get_result();
    
    $overdueServices = [];
    while ($row = $overdueResult->fetch_assoc()) {
        $overdueServices[] = $row;
    }

    Response::success([
        'statistics' => [
            'total_customers' => $customerCount,
            'total_vehicles' => $vehicleCount,
            'reminders_sent' => $reminderSentCount,
            'reminders_failed' => $failedCount,
        ],
        'upcoming_services' => $upcomingServices,
        'overdue_services' => $overdueServices
    ], 'Dashboard data berhasil diambil');
}

Response::error('Invalid request', 400);
?>
