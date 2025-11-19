<?php
/**
 * Reminder Scheduler Engine
 * Script ini harus dijalankan setiap hari via cron job
 * Contoh: 0 8 * * * /usr/bin/php /path/to/reminder_scheduler.php
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/notification.php';

$db = getDB();
$today = DateHelper::today();

try {
    // Log aktivitas
    $logFile = __DIR__ . '/../logs/reminder_scheduler_' . date('Y-m-d') . '.log';
    if (!is_dir(__DIR__ . '/../logs')) {
        mkdir(__DIR__ . '/../logs', 0755, true);
    }

    function log_message($message) {
        global $logFile;
        $timestamp = date('Y-m-d H:i:s');
        $msg = "[$timestamp] $message\n";
        file_put_contents($logFile, $msg, FILE_APPEND);
        echo $msg;
    }

    log_message('=== Reminder Scheduler Started ===');

    // Cari kendaraan yang jadwal servisnya adalah hari ini
    $sql = "SELECT v.id, v.customer_id, v.vehicle_name, v.plate_number, 
                   c.name as customer_name, c.phone, c.email,
                   DATE_ADD(v.last_service_date, INTERVAL v.service_interval_days DAY) as next_service_date
            FROM vehicles v
            JOIN customers c ON v.customer_id = c.id
            WHERE DATE_ADD(v.last_service_date, INTERVAL v.service_interval_days DAY) = ?";

    $stmt = $db->prepare($sql);
    $stmt->bind_param("s", $today);
    $stmt->execute();
    $result = $stmt->get_result();

    $count = 0;
    while ($vehicle = $result->fetch_assoc()) {
        $count++;
        log_message("Processing vehicle: {$vehicle['plate_number']} for customer {$vehicle['customer_name']}");

        // Prepare reminder message
        $message = "Halo {$vehicle['customer_name']}, kendaraan Anda dengan nomor polisi {$vehicle['plate_number']} sudah waktunya untuk servis. Silakan datang ke bengkel kami.";

        // Send WhatsApp notification
        $whatsappResult = sendWhatsAppNotification(
            $vehicle['phone'],
            $message,
            $vehicle['customer_name']
        );

        // Send Email notification
        $emailResult = sendEmailNotification(
            $vehicle['email'],
            $vehicle['customer_name'],
            $vehicle['plate_number'],
            $message
        );

        // Save reminder record
        $reminderStatus = ($whatsappResult['success'] || $emailResult['success']) ? 'SENT' : 'FAILED';
        $reminderStmt = $db->prepare(
            "INSERT INTO reminders (vehicle_id, schedule_date, status, notification_type, message) 
             VALUES (?, ?, ?, ?, ?)"
        );
        
        $notificationType = ($whatsappResult['success'] && $emailResult['success']) ? 'both' : 
                           ($whatsappResult['success'] ? 'whatsapp' : 'email');
        $reminderStmt->bind_param(
            "issss",
            $vehicle['id'],
            $today,
            $reminderStatus,
            $notificationType,
            $message
        );
        $reminderStmt->execute();
        $reminderId = $db->lastInsertId();

        // Log notification results
        if ($whatsappResult['success']) {
            log_message("✓ WhatsApp sent to {$vehicle['phone']}");
            $logStmt = $db->prepare(
                "INSERT INTO reminder_logs (reminder_id, customer_id, vehicle_id, notification_channel, status) 
                 VALUES (?, ?, ?, 'whatsapp', 'success')"
            );
            $logStmt->bind_param("iii", $reminderId, $vehicle['customer_id'], $vehicle['id']);
            $logStmt->execute();
        } else {
            log_message("✗ WhatsApp failed: {$whatsappResult['message']}");
        }

        if ($emailResult['success']) {
            log_message("✓ Email sent to {$vehicle['email']}");
            $logStmt = $db->prepare(
                "INSERT INTO reminder_logs (reminder_id, customer_id, vehicle_id, notification_channel, status) 
                 VALUES (?, ?, ?, 'email', 'success')"
            );
            $logStmt->bind_param("iii", $reminderId, $vehicle['customer_id'], $vehicle['id']);
            $logStmt->execute();
        } else {
            log_message("✗ Email failed: {$emailResult['message']}");
        }
    }

    log_message("Processed $count reminders for today");

    // Check for overdue services (more than 30 days late)
    $sql2 = "SELECT v.id FROM vehicles v
             WHERE DATEDIFF(?, DATE_ADD(v.last_service_date, INTERVAL v.service_interval_days DAY)) > 30
             AND NOT EXISTS (SELECT 1 FROM reminders WHERE vehicle_id = v.id AND status = 'SENT' 
                             AND DATE_ADD(v.last_service_date, INTERVAL v.service_interval_days DAY) = ?)";
    
    $stmt2 = $db->prepare($sql2);
    $stmt2->bind_param("ss", $today, $today);
    $stmt2->execute();
    $overdueResult = $stmt2->get_result();
    
    $overdueCount = $overdueResult->num_rows;
    log_message("Found $overdueCount overdue services");

    log_message('=== Reminder Scheduler Completed ===');

} catch (Exception $e) {
    log_message('ERROR: ' . $e->getMessage());
    exit(1);
}

exit(0);
?>
