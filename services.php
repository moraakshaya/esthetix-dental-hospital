<?php include 'header.php'; ?>

    <style>
    .services-page-header {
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
    .services-page-header .page-header-box {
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
    .services-page-header .page-header-box ol {
        justify-content: center !important;
    }

    .services-page-header::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.3) 100%);
        pointer-events: none;
    }

    /* Premium Services Redesign */
    /* Premium Services Redesign - Refined */
    .page-services {
        padding: 100px 0;
        background: #ffffff;
        overflow: hidden;
        position: relative;
    }
    
    .service-card-container {
        margin-bottom: 30px;
    }
    
    .service-item-premium {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 20px;
        text-align: center;
        height: 100%;
        position: relative;
        z-index: 1;
        transition: all 0.4s ease;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        overflow: hidden; /* For full-width image */
    }
    
    .service-item-premium:hover {
        transform: translateY(-10px);
        background: rgba(255, 255, 255, 0.9);
        border-color: #fddb53;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.1);
    }
    
    .service-image-box {
        width: 100%;
        height: 240px;
        overflow: hidden;
        position: relative;
    }
    
    .service-image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .service-item-premium:hover .service-image-box img {
        transform: scale(1.1);
    }
    
    .service-content-premium {
        padding: 25px 25px 15px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .service-content-premium h3 {
        font-size: 21px;
        font-weight: 700;
        color: #3a3737;
        margin-bottom: 15px;
        text-transform: capitalize;
    }
    
    .service-content-premium p {
        font-size: 15px;
        color: #555;
        line-height: 1.6;
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 5;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .know-more-prompt {
        font-size: 13px;
        color: #fddb53;
        margin-bottom: 20px;
        font-style: italic;
        opacity: 0.8;
    }
    
    .service-footer-premium {
        padding: 0 25px 25px;
    }
    
    .learn-more-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fddb53;
        color: #3a3737 !important;
        padding: 12px 28px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        text-decoration: none !important;
    }
    
    .learn-more-btn i {
        font-size: 12px;
        transition: transform 0.3s ease;
    }
    
    .learn-more-btn:hover {
        background: #f8f8f8;
        transform: scale(1.01);
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.25);
    }
    
    .learn-more-btn:hover i {
        transform: translateX(5px);
    }
    
    @media (max-width: 767px) {
        .service-image-box { height: 180px; }
        .service-content-premium h3 { font-size: 20px; }
    }

    /* Mobile Responsiveness for Header */
    @media (max-width: 1024px) {
        .services-page-header {
            height: 60vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }
        .services-page-header .page-header-box h1 {
            font-size: 40px !important;
        }
        .services-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }
    
    @media (max-width: 991px) {
        .services-page-header {
            height: 40vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }
        .services-page-header .page-header-box h1 {
            font-size: 40px !important;
        }
        .services-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 767px) {
        .services-page-header {
            height: 40vh !important;
            clip-path: ellipse(250% 100% at 50% 0%);
            padding: 0 !important;
        }
        .services-page-header .page-header-box h1 {
            font-size: 26px !important;
        }
        .services-page-header .header-description {
            font-size: 14px;
        }
        .services-page-header .page-header-box ol .breadcrumb-item {
            font-size: 12px !important;
        }
    }
    </style>

    <!-- Page Header Start -->
	<div class="page-header services-page-header">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-12">
					<!-- Page Header Box Start -->
					<div class="page-header-box text-center">
						<h1 class="text-anime-style-3" data-cursor="-opaque">Our Services</h1>
						<nav class="wow fadeInUp" style="display: flex; justify-content: center;">
                            <ol class="breadcrumb" style="justify-content: center !important;">
								<li class="breadcrumb-item"><a href="index">home</a></li>
								<li class="breadcrumb-item active" aria-current="page">services</li>
							</ol>
						</nav>
                        <p class="header-description wow fadeInUp" data-wow-delay="0.2s">
                            At Esthetix Dental, we provide a full spectrum of world-class dental solutions designed for all ages. From routine preventive care and painless extractions to advanced implants and specialized orthodontics, our expert team ensures your comfort and long-term oral health.
                        </p>
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Page Header End -->

    <!-- Page Services Start -->
    <div class="page-services">
        <div class="container">
            <?php
            // Fetch services from database
            try {
                $services_sql = "SELECT * FROM services WHERE status = 'active' ORDER BY services_id ASC";
                $services = fetchAll($services_sql);
            } catch (Exception $e) {
                $services = [];
            }
            ?>
            
            <div class="row">
                <?php if (!empty($services)): ?>
                    <?php foreach ($services as $index => $service): ?>
                    <div class="col-lg-4 col-md-6 service-card-container">
                        <!-- Services Item Start -->
                        <div class="service-item-premium wow fadeInUp" data-wow-delay="<?= $index * 0.1 ?>s">
                            <div class="service-image-box">
                                <?php if (!empty($service['image'])): ?>
                                    <img src="/estheti-hospital/<?= htmlspecialchars($service['image']) ?>" alt="<?= htmlspecialchars($service['service_name']) ?>">
                                <?php else: ?>
                                    <img src="/estheti-hospital/images/icon-service-<?= ($index % 4) + 1 ?>.svg" alt="<?= htmlspecialchars($service['service_name']) ?>">
                                <?php endif; ?>
                            </div>
                            <div class="service-content-premium">
                                <h3><?= htmlspecialchars($service['service_name']) ?></h3>
                                <p><?= htmlspecialchars($service['short_desc']) ?></p>
                                <div class="know-more-prompt">... click below learn more to view full details</div>
                            </div>
                            <div class="service-footer-premium">
                                <a href="/estheti-hospital/service-details/<?= urlencode($service['slug']) ?>" class="learn-more-btn">learn more <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                        <!-- Services Item End -->
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default services if no database services -->
                            <div class="icon-box">
                                <img src="images/icon-service-4.svg" alt="">
                            </div>
                            <div class="service-content">
                                <h3>teeth whitening</h3>
                                <p>We are excited to meet you and provide the best dental care.</p>
                            </div>
                            <div class="service-btn">
                                <a href="#" class="redmore-btn">learn more</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Page Services End -->


    <style>

        .service-item-premium {
            background-color: var(--white-color);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.25);
        }

        .service-content-premium h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .service-content-premium p {
            font-size: 14px;
            margin-bottom: 10px;
            font-family: var(--default-font);
        }

        .know-more-prompt {
            font-size: 12px;
            margin-bottom: 10px;
            font-family: var(--default-font);
        }

        .learn-more-btn {
            font-size: 12px;
            font-family: var(--default-font);
            padding: 8px 18px;
        }

        @media (max-width: 767px) {
    .service-item-premium:hover {
        transform: none;
        border-color: transparent !important;
    }

    .service-item-premium:hover .service-image-box img {
        transform: none;
    }
}
    </style>

  

<?php include 'footer.php'; ?>