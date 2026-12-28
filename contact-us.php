<?php
// Auro Moon Residency - Luxury Contact Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Pondicherry &amp; Auroville Homestay | Auro Moon Residency</title>
    <meta name="description" content="Contact Auro Moon Residency in Pondicherry near Auroville for homestay bookings, availability enquiries, directions, or group stay assistance.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.auromoonresidency.com/contact-us.php" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Auro Moon Residency" />
    <meta property="og:title" content="Contact Us | Auro Moon Residency Homestay Pondicherry" />
    <meta property="og:description" content="Reach out to Auro Moon Residency in Pondicherry by phone, email, WhatsApp, or contact form." />
    <meta property="og:url" content="https://www.auromoonresidency.com/contact-us.php" />
    <meta property="og:image" content="https://www.auromoonresidency.com/assect/images/contact_villa_bg.jpg?v=2" />
    <meta name="twitter:card" content="summary_large_image" />
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.auromoonresidency.com/" },
        { "@type": "ListItem", "position": 2, "name": "Contact Us", "item": "https://www.auromoonresidency.com/contact-us.php" }
      ]
    }
    </script>
    <link rel="shortcut icon" href="./assect/logo/favicon.png?v=2" type="image/png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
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

    <style>
        .font-brand-serif {
            font-family: 'Playfair Display', 'Cormorant Garamond', Georgia, serif;
        }
        .font-brand-sans {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>

<body class="bg-[#FAF7F2] font-brand-sans text-[#0B3D22] m-0 p-0 antialiased flex flex-col min-h-screen">

    <!-- Header Navigation -->
    <?php $skipNavbarAssets = true; include('navbar.php'); ?>

    <!-- ======================================================== -->
    <!-- MASTER PANORAMIC CONTACT SECTION MATCHING MOCKUP EXACTLY -->
    <!-- ======================================================== -->
    <main class="relative flex-1 w-full overflow-hidden bg-[#FAF7F2]">
        
        <!-- Right Background Villa Entrance Photo (Desktop) -->
        <div class="absolute inset-y-0 right-0 w-full lg:w-[50%] xl:w-[48%] bg-cover bg-center bg-no-repeat pointer-events-none z-0 hidden lg:block" style="background-image: url('./assect/images/contact_villa_bg.jpg?v=2');">
            <!-- Subtle gradient scrim at left edge of image to ensure smooth blend with SVG curve -->
            <div class="absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-[#FAF7F2] to-transparent"></div>
        </div>

        <!-- Organic Sweeping Cream Arch & Golden Accents Overlay (Desktop) -->
        <svg class="absolute inset-y-0 left-0 w-full lg:w-[68%] xl:w-[65%] h-full pointer-events-none z-10 hidden lg:block" viewBox="0 0 760 900" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="curveGoldStroke" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#E2B35B" stop-opacity="0.95" />
                    <stop offset="50%" stop-color="#C88212" stop-opacity="0.85" />
                    <stop offset="100%" stop-color="#8F5D15" stop-opacity="0.5" />
                </linearGradient>
                <linearGradient id="bottomGoldSweep" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#DEAA52" stop-opacity="0.8" />
                    <stop offset="60%" stop-color="#C88212" stop-opacity="0.4" />
                    <stop offset="100%" stop-color="#FAF7F2" stop-opacity="0" />
                </linearGradient>
            </defs>

            <!-- Solid Cream Fill creating the sweeping arch dividing the two halves -->
            <path d="M 0 0 L 530 0 C 600 130 730 360 710 560 C 690 710 635 820 540 900 L 0 900 Z" fill="#FAF7F2" />
            
            <!-- Outer Golden Stroke Along the Sweeping Arch -->
            <path d="M 530 0 C 600 130 730 360 710 560 C 690 710 635 820 540 900" stroke="url(#curveGoldStroke)" stroke-width="2.5" />
            
            <!-- Delicate Parallel Shimmer Accent -->
            <path d="M 525 0 C 595 130 725 360 705 560 C 685 710 630 820 535 900" stroke="#FFFFFF" stroke-width="1.2" stroke-opacity="0.6" />

            <!-- Golden Crescent Flourish at Bottom-Right Corner of Arch -->
            <path d="M 440 900 C 570 880 660 810 700 700 C 670 810 580 875 440 900 Z" fill="url(#bottomGoldSweep)" />
        </svg>

        <!-- Bottom-Left Delicate Botanical Lotus Line Art Watermark -->
        <div class="absolute -bottom-6 -left-6 w-52 sm:w-64 lg:w-80 pointer-events-none z-0 opacity-25 select-none">
            <svg viewBox="0 0 220 220" fill="none" class="w-full h-auto" xmlns="http://www.w3.org/2000/svg">
                <path d="M 10 210 C 35 160 80 130 140 140 C 95 175 50 205 10 210 Z" stroke="#C88212" stroke-width="1.6" />
                <path d="M 10 210 C 18 140 55 90 115 65 C 100 120 65 175 10 210 Z" stroke="#C88212" stroke-width="1.6" />
                <path d="M 10 210 C 2 130 25 65 80 20 C 75 90 45 155 10 210 Z" stroke="#C88212" stroke-width="1.6" />
                <path d="M 60 150 Q 95 110 140 85" stroke="#C88212" stroke-width="1" stroke-dasharray="3 3" />
                <path d="M 45 175 Q 85 135 125 120" stroke="#C88212" stroke-width="1" stroke-dasharray="3 3" />
            </svg>
        </div>

        <!-- Mobile Villa Entrance Banner (Visible on mobile/tablet screens < lg) -->
        <div class="relative w-full h-64 sm:h-80 bg-cover bg-center lg:hidden block overflow-hidden" style="background-image: url('./assect/images/contact_villa_bg.jpg?v=2');">
            <div class="absolute inset-0 bg-gradient-to-t from-[#FAF7F2] via-transparent to-black/25"></div>
        </div>

        <!-- Main Content Foreground Container -->
        <div class="relative z-20 w-full max-w-[1650px] 2xl:max-w-[1740px] mx-auto px-4 sm:px-6 md:px-8 lg:px-10 xl:px-12 py-10 sm:py-14 lg:py-16">
            
            <!-- ===================== TOP HEADER AREA ===================== -->
            <div class="mb-8 sm:mb-10 lg:mb-12 max-w-xl">
                <!-- Uppercase gold tracking label -->
                <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.25em] text-[#C88212] block mb-2 font-brand-sans">
                    GET IN TOUCH
                </span>
                <!-- Contact Us Main Headline -->
                <h1 class="font-brand-serif text-4xl sm:text-5xl lg:text-[54px] font-bold tracking-tight text-[#063A1E] leading-none mb-3.5">
                    Contact <span class="text-[#DC961A]">Us</span>
                </h1>
                <!-- Subtitle paragraph -->
                <p class="text-sm sm:text-[15px] text-[#525D6C] leading-relaxed max-w-lg mb-4 font-normal">
                    We're here to help you with your stay at Auro Moon Residency.<br class="hidden sm:inline" />
                    Feel free to reach out for bookings, queries or any assistance.
                </p>
                <!-- Golden accent bar -->
                <div class="w-12 h-[2.5px] bg-[#DC961A] rounded-full"></div>
            </div>

            <!-- ===================== MAIN TWO-COLUMN SPLIT ===================== -->
            <div class="flex flex-col lg:flex-row items-start gap-8 lg:gap-10 xl:gap-14">
                
                <!-- ===================== LEFT: 4 INFO CARDS + FOLLOW US ===================== -->
                <div class="w-full lg:w-[320px] xl:w-[340px] flex-shrink-0 flex flex-col md:grid md:grid-cols-2 lg:flex lg:flex-col gap-3.5">
                    
                    <!-- 1. Call Us Card -->
                    <div class="flex items-start gap-3.5 p-3.5 sm:p-4 rounded-2xl bg-white/90 backdrop-blur-sm border border-stone-200/80 shadow-[0_4px_18px_rgba(0,0,0,0.03)] hover:border-[#DC961A]/50 hover:shadow-md transition-all duration-200">
                        <div class="w-10 h-10 rounded-full bg-[#F6ECD8] flex items-center justify-center flex-shrink-0 text-[#8C5D19]">
                            <i class="fa-solid fa-phone text-sm"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="text-[11px] font-bold text-gray-500 block uppercase tracking-wide leading-tight">Call Us</span>
                            <div class="mt-0.5 flex flex-wrap items-center gap-x-1.5 gap-y-0.5">
                                <a href="tel:09787579796" class="text-sm sm:text-[15px] font-bold text-[#0B3D22] hover:text-[#C88212] transition-colors leading-snug no-underline">097875 79796</a>
                                <span class="text-gray-400">|</span>
                                <a href="tel:09787676749" class="text-sm sm:text-[15px] font-bold text-[#0B3D22] hover:text-[#C88212] transition-colors leading-snug no-underline">097876 76749</a>
                            </div>
                            <span class="text-[11px] text-gray-400 block mt-0.5 leading-tight">Mon - Sun, 9:00 AM - 9:00 PM</span>
                        </div>
                    </div>

                    <!-- 2. Email Us Card -->
                    <div class="flex items-start gap-3.5 p-3.5 sm:p-4 rounded-2xl bg-white/90 backdrop-blur-sm border border-stone-200/80 shadow-[0_4px_18px_rgba(0,0,0,0.03)] hover:border-[#DC961A]/50 hover:shadow-md transition-all duration-200">
                        <div class="w-10 h-10 rounded-full bg-[#F6ECD8] flex items-center justify-center flex-shrink-0 text-[#8C5D19]">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="text-[11px] font-bold text-gray-500 block uppercase tracking-wide leading-tight">Email Us</span>
                            <a href="mailto:auromoonresidency@gmail.com" class="text-sm sm:text-[15px] font-bold text-[#0B3D22] hover:text-[#C88212] transition-colors leading-snug block mt-0.5 no-underline break-all">
                                auromoonresidency@gmail.com
                            </a>
                            <span class="text-[11px] text-gray-400 block mt-0.5 leading-tight">We'll respond within 24 hours</span>
                        </div>
                    </div>

                    <!-- 3. Our Location Card -->
                    <div class="flex items-start gap-3.5 p-3.5 sm:p-4 rounded-2xl bg-white/90 backdrop-blur-sm border border-stone-200/80 shadow-[0_4px_18px_rgba(0,0,0,0.03)] hover:border-[#DC961A]/50 hover:shadow-md transition-all duration-200">
                        <div class="w-10 h-10 rounded-full bg-[#F6ECD8] flex items-center justify-center flex-shrink-0 text-[#8C5D19]">
                            <i class="fa-solid fa-location-dot text-sm"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="text-[11px] font-bold text-gray-500 block uppercase tracking-wide leading-tight">Our Location</span>
                            <span class="text-sm sm:text-[15px] font-bold text-[#0B3D22] block leading-snug mt-0.5">Auro Moon Residency</span>
                            <span class="text-xs text-[#525D6C] block mt-0.5 leading-tight">No. 89, 6th Cross, Universal Farm House, Irumbai Village</span>
                            <span class="text-[11px] text-gray-400 block mt-0.5 leading-tight">Auroville, Tamil Nadu 605111, India</span>
                        </div>
                    </div>

                    <!-- 4. Chat on WhatsApp Card -->
                    <div class="flex items-start gap-3.5 p-3.5 sm:p-4 rounded-2xl bg-white/90 backdrop-blur-sm border border-stone-200/80 shadow-[0_4px_18px_rgba(0,0,0,0.03)] hover:border-[#DC961A]/50 hover:shadow-md transition-all duration-200">
                        <div class="w-10 h-10 rounded-full bg-[#F6ECD8] flex items-center justify-center flex-shrink-0 text-[#8C5D19]">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="text-[11px] font-bold text-gray-500 block uppercase tracking-wide leading-tight">Chat on WhatsApp</span>
                            <a href="https://wa.me/919787579796?text=Hello%20Auro%20Moon%20Residency%2C%20I%20would%20like%20to%20enquire%20about%20room%20availability%20and%20rates." target="_blank" rel="noopener noreferrer" class="text-sm sm:text-[15px] font-bold text-[#0B3D22] hover:text-[#C88212] transition-colors leading-snug block mt-0.5 no-underline">
                                097875 79796 | 097876 76749
                            </a>
                            <span class="text-[11px] text-gray-400 block mt-0.5 leading-tight">Quick response</span>
                        </div>
                    </div>

                    <!-- Follow Us Row -->
                    <div class="flex items-center gap-3 pt-2 pl-1 md:col-span-2 lg:col-span-1">
                        <span class="text-xs font-bold text-[#0B3D22]">Follow Us</span>
                        <div class="flex items-center gap-2.5">
                            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-[#F6ECD8] hover:bg-[#EBDBC8] text-[#8C5D19] flex items-center justify-center text-xs transition-all shadow-sm no-underline" title="Instagram">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-[#F6ECD8] hover:bg-[#EBDBC8] text-[#8C5D19] flex items-center justify-center text-xs transition-all shadow-sm no-underline" title="Facebook">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                            <a href="https://wa.me/919787579796" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-[#F6ECD8] hover:bg-[#EBDBC8] text-[#8C5D19] flex items-center justify-center text-xs transition-all shadow-sm no-underline" title="WhatsApp">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                            <a href="https://www.google.com/maps/dir/?api=1&destination=No.+89,+6th+Cross,+Universal+Farm+House,+Irumbai+Village,+Auroville,+Tamil+Nadu+605111" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-[#F6ECD8] hover:bg-[#EBDBC8] text-[#8C5D19] flex items-center justify-center text-xs transition-all shadow-sm no-underline" title="Directions on Google Maps">
                                <i class="fa-solid fa-map-location-dot"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- ===================== RIGHT: "SEND US A MESSAGE" FORM CARD ===================== -->
                <div class="w-full lg:max-w-lg xl:max-w-xl flex-shrink-0">
                    <div class="bg-white rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.08)] border border-stone-200/70 p-4 min-[400px]:p-6 sm:p-8 lg:p-9 relative z-20">
                        <h3 class="font-brand-serif text-2xl sm:text-[26px] font-bold text-[#063A1E] leading-tight m-0">
                            Send Us a Message
                        </h3>
                        <p class="text-xs sm:text-[13px] text-gray-500 mt-1.5 mb-2 font-normal">
                            Fill in the details and we'll get back to you soon.
                        </p>
                        <div class="w-10 h-[2.5px] bg-[#DC961A] rounded-full mb-6"></div>

                        <form method="POST" action="contactBackend.php" class="space-y-4 m-0" id="contactUsForm" novalidate>
                            
                            <!-- Row 1: Name and Email -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label for="contactName" class="block text-xs font-bold text-[#0B3D22] mb-1.5">
                                        Your Name <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <i class="fa-regular fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                        <input type="text" id="contactName" name="userName" required pattern="^[A-Za-z ]+$" placeholder="Enter your full name" class="w-full pl-9 pr-3.5 py-3 bg-[#FAF8F5] border border-stone-200/90 rounded-xl text-xs sm:text-sm text-[#0B3D22] placeholder-gray-400 outline-none focus:bg-white focus:border-[#DC961A] focus:ring-2 focus:ring-[#DC961A]/20 transition-all duration-200" />
                                    </div>
                                    <small id="contactNameError" class="text-xs text-red-500 hidden mt-1 block">Please enter a valid name (letters only).</small>
                                </div>
                                <div>
                                    <label for="contactEmail" class="block text-xs font-bold text-[#0B3D22] mb-1.5">
                                        Your Email <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <i class="fa-regular fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                        <input type="email" id="contactEmail" name="userEmail" required placeholder="Enter your email address" class="w-full pl-9 pr-3.5 py-3 bg-[#FAF8F5] border border-stone-200/90 rounded-xl text-xs sm:text-sm text-[#0B3D22] placeholder-gray-400 outline-none focus:bg-white focus:border-[#DC961A] focus:ring-2 focus:ring-[#DC961A]/20 transition-all duration-200" />
                                    </div>
                                    <small id="contactEmailError" class="text-xs text-red-500 hidden mt-1 block">Please enter a valid email address.</small>
                                </div>
                            </div>

                            <!-- Row 2: Phone Number -->
                            <div>
                                <label for="contactPhone" class="block text-xs font-bold text-[#0B3D22] mb-1.5">
                                    Phone Number <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fa-solid fa-phone absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                    <input type="tel" id="contactPhone" name="userPhnumber" required maxlength="10" inputmode="numeric" pattern="^[6-9][0-9]{9}$" placeholder="Enter 10-digit mobile number" class="w-full pl-9 pr-3.5 py-3 bg-[#FAF8F5] border border-stone-200/90 rounded-xl text-xs sm:text-sm text-[#0B3D22] placeholder-gray-400 outline-none focus:bg-white focus:border-[#DC961A] focus:ring-2 focus:ring-[#DC961A]/20 transition-all duration-200" />
                                </div>
                                <small id="contactPhoneError" class="text-xs text-red-500 hidden mt-1 block">Please enter a valid 10-digit mobile number.</small>
                            </div>

                            <!-- Row 3: Message Textarea -->
                            <div>
                                <label for="contactMsg" class="block text-xs font-bold text-[#0B3D22] mb-1.5">
                                    Message <span class="text-gray-400 font-normal">(Optional)</span>
                                </label>
                                <div class="relative">
                                    <i class="fa-regular fa-comment-dots absolute left-3.5 top-3.5 text-gray-400 text-xs pointer-events-none"></i>
                                    <textarea id="contactMsg" name="userMsg" rows="4" placeholder="Let us know how we can help you..." class="w-full pl-9 pr-3.5 py-3 bg-[#FAF8F5] border border-stone-200/90 rounded-xl text-xs sm:text-sm text-[#0B3D22] placeholder-gray-400 outline-none focus:bg-white focus:border-[#DC961A] focus:ring-2 focus:ring-[#DC961A]/20 transition-all duration-200 resize-none"></textarea>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" id="contactSubmitBtn" name="eqSubmit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#E59F1E] to-[#C88212] hover:from-[#d5962e] hover:to-[#be801a] text-white font-bold text-sm sm:text-base flex items-center justify-center gap-2 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 cursor-pointer border-0">
                                <i id="contactBtnIcon" class="fa-regular fa-paper-plane text-xs"></i>
                                <span id="contactBtnText">Send Message</span>
                            </button>

                        </form>

                        <!-- In-UI Success State -->
                        <div id="contactSuccessCard" class="hidden py-6 px-4 sm:px-6 text-center rounded-2xl bg-[#F4F9F6] border border-[#CBE4D5]">
                            <div class="w-14 h-14 rounded-full bg-[#084D28] text-white flex items-center justify-center text-2xl mx-auto mb-4 shadow-md">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <h4 class="font-brand-serif text-2xl font-bold text-[#084D28] mb-2">
                                Message Sent Successfully!
                            </h4>
                            <p class="text-xs sm:text-sm text-[#425161] leading-relaxed max-w-sm mx-auto mb-5">
                                Thank you, <span id="contactSuccessName" class="font-bold text-[#084D28]">Guest</span>! Your message has been sent to our team at Auro Moon Residency. We will contact you shortly.
                            </p>
                            <button type="button" id="sendAnotherMsgBtn" class="px-6 py-2.5 rounded-xl bg-[#084D28] hover:bg-[#063A1E] text-white text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer border-0 shadow-xs">
                                Send Another Message
                            </button>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </main>

    <!-- Master Footer Component -->
    <?php include('Footer.php'); ?>

    <script>
        (function() {
            const form = document.getElementById('contactUsForm');
            const successCard = document.getElementById('contactSuccessCard');
            const successName = document.getElementById('contactSuccessName');
            const submitBtn = document.getElementById('contactSubmitBtn');
            const btnText = document.getElementById('contactBtnText');
            const btnIcon = document.getElementById('contactBtnIcon');
            const anotherBtn = document.getElementById('sendAnotherMsgBtn');

            if (new URLSearchParams(window.location.search).get('sent') === '1' && form && successCard) {
                form.classList.add('hidden');
                successCard.classList.remove('hidden');
            }

            const nameEl = document.getElementById('contactName');
            const emailEl = document.getElementById('contactEmail');
            const phoneEl = document.getElementById('contactPhone');
            const nameErr = document.getElementById('contactNameError');
            const emailErr = document.getElementById('contactEmailError');
            const phoneErr = document.getElementById('contactPhoneError');

            function setFieldError(inputEl, errEl, show) {
                if (!inputEl || !errEl) return;
                if (show) {
                    inputEl.classList.add('border-red-500');
                    inputEl.classList.remove('border-stone-200/90');
                    errEl.classList.remove('hidden');
                } else {
                    inputEl.classList.remove('border-red-500');
                    inputEl.classList.add('border-stone-200/90');
                    errEl.classList.add('hidden');
                }
            }

            function validateName() {
                const v = nameEl ? nameEl.value.trim() : '';
                const ok = v.length >= 2 && /^[A-Za-z ]+$/.test(v);
                setFieldError(nameEl, nameErr, !ok);
                return ok;
            }

            function validateEmail() {
                const v = emailEl ? emailEl.value.trim() : '';
                const ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
                setFieldError(emailEl, emailErr, !ok);
                return ok;
            }

            function validatePhone() {
                const v = phoneEl ? phoneEl.value.trim() : '';
                const ok = /^[6-9][0-9]{9}$/.test(v);
                setFieldError(phoneEl, phoneErr, !ok);
                return ok;
            }

            if (nameEl) {
                nameEl.addEventListener('input', function() {
                    this.value = this.value.replace(/[^A-Za-z ]/g, '');
                    if (!nameErr.classList.contains('hidden')) validateName();
                });
                nameEl.addEventListener('blur', validateName);
            }
            if (emailEl) {
                emailEl.addEventListener('input', function() {
                    if (!emailErr.classList.contains('hidden')) validateEmail();
                });
                emailEl.addEventListener('blur', validateEmail);
            }
            if (phoneEl) {
                phoneEl.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
                    if (!phoneErr.classList.contains('hidden')) validatePhone();
                });
                phoneEl.addEventListener('blur', validatePhone);
            }

            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const okName = validateName();
                    const okEmail = validateEmail();
                    const okPhone = validatePhone();
                    if (!okName || !okEmail || !okPhone) {
                        return;
                    }
                    if (submitBtn) submitBtn.disabled = true;
                    if (btnText) btnText.textContent = 'Sending Message...';
                    if (btnIcon) btnIcon.className = 'fa-solid fa-spinner fa-spin text-xs';

                    const formData = new FormData(form);
                    formData.append('eqSubmit', '1');
                    formData.append('ajax', '1');

                    fetch('contactBackend.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data && data.status === 'success') {
                            if (successName) successName.textContent = data.name || 'Guest';
                            form.classList.add('hidden');
                            if (successCard) {
                                successCard.classList.remove('hidden');
                                successCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        } else {
                            if (submitBtn) submitBtn.disabled = false;
                            if (btnText) btnText.textContent = 'Send Message';
                            if (btnIcon) btnIcon.className = 'fa-regular fa-paper-plane text-xs';
                        }
                    })
                    .catch(() => {
                        if (submitBtn) submitBtn.disabled = false;
                        if (btnText) btnText.textContent = 'Send Message';
                        if (btnIcon) btnIcon.className = 'fa-regular fa-paper-plane text-xs';
                    });
                });
            }

            if (anotherBtn && form && successCard) {
                anotherBtn.addEventListener('click', function() {
                    form.reset();
                    if (submitBtn) submitBtn.disabled = false;
                    if (btnText) btnText.textContent = 'Send Message';
                    if (btnIcon) btnIcon.className = 'fa-regular fa-paper-plane text-xs';
                    successCard.classList.add('hidden');
                    form.classList.remove('hidden');
                });
            }
        })();
    </script>

</body>
</html>