<?php
/**
 * Notification Engine
 * Menangani pengiriman WhatsApp dan Email
 */

require_once __DIR__ . '/../config.php';

/**
 * Send WhatsApp Notification
 * Menggunakan placeholder untuk WhatsApp API
 */
function sendWhatsAppNotification($phone, $message, $customerName) {
    try {
        // Format nomor WhatsApp
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        // Placeholder untuk WhatsApp API
        // Di production, gunakan WhatsApp Business API, Twilio, atau provider lainnya
        
        $payload = [
            'phone' => $phone,
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        // Simulate API call
        // Dalam production, uncomment dan gunakan curl untuk memanggil actual API
        
        // $ch = curl_init();
        // curl_setopt($ch, CURLOPT_URL, WHATSAPP_API_URL);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($ch, CURLOPT_POST, true);
        // curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        // curl_setopt($ch, CURLOPT_HTTPHEADER, [
        //     'Content-Type: application/json',
        //     'Authorization: Bearer ' . WHATSAPP_API_KEY
        // ]);
        // $response = curl_exec($ch);
        // $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        // curl_close($ch);

        // Untuk testing, assume success
        return [
            'success' => true,
            'message' => 'WhatsApp sent successfully',
            'phone' => $phone,
            'payload' => $payload
        ];

    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

/**
 * Send Email Notification
 * Menggunakan PHPMailer atau mail() function
 */
function sendEmailNotification($email, $customerName, $plateNumber, $message) {
    try {
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Email tidak valid'
            ];
        }

        // Prepare email content
        $subject = "Jadwal Servis Kendaraan - $plateNumber";
        
        $htmlBody = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #1e3a8a; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f3f4f6; }
                .message { padding: 15px; background-color: white; border-left: 4px solid #1e3a8a; }
                .footer { padding: 10px; text-align: center; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class=\"container\">
                <div class=\"header\">
                    <h1>Pengingat Jadwal Servis</h1>
                </div>
                <div class=\"content\">
                    <div class=\"message\">
                        <p>Halo <strong>$customerName</strong>,</p>
                        <p>Kendaraan Anda dengan nomor polisi <strong>$plateNumber</strong> sudah waktunya untuk servis.</p>
                        <p>Silakan datang ke bengkel kami untuk melakukan servis berkala.</p>
                        <p><strong>Terima kasih,</strong><br>Tim Bengkel Reminder</p>
                    </div>
                </div>
                <div class=\"footer\">
                    <p>Email ini dikirim otomatis. Silakan hubungi kami jika ada pertanyaan.</p>
                </div>
            </div>
        </body>
        </html>";

        $textBody = "Halo $customerName,\n\nKendaraan Anda dengan nomor polisi $plateNumber sudah waktunya untuk servis. Silakan datang ke bengkel kami.\n\nTerima kasih,\nTim Bengkel Reminder";

        // Placeholder untuk email sending
        // Di production, gunakan PHPMailer atau library lainnya
        
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: " . MAIL_FROM_NAME . " <" . MAIL_FROM . ">\r\n";
        $headers .= "Reply-To: " . MAIL_FROM . "\r\n";

        // Uncomment untuk production (pastikan mail server sudah configured)
        // $sent = mail($email, $subject, $htmlBody, $headers);
        
        // Untuk testing, assume success
        $sent = true;

        if ($sent) {
            return [
                'success' => true,
                'message' => 'Email sent successfully',
                'recipient' => $email
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to send email'
            ];
        }

    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

/**
 * Compose reminder message
 */
function composeReminderMessage($customerName, $plateNumber) {
    return "Halo $customerName, kendaraan Anda dengan nomor polisi $plateNumber sudah waktunya untuk servis. Silakan datang ke bengkel kami.";
}
?>
