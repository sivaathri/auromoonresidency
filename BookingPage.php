<?php
ob_start();
date_default_timezone_set('Asia/Kolkata');

$dbconn = null;
try {
    if (file_exists(__DIR__ . '/dbconfig.php')) {
        @include(__DIR__ . '/dbconfig.php');
    }
} catch (Throwable $e) {
    $dbconn = null;
}

function daterange($first, $last, $step = '+1 day', $output_format = 'Y-m-d')
{
    $dates = array();
    $current = strtotime($first);
    $last = strtotime($last);

    while ($current <= $last) {
        $dates[] = date($output_format, $current);
        $current = strtotime($step, $current);
    }
    return $dates;
}

$individual_dates = array();
try {
    if (isset($dbconn) && $dbconn instanceof PDO) {
        $select = "SELECT checkin,checkout FROM users WHERE request_status=1";
        $statement = $dbconn->prepare($select);
        $statement->execute();
        if ($statement->rowCount() > 0) {
            $i = 0;
            $range = array();
            while ($result = $statement->fetchObject()) {
                $range[$i] = daterange($result->checkin, $result->checkout);
                $i++;
            }
            foreach ($range as $ranges) {
                foreach ($ranges as $many_ranges) {
                    $individual_dates[] = $many_ranges;
                }
            }
        }
    }
} catch (Throwable $e) {
    // Graceful fallback if database connection is pending
}
$json_array = json_encode($individual_dates);

$bookingSuccess = false;
$bookingSummary = [];

