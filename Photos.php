<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./assect/logo/favicon.png?v=2" type="image/png">
    <title>Photo Gallery | Homestay in Pondicherry Near Auroville | Auro Moon</title>
    <meta name="description" content="Explore photos of Auro Moon Residency in Pondicherry near Auroville, including our 2BHK and 3BHK suites, AC bedrooms, living halls, and equipped kitchens.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.auromoonresidency.com/Photos.php" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Auro Moon Residency" />
    <meta property="og:title" content="Photo Gallery | Auro Moon Residency Homestay Pondicherry" />
    <meta property="og:description" content="View bedrooms, living rooms, kitchens, and exterior photos of Auro Moon Residency in Pondicherry." />
    <meta property="og:url" content="https://www.auromoonresidency.com/Photos.php" />
    <meta property="og:image" content="https://www.auromoonresidency.com/assect/images/auro_about_bedroom.jpg" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Photo Gallery | Auro Moon Residency Homestay Pondicherry" />
    <meta name="twitter:description" content="View bedrooms, living rooms, kitchens, and exterior photos of Auro Moon Residency in Pondicherry." />
    <meta name="twitter:image" content="https://www.auromoonresidency.com/assect/images/auro_about_bedroom.jpg" />
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.auromoonresidency.com/" },
        { "@type": "ListItem", "position": 2, "name": "Photo Gallery", "item": "https://www.auromoonresidency.com/Photos.php" }
      ]
    }
    </script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        .font-brand-serif {
            font-family: 'Playfair Display', 'Cormorant Garamond', Georgia, serif;
        }
        .font-brand-sans {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .fullScreenImg {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            z-index: 1000;
            display: none;
            justify-content: center;
            align-items: center;
            background-color: rgba(12, 17, 24, 0.88);
            backdrop-filter: blur(6px);
            padding: 16px;
        }
        .fullScreenImg img {
            max-width: 94vw;
            max-height: 88vh;
            object-fit: contain;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            animation: popupanim 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes popupanim {
            from { opacity: 0; transform: scale(0.92); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>

<body class="bg-[#FAF7F2] font-brand-sans text-[#0B3D22] antialiased min-h-screen flex flex-col">
    <?php $skipNavbarAssets = true; include('navbar.php') ?>

    <!-- Fullscreen Lightbox Modal -->
    <div class="fullScreenImg" id="lightboxModal">
        <button id="closeLightbox" aria-label="Close image preview" class="absolute top-4 right-4 sm:top-6 sm:right-6 w-11 h-11 rounded-full bg-black/60 hover:bg-black/90 text-white flex items-center justify-center text-2xl focus:outline-none transition-all cursor-pointer z-50 shadow-lg">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <img src="" alt="Auro Moon Residency Preview" id="lightboxImg">
    </div>

    <!-- Main Gallery Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        
        <!-- Header -->
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-14">
            <p class="text-[#B88028] text-xs sm:text-sm font-bold tracking-[0.24em] uppercase mb-2 select-none">
                PHOTO GALLERY
            </p>
            <h1 class="font-brand-serif text-3xl sm:text-4xl md:text-5xl font-bold text-[#084D28] leading-tight">
                Take a Look Inside
            </h1>
            <div class="w-12 h-1 bg-[#DC961A] rounded-full mx-auto mt-3 mb-4"></div>
            <p class="text-sm sm:text-base text-[#556270] leading-relaxed">
                Explore our fully furnished suites, spacious living halls, comfortable bedrooms, and serene surroundings.
            </p>
        </div>

        <!-- Rooms & Interior Photo Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 mb-12">
            <?php
            $galleryFiles = glob(__DIR__ . '/assect/Rooms/web/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
            sort($galleryFiles);
            foreach ($galleryFiles as $idx => $filePath):
                $relPath = './assect/Rooms/web/' . basename($filePath);
            ?>
            <div class="group relative overflow-hidden rounded-2xl bg-white border border-[#ECE5D8] shadow-xs hover:shadow-xl transition-all duration-300 cursor-pointer aspect-[4/3]">
                <img src="<?= htmlspecialchars($relPath) ?>" alt="Auro Moon Residency Room &amp; Interior <?= $idx + 1 ?>" loading="lazy" class="gal_img w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500 ease-out" />
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors duration-300 flex items-center justify-center pointer-events-none">
                    <span class="w-11 h-11 rounded-full bg-white/90 text-[#084D28] flex items-center justify-center opacity-0 group-hover:opacity-100 scale-90 group-hover:scale-100 transition-all duration-300 shadow-md">
                        <i class="fa-solid fa-expand text-sm"></i>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Book Your Stay CTA Button -->
        <div class="flex justify-center my-8">
            <a href="./BookingPage.php" class="w-full max-w-[320px] py-4 px-8 bg-[#E59F1E] hover:bg-[#d69829] text-[#1a140c] font-semibold text-base sm:text-lg rounded-xl shadow-[0_4px_20px_rgba(229,169,60,0.4)] hover:shadow-[0_6px_25px_rgba(229,169,60,0.55)] hover:-translate-y-0.5 transition-all duration-200 no-underline inline-flex items-center justify-center gap-3">
                <i class="fa-regular fa-calendar-days text-lg"></i>
                <span>Book Your Stay</span>
                <i class="fa-solid fa-arrow-right-long text-base"></i>
            </a>
        </div>

    </main>

    <!-- Lightbox Script -->
    <script>
        const images = document.querySelectorAll('.gal_img');
        const modal = document.getElementById('lightboxModal');
        const fullImage = document.getElementById('lightboxImg');
        const closeBtn = document.getElementById('closeLightbox');

        images.forEach(img => {
            img.closest('.cursor-pointer').addEventListener('click', () => {
                fullImage.src = img.src;
                modal.style.display = "flex";
                document.body.style.overflow = "hidden";
            });
        });

        function closeModal() {
            modal.style.display = "none";
            document.body.style.overflow = "";
        }

        if (closeBtn) closeBtn.addEventListener('click', closeModal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal || e.target === closeBtn || e.target.closest('#closeLightbox')) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.style.display === 'flex') {
                closeModal();
            }
        });
    </script>

    <?php include('Footer.php') ?>
</body>

</html>