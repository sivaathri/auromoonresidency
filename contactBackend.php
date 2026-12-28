<?php
ob_start();
date_default_timezone_set('Asia/Kolkata');

if (isset($_POST["eqSubmit"])) {

    // ------------------------------------------
    // 1️⃣ GET FORM VALUES
    // ------------------------------------------
    $userName   = $_POST["userName"];
    $userMailId = $_POST["userEmail"];
    $userPhNum  = $_POST["userPhnumber"];
    $stayDates  = isset($_POST["stayDates"]) ? trim($_POST["stayDates"]) : '';
    $userMsg    = $_POST["userMsg"];

    if (!empty($stayDates)) {
        $userMsg = "[Requested Stay Dates: " . $stayDates . "]\n\n" . $userMsg;
    }

    // ------------------------------------------
    // 2️⃣ OPTIONAL SAVE TO DATABASE (NON-BLOCKING)
    // ------------------------------------------
    try {
        if (file_exists(__DIR__ . '/dbconfig.php')) {
            require_once __DIR__ . '/dbconfig.php';
            if (isset($dbconn) && $dbconn instanceof PDO) {
                $query = "INSERT INTO contact_submissions (name, email, phone, message) VALUES (:name, :email, :phone, :message)";
                $stmt = $dbconn->prepare($query);
                $stmt->bindParam(':name', $userName);
                $stmt->bindParam(':email', $userMailId);
                $stmt->bindParam(':phone', $userPhNum);
                $stmt->bindParam(':message', $userMsg);
                $stmt->execute();
            }
        }
    } catch (Throwable $e) {
        // Continue to email delivery even if DB is unavailable
    }

    // Flush AJAX JSON response immediately (no browser alert popup, no wait)
    if (!empty($_POST['ajax'])) {
        ignore_user_abort(true);
        @set_time_limit(30);
        @ini_set('zlib.output_compression', 'Off');
        if (function_exists('apache_setenv')) {
            @apache_setenv('no-gzip', '1');
        }
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        $jsonResp = json_encode([
            'status' => 'success',
            'name'   => $userName ?: 'Guest'
        ]);
        header('Content-Type: application/json');
        header('Content-Encoding: none');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Connection: close');
        header('Content-Length: ' . strlen($jsonResp));
        echo $jsonResp;
        flush();
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        }
    }

    // ------------------------------------------
    // 3️⃣ SEND ENQUIRY TO auromoonresidency@gmail.com
    // ------------------------------------------
    $emailSent = false;
    if (file_exists(__DIR__ . '/mailsent/class.phpmailer.php')) {
        require_once __DIR__ . '/mailsent/PHPMailerAutoload.php';
        require_once __DIR__ . '/mailsent/class.phpmailer.php';
        require_once __DIR__ . '/mailsent/class.smtp.php';

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'auromoonresidency@gmail.com';
            $mail->Password   = 'bvro tgrw dttd vfra';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;
            $mail->Timeout    = 8;
            $mail->CharSet    = 'UTF-8';
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true
                )
            );

            $mail->setFrom('auromoonresidency@gmail.com', 'Auro Moon Residency');
            $mail->addAddress('auromoonresidency@gmail.com', 'Auro Moon Residency');
            if (!empty($userMailId)) {
                $mail->addReplyTo($userMailId, $userName ?: 'Guest');
            }

            $mail->isHTML(true);
            $mail->Subject = 'New Contact Enquiry from ' . ($userName ?: 'Guest');
            $mail->Body    = '
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;">
                    <div style="background-color: #084D28; color: #ffffff; padding: 20px 24px;">
                        <h2 style="margin: 0; font-size: 20px;">New Contact Message — Auro Moon Residency</h2>
                        <p style="margin: 4px 0 0; font-size: 13px; color: #d1fae5;">Submitted on ' . date('d M Y, h:i A') . ' IST</p>
                    </div>
                    <div style="padding: 24px; background-color: #ffffff;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                            <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280; width: 35%;"><strong>Name</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;">' . htmlspecialchars($userName) . '</td></tr>
                            <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280;"><strong>Email</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;"><a href="mailto:' . htmlspecialchars($userMailId) . '">' . htmlspecialchars($userMailId) . '</a></td></tr>
                            <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280;"><strong>Phone Number</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;"><a href="tel:' . htmlspecialchars($userPhNum) . '">' . htmlspecialchars($userPhNum) . '</a></td></tr>
                            <tr><td style="padding: 10px 0; color: #6b7280; vertical-align: top;"><strong>Message</strong></td><td style="padding: 10px 0; color: #111827; white-space: pre-line;">' . (!empty(trim($userMsg)) ? htmlspecialchars($userMsg) : '<em>No message entered</em>') . '</td></tr>
                        </table>
                    </div>
                </div>';
            $mail->AltBody = "New Contact Message\nName: $userName\nEmail: $userMailId\nPhone: $userPhNum\nMessage: $userMsg";
            $mail->send();
            $emailSent = true;
        } catch (Throwable $e) {
            error_log('Contact email error: ' . $e->getMessage());
        }
    }

    if (!empty($_POST['ajax'])) {
        exit();
    }

    // Fallback redirect for non-JS submissions
    header('Location: ./contact-us.php?sent=1');
    exit;
}
?>