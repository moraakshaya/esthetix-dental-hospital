<?php
$pageTitle = "About us | Esthetix Dental";
$metaDescription = "Esthetix Dental is a leading multi-specialty dental clinic dedicated to advanced, painless, and personalized care. Our expert dentists specialize in implants, Invisalign, cosmetic dentistry, and smile makeovers using modern technology in Hyderabad. Book an Appointment Today.";
include 'header.php';
?>


<!-- Page Header Start -->
<div class="page-header about-page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box text-center" style="padding-left: 0;">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">About Us</h1>
                    <nav class="wow fadeInUp" style="display: flex; justify-content: center;">
                        <ol class="breadcrumb" style="justify-content: center !important;">
                            <li class="breadcrumb-item"><a href="index">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">about us</li>
                        </ol>
                    </nav>
                    <p class="header-description wow fadeInUp" data-wow-delay="0.2s"
                        style="margin-left: auto; margin-right: auto;">
                        At Esthetix Dental, we believe a beautiful smile reflects confidence and overall well-being.
                        With over 22+ years of expertise and advanced dental technology, our team is dedicated to
                        delivering personalized, high-quality care in a comfortable and patient-focused environment.
                    </p>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->


<style>
    body {
        background-color: #f8f9fa;
    }

    .about-page-header {
        background: linear-gradient(135deg, rgba(17, 17, 17, 0.92) 0%, rgba(17, 17, 17, 0.55) 100%),
            url('images/gallery-imgs/team/team-01.webp') no-repeat center center / cover !important;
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

    .about-page-header .page-header-box ol {
        justify-content: flex-start !important;
    }

    .about-page-header::after {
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
        .about-page-header {
            height: 60vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }

        .about-page-header .page-header-box h1 {
            font-size: 40px !important;
        }

        .about-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 991px) {
        .about-page-header {
            height: 40vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }

        .about-page-header .page-header-box h1 {
            font-size: 40px !important;
        }

        .about-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 767px) {
        .about-page-header {
            height: 40vh !important;
            clip-path: ellipse(250% 100% at 50% 0%);
            padding: 0 !important;
        }

        .about-page-header .page-header-box h1 {
            font-size: 26px !important;
        }

        .about-page-header .header-description {
            font-size: 14px;
        }

        .about-page-header .page-header-box ol .breadcrumb-item {
            font-size: 12px !important;
        }
    }
</style>

<!-- About Us Section Start -->
<div class="about-us page-about-us">
    <div class="container">
        <div class="row align-items-stretch about-flex-row">
            <div class="col-lg-6 about-img-col">
                <!-- About Image Start -->
                <div class="about-image">
                    <div class="about-img-design-bg"></div>
                    <div class="about-img">
                        <figure class="image-anime reveal">
                            <img src="images/gallery-imgs/clinic/clinic-05.webp"
                                alt="Esthetix Dental clinic Hyderabad interior">
                        </figure>
                    </div>
                </div>
                <!-- About Image End -->
            </div>
            <div class="col-lg-6 about-text-col">
                <!-- About Us Content Start -->
                <div class="about-us-content">
                    <!-- Section Title Start -->
                    <div class="section-title about-mobile-section-title">
                        <h3 class="wow fadeInUp">who we are</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Transforming Smiles, Enriching Lives</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">At Esthetix Dental, we are a team driven by
                            passion, precision, and a genuine commitment to transforming smiles and enriching lives.
                            With over two decades of experience, we have earned the trust of countless patients by
                            delivering high-quality, personalized dental care.</p>
                        <p class="wow fadeInUp" data-wow-delay="0.3s">By combining advanced technology with a
                            patient-focused approach, we provide comfortable, effective treatments designed to improve
                            both oral health and confidence — helping every patient achieve a healthy, beautiful smile.
                        </p>
                    </div>
                    <!-- Section Title End -->
                </div>
                <!-- About Us Content End -->
            </div>
        </div>
    </div>
</div>

<!-- About Us Section End -->
<style>
    .about-us.page-about-us {
        padding: 100px 0;
        background: #f8f9fa;
        /* border: 2px solid black; */
    }

    .about-us.page-about-us .about-image {
        position: relative;
        margin-right: 40px;
        height: 100%;
    }

    .about-img-design-bg {
        position: absolute;
        top: 40px;
        left: 0;
        width: 95%;
        height: 95%;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        border-radius: 40px;
        z-index: 1;
        transform: rotate(-3deg);
    }

    .about-us.page-about-us .about-img {
        position: relative;
        z-index: 2;
        height: 100%;
    }

    .about-us.page-about-us .about-img figure {
        height: 100%;
        margin: 0;
        display: block;
        width: 100%;
    }

    .about-us.page-about-us .about-img img {
        border-radius: 40px;
        /* box-shadow: 0 20px 50px rgba(0,0,0,0.05); */
        height: 100%;
        width: 100%;
        object-fit: cover;
    }

    .about-us.page-about-us .about-us-content {
        padding-left: 20px;
    }

    .about-us.page-about-us .section-title h3 {
        color: #3a3737;
        font-size: 20px !important;
        padding-left: 0px;
    }

    .about-us.page-about-us .section-title h2 {
        color: #3a3737;
        font-size: 28px !important;
    }

    .about-us.page-about-us .section-title p {
        font-size: 16px !important;
        margin-top: 10px;
    }

    @media (max-width: 768px) {

        .about-us.page-about-us .section-title h2 {
            color: #3a3737;
            font-size: 20px !important;
            margin-bottom: 10px;
        }

        .about-us.page-about-us .section-title p {
            font-size: 14px !important;
            margin-top: 10px;
        }

        .about-us.page-about-us .section-title h3 {
            padding-left: 0px;
            font-size: 14px !important;
        }
    }

    @media (max-width: 991px) {
        .about-flex-row {
            display: flex;
            flex-direction: column;
        }

        .about-img-col,
        .about-text-col,
        .about-mobile-section-title {
            display: contents;
        }

        .about-mobile-section-title h3 {
            order: 1;
        }

        .about-mobile-section-title h2 {
            order: 2;
        }

        .about-img-col .about-image {
            order: 3;
            margin-bottom: 40px !important;
            margin-right: 0;
            height: 400px;
        }

        .about-mobile-section-title p {
            order: 4;
        }

        .about-us.page-about-us .about-us-content {
            padding-left: 0;
            display: contents;
            /* Ensure the wrapper doesn't interfere */
        }
    }

    @media (max-width: 768px) {
        .about-flex-row {
            padding-left: 10px;
        }

        .about-us.page-about-us {
            padding: 50px 0 0;
        }
    }
</style>

<!-- Vision Mission Diagram Section Start -->
<div class="vision-mission-diagram">
    <div class="container">
        <div class="diagram-wrapper">

            <!-- Vision Pill (Left) -->
            <div class="pill-item pill-left wow fadeInLeft" data-wow-delay="0.2s">
                <div class="pill-content">
                    <span class="pill-label">OUR VISION</span>
                    <p class="pill-para">To become a <strong>trusted dental clinic in Hyderabad</strong> by offering
                        consistent,
                        <strong>affordable</strong>, and <strong>high-quality dental treatments</strong> that help
                        people achieve <strong>healthy</strong> and <strong>confident
                            smiles</strong>.
                    </p>
                </div>
            </div>

            <!-- Central Hub -->
            <div class="hub-container wow zoomIn" data-wow-delay="0.4s">
                <div class="hub-circle">
                    <div class="hub-content">
                        <span class="hub-title">ESTHETIX</span>
                        <span class="hub-subtitle">DENTAL</span>
                        <p class="core-values">CORE VALUES</p>
                    </div>
                </div>

                <!-- Curved Arrows -->
                <!-- <div class="arrow-container">
                        <svg class="diagram-arrow top-path" viewBox="0 0 200 100">
                            <path d="M 0,50 Q 100,-50 200,50" fill="none" class="path-line" />
                            <polygon points="195,45 205,50 195,55" class="arrow-head" />
                        </svg>
                        <svg class="diagram-arrow bottom-path" viewBox="0 0 200 100">
                            <path d="M 200,50 Q 100,150 0,50" fill="none" class="path-line" />
                            <polygon points="5,55 -5,50 5,45" class="arrow-head" />
                        </svg>
                    </div> -->
            </div>

            <!-- Mission Pill (Right) -->
            <div class="pill-item pill-right wow fadeInRight" data-wow-delay="0.6s">
                <div class="pill-content">
                    <span class="pill-label">OUR MISSION</span>
                    <p class="pill-para">To provide <strong>quality dental care</strong> using <strong>modern
                            technology</strong> with a focus on <strong>patient
                            comfort</strong> and <strong>safety</strong>. We aim to help every patient maintain
                        <strong>good oral health</strong> with reliable and
                        <strong>effective treatments</strong>.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Vision Mission Diagram Section End -->


<style>
    .vision-mission-diagram {
        padding: 100px 0;
        background: #f8f9fa;
        overflow: hidden;
        /* border: 2px solid black; */
    }

    .diagram-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0;
        position: relative;
        max-width: 1200px;
        margin: 0 auto;
    }

    .pill-item {
        width: 40%;
        position: relative;
        z-index: 2;
    }

    .pill-content {
        background: #f8f9fa;
        padding: 40px 60px;
        /* box-shadow: 0 15px 40px rgba(0,0,0,0.05); */
        position: relative;
        transition: all 0.4s ease;
    }

    .pill-left .pill-content {
        border-radius: 100px 0 0 100px;
        border: 2px solid #fddb53;
        border-right: none;
        text-align: left;
        position: absolute;
        transform: translate(-50%, -50%);
        left: 60%;
        width: 100%;
    }

    .pill-right .pill-content {
        border-radius: 0 100px 100px 0;
        border: 2px solid var(--primary-color);
        border-left: none;
        text-align: left;
        position: absolute;
        transform: translate(-50%, -50%);
        right: -40%;
        width: 100%;
    }

    .pill-label {
        display: inline-block;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 2px;
        margin-bottom: 12px;
        position: relative;
    }

    .pill-label::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 40px;
        height: 3px;
        background: currentColor;
        border-radius: 10px;
    }

    .pill-left .pill-label {
        color: #fddb53;
    }

    .pill-right .pill-label {
        color: var(--primary-color);
    }

    .pill-para {
        font-size: 15px;
        line-height: 1.6;
        color: #555;
        margin: 0;
    }

    .hub-container {
        width: 20%;
        position: relative;
        display: flex;
        justify-content: center;
        z-index: 3;
    }

    .hub-circle {
        width: 250px;
        height: 250px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        /* The split border effect: Yellow Top, Dark Bottom */
        background: linear-gradient(to bottom, #fddb53 50%, #1a1a1a 50%);
        box-shadow:
            0 25px 50px rgba(0, 0, 0, 0.25),
            0 10px 10px rgba(0, 0, 0, 0.1);
        padding: 12px;
        transition: transform 0.3s ease;
    }

    .hub-circle::before {
        content: '';
        position: absolute;
        inset: 12px;
        background: radial-gradient(circle at 35% 35%, #ffffff 0%, #f2f2f2 100%);
        border-radius: 50%;
        z-index: 1;
        box-shadow:
            inset 0 3px 8px rgba(0, 0, 0, 0.1),
            0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .hub-circle:hover {
        transform: scale(1.05) rotate(5deg);
    }

    .hub-content {
        text-align: center;
        position: relative;
        z-index: 2;
    }

    .hub-title {
        display: block;
        font-size: 20px;
        font-weight: 900;
        color: var(--primary-color);
        line-height: 1;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .hub-subtitle {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #fddb53;
        letter-spacing: 3px;
        margin-top: 4px;
    }

    .core-values {
        font-size: 12px;
        font-weight: 600;
        color: var(--primary-color);
    }


    .arrow-container {
        position: absolute;
        width: 500px;
        height: 300px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        pointer-events: none;
        z-index: 1;
    }

    .diagram-arrow {
        position: absolute;
        width: 100%;
        height: 100%;
    }

    .path-line {
        stroke-width: 2;
        stroke-dasharray: 1000;
        stroke-dashoffset: 1000;
        animation: drawPath 2s forwards ease-in-out;
    }

    .top-path .path-line {
        stroke: #fddb53;
    }

    .bottom-path .path-line {
        stroke: var(--primary-color);
    }

    .arrow-head {
        opacity: 0;
        animation: fadeIn 0.5s 1.5s forwards;
    }

    .top-path .arrow-head {
        fill: #fddb53;
    }

    .bottom-path .arrow-head {
        fill: var(--primary-color);
    }

    @keyframes drawPath {
        to {
            stroke-dashoffset: 0;
        }
    }

    @keyframes fadeIn {
        to {
            opacity: 1;
        }
    }

    @media (max-width: 991px) {
        .diagram-wrapper {
            flex-direction: column;
            gap: 0px;
        }

        .pill-item {
            width: 100%;
            position: relative;
            display: block;
        }

        .pill-left {
            order: 1;
            position: relative;
            top: 50px;
        }

        .hub-container {
            width: 100%;
            order: 2;
            margin: 0px 0;
        }

        .pill-right {
            order: 3;
            position: relative;
            bottom: 30px;
            height: auto;
        }

        .pill-left .pill-content,
        .pill-right .pill-content {
            border-radius: 50%;
            border: 2px solid #ddd;
            text-align: center;
            position: relative;
            transform: none;
            left: auto;
            right: auto;
            width: 100%;
            padding: 30px 20px;
        }

        .pill-left .pill-content {
            border-color: #fddb53;
            border-right: 2px solid #fddb53;
            /* Override the desktop border-right: none */
            padding: 30px 20px 60px 20px;
        }

        .pill-right .pill-content {
            border-color: var(--primary-color);
            border-left: 2px solid var(--primary-color);
            /* Override the desktop border-left: none */
            padding: 30px 30px 30px 30px;
        }

        .pill-para {
            font-size: 12px;
        }

        .pill-label {
            font-size: 14px;
        }

        .hub-circle {
            width: 120px;
            height: 120px;
            padding: 8px;
        }

        .hub-circle::before {
            inset: 8px;
        }

        .hub-title {
            font-size: 14px;
        }

        .hub-subtitle {
            font-size: 8px;
            letter-spacing: 2px;
        }

        .arrow-container {
            display: none;
        }

        .core-values {
            font-size: 10px;
            margin-bottom: 0px;
        }
    }

    @media (max-width: 768px) {
        .vision-mission-diagram {
            padding: 0px 0 0;
        }
    }
</style>


<!-- Why Choose Us Section Start -->
<div class="why-choose-us">
    <div class="container">
        <div class="section-title why-choose-us-title text-center">
            <h2 class="wow fadeInUp">why choose us</h2>
            <!-- <h2 class="text-anime-style-3 " data-cursor="-opaque">At Esthetix Dental, we provide better care, comfort, and results.</h2> -->
            <p class="wow fadeInUp" data-wow-delay="0.2s">We focus on quality care, patient comfort, and long-term
                results — making us a trusted choice for dental care.</p>
        </div>

        <div class="swiper why-choose-swiper">
            <div class="swiper-wrapper">
                <!-- Card 1 -->
                <div class="swiper-slide col-lg-4 col-md-6 mb-4">
                    <div class="choose-card wow fadeInUp" data-wow-delay="0.1s">
                        <div class="card-tab">
                            <span class="tab-text">WHY CHOOSE 01</span>
                        </div>
                        <div class="card-content">
                            <h4>Modern Equipment & Techniques</h4>
                            <p>We use advanced dental technology for accurate diagnosis and better treatment results.
                            </p>
                        </div>
                        <div class="card-footer-icon">
                            <i class="fas fa-microscope"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="swiper-slide col-lg-4 col-md-6 mb-4">
                    <div class="choose-card wow fadeInUp" data-wow-delay="0.2s">
                        <div class="card-tab">
                            <span class="tab-text">WHY CHOOSE 02</span>
                        </div>
                        <div class="card-content">
                            <h4>Comfortable & Painless Care</h4>
                            <p>We focus on reducing pain and fear, making your dental visit smooth and stress-free.</p>
                        </div>
                        <div class="card-footer-icon">
                            <i class="fas fa-smile-beam"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="swiper-slide col-lg-4 col-md-6 mb-4">
                    <div class="choose-card wow fadeInUp" data-wow-delay="0.3s">
                        <div class="card-tab">
                            <span class="tab-text">WHY CHOOSE 03</span>
                        </div>
                        <div class="card-content">
                            <h4>High Hygiene Standards</h4>
                            <p>We follow strict sterilization methods to ensure a safe and clean environment.</p>
                        </div>
                        <div class="card-footer-icon">
                            <i class="fas fa-hand-sparkles"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="swiper-slide col-lg-4 col-md-6 mb-4">
                    <div class="choose-card wow fadeInUp" data-wow-delay="0.4s">
                        <div class="card-tab">
                            <span class="tab-text">WHY CHOOSE 04</span>
                        </div>
                        <div class="card-content">
                            <h4>Clear Explanation Before Treatment</h4>
                            <p>We explain the problem, treatment options, and cost clearly so you can decide with
                                confidence.</p>
                        </div>
                        <div class="card-footer-icon">
                            <i class="fas fa-comment-medical"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="swiper-slide col-lg-4 col-md-6 mb-4">
                    <div class="choose-card wow fadeInUp" data-wow-delay="0.5s">
                        <div class="card-tab">
                            <span class="tab-text">WHY CHOOSE 05</span>
                        </div>
                        <div class="card-content">
                            <h4>Less Waiting Time</h4>
                            <p>We respect your time with proper scheduling and quick service.</p>
                        </div>
                        <div class="card-footer-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="swiper-slide col-lg-4 col-md-12 mb-4">
                    <div class="choose-card wow fadeInUp" data-wow-delay="0.6s">
                        <div class="card-tab">
                            <span class="tab-text">WHY CHOOSE 06</span>
                        </div>
                        <div class="card-content">
                            <h4>Transparent & Affordable Pricing</h4>
                            <p>No hidden costs — quality dental care at fair and clear prices.</p>
                        </div>
                        <div class="card-footer-icon">
                            <i class="fas fa-tags"></i>
                        </div>
                    </div>
                </div>

            </div>
            <!-- Add Pagination -->
            <div class="swiper-pagination why-choose-pagination"></div>
        </div>
    </div>
</div>


    <style>
        .why-choose-us {
            padding: 100px 0;
            background: #f8f9fa;
            /* Slightly darker than light grey to make white cards pop */
        }

        .why-choose-us .section-title {
            margin-bottom: 60px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .why-choose-us .section-title h2 {
            font-size: 28px;
            margin-bottom: 20px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .why-choose-us .section-title p {
            font-size: 16px;
            color: #666;
            margin-top: 0;
        }

        @media (max-width: 768px) {
            .why-choose-us .section-title h2 {
                font-size: 20px !important;
                margin-bottom: 10px;
            }

            .why-choose-us .section-title p {
                font-size: 14px;
            }
        }

        .choose-card {
            background: #fff;
            border-radius: 0 0 50px 50px;
            position: relative;
            padding: 60px 30px 40px;
            text-align: center;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid #eee;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .choose-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--accent-color);
            opacity: 0.1;
        }

        .choose-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: var(--accent-color);
        }

        .card-tab {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--accent-color);
            padding: 8px 30px;
            border-radius: 0 0 0 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .tab-text {
            font-size: 14px;
            font-weight: 800;
            color: #1a1a1a;
            letter-spacing: 1px;
        }

        .card-content h4 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1a1a1a;
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-content p {
            font-size: 15px;
            line-height: 1.6;
            color: #666;
            margin-bottom: 0;
        }

        .card-footer-icon {
            margin-top: 30px;
            font-size: 24px;
            color: #111;
            opacity: 0.6;
            transition: all 0.3s ease;
        }

        .choose-card:hover .card-footer-icon {
            opacity: 1;
            transform: scale(1.2);
            color: var(--accent-color);
        }

        /* Why Choose Swiper Custom Styles */
        .why-choose-swiper {
            padding-bottom: 50px !important;
            overflow: visible !important;
        }

        .why-choose-swiper .swiper-slide {
            height: auto;
            display: flex;
        }

        .why-choose-pagination {
            position: absolute;
            bottom: 0 !important;
        }

        .why-choose-pagination .swiper-pagination-bullet {
            width: 10px;
            height: 10px;
            background: #ccc;
            opacity: 1;
            transition: all 0.3s ease;
        }

        .why-choose-pagination .swiper-pagination-bullet-active {
            background: #fddb53;
            width: 25px;
            border-radius: 5px;
        }


        @media (min-width: 992px) {
            .why-choose-swiper .swiper-wrapper {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr);
                gap: 30px;
            }

            .why-choose-swiper .swiper-slide {
                width: 100% !important;
            }

            .why-choose-pagination {
                display: none !important;
            }
        }

        /* Hide pagination ONLY on desktop */
        @media (min-width: 992px) {
            .why-choose-pagination {
                display: none !important;
            }
        }

        /* Show pagination on mobile */
        @media (max-width: 991px) {
            .why-choose-pagination {
                display: block !important;
                position: relative;
                margin-top: 20px;
                text-align: center;
            }
        }


        @media (max-width: 991px) {
            .why-choose-us {
                padding: 50px 0 30px;
            }

            .choose-card {
                margin-bottom: 10px;
            }

            .why-choose-us .section-title {
                margin-bottom: 30px;
            }

            .why-choose-us-title h3 {
                font-size: 22px;
            }

            .why-choose-us-title p {
                font-size: 14px;
                margin-top: 0px;
            }
        }
    </style>

    <!-- Our Journey Section Start -->
    <div class="our-journey">
        <div class="container">
            <div class="section-title our-journey-title text-center">
                <h3 class="wow fadeInUp">our journey</h3>
                <h2 class="text-anime-style-3" data-cursor="-opaque">Milestones of Care & Excellence</h2>
            </div>

            <div class="timeline-wrapper">
                <!-- Timeline Line -->
                <div class="timeline-line"></div>

                <!-- Milestone 1 -->
                <div class="milestone-item odd milestone-gsap-anim">
                    <div class="milestone-img">
                        <img src="images/gallery-imgs/clinic/clinic-05.webp" alt="Our Journey - Beginning">
                    </div>
                    <div class="milestone-marker">
                        <div class="marker-dot"></div>
                    </div>
                    <div class="milestone-content">
                        <span class="milestone-label">BEGINNING</span>
                        <h4>Vision for Comfort</h4>
                        <p>Started with a vision to offer better and more comfortable dental care, focusing on patient
                            trust from day one.</p>
                    </div>
                </div>

                <!-- Milestone 2 -->
                <div class="milestone-item even milestone-gsap-anim">
                    <div class="milestone-content">
                        <span class="milestone-label">GROWTH</span>
                        <h4>Expanding Horizons</h4>
                        <p>Expanded our services, added advanced technology, and continuously improved the patient
                            experience through innovation.</p>
                    </div>
                    <div class="milestone-marker">
                        <div class="marker-dot"></div>
                    </div>
                    <div class="milestone-img">
                        <img src="images/gallery-imgs/clinic/clinic-07.jpeg" alt="Our Journey - Growth">
                    </div>
                </div>

                <!-- Milestone 3 -->
                <div class="milestone-item odd milestone-gsap-anim">
                    <div class="milestone-img">
                        <img src="images/gallery-imgs/team/team-01.webp" alt="Our Journey - Expertise">
                    </div>
                    <div class="milestone-marker">
                        <div class="marker-dot"></div>
                    </div>
                    <div class="milestone-content">
                        <span class="milestone-label">EXPERTISE</span>
                        <h4>A Skilled Team</h4>
                        <p>Built a team of highly skilled doctors and trained staff dedicated to providing the best
                            dental treatments in Hyderabad.</p>
                    </div>
                </div>

                <!-- Milestone 4 -->
                <div class="milestone-item even milestone-gsap-anim">
                    <div class="milestone-content">
                        <span class="milestone-label highlight">TODAY</span>
                        <h4>Trusted by Thousands</h4>
                        <p>Trusted by thousands of patients for quality, safe, and modern dental treatments, continuing
                            our legacy of excellence.</p>
                    </div>
                    <div class="milestone-marker">
                        <div class="marker-dot"></div>
                    </div>
                    <div class="milestone-img">
                        <img src="images/gallery-imgs/team/team-02.jpeg" alt="Our Journey - Today">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .our-journey {
            padding: 100px 0;
            background: #f8f9fa;
            overflow: hidden;
        }

        .timeline-wrapper {
            position: relative;
            max-width: 1100px;
            margin: 130px auto 0;
            padding: 0;
        }

        .timeline-line {
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to top, #fddb53 0%, #1a1a1a 100%);
            transform: translateX(-50%);
            opacity: 0.8;
        }

        .milestone-item {
            display: grid;
            grid-template-columns: 1fr 60px 1fr;
            align-items: center;
            width: 100%;
            margin-bottom: 80px;
            position: relative;
        }

        .milestone-item:last-child {
            margin-bottom: 0;
        }

        .milestone-content {
            width: 100%;
            max-width: 450px;
            justify-self: center;
            padding: 40px;
            background: linear-gradient(135deg, rgba(253, 219, 83, 0.15) 0%, rgba(253, 219, 83, 0.05) 100%);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(253, 219, 83, 0.3);
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05), inset 0 2px 0 rgba(255, 255, 255, 0.8), inset 2px 0 0 rgba(255, 255, 255, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .milestone-content::before {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 100px;
            height: 100px;
            background: rgba(253, 219, 83, 0.4);
            filter: blur(40px);
            z-index: 0;
        }

        .milestone-content>* {
            position: relative;
            z-index: 1;
        }

        .milestone-item:hover .milestone-content {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1), inset 0 2px 0 rgba(255, 255, 255, 0.9), inset 2px 0 0 rgba(255, 255, 255, 0.5);
        }

        .milestone-img {
            width: 100%;
            max-width: 420px;
            height: 280px;
            justify-self: center;
            aspect-ratio: 1 / 1;
            border-radius: 60px 20px 60px 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15), inset 0 0 0 10px rgba(255, 255, 255, 0.7), inset 0 0 20px rgba(253, 219, 83, 0.5);
            border: 4px solid #fddb53;
            position: relative;
            background: linear-gradient(135deg, #fddb53 0%, #1a1a1a 100%) border-box;
        }

        .milestone-img::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.4), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 40px 10px 60px 10px;
            /* border-radius: 50%; */
            z-index: 10;
            pointer-events: none;
        }

        .milestone-item:hover .milestone-img::after {
            opacity: 1;
        }

        .milestone-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .milestone-item:hover .milestone-img img {
            transform: scale(1.15);
        }

        .milestone-marker {
            grid-column: 2;
            width: 100%;
            display: flex;
            justify-content: center;
            position: relative;
            z-index: 5;
        }

        .marker-dot {
            width: 20px;
            height: 20px;
            background: #fff;
            border: 6px solid var(--accent-color);
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(253, 219, 83, 0.7);
            transition: all 0.4s ease;
        }

        .milestone-label {
            display: inline-block;
            padding: 5px 15px;
            background: #eee;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 800;
            color: #666;
            margin-bottom: 20px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .milestone-label.highlight {
            background: var(--accent-color);
            color: #1a1a1a;
            box-shadow: 0 4px 10px rgba(253, 219, 83, 0.4);
        }

        .milestone-content h4 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 15px;
            color: var(--primary-color);
            letter-spacing: -0.5px;
        }

        .milestone-content p {
            font-size: 16px;
            line-height: 1.7;
            color: #555;
            margin: 0;
        }

        /* True Alternation Styling */
        .milestone-item.odd .milestone-content {
            text-align: left;
        }

        .milestone-item.even .milestone-content {
            text-align: right;
        }

        .milestone-item.even .milestone-content {
            order: -1;
            /* For Milestone 2 & 4, content comes before marker/image */
            /* Removed Small Arrow indicators on content boxes */
        }

        /* Mobile Responsive Fixes */
        @media (max-width: 991px) {
            .timeline-line {
                left: 20px;
                transform: none;
            }

            .milestone-item {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                padding-left: 60px;
                margin-bottom: 50px;
                grid-template-columns: none;
                /* Disable desktop grid */
            }

            .milestone-img {
                display: none !important;
                /* Remove images on mobile as requested */
            }

            .milestone-content {
                width: 100%;
                max-width: 100%;
                text-align: left !important;
                padding: 25px 20px;
                border-radius: 20px;
                justify-self: start;
            }

            .milestone-marker {
                position: absolute;
                left: -10px;
                /* Align with the 20px left line */
                top: 30px;
                width: 60px;
                z-index: 5;
                justify-self: start;
            }

            .marker-dot {
                width: 18px;
                height: 18px;
                border-width: 3px;
            }
        }

        @media (max-width: 768px) {
            .our-journey {
                padding: 100px 0px 0px;
            }

            .section-title .our-journey-title .text-center {
                margin-bottom: 0px !important;
            }

            .our-journey-title h3 {
                font-size: 16px;
                padding-left: 0px;
            }

            div.split-line {
                font-size: 22px;
            }

            .timeline-wrapper {
                margin: 50px auto 0;
            }

            .milestone-label {
                font-size: 10px;
                margin-bottom: 10px;
                padding: 0px 12px;
            }

            .milestone-content h4 {
                font-size: 18px;
                font-weight: 600;
                margin-bottom: 10px;
                font-family: var(--font-body);
            }

            .milestone-content p {
                font-size: 14px;
            }
        }
    </style>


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
                font-size: 32px;
            }

            .final-cta-content {
                padding: 40px 20px;
            }

            .final-cta-wave svg {
                height: 40px;
            }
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
        }
    </style>

    <section class="final-cta-section">
        <!-- Top Wave -->
        <div class="final-cta-wave">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none">
                <path d="M0,40 C360,80 1080,0 1440,40 L1440,0 L0,0 Z" fill="#f8f8f8" />
            </svg>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="final-cta-content wow fadeInUp">
                        <h2 class="final-cta-title">Start Your <span>Smile Transformation</span> Today</h2>
                        <p class="final-cta-text">Book your appointment with our expert dentists in Hyderabad and get
                            the best dental care at our Secunderabad and Jubilee Hills clinics.</p>

                        <div class="final-cta-buttons">
                            <a href="contact.php" class="btn-yellow-solid"><i class="fa-regular fa-calendar-check"></i>
                                Book Appointment</a>
                            <a href="tel:+919581006663" class="btn-glass-outline"><i class="fa-solid fa-phone"></i> Call
                                Now</a>
                        </div>

                        <div class="final-cta-trust">
                            <i class="fa-solid fa-users"></i> Join 25,000+ happy patients who trust us for their dental
                            care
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

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);

                // Animate the timeline line extending downwards
                gsap.fromTo('.timeline-line',
                    { scaleY: 0, transformOrigin: 'top center' },
                    {
                        scaleY: 1,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: '.timeline-wrapper',
                            start: 'top 50%',
                            end: 'bottom 60%',
                            scrub: true
                        }
                    }
                );

                // Animate each milestone item with a 3D effect
                const milestones = gsap.utils.toArray('.milestone-gsap-anim');
                milestones.forEach((item) => {
                    const elementsToAnimate = item.querySelectorAll('.milestone-img, .milestone-marker, .milestone-content');

                    // Set initial 3D state
                    gsap.set(elementsToAnimate, {
                        y: 150,
                        opacity: 0,
                        rotateX: 45,
                        transformPerspective: 1000
                    });

                    // Animate using ScrollTrigger with scrub
                    gsap.to(elementsToAnimate, {
                        y: 0,
                        opacity: 1,
                        rotateX: 0,
                        stagger: 0.15, // Animate parts slightly offset for dynamic feel
                        ease: "power2.out",
                        scrollTrigger: {
                            trigger: item,
                            start: 'top 95%',
                            end: 'top 40%',
                            scrub: 1
                        }
                    });
                });
            }

            /* Why Choose Swiper Initialization */
            let whyChooseSwiper;

            function initWhyChooseSwiper() {
                if (window.innerWidth < 992) {
                    if (!whyChooseSwiper) {
                        whyChooseSwiper = new Swiper('.why-choose-swiper', {
                            slidesPerView: 1,
                            spaceBetween: 20,
                            loop: true,
                            speed: 1000,
                            autoplay: {
                                delay: 4000,
                                disableOnInteraction: false,
                            },
                            pagination: {
                                el: '.why-choose-pagination',
                                clickable: true,
                            }
                        });
                    }
                } else {
                    // Destroy swiper on desktop
                    if (whyChooseSwiper) {
                        whyChooseSwiper.destroy(true, true);
                        whyChooseSwiper = undefined;
                    }
                }
            }

            // Init on load
            initWhyChooseSwiper();

            // Re-check on resize
            window.addEventListener('resize', initWhyChooseSwiper);
        });
    </script>

    <?php include 'footer.php'; ?>