if (isset($_POST['submit']) || isset($_POST['ajax'])) {
    $name = trim($_POST['name'] ?? '');
    $mobnumber = trim($_POST['mobnumber'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $guests = trim($_POST['guests'] ?? 'Entire Property (6-12 Guests)');
    $aadhrno = trim($_POST['aadhrno'] ?? ($guests ?: 'ID Document Attached'));
    $fromdate = trim($_POST['checkin'] ?? '');
    $parsedIn = !empty($fromdate) ? DateTime::createFromFormat('d/m/Y', $fromdate) : false;
    $dateformt1 = $parsedIn ? $parsedIn->format('Y-m-d') : (!empty($fromdate) ? date("Y-m-d", strtotime(str_replace('/', '-', $fromdate))) : date("Y-m-d"));
    $tilldate = trim($_POST['checkout'] ?? '');
    $parsedOut = !empty($tilldate) ? DateTime::createFromFormat('d/m/Y', $tilldate) : false;
    $dateformt2 = $parsedOut ? $parsedOut->format('Y-m-d') : (!empty($tilldate) ? date("Y-m-d", strtotime(str_replace('/', '-', $tilldate))) : date("Y-m-d", strtotime("+1 day")));
    $notes = trim($_POST['notes'] ?? ('Booking request for ' . $guests));

    $nights = max(1, (int) round((strtotime($dateformt2) - strtotime($dateformt1)) / 86400));

    // Read uploaded ID Document into memory (no file saved to uploads folder)
    $aadhaar_pdf = null;
    $uploadedPdfData = null;
    $uploadedOrigName = null;
    $uploadedMimeType = 'application/octet-stream';
    if (isset($_FILES['aad_pdf']) && $_FILES['aad_pdf']['error'] == UPLOAD_ERR_OK) {
        $uploadedOrigName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($_FILES['aad_pdf']['name']));
        $uploadedPdfData = @file_get_contents($_FILES['aad_pdf']['tmp_name']);
        if (function_exists('mime_content_type') && !empty($_FILES['aad_pdf']['tmp_name'])) {
            $detectedMime = @mime_content_type($_FILES['aad_pdf']['tmp_name']);
            if ($detectedMime) $uploadedMimeType = $detectedMime;
        } elseif (!empty($_FILES['aad_pdf']['type'])) {
            $uploadedMimeType = $_FILES['aad_pdf']['type'];
        }
    }

    // Optional DB save (non-blocking if admin/DB is not used)
    $lastInsertId = null;
    try {
        if (isset($dbconn) && $dbconn instanceof PDO) {
            $sql = "INSERT INTO users (name,mobnumber,email,aadhrno,checkin,checkout,notes,aadhaar_pdf) 
                    VALUES (:name,:mobnumber,:email,:aadhrno,:dateformt1,:dateformt2,:notes,:aadhaar_pdf)";
            $insert = $dbconn->prepare($sql);
            $insert->bindParam(':name', $name, PDO::PARAM_STR);
            $insert->bindParam(':mobnumber', $mobnumber, PDO::PARAM_STR);
            $insert->bindParam(':aadhrno', $aadhrno, PDO::PARAM_STR);
            $insert->bindParam(':dateformt1', $dateformt1, PDO::PARAM_STR);
            $insert->bindParam(':dateformt2', $dateformt2, PDO::PARAM_STR);
            $insert->bindParam(':notes', $notes, PDO::PARAM_STR);
            $insert->bindParam(':email', $email, PDO::PARAM_STR);
            $insert->bindParam(':aadhaar_pdf', $aadhaar_pdf, PDO::PARAM_STR);
            $insert->execute();
            $lastInsertId = $dbconn->lastInsertId();
        }
    } catch (Throwable $e) {
        // Continue to email delivery even if DB is unavailable
    }

    // Flush AJAX JSON response immediately (disable gzip buffering so browser gets it in <100ms)
    if (!empty($_POST['ajax']) && (!empty($email) || !empty($name))) {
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
            'status'   => 'success',
            'name'     => $name,
            'guests'   => $guests,
            'checkin'  => $fromdate ?: $dateformt1,
            'checkout' => $tilldate ?: $dateformt2,
            'email'    => $email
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

    // Send ALL booking request data + uploaded ID document directly to owner email
    $emailSent = false;
    $mailError = '';
    if (!empty($email) || !empty($name)) {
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
                if (!empty($email)) {
                    $mail->addReplyTo($email, $name ?: 'Guest');
                }

                // Attach uploaded ID Document directly from memory (nothing saved on disk)
                if (!empty($uploadedPdfData)) {
                    $mail->addStringAttachment($uploadedPdfData, $uploadedOrigName ?: 'guest-id-document', 'base64', $uploadedMimeType);
                }

                $mail->isHTML(true);
                $mail->Subject = 'New Booking Request: ' . $name . ' (' . $dateformt1 . ' to ' . $dateformt2 . ')';
                $mail->Body    = '
                    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;">
                        <div style="background-color: #084D28; color: #ffffff; padding: 20px 24px;">
                            <h2 style="margin: 0; font-size: 20px;">New Booking Request — Auro Moon Residency</h2>
                            <p style="margin: 4px 0 0; font-size: 13px; color: #d1fae5;">Submitted on ' . date('d M Y, h:i A') . ' IST</p>
                        </div>
                        <div style="padding: 24px; background-color: #ffffff;">
                            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                                <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280; width: 40%;"><strong>Full Name</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;">' . htmlspecialchars($name) . '</td></tr>
                                <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280;"><strong>Mobile Number</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;"><a href="tel:' . htmlspecialchars($mobnumber) . '">' . htmlspecialchars($mobnumber) . '</a></td></tr>
                                <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280;"><strong>Email Address</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;"><a href="mailto:' . htmlspecialchars($email) . '">' . htmlspecialchars($email) . '</a></td></tr>
                                <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280;"><strong>Guests</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;">' . htmlspecialchars($guests) . '</td></tr>
                                <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280;"><strong>Check-In Date</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;">' . htmlspecialchars($dateformt1) . '</td></tr>
                                <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280;"><strong>Check-Out Date</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;">' . htmlspecialchars($dateformt2) . ' (' . $nights . ' night' . ($nights > 1 ? 's' : '') . ')</td></tr>
                                <tr><td style="padding: 10px 0; color: #6b7280;"><strong>ID Document</strong></td><td style="padding: 10px 0; color: #111827;">' . (!empty($uploadedPdfData) ? 'Attached (' . htmlspecialchars($uploadedOrigName ?: 'ID Document') . ')' : 'Not attached') . '</td></tr>
                            </table>
                        </div>
                    </div>';
                $mail->AltBody = "New Booking Request\nName: $name\nPhone: $mobnumber\nEmail: $email\nGuests: $guests\nCheck-In: $dateformt1\nCheck-Out: $dateformt2 ($nights nights)\nID Document: " . (!empty($uploadedPdfData) ? ($uploadedOrigName ?: 'Attached') : 'None');
                $mail->send();
                $emailSent = true;
            } catch (Throwable $e) {
                $mailError = $e->getMessage();
                error_log('BookingPage email error: ' . $mailError);
            }
        }
    }

    if (!empty($_POST['ajax'])) {
        exit();
    }
    if ($emailSent) {
        $bookingSuccess = true;
        $bookingSummary = [
            'name'     => $name,
            'guests'   => $guests,
            'checkin'  => $fromdate ?: $dateformt1,
            'checkout' => $tilldate ?: $dateformt2,
            'email'    => $email
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="./assect/logo/favicon.png?v=2" type="image/png">
    <title>Book Stay | Homestay in Pondicherry Near Auroville | Auro Moon</title>
    <meta name="description" content="Reserve your peaceful homestay near Auroville and Pondicherry at Auro Moon Residency. Select check-in/check-out dates and submit your entire-property booking request." />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="https://www.auromoonresidency.com/BookingPage.php" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Auro Moon Residency" />
    <meta property="og:title" content="Book Your Stay | Auro Moon Residency Homestay Pondicherry" />
    <meta property="og:description" content="Reserve Auro Moon Residency in Pondicherry near Auroville for families and groups of 6 to 12 guests." />
    <meta property="og:url" content="https://www.auromoonresidency.com/BookingPage.php" />
    <meta property="og:image" content="https://www.auromoonresidency.com/assect/images/booking_terrace_bg.jpg" />
    <meta name="twitter:card" content="summary_large_image" />
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.auromoonresidency.com/" },
        { "@type": "ListItem", "position": 2, "name": "Book Your Stay", "item": "https://www.auromoonresidency.com/BookingPage.php" }
      ]
    }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'brand-serif': ['"Playfair Display"', '"Cormorant Garamond"', 'Georgia', 'serif'],
                        'brand-sans': ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- jQuery DatePicker -->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <link rel="stylesheet" href="style.css">

    <style>
        .font-brand-serif {
            font-family: 'Playfair Display', 'Cormorant Garamond', Georgia, serif;
        }
        .font-brand-sans {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Luxury Gold Gradient */
        .gold-gradient-text {
            background: linear-gradient(135deg, #DEAA52 0%, #C88212 50%, #9C6619 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Gold CTA Button - Prevent Bootstrap link hover blue override */
        .gold-btn,
        .gold-btn:link,
        .gold-btn:visited {
            background-color: #E59F1E !important;
            color: #1e170d !important;
            text-decoration: none !important;
            transition: all 0.25s ease;
        }
        .gold-btn:hover,
        .gold-btn:focus,
        .gold-btn:active {
            background-color: #d69829 !important;
            color: #1e170d !important;
            text-decoration: none !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(229, 169, 60, 0.35);
        }
        .gold-btn *,
        .gold-btn:hover *,
        .gold-btn:focus * {
            color: #1e170d !important;
            text-decoration: none !important;
        }

        /* Push Left Editorial Column to the right into the open sunrise/cream area on wide screens */
        @media (min-width: 1280px) {
            .hero-editorial-column {
                margin-left: auto !important;
                margin-right: clamp(1rem, 2.5vw, 3rem) !important;
            }
        }

        /* Custom jQuery DatePicker Luxury Styling */
        .ui-datepicker {
            background-color: #ffffff !important;
            border: 1px solid #ECE5D8 !important;
            border-radius: 16px !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12) !important;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
            padding: 12px !important;
            z-index: 100 !important;
        }
        .ui-datepicker-header {
            background: #FAF7F2 !important;
            border: none !important;
            border-radius: 10px !important;
            color: #084D28 !important;
            font-weight: 700 !important;
            padding: 6px 0 !important;
        }
        .ui-datepicker-prev, .ui-datepicker-next {
            cursor: pointer !important;
            border-radius: 6px !important;
        }
        .ui-state-default, .ui-widget-content .ui-state-default {
            border: 1px solid transparent !important;
            background: #FAF8F5 !important;
            color: #084D28 !important;
            text-align: center !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
        }
        .ui-state-hover {
            background: #084D28 !important;
            color: #ffffff !important;
        }
        .ui-state-active, .ui-widget-content .ui-state-active {
            background: #DEAA52 !important;
            color: #ffffff !important;
        }
        .unavailable span {
            background-color: #fee2e2 !important;
            color: #ef4444 !important;
            text-decoration: line-through !important;
            border-radius: 8px !important;
        }
        .available a {
            background-color: #FAF8F5 !important;
            color: #084D28 !important;
        }

        /* Focus rings */
        .booking-input:focus {
            outline: none;
            border-color: #084D28;
            box-shadow: 0 0 0 3px rgba(22, 68, 60, 0.12);
        }
    </style>
</head>

<body class="bg-[#FAF6F1] font-brand-sans text-[#0B3D22] antialiased min-h-screen flex flex-col">
    <?php $skipNavbarAssets = true; include('navbar.php') ?>

    <!-- Master Panoramic Booking Section (Exact Reference Mockup Layout) -->
    <main class="relative flex-1 w-full overflow-hidden bg-[#FAF6F1] flex flex-col justify-between">
        
        <!-- Left Background Villa Terrace Photo (Desktop) -->
        <div class="absolute inset-y-0 left-0 w-full lg:w-[60%] xl:w-[57%] bg-cover bg-left bg-no-repeat pointer-events-none z-0" style="background-image: url('./assect/images/booking_terrace_bg.jpg');">
            <!-- Desktop Soft Ivory Wash for Text Contrast -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#FAF6F1]/80 via-[#FAF6F1]/65 to-[#FAF6F1]/90 hidden lg:block"></div>
            <!-- Organic Right Fade into Ivory Background -->
            <div class="absolute inset-y-0 right-0 w-44 lg:w-64 bg-gradient-to-r from-transparent via-[#FAF6F1]/80 to-[#FAF6F1] hidden lg:block"></div>
            <!-- Top Fade -->
            <div class="absolute inset-x-0 top-0 h-20 bg-gradient-to-b from-[#FAF6F1]/85 to-transparent hidden lg:block"></div>
            <!-- Bottom Fade into bottom bar -->
            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#FAF6F1] to-transparent hidden lg:block"></div>
            <!-- Mobile Backdrop Overlay for legibility -->
            <div class="absolute inset-0 bg-[#FAF6F1]/88 lg:hidden block"></div>
        </div>

        <!-- Foreground Content Container -->
        <div class="relative z-10 w-full max-w-[1640px] 2xl:max-w-[1720px] mx-auto px-4 sm:px-6 md:px-8 lg:px-10 xl:px-12 pt-8 sm:pt-10 lg:pt-12 pb-10 sm:pb-12">
            
            <div class="flex flex-col lg:flex-row items-center lg:items-start justify-between gap-10 lg:gap-10 xl:gap-14">
                
                <!-- ===================== LEFT SIDE: EDITORIAL HERO & TRUST BADGES ===================== -->
                <div class="hero-editorial-column w-full lg:flex-initial lg:w-auto lg:max-w-xl xl:max-w-2xl mt-2 lg:mt-12 xl:mt-16 2xl:mt-20 p-5 sm:p-7 lg:p-9 rounded-3xl bg-[#FAF6F1]/88 backdrop-blur-sm border border-[#ECE6DC]/80 shadow-[0_12px_36px_rgba(20,35,50,0.05)]">
                    
                    <!-- Kicker: PLAN YOUR GETAWAY with gold bar -->
                    <div class="flex items-center gap-3 mb-3.5 sm:mb-4">
                        <span class="text-[#A6680E] text-xs sm:text-[13px] font-bold tracking-[0.24em] uppercase select-none">
                            PLAN YOUR GETAWAY
                        </span>
                        <span class="w-12 h-[1.5px] bg-[#A6680E] rounded-full"></span>
                    </div>

                    <!-- Main Hero Title -->
                    <h1 class="font-brand-serif text-4xl sm:text-5xl md:text-6xl lg:text-[60px] xl:text-[66px] font-bold text-[#063A1E] leading-[1.08] mb-4 sm:mb-5 tracking-tight">
                        Reserve Your<br>
                        <span class="text-[#A6680E]">Peaceful Stay</span>
                    </h1>

                    <!-- Description -->
                    <p class="text-[#2C3B47] text-sm sm:text-base leading-relaxed max-w-lg mb-8 sm:mb-10 font-normal">
                        A serene homestay near Auroville, surrounded by nature, comfort and calm. Book your stay and experience the beauty of Pondicherry at Auro Moon Residency.
                    </p>

                    <!-- 3 Feature Badges Row -->
                    <div class="flex items-center gap-6 sm:gap-8 flex-wrap select-none pt-1">
                        
                        <!-- Badge 1: Calm Surroundings -->
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-[#F3ECE0] border border-[#E6DAC8] text-[#A6680E] flex items-center justify-center flex-shrink-0 shadow-xs">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                                </svg>
                            </div>
                            <div class="text-[#063A1E] text-xs sm:text-[13px] font-bold leading-tight font-brand-sans">
                                Calm<br>Surroundings
                            </div>
                        </div>

                        <!-- Badge 2: Clean & Comfortable -->
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-[#F3ECE0] border border-[#E6DAC8] text-[#A6680E] flex items-center justify-center flex-shrink-0 shadow-xs">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 3a9 9 0 0 0 0 18c4.97 0 9-4.03 9-9 0-4.97-4.03-9-9-9Z"/>
                                    <path d="M12 7c-2 2-3 4-3 5a3 3 0 0 0 6 0c0-1-1-3-3-5Z"/>
                                </svg>
                            </div>
                            <div class="text-[#063A1E] text-xs sm:text-[13px] font-bold leading-tight font-brand-sans">
                                Clean &amp;<br>Comfortable
                            </div>
                        </div>

                        <!-- Badge 3: A Memorable Stay Experience -->
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-[#F3ECE0] border border-[#E6DAC8] text-[#A6680E] flex items-center justify-center flex-shrink-0 shadow-xs">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                                </svg>
                            </div>
                            <div class="text-[#063A1E] text-xs sm:text-[13px] font-bold leading-tight font-brand-sans">
                                A Memorable<br>Stay Experience
                            </div>
                        </div>

                    </div>

                </div>

                <!-- ===================== RIGHT SIDE: THE EXACT FLOATING BOOKING FORM CARD ===================== -->
                <div class="w-full max-w-xl lg:max-w-none lg:w-[480px] xl:w-[540px] 2xl:w-[580px] flex-shrink-0 lg:translate-x-0 xl:translate-x-3 2xl:translate-x-6">
                    <div class="bg-white rounded-[24px] sm:rounded-[26px] p-4 sm:p-7 lg:p-8 shadow-[0_20px_55px_rgba(20,35,50,0.07)] border border-[#ECE6DC] relative z-20">
                        
                        <!-- Card Header Row (Clean without dividing line) -->
                        <div class="flex items-center justify-between pb-5 mb-1 gap-4">
                            <!-- Left Title -->
                            <div>
                                <h2 class="font-brand-serif text-3xl sm:text-[33px] font-bold text-[#063A1E] leading-tight tracking-tight">
                                    Booking Form
                                </h2>
                            </div>
                            <!-- Right Golden Leaf & Caption -->
                            <div class="flex items-center gap-2.5 text-right flex-shrink-0">
                                <div class="text-[#B87410]">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                                    </svg>
                                </div>
                                <div class="text-[11px] sm:text-xs text-[#697887] leading-tight text-left">
                                    Your peaceful stay<br>
                                    <span class="text-[#0B3D22] font-medium">is just a few details away</span>
                                </div>
                            </div>
                        </div>

                        <!-- Reservation Form -->
                        <form action="#" method="POST" autocomplete="on" class="needs-validation <?php echo $bookingSuccess ? 'hidden' : ''; ?>" novalidate enctype="multipart/form-data" id="bookingForm">
                            
                            <!-- Hidden inputs for legacy DB schema compatibility -->
                            <input type="hidden" name="aadhrno" id="aadhrno" value="ID Document Attached">
                            <input type="hidden" name="notes" id="notes" value="Rooms are Booked">

                            <!-- Row 1: Full Name & Mobile Number -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-3.5">
                                <!-- Full Name -->
                                <div>
                                    <label for="name" class="block text-xs font-bold text-[#084D28] mb-1.5">
                                        Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <i class="fa-regular fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                        <input type="text" id="name" name="name" required placeholder="Enter your full name" pattern="^[A-Za-z ]+$" class="booking-input w-full pl-9 pr-3.5 py-2.5 sm:py-3 rounded-xl border border-[#DFE4EA] bg-white text-xs sm:text-sm text-[#084D28] placeholder-gray-400 transition-all duration-200" />
                                    </div>
                                    <small class="invalid-feedback text-xs text-red-500 hidden mt-1">Please enter your Name correctly (letters only).</small>
                                </div>

                                <!-- Mobile Number -->
                                <div>
                                    <label for="mob" class="block text-xs font-bold text-[#084D28] mb-1.5">
                                        Mobile Number <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <i class="fa-solid fa-phone absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                        <input type="tel" id="mob" name="mobnumber" required placeholder="Enter mobile number" pattern="[6-9]{1}[0-9]{9}" class="booking-input w-full pl-9 pr-3.5 py-2.5 sm:py-3 rounded-xl border border-[#DFE4EA] bg-white text-xs sm:text-sm text-[#084D28] placeholder-gray-400 transition-all duration-200" />
                                    </div>
                                    <small class="invalid-feedback text-xs text-red-500 hidden mt-1">Please enter a valid 10-digit mobile number.</small>
                                </div>
                            </div>

                            <!-- Row 2: Email Address & Guests -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-3.5">
                                <!-- Email Address -->
                                <div>
                                    <label for="email" class="block text-xs font-bold text-[#084D28] mb-1.5">
                                        Email Address <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <i class="fa-regular fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                        <input type="email" id="email" name="email" required placeholder="Enter your email address" class="booking-input w-full pl-9 pr-3.5 py-2.5 sm:py-3 rounded-xl border border-[#DFE4EA] bg-white text-xs sm:text-sm text-[#084D28] placeholder-gray-400 transition-all duration-200" />
                                    </div>
                                    <small class="invalid-feedback text-xs text-red-500 hidden mt-1">Please enter a valid email address.</small>
                                </div>

                                <!-- Guests -->
                                <div>
                                    <label for="guests" class="block text-xs font-bold text-[#084D28] mb-1.5">
                                        Guests <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <i class="fa-solid fa-users absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                        <select id="guests" name="guests" required class="booking-input w-full pl-9 pr-8 py-2.5 sm:py-3 rounded-xl border border-[#DFE4EA] bg-white text-xs sm:text-sm text-[#084D28] transition-all duration-200 appearance-none cursor-pointer">
                                            <option value="" disabled selected>Select number of guests</option>
                                            <option value="1-2 Guests">1 - 2 Guests</option>
                                            <option value="3-4 Guests">3 - 4 Guests</option>
                                            <option value="5-6 Guests">5 - 6 Guests</option>
                                            <option value="7-8 Guests">7 - 8 Guests</option>
                                            <option value="9-12 Guests (Entire Property)">9 - 12 Guests (Entire Property)</option>
                                        </select>
                                        <i class="fa-solid fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[10px] pointer-events-none"></i>
                                    </div>
                                    <small class="invalid-feedback text-xs text-red-500 hidden mt-1">Please select the number of guests.</small>
                                </div>
                            </div>

                            <!-- Row 3: Check-In & Check-Out -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-3.5">
                                <!-- Check-In -->
                                <div>
                                    <label for="check-in" class="block text-xs font-bold text-[#084D28] mb-1.5">
                                        Check - In <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <i class="fa-regular fa-calendar absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                        <input type="text" id="check-in" name="checkin" required placeholder="dd/mm/yyyy" autocomplete="off" class="checkInDate booking-input w-full pl-9 pr-9 py-2.5 sm:py-3 rounded-xl border border-[#DFE4EA] bg-white text-xs sm:text-sm text-[#084D28] placeholder-gray-400 transition-all duration-200 cursor-pointer" />
                                        <i class="fa-regular fa-calendar-days absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                    </div>
                                    <small class="invalid-feedback text-xs text-red-500 hidden mt-1">Please select a Check-In date.</small>
                                </div>

                                <!-- Check-Out -->
                                <div>
                                    <label for="check-out" class="block text-xs font-bold text-[#084D28] mb-1.5">
                                        Check - Out <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <i class="fa-regular fa-calendar absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                        <input type="text" id="check-out" name="checkout" required placeholder="dd/mm/yyyy" autocomplete="off" class="checkOutDate booking-input w-full pl-9 pr-9 py-2.5 sm:py-3 rounded-xl border border-[#DFE4EA] bg-white text-xs sm:text-sm text-[#084D28] placeholder-gray-400 transition-all duration-200 cursor-pointer" />
                                        <i class="fa-regular fa-calendar-days absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                    </div>
                                    <small class="invalid-feedback text-xs text-red-500 hidden mt-1">Please select a Check-Out date.</small>
                                </div>
                            </div>

                            <!-- Row 4: Identity Document Drag & Drop Zone -->
                            <div class="mb-3">
                                <label class="block text-xs font-bold text-[#084D28] mb-1.5">
                                    Identity Document <span class="text-red-500">*</span>
                                </label>
                                
                                <div id="dropZone" class="relative border border-dashed border-[#D1D8E0] hover:border-[#084D28] bg-[#FBFBFC] hover:bg-[#F4F8F6] rounded-2xl p-4 sm:p-5 text-center transition-all duration-200 cursor-pointer group">
                                    <input type="file" id="aad_pdf" name="aad_pdf" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" />
                                    
                                    <!-- Default Upload Prompt -->
                                    <div id="dropZonePrompt" class="flex items-center justify-center gap-4 text-left pointer-events-none">
                                        <!-- Soft green circular badge with cloud upload icon -->
                                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-[#E3ECE7] text-[#084D28] flex items-center justify-center text-lg sm:text-xl flex-shrink-0 group-hover:scale-105 transition-transform duration-200 shadow-2xs">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs sm:text-[13px] text-[#084D28]">
                                                <span class="font-bold text-[#084D28] underline underline-offset-2">Click to upload</span> <span class="font-semibold text-gray-500">or drag and drop</span>
                                            </div>
                                            <div class="text-[11.5px] text-[#697887] mt-0.5">
                                                Aadhaar, Driving Licence, Passport, PAN or Voter ID
                                            </div>
                                            <div class="text-[10px] text-gray-400 mt-0.5 font-medium">
                                                All images &amp; files accepted &bull; Max size 5 MB
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Selected File Card with DELETE button -->
                                    <div id="fileSelectedView" class="hidden relative z-20 flex items-center justify-between gap-3 p-3 sm:p-3.5 bg-white rounded-xl border border-[#BCE2CD] shadow-xs text-left">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#084D28] flex items-center justify-center text-lg flex-shrink-0">
                                                <i id="fileTypeIcon" class="fa-solid fa-file-lines"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p id="fileNameLabel" class="text-xs sm:text-[13px] font-bold text-[#084D28] truncate max-w-[170px] sm:max-w-[250px]">
                                                    Document Selected
                                                </p>
                                                <p class="text-[11px] text-[#084D28] font-semibold flex items-center gap-1.5 mt-0.5">
                                                    <i class="fa-solid fa-circle-check text-green-600 text-xs"></i>
                                                    <span id="fileSizeText">Document Attached</span>
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <!-- Delete / Remove Button -->
                                        <button type="button" id="removeFileBtn" title="Delete selected file" class="relative z-30 px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-500 text-red-600 hover:text-white text-xs font-bold transition-all duration-200 cursor-pointer border border-red-200 hover:border-red-500 flex items-center gap-1.5 shadow-2xs">
                                            <i class="fa-solid fa-trash-can text-[11px]"></i>
                                            <span>Delete</span>
                                        </button>
                                    </div>
                                </div>
                                <small class="invalid-feedback text-xs text-red-500 hidden mt-1">Please upload an accepted government ID document.</small>
                            </div>

                            <!-- Security Assurance Note -->
                            <div class="flex items-center gap-2 mb-5">
                                <i class="fa-solid fa-circle-check text-[#084D28] text-sm flex-shrink-0"></i>
                                <span class="text-[11px] sm:text-[11.5px] text-[#556372] font-medium leading-tight">
                                    Your documents are secure and will only be used for booking verification.
                                </span>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" name="submit" id="confirmBookingBtn" class="w-full py-3.5 sm:py-4 rounded-xl bg-[#084D28] hover:bg-[#123533] text-white font-bold text-sm sm:text-[15px] shadow-[0_8px_22px_rgba(25,70,67,0.3)] hover:shadow-[0_12px_28px_rgba(25,70,67,0.45)] hover:-translate-y-0.5 transition-all duration-200 cursor-pointer border-0 flex items-center justify-center gap-2.5 disabled:opacity-75 disabled:cursor-not-allowed">
                                <span id="confirmBtnText">Confirm Booking Request</span>
                                <i id="confirmBtnIcon" class="fa-solid fa-arrow-right text-xs"></i>
                            </button>

                        </form>

                        <!-- In-UI Booking Success Card (Replaces Browser Alert) -->
                        <div id="bookingSuccessCard" class="<?php echo $bookingSuccess ? '' : 'hidden'; ?> py-6 text-center">
                            <div class="w-16 h-16 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center text-3xl mx-auto mb-4 shadow-xs">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <h3 class="font-brand-serif text-2xl sm:text-3xl font-bold text-[#063A1E] mb-2">
                                Booking Request Sent!
                            </h3>
                            <p class="text-xs sm:text-sm text-[#556370] max-w-md mx-auto leading-relaxed mb-6">
                                Thank you, <strong id="successGuestName" class="text-[#063A1E]"><?php echo htmlspecialchars($bookingSummary['name'] ?? 'Guest'); ?></strong>. Your booking request has been placed successfully and sent to our team. We will contact you shortly!
                            </p>

                            <div class="bg-[#FAF7F2] border border-[#ECE5D8] rounded-2xl p-4 sm:p-5 text-left max-w-md mx-auto mb-6 space-y-2.5 text-xs sm:text-sm">
                                <div class="flex justify-between gap-3">
                                    <span class="text-[#697887] font-medium">Check-In</span>
                                    <span id="successCheckIn" class="font-bold text-[#084D28]"><?php echo htmlspecialchars($bookingSummary['checkin'] ?? ''); ?></span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-[#697887] font-medium">Check-Out</span>
                                    <span id="successCheckOut" class="font-bold text-[#084D28]"><?php echo htmlspecialchars($bookingSummary['checkout'] ?? ''); ?></span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-[#697887] font-medium">Guests</span>
                                    <span id="successGuests" class="font-bold text-[#084D28]"><?php echo htmlspecialchars($bookingSummary['guests'] ?? ''); ?></span>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                                <a href="./" class="gold-btn w-full sm:w-auto px-6 py-3 rounded-xl font-semibold text-sm no-underline inline-flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-house"></i>
                                    <span>Back to Home</span>
                                </a>
                                <button type="button" id="newBookingBtn" class="w-full sm:w-auto px-6 py-3 rounded-xl border-2 border-[#DC961A] bg-transparent hover:bg-[#FAF3E7] text-[#084D28] font-semibold text-sm cursor-pointer transition-colors">
                                    Make Another Request
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- Delicate Botanical Foliage Illustration Watermark (Bottom Right) -->
        <div class="absolute bottom-16 right-0 w-64 sm:w-80 pointer-events-none z-0 opacity-25 select-none hidden sm:block">
            <svg viewBox="0 0 300 300" fill="none" class="w-full h-auto" xmlns="http://www.w3.org/2000/svg">
                <path d="M 300 300 C 240 220 180 160 80 140 C 130 180 200 240 300 300 Z" fill="#B87410" />
                <path d="M 280 230 C 230 170 170 120 70 100 C 120 140 190 200 280 230 Z" fill="#B87410" opacity="0.7" />
                <path d="M 240 180 C 200 130 150 90 60 70 C 110 110 170 160 240 180 Z" fill="#B87410" opacity="0.5" />
            </svg>
        </div>

        <!-- ===================== FULL-WIDTH DEDICATED BOTTOM TRUST STRIP ===================== -->
        <div class="w-full bg-[#F2EFE7] border-t border-[#E6E0D2] py-4 sm:py-5 px-4 sm:px-8 relative z-20">
            <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-0 divide-y md:divide-y-0 md:divide-x divide-[#DED7C5]">
                
                <!-- Trust 1: Secure details -->
                <div class="flex items-center gap-3.5 justify-start md:justify-center md:px-6">
                    <div class="w-10 h-10 rounded-full bg-[#EAE3D5] text-[#B87410] flex items-center justify-center text-base flex-shrink-0">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h4 class="font-brand-serif text-sm sm:text-[15px] font-bold text-[#084D28] leading-snug">Secure details</h4>
                        <p class="text-[11px] sm:text-xs text-[#697887]">Your information is safe with us</p>
                    </div>
                </div>

                <!-- Trust 2: Personal assistance -->
                <div class="flex items-center gap-3.5 justify-start md:justify-center md:px-6 pt-4 md:pt-0">
                    <div class="w-10 h-10 rounded-full bg-[#EAE3D5] text-[#B87410] flex items-center justify-center text-base flex-shrink-0">
                        <i class="fa-solid fa-headphones"></i>
                    </div>
                    <div>
                        <h4 class="font-brand-serif text-sm sm:text-[15px] font-bold text-[#084D28] leading-snug">Personal assistance</h4>
                        <p class="text-[11px] sm:text-xs text-[#697887]">We're here to help you</p>
                    </div>
                </div>

                <!-- Trust 3: Peaceful stay -->
                <div class="flex items-center gap-3.5 justify-start md:justify-center md:px-6 pt-4 md:pt-0">
                    <div class="w-10 h-10 rounded-full bg-[#EAE3D5] text-[#B87410] flex items-center justify-center text-base flex-shrink-0">
                        <i class="fa-solid fa-spa"></i>
                    </div>
                    <div>
                        <h4 class="font-brand-serif text-sm sm:text-[15px] font-bold text-[#084D28] leading-snug">Peaceful stay</h4>
                        <p class="text-[11px] sm:text-xs text-[#697887]">A calm and memorable experience</p>
                    </div>
                </div>

            </div>
        </div>

    </main>

    <!-- Master Footer -->
    <?php include('Footer.php') ?>

    <!-- DatePicker and Drag & Drop Scripts -->
    <script>
        $(document).ready(function() {
            var disabledDates = <?php echo $json_array; ?>;

            function checkAvailability(mydate) {
                var valreturn = true;
                var returnclass = "available";
                var checkdate = $.datepicker.formatDate('yy-mm-dd', mydate);
                for (var i = 0; i < disabledDates.length; i++) {
                    if (disabledDates[i] == checkdate) {
                        valreturn = false;
                        returnclass = "unavailable";
                    }
                }
                return [valreturn, returnclass];
            }

            function parseStrictDMYDate(str) {
                var trimmed = $.trim(str || '');
                var match = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(trimmed);
                if (!match) return null;
                var d = parseInt(match[1], 10);
                var m = parseInt(match[2], 10);
                var y = parseInt(match[3], 10);
                var dt = new Date(y, m - 1, d);
                if (dt.getFullYear() !== y || dt.getMonth() !== m - 1 || dt.getDate() !== d) {
                    return null;
                }
                dt.setHours(0, 0, 0, 0);
                return dt;
            }

            function toISODateStr(dt) {
                return $.datepicker.formatDate('yy-mm-dd', dt);
            }

            function setDateFieldError(inputEl, message) {
                if (!inputEl) return;
                var errEl = $(inputEl).closest('div').next('.invalid-feedback');
                if (message) {
                    inputEl.classList.add('border-red-500');
                    inputEl.setCustomValidity(message);
                    if (errEl.length) {
                        errEl.text(message).removeClass('hidden');
                    }
                } else {
                    inputEl.classList.remove('border-red-500');
                    inputEl.setCustomValidity('');
                    if (errEl.length) {
                        errEl.addClass('hidden');
                    }
                }
            }

            function validateCheckInField(showEmptyError) {
                var checkinEl = document.getElementById('check-in');
                if (!checkinEl) return true;
                var val = checkinEl.value.trim();
                if (!val) {
                    setDateFieldError(checkinEl, showEmptyError ? 'Please select a Check-In date.' : '');
                    return !showEmptyError;
                }
                var parsed = parseStrictDMYDate(val);
                if (!parsed) {
                    setDateFieldError(checkinEl, 'Please enter a valid Check-In date (dd/mm/yyyy).');
                    return false;
                }
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                if (parsed < today) {
                    setDateFieldError(checkinEl, 'Check-In date cannot be in the past.');
                    return false;
                }
                if (disabledDates.indexOf(toISODateStr(parsed)) !== -1) {
                    setDateFieldError(checkinEl, 'Selected Check-In date is unavailable.');
                    return false;
                }
                setDateFieldError(checkinEl, '');
                var nextDay = new Date(parsed.getTime());
                nextDay.setDate(nextDay.getDate() + 1);
                $('.checkOutDate').datepicker('option', 'minDate', nextDay);
                return true;
            }

            function validateCheckOutField(showEmptyError) {
                var checkinEl = document.getElementById('check-in');
                var checkoutEl = document.getElementById('check-out');
                if (!checkoutEl) return true;
                var val = checkoutEl.value.trim();
                if (!val) {
                    setDateFieldError(checkoutEl, showEmptyError ? 'Please select a Check-Out date.' : '');
                    return !showEmptyError;
                }
                var parsedOut = parseStrictDMYDate(val);
                if (!parsedOut) {
                    setDateFieldError(checkoutEl, 'Please enter a valid Check-Out date (dd/mm/yyyy).');
                    return false;
                }
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                var tomorrow = new Date(today.getTime());
                tomorrow.setDate(tomorrow.getDate() + 1);

                var parsedIn = checkinEl ? parseStrictDMYDate(checkinEl.value) : null;
                if (parsedIn) {
                    if (parsedOut <= parsedIn) {
                        setDateFieldError(checkoutEl, 'Check-Out date must be after Check-In date.');
                        return false;
                    }
                } else if (parsedOut < tomorrow) {
                    setDateFieldError(checkoutEl, 'Check-Out date must be after today.');
                    return false;
                }
                if (disabledDates.indexOf(toISODateStr(parsedOut)) !== -1) {
                    setDateFieldError(checkoutEl, 'Selected Check-Out date is unavailable.');
                    return false;
                }
                setDateFieldError(checkoutEl, '');
                return true;
            }

            $('.checkInDate').datepicker({
                dateFormat: 'dd/mm/yy',
                minDate: 0,
                autoclose: true,
                beforeShowDay: checkAvailability,
                onSelect: function() {
                    validateCheckInField(true);
                    if (document.getElementById('check-out').value.trim()) {
                        validateCheckOutField(false);
                    }
                }
            });

            $('.checkOutDate').datepicker({
                dateFormat: 'dd/mm/yy',
                minDate: 1,
                autoclose: true,
                beforeShowDay: checkAvailability,
                onSelect: function() {
                    validateCheckOutField(true);
                }
            });

            $('#check-in').on('blur change', function() {
                validateCheckInField(false);
                if (document.getElementById('check-out').value.trim()) {
                    validateCheckOutField(false);
                }
            });

            $('#check-out').on('blur change', function() {
                validateCheckOutField(false);
            });

            // Drag and Drop & File Upload handling
            const fileInput = document.getElementById('aad_pdf');
            const dropZone = document.getElementById('dropZone');
            const dropZonePrompt = document.getElementById('dropZonePrompt');
            const fileSelectedView = document.getElementById('fileSelectedView');
            const fileNameLabel = document.getElementById('fileNameLabel');
            const fileSizeText = document.getElementById('fileSizeText');
            const removeFileBtn = document.getElementById('removeFileBtn');

            function showSelectedFile(file) {
                if (!file) return;
                if (fileNameLabel) fileNameLabel.textContent = file.name;
                const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
                if (fileSizeText) fileSizeText.textContent = sizeInMB + ' MB • Ready';
                const fileTypeIcon = document.getElementById('fileTypeIcon');
                if (fileTypeIcon) {
                    if (file.type && file.type.startsWith('image/')) {
                        fileTypeIcon.className = 'fa-solid fa-file-image';
                    } else if (file.type === 'application/pdf' || /\.pdf$/i.test(file.name)) {
                        fileTypeIcon.className = 'fa-solid fa-file-pdf';
                    } else {
                        fileTypeIcon.className = 'fa-solid fa-file-lines';
                    }
                }
                
                if (dropZonePrompt) dropZonePrompt.classList.add('hidden');
                if (fileSelectedView) fileSelectedView.classList.remove('hidden');
                if (dropZone) {
                    dropZone.classList.add('border-[#084D28]', 'bg-[#F4F9F6]');
                    dropZone.classList.remove('border-red-400');
                    const err = $(dropZone).next('.invalid-feedback');
                    if (err.length) err.addClass('hidden');
                }
            }

            function clearSelectedFile() {
                if (fileInput) fileInput.value = '';
                if (fileSelectedView) fileSelectedView.classList.add('hidden');
                if (dropZonePrompt) dropZonePrompt.classList.remove('hidden');
                if (dropZone) {
                    dropZone.classList.remove('border-[#084D28]', 'bg-[#F4F9F6]', 'border-[#084D28]');
                }
            }

            if (fileInput && dropZone) {
                fileInput.addEventListener('change', function(e) {
                    if (this.files && this.files.length > 0) {
                        showSelectedFile(this.files[0]);
                    } else {
                        clearSelectedFile();
                    }
                });

                if (removeFileBtn) {
                    removeFileBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        clearSelectedFile();
                    });
                }

                ['dragenter', 'dragover'].forEach(eventName => {
                    dropZone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        dropZone.classList.add('border-[#084D28]', 'bg-[#EBF5F0]');
                    }, false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    dropZone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        dropZone.classList.remove('border-[#084D28]', 'bg-[#EBF5F0]');
                    }, false);
                });

                dropZone.addEventListener('drop', (e) => {
                    const dt = e.dataTransfer;
                    const files = dt.files;
                    if (files.length > 0) {
                        fileInput.files = files;
                        showSelectedFile(files[0]);
                    }
                }, false);
            }

            // Real-time client-side validation
            const form = document.getElementById('bookingForm');
            if (form) {
                form.addEventListener('submit', function(event) {
                    let isValid = true;

                    // Name validation
                    const name = document.getElementById('name');
                    if (!name.value.trim() || !/^[A-Za-z ]+$/.test(name.value.trim())) {
                        name.classList.add('border-red-500');
                        $(name).closest('div').next('.invalid-feedback').removeClass('hidden');
                        isValid = false;
                    } else {
                        name.classList.remove('border-red-500');
                        $(name).closest('div').next('.invalid-feedback').addClass('hidden');
                    }

                    // Mobile validation
                    const mob = document.getElementById('mob');
                    if (!mob.value.trim() || !/^[6-9]{1}[0-9]{9}$/.test(mob.value.trim())) {
                        mob.classList.add('border-red-500');
                        $(mob).closest('div').next('.invalid-feedback').removeClass('hidden');
                        isValid = false;
                    } else {
                        mob.classList.remove('border-red-500');
                        $(mob).closest('div').next('.invalid-feedback').addClass('hidden');
                    }

                    // Email validation
                    const email = document.getElementById('email');
                    if (!email.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email.value.trim())) {
                        email.classList.add('border-red-500');
                        $(email).closest('div').next('.invalid-feedback').removeClass('hidden');
                        isValid = false;
                    } else {
                        email.classList.remove('border-red-500');
                        $(email).closest('div').next('.invalid-feedback').addClass('hidden');
                    }

                    // Dates validation
                    if (!validateCheckInField(true)) {
                        isValid = false;
                    }
                    if (!validateCheckOutField(true)) {
                        isValid = false;
                    }

                    // PDF validation
                    if (!fileInput.files || fileInput.files.length === 0) {
                        dropZone.classList.add('border-red-400');
                        $(dropZone).next('.invalid-feedback').removeClass('hidden');
                        isValid = false;
                    } else {
                        dropZone.classList.remove('border-red-400');
                        $(dropZone).next('.invalid-feedback').addClass('hidden');
                    }

                    if (!isValid) {
                        event.preventDefault();
                        event.stopPropagation();
                        return;
                    }

                    // Submit asynchronously with loading spinner and show in-UI success card
                    event.preventDefault();
                    const confirmBtn = document.getElementById('confirmBookingBtn');
                    const confirmBtnText = document.getElementById('confirmBtnText');
                    const confirmBtnIcon = document.getElementById('confirmBtnIcon');

                    if (confirmBtn) confirmBtn.disabled = true;
                    if (confirmBtnText) confirmBtnText.textContent = 'Sending Booking Request...';
                    if (confirmBtnIcon) confirmBtnIcon.className = 'fa-solid fa-spinner fa-spin text-xs';

                    const formData = new FormData(form);
                    formData.append('submit', '1');
                    formData.append('ajax', '1');

                    fetch('BookingPage.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data && data.status === 'success') {
                            document.getElementById('successGuestName').textContent = data.name || 'Guest';
                            document.getElementById('successCheckIn').textContent = data.checkin || '';
                            document.getElementById('successCheckOut').textContent = data.checkout || '';
                            document.getElementById('successGuests').textContent = data.guests || '';

                            form.classList.add('hidden');
                            document.getElementById('bookingSuccessCard').classList.remove('hidden');
                            document.getElementById('bookingSuccessCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
                        } else {
                            if (confirmBtn) confirmBtn.disabled = false;
                            if (confirmBtnText) confirmBtnText.textContent = 'Confirm Booking Request';
                            if (confirmBtnIcon) confirmBtnIcon.className = 'fa-solid fa-arrow-right text-xs';
                            let errBox = document.getElementById('bookingErrorBanner');
                            if (!errBox) {
                                errBox = document.createElement('div');
                                errBox.id = 'bookingErrorBanner';
                                errBox.className = 'mt-3 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium';
                                confirmBtn.parentNode.insertBefore(errBox, confirmBtn.nextSibling);
                            }
                            errBox.textContent = (data && data.message) ? data.message : 'Unable to send booking request right now. Please try again.';
                            errBox.classList.remove('hidden');
                        }
                    })
                    .catch(() => {
                        if (confirmBtn) confirmBtn.disabled = false;
                        if (confirmBtnText) confirmBtnText.textContent = 'Confirm Booking Request';
                        if (confirmBtnIcon) confirmBtnIcon.className = 'fa-solid fa-arrow-right text-xs';
                        let errBox = document.getElementById('bookingErrorBanner');
                        if (!errBox) {
                            errBox = document.createElement('div');
                            errBox.id = 'bookingErrorBanner';
                            errBox.className = 'mt-3 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium';
                            confirmBtn.parentNode.insertBefore(errBox, confirmBtn.nextSibling);
                        }
                        errBox.textContent = 'Network error while sending your booking request. Please try again.';
                        errBox.classList.remove('hidden');
                    });
                });
            }

            const newBookingBtn = document.getElementById('newBookingBtn');
            if (newBookingBtn && form) {
                newBookingBtn.addEventListener('click', function() {
                    form.reset();
                    clearSelectedFile();
                    const confirmBtn = document.getElementById('confirmBookingBtn');
                    const confirmBtnText = document.getElementById('confirmBtnText');
                    const confirmBtnIcon = document.getElementById('confirmBtnIcon');
                    if (confirmBtn) confirmBtn.disabled = false;
                    if (confirmBtnText) confirmBtnText.textContent = 'Confirm Booking Request';
                    if (confirmBtnIcon) confirmBtnIcon.className = 'fa-solid fa-arrow-right text-xs';

                    document.getElementById('bookingSuccessCard').classList.add('hidden');
                    form.classList.remove('hidden');
                });
            }
        });
    </script>
</body>

</html>