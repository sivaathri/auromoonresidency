<?php
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, follow">
    <title>Page Not Found (404) | Auro Moon Residency</title>
    <link rel="shortcut icon" href="./assect/logo/auro_moon_logo.png?v=4" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#FAF7F2] font-brand-sans text-[#142132] antialiased min-h-screen flex flex-col">
    <?php include('navbar.php'); ?>

    <main class="flex-1 flex items-center justify-center px-4 py-16">
        <div class="max-w-lg w-full bg-white rounded-3xl p-8 sm:p-10 border border-[#ECE5D8] shadow-sm text-center">
            <p class="text-[#B88028] text-xs font-bold tracking-[0.24em] uppercase mb-2">ERROR 404</p>
            <h1 class="font-brand-serif text-4xl sm:text-5xl font-bold text-[#1A2839] mb-4">Page Not Found</h1>
            <div class="w-12 h-1 bg-[#DE9E36] rounded-full mx-auto mb-5"></div>
            <p class="text-sm sm:text-base text-[#556270] leading-relaxed mb-8">
                The page you are looking for may have been moved or is no longer available. Explore our homestay in Pondicherry or reserve your stay below.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="./" class="gold-btn w-full sm:w-auto px-6 py-3 rounded-xl font-semibold text-sm no-underline inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-house"></i>
                    <span>Back to Home</span>
                </a>
                <a href="./BookingPage.php" class="w-full sm:w-auto px-6 py-3 rounded-xl border-2 border-[#DE9E36] text-[#1A2839] hover:bg-[#FAF3E7] font-semibold text-sm no-underline inline-flex items-center justify-center gap-2 transition-colors">
                    <i class="fa-regular fa-calendar-days"></i>
                    <span>Book Your Stay</span>
                </a>
            </div>
        </div>
    </main>

    <?php include('Footer.php'); ?>
</body>
</html>
