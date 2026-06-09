<?php
include 'header.php';
?>

<?php
$service = null;
$service_id = 0;

try {
    if (isset($_GET['slug'])) {
        $slug = $_GET['slug'];

        $service_sql = "SELECT * FROM services WHERE slug = ? AND status = 'active'";
        $service = fetchRow($service_sql, [$slug]);

        if ($service) {
            $service_id = $service['services_id']; // important for sidebar
        }

    } elseif (isset($_GET['id'])) {
        $service_id = (int) $_GET['id'];

        $service_sql = "SELECT * FROM services WHERE services_id = ? AND status = 'active'";
        $service = fetchRow($service_sql, [$service_id]);
    }

} catch (Exception $e) {
    $service = null;
}
// If no service found, redirect to services page
if (!$service) {
    header('Location: services');
    exit();
}

?>

<style>
    .service-details-page-header {
        background: linear-gradient(135deg, rgba(17, 17, 17, 0.92) 0%, rgba(17, 17, 17, 0.55) 100%),
            url('/estheti-hospital/images/gallery-imgs/team/team-01.webp') no-repeat center center / cover !important;
        height: 80vh !important;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        /* Curved Shape Bottom */
        clip-path: ellipse(150% 100% at 50% 0%);
    }

    .page-header-box h1 {
        color: var(--accent-color);
        text-align: center !important;
    }

    .page-header-box ol li a:hover {
        color: var(--accent-color) !important;
        text-decoration: underline !important;
    }

    .header-description {
        color: var(--white-color);
        font-size: 18px;
        line-height: 1.6;
        max-width: 680px;
        margin-top: 15px;
        margin-bottom: 30px;
    }

    .service-details-page-header .page-header-box ol {
        justify-content: flex-start !important;
    }

    .service-details-page-header::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.3) 100%);
        pointer-events: none;
    }

    /* Mobile Responsiveness for Header */
    @media (max-width: 1024px) {
        .service-details-page-header {
            height: 60vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }
        .service-details-page-header .page-header-box h1 {
            font-size: 40px !important;
        }
        .service-details-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }
    
    @media (max-width: 991px) {
        .service-details-page-header {
            height: 40vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }
        .service-details-page-header .page-header-box h1 {
            font-size: 40px !important;
        }
        .service-details-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 767px) {
        .service-details-page-header {
            height: 40vh !important;
            clip-path: ellipse(250% 100% at 50% 0%);
            padding: 0 !important;
        }
        .service-details-page-header .page-header-box h1 {
            font-size: 26px !important;
        }
        .service-details-page-header .header-description {
            font-size: 14px;
        }
        .service-details-page-header .page-header-box ol .breadcrumb-item {
            font-size: 12px !important;
        }
    }
</style>

<!-- Page Header Start -->
<div class="page-header service-details-page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box text-center" style="padding-left: 0;">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">
                        <?= htmlspecialchars($service['service_name']) ?></h1>
                    <nav class="wow fadeInUp" style="display: flex; justify-content: center;">
                        <ol class="breadcrumb" style="justify-content: center !important;">
                            <li class="breadcrumb-item"><a href="/estheti-hospital/index">home</a></li>
                            <li class="breadcrumb-item"><a href="/estheti-hospital/services">services</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <?= htmlspecialchars($service['service_name']) ?></li>
                        </ol>
                    </nav>
                    <p class="header-description wow fadeInUp" data-wow-delay="0.2s"
                        style="margin-left: auto; margin-right: auto;">
                        Experience the next level of dental care with our specialized treatments. At Esthetix Dental, we
                        combine advanced technology with years of clinical expertise to deliver precise, painless, and
                        life-changing results for every patient.
                    </p>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Page Service Single Start -->
