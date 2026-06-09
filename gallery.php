<?php
$pageTitle = "Gallery | Esthetix Dental";
$metaDescription = "Explore the Gallery of Esthetix Dental to discover our state-of-the-art facilities, cutting-edge technology, and smile transformation results. View before-and-after cases, clinic interiors, and patient experiences that reflect our commitment to excellence in dental care across Hyderabad. Book an Appointment Today.";
include 'header.php'; 
?>

    <style>
    body{
        background: #fffdec;
    }
    .gallery-page-header {
        background: linear-gradient(135deg, rgba(17, 17, 17, 0.92) 0%, rgba(17, 17, 17, 0.55) 100%), 
                    url('./images/gallery-imgs/team/team-01.webp') no-repeat center center / cover !important;
        height: 80vh !important;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        /* Curved Shape Bottom */
        clip-path: ellipse(150% 100% at 50% 0%);
    }
    .gallery-page-header .page-header-box {
        text-align: center !important;
        padding-left: 0;
    }

    .page-header-box h1 {
        color: var(--accent-color);
    }

    .page-header-box ol li a:hover {
        color: var(--accent-color)!important;
        text-decoration: underline !important;
    }

    .header-description {
        color: var(--white-color);
        font-size: 18px;
        line-height: 1.6;
        max-width: 680px;
        margin: 15px auto 30px;
    }
    .gallery-page-header .page-header-box ol {
        justify-content: center !important;
    }

    .gallery-page-header::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.3) 100%);
        pointer-events: none;
    }

    /* Mobile Responsiveness for Header */
    @media (max-width: 1024px) {
        .gallery-page-header {
            height: 60vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }
        .gallery-page-header .page-header-box h1 {
            font-size: 40px !important;
        }
        .gallery-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }
    
    @media (max-width: 991px) {
        .gallery-page-header {
            height: 40vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }
        .gallery-page-header .page-header-box h1 {
            font-size: 40px !important;
        }
        .gallery-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 767px) {
        .gallery-page-header {
            height: 40vh !important;
            clip-path: ellipse(250% 100% at 50% 0%);
            padding: 0 !important;
        }
        .gallery-page-header .page-header-box h1 {
            font-size: 26px !important;
        }
        .gallery-page-header .header-description {
            font-size: 14px;
        }
        .gallery-page-header .page-header-box ol .breadcrumb-item {
            font-size: 12px !important;
        }
    }
    </style>

    <!-- Page Header Start -->
	<div class="page-header gallery-page-header">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-12">
					<!-- Page Header Box Start -->
					<div class="page-header-box text-center">
						<h1 class="text-anime-style-3" data-cursor="-opaque">Gallery</h1>
						<nav class="wow fadeInUp" style="display: flex; justify-content: center;">
                            <ol class="breadcrumb" style="justify-content: center !important;">
								<li class="breadcrumb-item"><a href="index">home</a></li>
								<li class="breadcrumb-item active" aria-current="page">gallery</li>
							</ol>
						</nav>
                        <p class="header-description wow fadeInUp" data-wow-delay="0.2s">
                            Step into the world of Esthetix Dental. Explore our state-of-the-art clinical facilities, advanced dental technology, and the life-changing smile transformations achieved for our patients. Witness our commitment to excellence, hygiene, and patient comfort in every frame.
                        </p>
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Page Header End -->

    <!-- Photo Gallery Section Start -->
	<div class="our-gallery-page">
		<div class="container">
            <!-- Filter Navigation Start -->
            <div class="row mb-5">
                <div class="col-lg-12">
                    <div class="gallery-filter-tabs wow fadeInUp">
                        <ul>
                            <li class="active" data-filter="*">All</li>
                            <li data-filter="clinic">The Clinic</li>
                            <li data-filter="treatments">Treatments</li>
                            <li data-filter="team">Our Team</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Filter Navigation End -->

            <div class="modern-gallery-masonry wow fadeInUp" data-wow-delay="0.2s">
            <?php
            require_once 'config/database.php';
            
            // Fetch gallery images from database
            $sql = "SELECT gallery_name as title, category, gallery_path as image FROM gallery WHERE status = 'active' ORDER BY created_at DESC";
            $db_images = fetchAll($sql);
            if ($db_images === false) {
                $db_images = [];
            }
            
            if (!empty($db_images)): ?>
                <?php foreach ($db_images as $img): ?>
                <?php 
                    $display_name = $img['title'];
                    $img_path = '/estheti-hospital/' . $img['image'];
                    $category = strtolower($img['category'] ?? 'clinic');
                    
                    // Fallback to 'clinic' if category is empty or unknown
                    if (!in_array($category, ['clinic', 'treatments', 'team'])) {
                        $category = 'clinic';
                    }
                ?>
                <div class="gallery-card-modern <?= htmlspecialchars($category) ?>">
                    <a href="<?= htmlspecialchars($img_path) ?>" class="gallery-popup" data-title="<?= htmlspecialchars($display_name) ?>">
                        <div class="gallery-image-box">
                            <img src="<?= htmlspecialchars($img_path) ?>" alt="<?= htmlspecialchars($display_name) ?>">
                            <div class="gallery-overlay">
                                <div class="overlay-content">
                                    <div class="overlay-icon"><i class="fas fa-eye"></i></div>
                                    <div class="view-tagline">View</div>
                                    <h4><?= htmlspecialchars($display_name) ?></h4>
                                    <span><?= ucfirst($category) ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-lg-12">
                    <p class="text-center">No images found in the gallery.</p>
                </div>
            <?php endif; ?>
            </div>
		</div>
	</div>

    <style>
    /* Modern Gallery UI Styles */
     .our-gallery-page {
        padding: 80px 0;
        background: #fffdec;
    }
    .gallery-filter-tabs {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
    }


    /* Gradient Scroll Hint (RIGHT SIDE) */
    .gallery-filter-tabs::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 50px;
        height: 100%;
        pointer-events: none;
       
    }

    /* Optional LEFT hint (premium feel) */
    .gallery-filter-tabs::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 30px;
        height: 100%;
        pointer-events: none;
    }


    .gallery-filter-tabs ul {
        padding: 0;
        margin: 0;
        list-style: none;
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
         scrollbar-width: thin; /* Firefox */
        scrollbar-color: #fddb53 #111;
    }


    .gallery-filter-tabs ul::-webkit-scrollbar {
        height: 6px;
    }

    .gallery-filter-tabs ul::-webkit-scrollbar-track {
        background: #111;
        border-radius: 10px;
    }

    .gallery-filter-tabs ul::-webkit-scrollbar-thumb {
        background: linear-gradient(90deg, #fddb53, #b38b00);
        border-radius: 10px;
    }

    .gallery-filter-tabs ul::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(90deg, #ffe066, #fddb53);
    }

    .gallery-filter-tabs ul li {
        padding: 12px 25px;
        background: #fff;
        border-radius: 50px;
        color: #3a3737;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border: 2px solid transparent;
    }

    .gallery-filter-tabs ul li.active,
    .gallery-filter-tabs ul li:hover {
        background: #fddb53;
        color: #111;
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(253,219,83,0.3);
    }

    .modern-gallery-masonry {
        column-count: 3;
        column-gap: 20px;
        width: 100%;
    }

    @media (max-width: 1024px) {
        .modern-gallery-masonry { column-count: 2; }
    }

    @media (max-width: 768px) {
        .modern-gallery-masonry { column-count: 1; }
    }

    .gallery-card-modern {
        break-inside: avoid;
        margin-bottom: 20px;
        position: relative;
        overflow: visible;
        border-radius: 20px;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .gallery-image-box {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .gallery-image-box img {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: rgba(17, 17, 17, 0.4);
        backdrop-filter: blur(0px);
        -webkit-backdrop-filter: blur(0px);
        opacity: 0;
        visibility: hidden;
        transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px;
        text-align: center;
    }

    .overlay-content {
        transform: translateY(30px);
        transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .overlay-icon {
        width: 45px;
        height: 45px;
        background: #fddb53;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #111;
        font-size: 18px;
        margin-bottom: 12px;
        /* Subtle 3D Effect */
        box-shadow: 2px 2px 0 #b38b00, 0 8px 15px rgba(0,0,0,0.1);
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        border: none;
    }

    .gallery-card-modern:hover .overlay-icon {
        transform: scale(1.1);
        box-shadow: 3px 3px 0 #b38b00, 0 12px 25px rgba(0,0,0,0.2);
    }

    .view-tagline {
        color: #fff;
        background: #3a3737;
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 11px;
        text-transform: uppercase;
        margin-bottom: 10px;
        letter-spacing: 1.5px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .overlay-content h4 {
        color: #fff;
        margin: 0;
        font-size: 16px;
        font-weight: 700;
    }

    .overlay-content span {
        display: none; /* Removed category from hover per user's minimalist request */
    }

    /* Hover Effects */
    .gallery-card-modern:hover .gallery-image-box img {
        transform: scale(1.1);
        filter: blur(5px);
    }

    .gallery-card-modern:hover .gallery-overlay {
        opacity: 1;
        visibility: visible;
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    .gallery-card-modern:hover .overlay-content {
        transform: translateY(0);
    }

    /* Custom Lightbox Styles for Magnific-Popup */
    .mfp-bg {
        background: rgba(17, 17, 17, 0.95);
    }

    .mfp-image-holder .mfp-content {
        max-width: 90%;
    }

    .mfp-figure::after {
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }

    .mfp-title {
        font-size: 18px;
        font-weight: 700;
        padding-top: 15px;
        color: #ffffff;
        text-align: center; /* Centered name */
    }

    .mfp-counter {
        display: none !important; /* Removed pagination */
    }

    /* 3D Circular Close Button - Perfect Centering */
    .mfp-close {
        width: 45px !important;
        height: 45px !important;
        background: #fddb53 !important;
        color: #111 !important;
        border-radius: 50% !important;
        top: 20px !important;
        right: 20px !important;
        opacity: 1 !important;
        padding: 0 !important;
        font-size: 32px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-shadow: 3px 3px 0 #b38b00, 0 10px 20px rgba(253,219,83,0.3) !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
    }

    .mfp-close:hover {
        transform: translate(-2px, -2px);
        box-shadow: 6px 6px 0 #b38b00, 0 15px 25px rgba(253,219,83,0.4) !important;
    }

    .mfp-close:active {
        transform: translate(2px, 2px);
        box-shadow: 0px 0px 0 #b38b00 !important;
    }

    .mfp-arrow {
        display: none !important; /* Removed arrows */
    }

    .mfp-arrow:hover {
        background: rgba(253,219,83,0.2);
    }

    .mfp-arrow-left::before { border-right-color: #fddb53; }
    .mfp-arrow-right::before { border-left-color: #fddb53; }

    /* Simple Filtering logic with CSS/JS if needed */
    .gallery-card-modern.hide {
        display: none !important;
    }


    /* Mobile Only - Horizontal Scroll Filter Tabs */
@media (max-width: 768px) {
    .our-gallery-page {
        padding: 40px 0;
        background: #fffdec;
    }

    .gallery-filter-tabs {
        text-align: center;
        margin-bottom: 0px;
        margin-top: 20px;
    }

    .gallery-filter-tabs ul {
        flex-wrap: nowrap;          /* Force single row */
        overflow-x: auto;           /* Enable horizontal scroll */
        -webkit-overflow-scrolling: touch;
        justify-content: flex-start; /* Align left for scroll */
        padding: 2px 0px 10px 10px;
        gap: 1 !important;
    }

    .gallery-filter-tabs ul::-webkit-scrollbar {
        height: 4px;
        display: block;
    }

    .gallery-filter-tabs ul::-webkit-scrollbar-track {
        background: #111;
        border-radius: 10px;
    }

    .gallery-filter-tabs ul::-webkit-scrollbar-thumb {
        background: linear-gradient(90deg, #fddb53, #b38b00);
        border-radius: 10px;
    }

    .gallery-filter-tabs ul li {
        flex: 0 0 auto;  /* Prevent shrinking */
        white-space: nowrap; /* Keep text in one line */
        padding: 5px 20px;
        font-size: 12px !important;
    }

    .row>* {
        padding-left: 5px !important;
    }

    /* Mobile Intermediate Overlay Styles */
    .gallery-card-modern.active-mobile .gallery-image-box img {
        transform: scale(1.1);
        filter: blur(10px);
        
    }

    .gallery-card-modern.active-mobile .gallery-overlay {
        opacity: 1;
        visibility: visible;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        background: rgba(17, 17, 17, 0.6);
    }

    .gallery-card-modern.active-mobile .overlay-content {
        transform: translateY(0);
    }

    .gallery-card-modern.active-mobile .overlay-icon {
        animation: pulse3d 1s infinite alternate;
    }

    @keyframes pulse3d {
        from { transform: scale(1); box-shadow: 1px 1px 0 #b38b00, 0 10px 20px rgba(0,0,0,0.2); }
        to { transform: scale(1.05); box-shadow: 3px 3px 0 #b38b00, 0 15px 30px rgba(0,0,0,0.3); }
    }

    /* Full-Screen Popup Image on Mobile */
    .mfp-container {
        padding: 0 !important;
        top: -10%;
    }
    .mfp-content {
        vertical-align: start;
    }
    .mfp-img {
        width: 100% !important;
        height: auto !important;
        max-height: 100vh !important;
        padding: 0 !important;
        object-fit: contain;
        border-radius: 10px;
    }

    .img.mfp-img {
        border-radius: 10px;
    }

    .mfp-figure::after {
        top: 0;
        bottom: 0;
    }
    .mfp-bottom-bar {
        position: absolute;
        bottom: 10px;
        left: 0;
        width: 100%;
        padding: 0 10px;
    }
}
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Filtering Logic ---
        const filters = document.querySelectorAll('.gallery-filter-tabs li');
        const items = document.querySelectorAll('.gallery-card-modern');

        filters.forEach(filter => {
            filter.addEventListener('click', function() {
                filters.forEach(f => f.classList.remove('active'));
                this.classList.add('active');

                const selector = this.getAttribute('data-filter');

                items.forEach(item => {
                    if (selector === '*' || item.classList.contains(selector)) {
                        item.style.display = 'block';
                        setTimeout(() => { item.style.opacity = '1'; item.style.transform = 'scale(1)'; }, 10);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';
                        setTimeout(() => { item.style.display = 'none'; }, 300);
                    }
                });
            });
        });

        // --- Magnific Popup Initialization ---
        $('.modern-gallery-masonry').magnificPopup({
            delegate: '.gallery-popup',
            type: 'image',
            gallery: {
                enabled: false // Disabled gallery mode to remove navigation/pagination
            },
            image: {
                titleSrc: null // Removed title rendering per user request
            },
            mainClass: 'mfp-fade',
            removalDelay: 300,
            fixedContentPos: true // Prevents background scroll on mobile
        });

        // --- Mobile Interaction Logic (Double Tap to View) ---
        if ('ontouchstart' in window || navigator.maxTouchPoints > 0) {
            $('.gallery-card-modern').on('click', function(e) {
                if (!$(this).hasClass('active-mobile')) {
                    // First tap: Prevent popup and show overlay
                    e.preventDefault();
                    e.stopPropagation();
                    $('.gallery-card-modern').removeClass('active-mobile');
                    $(this).addClass('active-mobile');
                }
                // Second tap on the link/content will trigger Magnific Popup naturally
            });

            // Close overlay when clicking elsewhere
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.gallery-card-modern').length) {
                    $('.gallery-card-modern').removeClass('active-mobile');
                }
            });
        }
    });
    </script>
	<!-- Photo Gallery Section End -->

<?php include 'footer.php'; ?>