<div class="page-service-single">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Service Single Content Start -->
                <div class="service-single-content">
                    <!-- Service Single Slider Start -->
                    <div class="service-single-slider">
                        <div class="swiper">
                            <div class="swiper-wrapper">
                                <!-- Service Image Slide Start -->
                                <div class="swiper-slide">
                                    <div class="service-slider-image">
                                        <figure>
                                            <?php if (!empty($service['image'])): ?>
                                                <img src="/estheti-hospital/<?= htmlspecialchars($service['image']) ?>"
                                                    alt="<?= htmlspecialchars($service['service_name']) ?>">
                                            <?php else: ?>
                                                <img src="/estheti-hospital/images/service-slider-image-1.jpg"
                                                    alt="<?= htmlspecialchars($service['service_name']) ?>">
                                            <?php endif; ?>
                                        </figure>
                                    </div>
                                </div>
                                <!-- Service Image Slide End -->
                            </div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>
                    <!-- Service Single Slider End -->

                    <!-- Service Entry Content Start -->
                    <div class="service-entry">
                        <?php if (!empty($service['description'])): ?>
                            <?= $service['description'] ?>
                        <?php endif; ?>

                    </div>
                    <!-- Service Entry Content End -->
                </div>
                <!-- Service Single Content End -->
                 <style>
                    /* Page Wrapper */
                    .page-service-single {
                        padding: 100px 0;
                        background: var(--white-color);
                    }
                    
                    /* Main Content Area */
                    .service-single-content {
                        background: var(--white-color);
                        border-radius: 24px;
                        padding: 40px;
                        box-shadow: 0 15px 40px rgba(0,0,0,0.04), 0 5px 15px rgba(0,0,0,0.02);
                        margin-bottom: 40px;
                        border: 1px solid rgba(0,0,0,0.03);
                    }

                    /* Image Slider/Header Image */
                    .service-single-slider {
                        margin-bottom: 40px;
                        /* Removed overflow:hidden and border-radius here to let shadow show through */
                    }
                    
                    .service-slider-image {
                        padding: 20px; /* Space for the shadow */
                    }
                    
                    .service-slider-image figure {
                        margin: 0;
                        border-radius: 20px;
                        overflow: hidden;
                        box-shadow: 0 0px 20px rgba(0, 0, 0, 0.2 25); /* Stronger visible shadow */
                        border: 1px solid rgba(0, 0, 0, 0.05); /* Subtle border */
                        transition: transform 0.4s ease;
                    }
                    
                    .service-slider-image figure:hover {
                        transform: translateY(-5px);
                    }
                    
                    .service-slider-image img {
                        width: 100%;
                        max-height: 500px;
                        display: block;
                        object-fit: cover;
                        transition: transform 0.6s ease;
                         border-radius: 20px;
                    }

                    .service-slider-image:hover img {
                        transform: scale(1.05);
                    }
                    
                    /* Service Entry Formatted Text */
                    .service-entry {
                        color: var(--text-color);
                    }
                    
                    .service-entry h2, 
                    .service-entry h3, 
                    .service-entry h4,
                    .service-entry h5,
                    .service-entry h6 {
                        color: var(--primary-color);
                        font-weight: 700;
                        margin-top: 40px;
                        margin-bottom: 20px;
                        line-height: 1.3;
                    }

                    .service-entry h2 {
                        font-size: 32px;
                    }

                    .service-entry h3 {
                        font-size: 26px;
                    }

                    .service-entry p,
                    .service-entry span {
                       font-family: var(--default-font) !important;
                       color: var(--text-color) !important;
                       font-size: 16px !important;
                       line-height: 1.8em !important;
                       margin-bottom: 20px;
                    }

                    .service-entry ul {
                        list-style-type: none;
                        padding-left: 0;
                        margin-bottom: 30px;
                        margin-top: 20px;
                    }

                    .service-entry ul li {
                        position: relative;
                        padding-left: 35px;
                        margin-bottom: 15px;
                        font-size: 16px;
                        color: var(--text-color);
                        line-height: 1.6;
                    }

                    .service-entry ul li::before {
                        content: '\f058'; /* FontAwesome check-circle */
                        font-family: 'Font Awesome 6 Free';
                        font-weight: 900;
                        position: absolute;
                        left: 0;
                        top: 2px;
                        color: var(--accent-color);
                        font-size: 20px;
                    }
                    
                    .service-entry blockquote {
                        background: rgba(253, 219, 83, 0.1);
                        border-left: 4px solid var(--accent-color);
                        padding: 30px;
                        border-radius: 0 15px 15px 0;
                        margin: 40px 0;
                        font-style: italic;
                        font-size: 18px;
                        color: var(--primary-color);
                        line-height: 1.7;
                    }
                    
                    .service-entry img {
                        max-width: 100%;
                        height: auto;
                        border-radius: 15px;
                        margin: 30px 0;
                        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                        border: 1px solid rgba(0, 0, 0, 0.05);
                    }

                    /* Responsive Adjustments */
                    @media (max-width: 991px) {
                        .page-service-single {
                            padding: 60px 0;
                        }
                        .service-single-content {
                            padding: 30px;
                        }
                        .service-slider-image img {
                            max-height: 400px;
                        }
                    }
                    
                    @media (max-width: 767px) {
                        .service-entry h2 {
                            font-size: 26px;
                            margin-top: 30px;
                        }
                        .service-entry h3 {
                            font-size: 22px;
                        }
                        .service-single-content {
                            padding: 20px 15px;
                            border-radius: 16px;
                        }
                        .service-slider-image img {
                            max-height: 300px;
                        }
                        .service-entry blockquote {
                            padding: 20px;
                        }
                    }

                    @media (max-width:768px) {
                        .page-service-single {
                            padding: 50px 0 0;
                        }

                        .row>* {
                            padding: 6px;
                        }

                        .service-single-content {
                            padding: 0;
                            background-color: transparent;
                            box-shadow: none;
                            border: none;
                        }

                        .service-entry p,
                        .service-entry span {
                            font-size: 14px !important;
                            margin-bottom: 0px;
                        }

                        .service-sidebar {
                            display: none !important;
                        }

                        .service-entry {
                            padding: 0px 10px;
                        }
                    }
                 </style>
            </div>

            <div class="col-lg-4">
                <style>
                /* Sidebar Glassmorphism Styling */
                .service-sidebar .service-catagery-list {
                    background: linear-gradient(135deg, rgba(253, 219, 83, 0.15) 0%, rgba(253, 219, 83, 0.05) 100%); /* Light yellow tint */
                    backdrop-filter: blur(12px);
                    -webkit-backdrop-filter: blur(12px);
                    border: 1px solid rgba(253, 219, 83, 0.3);
                    border-radius: 20px;
                    padding: 30px;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05), inset 0 2px 0 rgba(255, 255, 255, 0.8), inset 2px 0 0 rgba(255, 255, 255, 0.3); /* 3D effect */
                    position: relative;
                    overflow: hidden;
                }

                .service-sidebar .service-catagery-list::before {
                    content: '';
                    position: absolute;
                    top: -30px;
                    right: -30px;
                    width: 100px;
                    height: 100px;
                    background: rgba(253, 219, 83, 0.4);
                    filter: blur(40px);
                    z-index: 1;
                }

                .service-sidebar .service-catagery-list h3 {
                    position: relative;
                    z-index: 2;
                    margin-bottom: 25px;
                    font-size: 22px;
                    font-weight: 700;
                    color: #3a3737;
                    border-bottom: 2px dashed rgba(253, 219, 83, 0.4);
                    padding-bottom: 15px;
                }

                .service-sidebar .service-catagery-list ul {
                    list-style: none;
                    padding: 0;
                    margin: 0;
                    position: relative;
                    z-index: 2;
                }

                .service-sidebar .service-catagery-list ul li {
                    margin-bottom: 15px;
                    list-style-type: none;
                }

                .service-sidebar .service-catagery-list ul li a {
                    display: block;
                    padding: 12px 20px;
                    background: rgba(255, 255, 255, 0.5); /* translucent 3D glass button */
                    border-radius: 12px;
                    color: #3a3737;
                    font-weight: 600;
                    text-transform: capitalize;
                    text-decoration: none;
                    transition: all 0.3s ease;
                    border: 1px solid rgba(255, 255, 255, 0.6);
                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02), inset 0 1px 0 rgba(255, 255, 255, 1);
                }

                .service-sidebar .service-catagery-list ul li:hover {
                    background-color: var(--white-color) !important;
                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 1);
                }

                .service-sidebar .service-catagery-list ul li:hover a {
                    background: rgba(253, 219, 83, 0.8);
                    color: #3a3737;
                    transform: translateX(5px);
                    box-shadow: 0 5px 15px rgba(253, 219, 83, 0.3), inset 0 2px 0 rgba(255, 255, 255, 0.5);
                    border-color: #fddb53;
                }

                .service-sidebar .service-catagery-list ul li a::after {
                    top: 50% !important;
                    transform: translateY(-50%) !important;
                    right: 20px !important;
                }
                </style>
                <!-- Service Sidebar Start -->
                <div class="service-sidebar">
                    <!-- Service Categories List Start -->
                    <div class="service-catagery-list wow fadeInUp">
                        <h3>our services</h3>
                        <ul>
                            <?php
                            // Fetch all active services for sidebar
                            try {
                                $page_sidebar_services_sql = "SELECT services_id, service_name, slug FROM services WHERE status = 'active' and services_id!=$service_id ORDER BY services_id ASC LIMIT 10";
                                $page_sidebar_services = fetchAll($page_sidebar_services_sql);

                                if (!empty($page_sidebar_services)) {
                                    foreach ($page_sidebar_services as $sidebar_service) {
                                        echo '<li><a href="/estheti-hospital/service-details/' . urlencode($sidebar_service['slug']) . '">' . htmlspecialchars($sidebar_service['service_name']) . '</a></li>';
                                    }
                                } else {
                                    echo '<li><a href="#">support groups</a></li>';
                                    echo '<li><a href="#">online services</a></li>';
                                    echo '<li><a href="#">pastoral care</a></li>';
                                    echo '<li><a href="#">sunday worship</a></li>';
                                    echo '<li><a href="#">midweek prayer</a></li>';
                                }
                            } catch (Exception $e) {
                                echo '<li><a href="#">support groups</a></li>';
                                echo '<li><a href="#">online services</a></li>';
                                echo '<li><a href="#">pastoral care</a></li>';
                                echo '<li><a href="#">sunday worship</a></li>';
                                echo '<li><a href="#">midweek prayer</a></li>';
                            }
                            ?>
                        </ul>
                    </div>
                    <!-- Service Categories List End -->


                </div> 
                <!-- Service Sidebar End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Service Single End -->



<!-- ===================== FINAL CTA SECTION START ===================== -->

<style>
    .final-cta-section {
        padding: 100px 0 60px;
        background: linear-gradient(160deg, #fddb53 0%, #3a3737 100%);
        position: relative;
        overflow: hidden;
    }

    .final-cta-section::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(253, 219, 83, 0.1);
        border-radius: 50%;
    }

    .final-cta-section::after {
        content: '';
        position: absolute;
        bottom: -80px;
        left: -50px;
        width: 250px;
        height: 250px;
        border: 30px solid rgba(253, 219, 83, 0.05);
        border-radius: 50%;
    }

    .final-cta-content {
        position: relative;
        z-index: 2;
        background: rgba(255, 255, 255, 0.05);
        /* Simpler glass */
        border-radius: 20px;
        padding: 35px 25px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        text-align: center;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .final-cta-content:hover {
        transform: translateY(-10px);
        box-shadow: 0 40px 80px rgba(0, 0, 0, 0.4), inset 0 2px 0 rgba(255, 255, 255, 0.3);
    }

    .final-cta-title {
        font-size: 36px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 12px;
    }

    .final-cta-title span {
        color: #fddb53;
    }

    .final-cta-text {
        font-size: 15px;
        color: rgba(255, 255, 255, 0.8);
        max-width: 500px;
        margin: 0 auto 30px;
        line-height: 1.5;
    }

    .final-cta-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .btn-yellow-solid {
        background: #fddb53;
        color: #3a3737;
        font-weight: 700;
        padding: 15px 35px;
        border-radius: 50px;
        font-size: 16px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        border: 2px solid #fddb53;
    }

    .btn-yellow-solid:hover {
        background: transparent;
        color: #fddb53;
    }

    .btn-glass-outline {
        background: transparent;
        color: #ffffff;
        font-weight: 700;
        padding: 15px 35px;
        border-radius: 50px;
        font-size: 16px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .btn-glass-outline:hover {
        background: #ffffff;
        color: #3a3737;
        border-color: #ffffff;
    }

    .final-cta-trust {
        font-size: 13px;
        color: rgba(253, 219, 83, 0.8);
        font-weight: 600;
        margin-bottom: 10px;
    }

    .final-cta-phone {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.7);
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .final-cta-phone i {
        color: #fddb53;
        margin-right: 8px;
    }

    .final-cta-wave {
        position: absolute;
        top: -1px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
        z-index: 1;
    }

    .final-cta-wave svg {
        display: block;
        width: calc(100% + 1.3px);
        height: 80px;
    }

  
        
  @media (max-width: 767px) {
    .final-cta-title {
      font-size: 22px !important;
    }

    .final-cta-section {
      padding: 60px 0 40px;
    }

    .final-cta-content {
      padding: 40px 10px !important;
    }

    .final-cta-text {
      font-size: 14px !important;
    }

    .final-cta-wave svg {
      height: 40px;
    }

    .btn-yellow-solid {
      padding: 8px 16px;
      font-size: 14px;
    }

    .btn-glass-outline {
      padding: 8px 16px;
      font-size: 14px;
    }

    .row>* {
        padding: 10px;
    }
  }
    
</style>

<section class="final-cta-section">
    <!-- Top Wave -->
    <div class="final-cta-wave">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path d="M0,40 C360,80 1080,0 1440,40 L1440,0 L0,0 Z" fill="#fff" />
        </svg>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="final-cta-content wow fadeInUp">
                    <h2 class="final-cta-title">Start Your <span>Smile Transformation</span> Today</h2>
                    <p class="final-cta-text">Book your appointment with our expert dentists in Hyderabad and get the
                        best dental care at our Secunderabad and Jubilee Hills clinics.</p>

                    <div class="final-cta-buttons">
                        <a href="/estheti-hospital/contact" class="btn-yellow-solid"><i
                                class="fa-regular fa-calendar-check"></i> Book Appointment</a>
                        <a href="tel:+919581006663" class="btn-glass-outline"><i class="fa-solid fa-phone"></i> Call
                            Now</a>
                    </div>

                    <div class="final-cta-trust">
                        <i class="fa-solid fa-users"></i> Join 25,000+ happy patients who trust us for their dental care
                    </div>

                    <div class="final-cta-phone">
                        <i class="fa-solid fa-phone-volume"></i> 9581006663 | 8341497999
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ===================== FINAL CTA SECTION END ===================== -->

<?php include 'footer.php'; ?>