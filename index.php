<?php

$pageTitle = "Best Dental Hospital in Secunderabad, Jubilee Hills, Hyderabad | Esthetix Dental";
$metaDescription = "Esthetix Dental is the best dental hospital in West Marredpally, Secunderabad, Jubilee Hills, and Hyderabad, offering advanced treatments including dental implants, Invisalign, smile designing, and cosmetic dentistry. Experience expert care, modern technology, and personalized treatment for a healthy, confident smile. Book an Appointment Today.";

include('header.php');

// Fetch sliders from database
try {
  $sliders_sql = "SELECT * FROM sliders WHERE status = 'active' ORDER BY display_order ASC, slider_id ASC";
  $sliders = fetchAll($sliders_sql);
} catch (Exception $e) {
  $sliders = [];
}

// Function to get the uploaded slide image or fallback to default
function getSlideImage($num, $default)
{
  $dir = __DIR__ . '/uploads/hero-slider/';
  $files = glob($dir . "slide{$num}.*");
  if ($files && file_exists($files[0])) {
    $file = $files[0];
    $mtime = filemtime($file); // last modified timestamp
    return 'uploads/hero-slider/' . basename($file) . '?v=' . $mtime;
  } else {
    return $default . '?v=' . time(); // add version to default too
  }
}
?>

<!-- Hero Section Start -->
<section class="esthetix-hero">
  <!-- Background Image with Overlay -->
  <div class="esthetix-hero-bg" style="background-image: url('images/gallery-imgs/team/team-03.webp');">
  </div>
  <div class="esthetix-hero-overlay"></div>

  <!-- Decorative Shapes -->
  <!-- <div class="esthetix-hero-shape esthetix-hero-shape-1"></div>
  <div class="esthetix-hero-shape esthetix-hero-shape-2"></div> -->

  <div class="container esthetix-hero-container">
    <div class="row align-items-center">
      <!-- LEFT SIDE: Text Content -->
      <div class="col-lg-6 col-md-12">
        <div class="esthetix-hero-content">
          <!-- Tag -->
          <div class="esthetix-hero-tag wow fadeInUp" data-wow-delay="0.1s">
            <span class="esthetix-tag-dot"></span>
            Trusted Dental Care in Hyderabad
          </div>

          <!-- Heading -->
          <h1 class="esthetix-hero-heading wow fadeInUp" data-wow-delay="0.2s">
            Your Perfect <span class="esthetix-hero-highlight">Smile</span>
            Starts Here
          </h1>

          <!-- Subtitle -->
          <p class="esthetix-hero-subtitle wow fadeInUp" data-wow-delay="0.35s">
            At Esthetix Dental, we combine cutting-edge technology with compassionate care to deliver world-class dental
            treatments — from implants and Invisalign to complete smile makeovers.
          </p>

          <!-- Stats Row -->
          <div class="esthetix-hero-stats wow fadeInUp" data-wow-delay="0.45s">
            <div class="esthetix-hero-stat">
              <span class="esthetix-stat-value">24+</span>
              <span class="esthetix-stat-label">Years Experience</span>
            </div>
            <div class="esthetix-hero-stat-divider"></div>
            <div class="esthetix-hero-stat">
              <span class="esthetix-stat-value">25K+</span>
              <span class="esthetix-stat-label">Happy Patients</span>
            </div>
            <div class="esthetix-hero-stat-divider"></div>
            <div class="esthetix-hero-stat">
              <span class="esthetix-stat-value">2</span>
              <span class="esthetix-stat-label">Clinics</span>
            </div>
          </div>

          <!-- Buttons -->
          <div class="esthetix-hero-btns wow fadeInUp" data-wow-delay="0.55s">
            <a href="appointment" class="esthetix-btn-primary">
              <i class="fa-solid fa-calendar-check"></i>
              Book Appointment
            </a>
            <a href="about" class="esthetix-btn-secondary">
              Discover More
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- RIGHT SIDE: Image -->
      <div class="col-lg-6 col-md-12">
        <div class="esthetix-hero-image-wrapper wow fadeInRight" data-wow-delay="0.3s">
          <!-- Floating badge -->
          <div class="esthetix-hero-badge">
            <div class="esthetix-badge-icon">
              <i class="fa-solid fa-tooth"></i>
            </div>
            <div class="esthetix-badge-text">
              <span class="esthetix-badge-title">Pain-Free</span>
              <span class="esthetix-badge-sub">Advanced Care</span>
            </div>
          </div>

          <!-- Doctor Image -->
          <div class="esthetix-hero-img-frame">
            <img src="images/gallery-imgs/clinic/clinic-05.webp" alt="Expert Dental Care at Esthetix"
              class="esthetix-hero-img">
          </div>

          <!-- Floating Cards -->
          <div class="esthetix-hero-float-card esthetix-float-card-bottom">
            <i class="fa-solid fa-star esthetix-star-icon"></i>
            <div>
              <p class="esthetix-float-title">Highest Rated</p>
              <p class="esthetix-float-sub">Dental Clinic in Hyderabad</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bottom Wave -->
  <div class="esthetix-hero-wave">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none">
      <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#ffffff" />
    </svg>
  </div>
</section>
<!-- Hero Section End -->


<!-- Hero Section CSS -->
<style>
  /* ===== ESTHETIX HERO SECTION ===== */
  .esthetix-hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    padding: 120px 0 100px;
  }

  .esthetix-hero-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    transform: scale(1.05);
    transition: transform 8s ease;
  }

  .esthetix-hero:hover .esthetix-hero-bg {
    transform: scale(1.0);
  }

  .esthetix-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg,
        rgba(58, 55, 55, 0.92) 0%,
        rgba(58, 55, 55, 0.78) 50%,
        rgba(58, 55, 55, 0.55) 100%);
    z-index: 1;
  }

  /* Decorative shapes */
  .esthetix-hero-shape {
    position: absolute;
    border-radius: 50%;
    z-index: 1;
    opacity: 0.07;
  }

  .esthetix-hero-shape-1 {
    width: 500px;
    height: 500px;
    background: #fddb53;
    top: -150px;
    right: -100px;
  }

  .esthetix-hero-shape-2 {
    width: 300px;
    height: 300px;
    background: #fddb53;
    bottom: -80px;
    left: -80px;
  }

  .esthetix-hero-container {
    position: relative;
    z-index: 2;
  }

  /* ---- LEFT CONTENT ---- */
  .esthetix-hero-content {
    padding-right: 30px;
    padding-top: 50px;
  }

  .esthetix-hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(253, 219, 83, 0.15);
    border: 1px solid rgba(253, 219, 83, 0.4);
    color: #fddb53;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.5px;
    padding: 8px 18px;
    border-radius: 50px;
    margin-bottom: 24px;
    text-transform: uppercase;
  }

  .esthetix-tag-dot {
    width: 8px;
    height: 8px;
    background: #fddb53;
    border-radius: 50%;
    display: inline-block;
    animation: esthetix-pulse 2s ease infinite;
  }

  @keyframes esthetix-pulse {

    0%,
    100% {
      transform: scale(1);
      opacity: 1;
    }

    50% {
      transform: scale(1.5);
      opacity: 0.6;
    }
  }

  .esthetix-hero-heading {
    font-size: clamp(38px, 5vw, 64px);
    font-weight: 800;
    color: #ffffff;
    line-height: 1.15;
    margin-bottom: 22px;
    letter-spacing: -1px;
  }

  .esthetix-hero-highlight {
    color: #fddb53;
    position: relative;
    display: inline-block;
  }

  .esthetix-hero-highlight::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 4px;
    width: 100%;
    height: 4px;
    background: none;
    border-radius: 2px;
    opacity: 0.5;
  }

  .esthetix-hero-subtitle {
    font-size: 16px;
    color: rgba(255, 255, 255, 0.78);
    line-height: 1.8;
    margin-bottom: 30px;
    max-width: 520px;
  }

  /* Stats */
  .esthetix-hero-stats {
    display: flex;
    align-items: center;
    gap: 0;
    margin-bottom: 36px;
    flex-wrap: wrap;
    row-gap: 16px;
  }

  .esthetix-hero-stat {
    display: flex;
    flex-direction: column;
    padding: 0 24px;
  }

  .esthetix-hero-stat:first-child {
    padding-left: 0;
  }

  .esthetix-stat-value {
    font-size: 30px;
    font-weight: 800;
    color: #fddb53;
    line-height: 1;
  }

  .esthetix-stat-label {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.65);
    margin-top: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .esthetix-hero-stat-divider {
    width: 1px;
    height: 40px;
    background: rgba(253, 219, 83, 0.3);
  }

  /* Buttons */
  .esthetix-hero-btns {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
  }

  .esthetix-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #fddb53;
    color: #3a3737;
    font-size: 15px;
    font-weight: 700;
    padding: 15px 32px;
    border-radius: 50px;
    text-decoration: none;
    letter-spacing: 0.3px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 30px rgba(253, 219, 83, 0.35);
  }

  .esthetix-btn-primary:hover {
    background: #ffe878;
    color: #3a3737;
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(253, 219, 83, 0.45);
    text-decoration: none;
  }

  .esthetix-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: transparent;
    color: #ffffff;
    font-size: 15px;
    font-weight: 600;
    padding: 14px 28px;
    border-radius: 50px;
    border: 2px solid rgba(255, 255, 255, 0.35);
    text-decoration: none;
    letter-spacing: 0.3px;
    transition: all 0.3s ease;
  }

  .esthetix-btn-secondary:hover {
    border-color: #fddb53;
    color: #fddb53;
    transform: translateY(-3px);
    text-decoration: none;
  }

  /* ---- RIGHT IMAGE ---- */
  .esthetix-hero-image-wrapper {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: flex-end;
    padding-top: 0px;
  }

  .esthetix-hero-img-frame {
    position: relative;
    border-radius: 30px 30px 0 0;
    overflow: hidden;
    max-width: 480px;
    width: 100%;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.4);
    border: 3px solid rgba(253, 219, 83, 0.3);
    margin-top: 60px;
  }

  .esthetix-hero-img {
    width: 100%;
    height: auto;
    display: block;
    transform: scale(1.02);
    transition: transform 8s ease;
  }

  .esthetix-hero-image-wrapper:hover .esthetix-hero-img {
    transform: scale(1.0);
  }

  /* Hero Badge */
  .esthetix-hero-badge {
    position: absolute;
    top: 120px;
    left: -20px;
    background: #fddb53;
    color: #3a3737;
    padding: 14px 18px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 10px 35px rgba(253, 219, 83, 0.4);
    z-index: 3;
    animation: esthetix-float 4s ease-in-out infinite;
  }

  .esthetix-badge-icon {
    font-size: 22px;
    color: #3a3737;
  }

  .esthetix-badge-text {
    display: flex;
    flex-direction: column;
  }

  .esthetix-badge-title {
    font-size: 14px;
    font-weight: 800;
    color: #3a3737;
    line-height: 1;
  }

  .esthetix-badge-sub {
    font-size: 11px;
    font-weight: 500;
    color: rgba(58, 55, 55, 0.75);
    margin-top: 3px;
  }

  /* Float Card */
  .esthetix-hero-float-card {
    position: absolute;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(12px);
    padding: 12px 20px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    z-index: 3;
  }

  .esthetix-float-card-bottom {
    bottom: 30px;
    right: -10px;
    animation: esthetix-float 5s ease-in-out infinite reverse;
  }

  .esthetix-star-icon {
    color: #fddb53;
    font-size: 22px;
  }

  .esthetix-float-title {
    font-size: 13px;
    font-weight: 700;
    color: #3a3737;
    margin: 0;
    line-height: 1.2;
  }

  .esthetix-float-sub {
    font-size: 11px;
    color: rgba(58, 55, 55, 0.65);
    margin: 0;
  }

  @keyframes esthetix-float {

    0%,
    100% {
      transform: translateY(0);
    }

    50% {
      transform: translateY(-12px);
    }
  }

  /* Bottom Wave */
  .esthetix-hero-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    line-height: 0;
    z-index: 2;
  }

  .esthetix-hero-wave svg {
    width: 100%;
    height: 80px;
  }

  /* ---- RESPONSIVE ---- */
  @media (max-width: 991px) {
    .esthetix-hero {
      padding: 0px 0 40px !important;
      text-align: center;
      min-height: 60vh !important;
      /* Compact but ensures visibility */
      height: auto !important;
      display: flex !important;
      align-items: center !important;
    }

    .esthetix-hero-bg {
      transform: scale(1) !important; /* Prevent clipping on mobile */
      background-position: center center !important;
      background-size: cover !important;
      height: 100% !important;
      width: 100% !important;
    }

    .esthetix-hero-content {
      padding-right: 0;
      margin-bottom: 20px;
      padding-top: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 100%;
    }

    .esthetix-hero-tag {
      margin: 0 auto 18px;
      font-size: 9px;
      padding: 4px 12px;
      letter-spacing: 1px;
    }

    .esthetix-hero-heading {
      font-size: 32px;
      line-height: 1.2;
      margin-bottom: 16px;
    }

    .esthetix-hero-subtitle {
      font-size: 14px;
      max-width: 100%;
      margin: 0 auto 24px;
      line-height: 1.6;
    }

    .esthetix-hero-stats {
      justify-content: center;
      flex-wrap: nowrap !important;
      /* Force single line */
      gap: 0;
      margin-bottom: 24px;
      width: 100%;
    }

    .esthetix-hero-stat {
      padding: 0 10px !important;
      /* Tighten for mobile fit */
    }

    .esthetix-stat-value {
      font-size: 20px;
    }

    .esthetix-stat-label {
      font-size: 8px;
      /* Extra small for fit */
      white-space: nowrap;
    }

    .esthetix-hero-stat-divider {
      height: 20px;
      opacity: 0.5;
    }

    .esthetix-hero-btns {
      justify-content: center;
      gap: 12px;
      width: 100%;
    }

    .esthetix-btn-primary,
    .esthetix-btn-secondary {
      font-size: 14px;
      padding: 12px 24px;
      width: 100%;
      max-width: 280px;
      justify-content: center;
    }

    /* Hide the right side image column on mobile */
    .esthetix-hero .col-lg-6:nth-child(2) {
      display: none !important;
    }

    .esthetix-hero-badge,
    .esthetix-float-card-bottom {
      display: none !important;
    }

    /* Global Typography Standardization for Mobile */
    h2,
    .section-title h2 {
      font-size: 20px !important;
      line-height: 1.3 !important;
    }

    h3,
    .section-title h3 {
      font-size: 14px !important;
      text-transform: uppercase !important;
      letter-spacing: 1px !important;
    }


  }

  @media (max-width: 576px) {
    .esthetix-hero-heading {
      font-size: 28px;
    }
  }
</style>



<!-- Trust Section Start -->
<section class="trust-section">
  <div class="container">
    <div class="trust-row">
      <!-- Trust Item 1 -->
      <div class="trust-item wow fadeInUp" data-wow-delay="0.1s">
        <div class="trust-teardrop-outer">
          <div class="trust-teardrop-inner">
            <div class="trust-icon">
              <i class="fa-brands fa-google"></i>
            </div>
            <div class="trust-text">
              <span>Rated 4.8★<br>on Google</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Trust Item 2 -->
      <div class="trust-item wow fadeInUp" data-wow-delay="0.2s">
        <div class="trust-teardrop-outer">
          <div class="trust-teardrop-inner">
            <div class="trust-icon">
              <i class="fa-solid fa-microscope"></i>
            </div>
            <div class="trust-text">
              <span>Advanced Dental<br>Technology</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Trust Item 3 -->
      <div class="trust-item wow fadeInUp" data-wow-delay="0.3s">
        <div class="trust-teardrop-outer">
          <div class="trust-teardrop-inner">
            <div class="trust-icon">
              <i class="fa-solid fa-user-md"></i>
            </div>
            <div class="trust-text">
              <span>Expert & Certified<br>Dentists</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Trust Item 4 -->
      <div class="trust-item wow fadeInUp" data-wow-delay="0.4s">
        <div class="trust-teardrop-outer">
          <div class="trust-teardrop-inner">
            <div class="trust-icon">
              <i class="fa-solid fa-tooth"></i>
            </div>
            <div class="trust-text">
              <span>Implants & Smile<br>Specialists</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Trust Section End -->

<!-- Trust Section Styles -->
<style>
  /* ===== TRUST SECTION ===== */
  .trust-section {
    padding: 60px 0;
    background-color: #fff;
    position: relative;
    z-index: 10;
    margin-top: 0px;
  }

  .trust-row {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
  }

  .trust-item {
    min-width: 220px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    margin-bottom: 30px;
  }

  .trust-teardrop-outer {
    width: 190px;
    height: 190px;
    background: var(--accent-color);
    border-radius: 50% 50% 50% 20%;
    transform: rotate(-45deg);
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 25px rgba(253, 219, 83, 0.4);
    transition: transform 0.3s ease;
  }

  .trust-teardrop-outer:hover {
    transform: rotate(-45deg) translateY(-5px) scale(1.05);
    border-radius: 50% 50% 50% 50%;
  }

  .trust-teardrop-inner {
    width: 145px;
    height: 145px;
    border-radius: 50%;
    background: linear-gradient(to bottom, var(--accent-color) 50%, #fff 50%);
    transform: rotate(45deg);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  }

  .trust-icon {
    height: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: var(--primary-color);
    margin-top: -5px;
  }

  .trust-text {
    height: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 10px;
  }

  .trust-text span {
    font-size: 11px;
    font-weight: 800;
    color: var(--primary-color);
    line-height: 1.2;
    text-transform: uppercase;
    display: block;
    text-align: center;
  }

  /* Mobile: 2x2 grid with icon left, text right */
  @media (max-width: 991px) {
    .trust-section {
      margin-top: 0;
      padding: 40px 0;
    }

    .trust-row {
      flex-wrap: wrap !important;
      justify-content: space-between !important;
      gap: 25px 5px !important;
      padding: 0 10px;
    }

    .trust-item {
      width: 48% !important;
      min-width: 0 !important;
      margin-bottom: 0 !important;
      position: relative !important;
      height: auto !important;
      display: flex !important;
      flex-direction: row !important;
      align-items: center !important;
      justify-content: flex-start !important;
      gap: 6px !important;
    }

    .trust-teardrop-outer {
      width: 55px !important;
      height: 55px !important;
      flex-shrink: 0 !important;
      box-shadow: 0 4px 12px rgba(253, 219, 83, 0.25) !important;
      overflow: visible !important;
    }

    .trust-teardrop-inner {
      width: 42px !important;
      height: 42px !important;
      background: #f8f8f8 !important;
      overflow: visible !important;
    }

    .trust-icon {
      font-size: 14px !important;
      height: 100% !important;
      margin-top: 0 !important;
    }

    .trust-text {
      position: absolute !important;
      top: 50% !important;
      left: 48px !important;
      transform: translateY(-50%) !important;
      width: 100px !important;
      height: auto !important;
      text-align: left !important;
      padding: 0 !important;
      display: flex !important;
    }

    .trust-text span {
      font-size: 8.5px !important;
      color: #3a3737 !important;
      font-weight: 700 !important;
      letter-spacing: 0.2px !important;
      line-height: 1.2 !important;
      text-align: left !important;
    }
  }
</style>



<!-- About Us Section Start -->
<div class="about-us">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 order-lg-1">
        <!-- About Image Start (Desktop only) -->
        <div class="about-redesign-img-wrapper wow fadeInLeft d-none d-lg-block">
          <div class="about-img-gradient-bg"></div>
          <img src="images/gallery-imgs/clinic/clinic-09.png" alt="About Esthetix Dental" class="about-redesign-img">
        </div>
        <!-- About Image End -->
      </div>
      <div class="col-lg-6 order-lg-2">
        <!-- About Us Content Start -->
        <div class="about-us-content">
          <!-- Section Title Start -->
          <div class="section-title">
            <h3 class="wow fadeInUp">Welcome to Esthetix Dental</h3>
            <h2 class="text-anime-style-3" data-cursor="-opaque">Delivering Advanced Dental Care with a Personal Touch
              for Every Smile</h2>

            <!-- Mobile Image (Below H2) -->
            <div class="about-redesign-img-wrapper d-block d-lg-none my-4">
              <div class="about-img-gradient-bg"></div>
              <img src="images/gallery-imgs/clinic/clinic-09.png" alt="About Esthetix Dental" class="about-redesign-img"
                style="min-height: auto;">
            </div>

            <div class="description wow fadeInUp" data-wow-delay="0.2s">
              <p>At Esthetix Dental, we provide advanced, reliable, and comfortable dental care tailored to every
                patient’s needs. With over 24+ years of experience and 25,000+ happy patients, we have built a strong
                reputation for excellence in dentistry.</p>
              <p>Our clinics in Secunderabad and Jubilee Hills are equipped with modern technology and follow the
                highest standards of hygiene and safety. From routine checkups to advanced treatments like dental
                implants, Invisalign, and smile designing, we offer complete dental care under one roof.</p>
            </div>
          </div>
          <!-- Section Title End -->

          <!-- About Points List -->
          <ul class="about-points-list wow fadeInUp" data-wow-delay="0.4s">
            <li><i class="fa-solid fa-circle-check"></i> Patient-Centered Approach with Personalized Treatment Plans
            </li>
            <li><i class="fa-solid fa-circle-check"></i> Friendly & Supportive Dental Team</li>
            <!-- <li><i class="fa-solid fa-circle-check"></i> Focus on Comfort and Stress-Free Experience</li> -->
            <!-- <li><i class="fa-solid fa-circle-check"></i> Clear Consultation & Honest Treatment Advice</li> -->
            <li><i class="fa-solid fa-circle-check"></i> Affordable & Transparent Pricing</li>
            <!-- <li><i class="fa-solid fa-circle-check"></i> Convenient Appointment Scheduling</li> -->
            <li><i class="fa-solid fa-circle-check"></i> Quick & Efficient Treatment Process</li>
            <!-- <li><i class="fa-solid fa-circle-check"></i> Long-Term Oral Health Focus</li> -->
          </ul>

          <!-- About Content Btn -->
          <div class="about-content-btn wow fadeInUp" data-wow-delay="0.6s">
            <a href="/estheti-hospital/about" class="btn-default">Know More</a>
          </div>
          <!-- About Content Btn End -->
        </div>
        <!-- About Us Content End -->
      </div>
    </div>
  </div>
</div>
<!-- About Us Section End -->

<!-- About Us Section Styles (Home Page) -->
<style>
  /* About Us Redesign Styles */
  .about-us {
    padding: 80px 0;
  }

  .about-us-content {
    padding-left: 30px;
  }

  .about-redesign-img-wrapper {
    position: relative;
    padding: 30px;
    /* Creates space for gradient background to peek out */
    z-index: 1;
  }

  @media (min-width: 992px) {
    .about-redesign-img-wrapper {
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .about-us-content .section-title h2 {
    font-size: 28px !important;
    margin-bottom: 10px;
  }

  .about-us-content .section-title h3 {
    font-size: 16px !important;
    padding-left: 0px;
  }

}

  .about-img-gradient-bg {
    position: absolute;
    top: 50px;
    left: 0;
    width: 90%;
    height: 90%;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
    border-radius: 40px;
    z-index: -1;
    transform: rotate(-3deg);
  }

  .about-redesign-img {
    border-radius: 40px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    width: 100%;
    height: 100%;
    min-height: 400px;
    object-fit: cover;
    transition: transform 0.5s ease;
  }

  .about-redesign-img-wrapper:hover .about-redesign-img {
    transform: scale(1.02);
  }

  .about-points-list {
    list-style: none;
    padding: 0;
    margin: 30px 0;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px 30px;
  }

  .about-points-list li {
    font-size: 15px;
    font-weight: 600;
    color: var(--primary-color);
    display: flex;
    align-items: flex-start;
    gap: 10px;
  }

  .about-points-list li i {
    color: var(--accent-color);
    font-size: 18px;
    margin-top: 2px;
  }

  .about-content-btn {
    margin-top: 30px;
  }

  @media (max-width: 768px) {
    .about-points-list {
      grid-template-columns: 1fr;
    }

    .about-us {
      padding: 40px 0px !important;
    }

    /* Mobile image: same gradient bg as desktop, just compact */
    .about-redesign-img-wrapper {
      padding: 10px;
      /* Keep padding so gradient peeks out */
    }

    .about-redesign-img {
      min-height: 220px;
      /* Compact for mobile */
    }

    .description {
      padding-top: 30px !important;
    }

    .about-us-content {
      padding-left: 0px !important;
    }

    .about-us-content .section-title h3 {
      padding-left: 0px;
    }

  }
</style>



<!-- Our Service Section Start -->
<div class="our-service srv-redesign">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <!-- Section Title Start -->
        <div class="section-title text-center">
          <h2 class="text-anime-style-3" data-cursor="-opaque">Dental Services We Offer</h2>
          <p class="wow fadeInUp" data-wow-delay="0.2s">High-quality treatments to keep your smile healthy, bright, and
            confident.</p>
        </div>
        <!-- Section Title End -->
      </div>
    </div>

    <?php
    // Fetch services from database
    try {
      $services_sql = "SELECT * FROM services WHERE status = 'active' ORDER BY services_id ASC LIMIT 4";
      $services = fetchAll($services_sql);
    } catch (Exception $e) {
      $services = [];
    }
    ?>

    <div class="services-mobile-row" id="services-mobile-row">
      <?php if (!empty($services)): ?>
        <?php foreach ($services as $index => $service): ?>
          <!-- Service <?= $index + 1 ?> -->
          <div class="service-card-wrapper">
            <div class="service-card-new wow fadeInUp" data-wow-delay="<?= $index * 0.1 ?>s">
              <div class="icon-box">
                <?php if (!empty($service['image'])): ?>
                  <img src="<?= htmlspecialchars($service['image']) ?>"
                    alt="<?= htmlspecialchars($service['service_name']) ?>">
                <?php else: ?>
                  <img src="images/icon-service-<?= ($index % 4) + 1 ?>.svg"
                    alt="<?= htmlspecialchars($service['service_name']) ?>">
                <?php endif; ?>
              </div>
              <div class="service-content">
                <h3><?= htmlspecialchars($service['service_name']) ?></h3>
                <p><?= htmlspecialchars($service['short_desc']) ?></p>
              </div>
              <div class="service-btn">
                <a href="service-details/<?= htmlspecialchars($service['slug']) ?>">Learn More</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- Default fallback services if no database services -->
        <div class="service-card-wrapper">
          <div class="service-card-new wow fadeInUp">
            <div class="icon-box"><img src="images/icon-service-1.svg" alt="Implant Dentistry"></div>
            <div class="service-content">
              <h3>Implant Dentistry</h3>
              <p>Restore missing teeth with advanced and long-lasting dental implants.</p>
            </div>
            <div class="service-btn"><a href="/estheti-hospital/services">Learn More</a></div>
          </div>
        </div>
        <div class="service-card-wrapper">
          <div class="service-card-new wow fadeInUp" data-wow-delay="0.1s">
            <div class="icon-box"><img src="images/icon-service-2.svg" alt="Invisalign Aligners"></div>
            <div class="service-content">
              <h3>Invisalign Aligners</h3>
              <p>Straighten your teeth discreetly with comfortable clear aligners.</p>
            </div>
            <div class="service-btn"><a href="/estheti-hospital/services">Learn More</a></div>
          </div>
        </div>
        <div class="service-card-wrapper">
          <div class="service-card-new wow fadeInUp" data-wow-delay="0.2s">
            <div class="icon-box"><img src="images/icon-service-3.svg" alt="Braces"></div>
            <div class="service-content">
              <h3>Braces</h3>
              <p>Align your teeth perfectly with modern metal or ceramic braces.</p>
            </div>
            <div class="service-btn"><a href="/estheti-hospital/services">Learn More</a></div>
          </div>
        </div>
        <div class="service-card-wrapper">
          <div class="service-card-new wow fadeInUp" data-wow-delay="0.3s">
            <div class="icon-box"><img src="images/icon-service-4.svg" alt="Painless Extractions"></div>
            <div class="service-content">
              <h3>Painless Extractions</h3>
              <p>Experience gentle and pain-free tooth removal with expert care.</p>
            </div>
            <div class="service-btn"><a href="/estheti-hospital/services">Learn More</a></div>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Mobile Dots -->
    <div class="service-mobile-dots d-lg-none" id="services-dots"></div>



    <!-- View All CTA -->
    <div class="row services-cta-row">
      <div class="col-lg-12">
        <a href="/estheti-hospital/services" class="btn-3d">View All Services</a>
        <span class="services-cta-subtext wow fadeInUp" data-wow-delay="0.2s">Explore all dental treatments we
          offer</span>
      </div>
    </div>

  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const row = document.getElementById('services-mobile-row');
    const cards = row.querySelectorAll('.service-card-wrapper');
    const dotsContainer = document.getElementById('services-dots');

    if (cards.length > 0 && dotsContainer) {
      cards.forEach((card, index) => {
        const dot = document.createElement('div');
        dot.className = index === 0 ? 'service-dot active' : 'service-dot';
        dot.addEventListener('click', () => {
          row.scrollTo({
            left: cards[index].offsetLeft,
            behavior: 'smooth'
          });
        });
        dotsContainer.appendChild(dot);
      });

      const dots = dotsContainer.querySelectorAll('.service-dot');

      row.addEventListener('scroll', () => {
        let scrollLeft = row.scrollLeft;

        cards.forEach((card, i) => {
          let cardCenter = card.offsetLeft - row.offsetWidth / 2 + card.offsetWidth / 2;

          if (Math.abs(scrollLeft - cardCenter) < card.offsetWidth / 2) {
            dots.forEach(dot => dot.classList.remove('active'));
            dots[i].classList.add('active');
          }
        });
      });
    }
  });
</script>

<style>
  /* Redesigned Services Section */
  .our-service.srv-redesign {
    position: relative;
    background: linear-gradient(160deg, #fddb53 0%, #3a3737 100%);
    padding: 100px 0;
    overflow: hidden;
    margin: 100px 0 0 0;
  }

  .our-service.srv-redesign::before {
    display: none;
  }

  .our-service.srv-redesign .container {
    position: relative;
    z-index: 2;
  }

  .our-service.srv-redesign .section-title h2 {
    color: #3a3737;
    font-size: 28px !important;
  }

  .our-service.srv-redesign .section-title p {
    color: #fff !important;
    font-size: 16px !important;
    margin-top: 5px;
  }

  .services-cta-row {
    margin-top: 40px;
    text-align: center;
  }

  .services-cta-subtext {
    display: block;
    margin-top: 15px;
    font-size: 14px;
    color: rgba(255, 255, 255, 0.6);
    font-weight: 500;
    letter-spacing: 0.5px;
  }

  /* NEW Premium Service Card Design */
  .service-card-new {
    position: relative;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 30px;
    padding: 40px 30px;
    height: 100%;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  .service-card-new::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(253, 219, 83, 0.1) 0%, transparent 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
  }

  @media (hover: hover) and (pointer: fine) {
    .service-card-new:hover {
      transform: translateY(-10px);
      background: rgba(255, 255, 255, 0.08);
      border-color: rgba(253, 219, 83, 0.4);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }
  }

  .service-card-new:hover::before {
    opacity: 1;
  }

  .service-card-new .icon-box {
    width: 65px;
    height: 65px;
    background: var(--accent-color);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
    box-shadow: 0 10px 20px rgba(253, 219, 83, 0.3);
    transition: all 0.4s ease;
  }

  .service-card-new:hover .icon-box {
    transform: rotateY(180deg);
  }

  .service-card-new .icon-box img {
    max-width: 32px;
    height: auto;
    object-fit: contain;
  }

  .service-card-new .service-content h3 {
    font-size: 22px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 15px;
  }

  .service-card-new .service-content p {
    font-size: 15px;
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.6;
    margin-bottom: 25px;
    flex-grow: 1;
  }

  .service-card-new .service-btn a {
    font-size: 14px;
    font-weight: 700;
    color: var(--accent-color);
    text-transform: uppercase;
    letter-spacing: 1px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
  }

  .service-card-new .service-btn a:hover {
    color: #fff;
    gap: 12px;
  }

  .service-card-new .service-btn a::after {
    content: '\f178';
    font-family: 'FontAwesome';
    font-size: 14px;
  }

  /* 3D Button Style */
  .btn-3d {
    position: relative;
    display: inline-block;
    padding: 15px 35px;
    background: var(--accent-color);
    color: var(--primary-color) !important;
    font-weight: 700;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 12px;
    border: none;
    box-shadow: 0 6px 0 #d9bc3d, 0 10px 20px rgba(0, 0, 0, 0.2);
    transition: all 0.2s ease;
    cursor: pointer;
    text-decoration: none;
    overflow: hidden;
  }

  .btn-3d::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(rgba(255, 255, 255, 0.2), transparent);
    transform: rotate(45deg);
    transition: all 0.5s ease;
  }

  .btn-3d:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 0 #d9bc3d, 0 12px 25px rgba(0, 0, 0, 0.25);
    background: #ffec85;
  }

  .btn-3d:active {
    transform: translateY(4px);
    box-shadow: 0 2px 0 #d9bc3d, 0 5px 10px rgba(0, 0, 0, 0.2);
  }

  .btn-3d:hover::before {
    left: 100%;
  }

  @media (max-width: 991px) {
    .our-service.srv-redesign {
      margin: 40px 0 0 0 !important;
      padding: 60px 0 !important;
    }

    .services-mobile-row {
      display: flex;
      flex-wrap: nowrap;
      overflow-x: auto;
      scroll-snap-type: x mandatory;
      -webkit-overflow-scrolling: touch;
      scroll-behavior: smooth;
      gap: 18px;
    }

    .services-mobile-row::-webkit-scrollbar {
      display: none;
    }

    .services-mobile-row>div {
      flex: 0 0 100% !important;
      max-width: 100% !important;
      width: 100% !important;
      scroll-snap-align: start;
      /* IMPORTANT FIX */
    }

    .service-mobile-dots {
      display: flex;
      justify-content: center;
      gap: 8px;
      margin-top: 10px;
      margin-bottom: 20px;
    }

    .service-dot {
      width: 10px;
      height: 10px;
      background: rgba(255, 255, 255, 0.4);
      border-radius: 50px;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    /* 🔥 ACTIVE GRADIENT STYLE */
    .service-dot.active {
      width: 28px;
      height: 10px;
      border-radius: 50px;
      background: linear-gradient(90deg, #fddb53, #3a3737);
    }

    .btn-3d {
      padding: 10px 20px;
      /* smaller padding */
      font-size: 13px;
      /* smaller text */
      letter-spacing: 0.5px;
      border-radius: 8px;

      /* reduce 3D depth */
      box-shadow: 0 4px 0 #d9bc3d, 0 6px 12px rgba(0, 0, 0, 0.15);
      margin: 10px auto;
      /* smaller spacing + center */
      display: inline-block;
    }

    .btn-3d:hover {
      transform: none;
      /* disable hover jump on mobile */
      box-shadow: 0 4px 0 #d9bc3d, 0 6px 12px rgba(0, 0, 0, 0.15);
      background: var(--accent-color);
    }

    .btn-3d:active {
      transform: translateY(2px);
      /* subtle press */
      box-shadow: 0 2px 0 #d9bc3d, 0 4px 8px rgba(0, 0, 0, 0.15);
    }
  }


  /* ===== DESKTOP LAYOUT FIX ===== */
  @media (min-width: 992px) {
    .services-mobile-row {
      display: flex;
      flex-wrap: wrap;
      /* allow wrapping on desktop */
      justify-content: center;
      gap: 30px;
    }

    /* Card wrapper (replace bootstrap cols behavior) */
    .services-mobile-row>div {
      flex: 0 0 calc(25% - 30px);
      /* 4 cards per row */
      max-width: calc(25% - 30px);
    }
  }

  /* Medium screens (tablets / small laptops) */
  @media (min-width: 992px) and (max-width: 1200px) {
    .services-mobile-row>div {
      flex: 0 0 calc(50% - 30px);
      /* 2 per row */
      max-width: calc(50% - 30px);
    }
  }

  @media (max-width: 768px) {
  .our-service.srv-redesign .section-title h2 {
    color: #3a3737;
    font-size: 20px !important;
  }

  .our-service.srv-redesign .section-title p {
    color: #fff !important;
    font-size: 14px !important;
    margin-top: 5px;
  }
}
</style>

<!-- Our Service Section End -->





<!-- ===================== OUR DOCTORS SECTION START ===================== -->
<div class="our-doctors-redesign">
  <div class="container">
    <div class="section-title text-center">
      <h3 class="wow fadeInUp">Meet the Experts</h3>
      <h2 class="text-anime-style-3" data-cursor="-opaque">Our Dental Specialists in Hyderabad</h2>
      <p class="wow fadeInUp" data-wow-delay="0.2s">Meet our experienced dentists providing advanced and personalized
        dental treatments for a healthy and confident smile.</p>
    </div>

    <div class="doctors-marquee-wrapper">
      <div class="doctors-track">

        <!-- === ORIGINAL SET === -->
        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-sreedhar-reddy.png" alt="Dr. Sreedhar Reddy">
            </div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-tooth"></i> Chief Surgeon</span>
          <h3>Dr. Sreedhar Reddy</h3>
          <p class="doctor-role">Chief Dental Surgeon</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-harinireddy.png" alt="Dr. Harini Reddy"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-teeth"></i> Orthodontist</span>
          <h3>Dr. Harini Reddy</h3>
          <p class="doctor-role">Orthodontist &amp; Cosmetic Dental Surgeon</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-t-sumanth-krishna.jpeg"
                alt="Dr. T. Sumanth Krishna"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-syringe"></i> Implantologist</span>
          <h3>Dr. T. Sumanth Krishna</h3>
          <p class="doctor-role">Consultant Implantologist</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-shreeprada-enugandla.jpeg"
                alt="Dr. Shreeprada Enugandla"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-teeth-open"></i> Orthodontist</span>
          <h3>Dr. Shreeprada Enugandla</h3>
          <p class="doctor-role">General Dentist &amp; Orthodontist</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-m-nagarjuna.jpeg" alt="Dr. M. Nagarjuna"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-microscope"></i> Endodontist</span>
          <h3>Dr. M. Nagarjuna</h3>
          <p class="doctor-role">Consultant Endodontist</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-vijay-chintha.jpeg" alt="Dr. Vijay Chintha"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-star"></i> Aesthetic</span>
          <h3>Dr. Vijay Chintha, MDS</h3>
          <p class="doctor-role">Endodontist &amp; Aesthetic Dentist</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-william.jpeg" alt="Dr. William"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-user-doctor"></i> General Dentist</span>
          <h3>Dr. William</h3>
          <p class="doctor-role">General Dentist</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-m-v-deeksha.jpeg" alt="Dr. M. V. Deeksha"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-shield-heart"></i> Preventive</span>
          <h3>Dr. M. V. Deeksha</h3>
          <p class="doctor-role">Preventive &amp; Restorative Dentistry</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-vyshnavi.png" alt="Dr. Vyshnavi"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-user-doctor"></i> General</span>
          <h3>Dr. Vyshnavi</h3>
          <p class="doctor-role">General Dentist</p>
        </div>

        <!-- === DUPLICATE SET (for seamless infinite loop) === -->
        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-sreedhar-reddy.png" alt="Dr. Sreedhar Reddy">
            </div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-tooth"></i> Chief Surgeon</span>
          <h3>Dr. Sreedhar Reddy</h3>
          <p class="doctor-role">Chief Dental Surgeon</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-harinireddy.png" alt="Dr. Harini Reddy"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-teeth"></i> Orthodontist</span>
          <h3>Dr. Harini Reddy</h3>
          <p class="doctor-role">Orthodontist &amp; Cosmetic Dental Surgeon</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-t-sumanth-krishna.jpeg"
                alt="Dr. T. Sumanth Krishna"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-syringe"></i> Implantologist</span>
          <h3>Dr. T. Sumanth Krishna</h3>
          <p class="doctor-role">Consultant Implantologist</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-shreeprada-enugandla.jpeg"
                alt="Dr. Shreeprada Enugandla"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-teeth-open"></i> Orthodontist</span>
          <h3>Dr. Shreeprada Enugandla</h3>
          <p class="doctor-role">General Dentist &amp; Orthodontist</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-m-nagarjuna.jpeg" alt="Dr. M. Nagarjuna"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-microscope"></i> Endodontist</span>
          <h3>Dr. M. Nagarjuna</h3>
          <p class="doctor-role">Consultant Endodontist</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-vijay-chintha.jpeg" alt="Dr. Vijay Chintha"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-star"></i> Aesthetic</span>
          <h3>Dr. Vijay Chintha, MDS</h3>
          <p class="doctor-role">Endodontist &amp; Aesthetic Dentist</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-william.jpeg" alt="Dr. William"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-user-doctor"></i> General Dentist</span>
          <h3>Dr. William</h3>
          <p class="doctor-role">General Dentist</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-m-v-deeksha.jpeg" alt="Dr. M. V. Deeksha"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-shield-heart"></i> Preventive</span>
          <h3>Dr. M. V. Deeksha</h3>
          <p class="doctor-role">Preventive &amp; Restorative Dentistry</p>
        </div>

        <div class="doctor-card-new">
          <div class="doctor-photo-ring">
            <div class="photo-inner"><img src="images/doctors-imgs/dr-vyshnavi.png" alt="Dr. Vyshnavi"></div>
          </div>
          <span class="doctor-specialization-badge"><i class="fa-solid fa-user-doctor"></i> General</span>
          <h3>Dr. Vyshnavi</h3>
          <p class="doctor-role">General Dentist</p>
        </div>

      </div><!-- /.doctors-track -->
    </div><!-- /.doctors-marquee-wrapper -->
  </div>
</div>

<style>
  /* ===== Redesigned Doctor Cards — Marquee Layout ===== */
  .our-doctors-redesign {
    padding: 100px 0 0px;
    background: #f8f8f8;
    overflow: hidden;
    /* border: 2px solid black; */
  }

  .our-doctors-redesign .section-title {
    text-align: center;
    margin-bottom: 25px !important;
  }

  .our-doctors-redesign .section-title h3 {
    color: #3a3737;
    font-size: 20px !important;
  }

  .our-doctors-redesign .section-title h2 {
    color: #3a3737;
    font-size: 28px !important;
  }

  .our-doctors-redesign .section-title p {
    font-size: 16px !important;
    margin-top: 10px;
  }

  /* Marquee track */
  .doctors-marquee-wrapper {
    overflow: hidden;
    width: 100%;
    position: relative;
    padding: 20px 0px 0px;
    height: 450px;
  }

  /* Fade edges for polish */
  .doctors-marquee-wrapper::before,
  .doctors-marquee-wrapper::after {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    width: 80px;
    z-index: 2;
    pointer-events: none;
  }

  .doctors-marquee-wrapper::before {
    left: 0;
    background: linear-gradient(to right, #f8f8f8, transparent);
  }

  .doctors-marquee-wrapper::after {
    right: 0;
    background: linear-gradient(to left, #f8f8f8, transparent);
  }

  @keyframes doctorScroll {
    0% {
      transform: translateX(0);
    }

    100% {
      transform: translateX(-50%);
    }
  }

  .doctors-track {
    display: flex;
    gap: 24px;
    width: max-content;
    animation: doctorScroll 30s linear infinite;
    will-change: transform;
  }

  /* Pause on hover over individual card only (handled via JS below) */

  /* Individual cards */
  .doctor-card-new {
    background: #fff;
    border-radius: 24px;
    padding: 30px 22px 26px;
    text-align: center;
    transition: transform 0.35s cubic-bezier(0.165, 0.84, 0.44, 1),
      box-shadow 0.35s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 240px;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
    cursor: pointer;
  }

  .doctor-card-new::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #fddb53, #3a3737);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
  }

  @media (hover: hover) and (pointer: fine) {
    .doctor-card-new:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.13);
    }
  }

  .doctor-card-new:hover::after {
    transform: scaleX(1);
  }

  /* Photo ring — clear, sharp image */
  .doctor-photo-ring {
    position: relative;
    width: 150px;
    height: 150px;
    margin: 0 auto 18px;
    flex-shrink: 0;
    border-radius: 50%;
    padding: 4px;
    z-index: 1;
    /* Create stacking context */
  }

  /* Pseudo-element for the rotating ring to keep image sharp */
  .doctor-photo-ring::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: conic-gradient(#fddb53 0deg 270deg, #e8e8e8 270deg 360deg);
    z-index: -1;
  }

  @keyframes spinRing {
    to {
      transform: rotate(360deg);
    }
  }

  .doctor-card-new:hover .doctor-photo-ring::before {
    animation: spinRing 2s linear infinite;
  }

  .doctor-photo-ring .photo-inner {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    overflow: hidden;
    background: #fff;
    padding: 4px;
  }

  .doctor-photo-ring .photo-inner img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    object-position: top center;
    display: block;
    /* Remove any inherited filter/blur */
    filter: none;
    image-rendering: auto;
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
  }

  /* Specialization badge */
  .doctor-specialization-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #fddb53;
    color: #3a3737;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    padding: 4px 11px;
    border-radius: 20px;
    margin-bottom: 10px;
    white-space: nowrap;
    box-shadow: 0 2px 8px rgba(253, 219, 83, 0.4);
  }

  .doctor-specialization-badge i {
    font-size: 9px;
  }

  .doctor-card-new h3 {
    font-size: 15px;
    font-weight: 700;
    color: #3a3737;
    margin-bottom: 4px;
    line-height: 1.3;
  }

  .doctor-card-new .doctor-role {
    font-size: 12px;
    color: #999;
    line-height: 1.4;
    margin: 0;
  }

  @media (max-width: 768px) {
    .our-doctors-redesign .section-title h2 {
      color: #3a3737;
      font-size: 20px !important;
    }

    .our-doctors-redesign .section-title p {
      font-size: 14px !important;
      margin-top: 10px;
    }
  }
</style>

<script>
  // Pause marquee ONLY when hovering directly on a doctor card
  document.addEventListener('DOMContentLoaded', function () {
    var track = document.querySelector('.doctors-track');
    var cards = document.querySelectorAll('.doctors-marquee-wrapper .doctor-card-new');
    if (!track || !cards.length) return;
    cards.forEach(function (card) {
      card.addEventListener('mouseenter', function () {
        track.style.animationPlayState = 'paused';
      });
      card.addEventListener('mouseleave', function () {
        track.style.animationPlayState = 'running';
      });
    });
  });
</script>
<!-- ===================== OUR DOCTORS SECTION END ===================== -->





<!-- ===================== SMILE TRANSFORMATIONS SECTION START ===================== -->
<style>
  .smile-transformations {
    padding: 100px 0;
    background: #f8f8f8;
    /* border: 2px solid black; */
  }

  .smile-transformations .section-title {
    margin-bottom: 50px;
  }

  .smile-transformations .section-title h2 {
    color: #3a3737;
    font-size: 28px !important;
  }

  .smile-transformations .section-title p {
    font-size: 16px !important;
    margin-top: 10px;
  }

  @media (max-width: 768px) {
    .smile-transformations .section-title h2 {
      color: #3a3737;
      font-size: 20px !important;
    }

    .smile-transformations .section-title p {
      font-size: 14px !important;
      margin-top: 10px;
    }
  }

  .transformations-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-bottom: 40px;
  }

  @media (max-width: 991px) {
    .transformations-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 767px) {
    .transformations-grid {
      grid-template-columns: 1fr;
    }
  }

  .transformation-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    border: 1px solid #f0f0f0;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  @media (hover: hover) and (pointer: fine) {
    .transformation-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    }
  }

  .ba-image-container {
    display: flex;
    width: 100%;
    height: 220px;
    position: relative;
    background: #f8f8f8;
  }

  .ba-img-box {
    width: 50%;
    height: 100%;
    position: relative;
    overflow: hidden;
  }

  .before-box {
    border-right: 2px solid #fff;
  }

  .ba-img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .ba-label {
    position: absolute;
    bottom: 10px;
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    color: #fff;
    border-radius: 4px;
    letter-spacing: 0.5px;
    z-index: 2;
  }

  .ba-label-before {
    left: 10px;
    background: rgba(58, 55, 55, 0.8);
  }

  .ba-label-after {
    right: 10px;
    background: rgba(253, 219, 83, 0.9);
    color: #3a3737;
  }

  .transformation-info {
    padding: 25px 20px;
  }

  .transformation-info h4 {
    font-size: 18px;
    font-weight: 700;
    color: #3a3737;
    margin-bottom: 15px;
    position: relative;
    display: inline-block;
  }

  .transformation-info h4::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 40px;
    height: 3px;
    background: #fddb53;
    border-radius: 2px;
  }

  .transformation-info p {
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 8px;
    color: #666;
  }

  .transformation-info p strong {
    color: #3a3737;
    font-weight: 600;
  }

  .transformation-info p:last-child {
    margin-bottom: 0;
  }

  .ba-disclaimer {
    font-size: 13px;
    color: #888;
    margin-bottom: 30px;
  }


  /* ===== mobile view ==== */
  /* Mobile Slider Mode */
  @media (max-width: 767px) {
    .transformations-grid {
      display: flex;
      overflow: hidden;
      scroll-behavior: smooth;
    }

    .transformation-card {
      min-width: 100%;
      flex: 0 0 100%;
    }

    .smile-transformations {
      padding: 10px 0px;
    }
  }

  /* Dots */
  .slider-dots {
    display: none;
    justify-content: center;
    margin-top: 20px;
    gap: 8px;
  }


  .slider-dots span {
    width: 10px;
    height: 10px;
    background: #bfbfbf;
    border-radius: 50px;
    transition: width 0.35s ease, background 0.3s ease;
  }

  .slider-dots span.active {
    width: 30px;
    background: linear-gradient(to right, #f6e294ff, #fddb53);
  }

  @media (max-width: 767px) {
    .slider-dots {
      display: flex;
      margin-bottom: 30px;
    }

    .transformations-grid {
      display: flex;
      overflow-x: auto;
      /* IMPORTANT */
      scroll-snap-type: x mandatory;
      -webkit-overflow-scrolling: touch;
    }

    .transformation-card {
      min-width: 100%;
      flex: 0 0 100%;
      scroll-snap-align: start;
    }

    /* Hide scrollbar (optional) */
    .transformations-grid::-webkit-scrollbar {
      display: none;
    }


    .smile-transformations-btn-3d {
      padding: 10px 20px !important;
      /* smaller padding */
      font-size: 13px !important;
      /* smaller text */
      letter-spacing: 0.5px !important;
      border-radius: 8px !important;

      /* adjust 3D depth */
      box-shadow: 0 4px 0 #d9bc3d, 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .smile-transformations-btn-3d:hover {
      box-shadow: 0 6px 0 #d9bc3d, 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    .smile-transformations-btn-3d:active {
      box-shadow: 0 2px 0 #d9bc3d, 0 4px 8px rgba(0, 0, 0, 0.15);
    }
  }

  /* 3D Button Style */
  .smile-transformations-btn-3d {
    position: relative;
    display: inline-block;
    padding: 15px 35px;
    background: var(--accent-color);
    color: var(--primary-color) !important;
    font-weight: 700;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 12px;
    border: none;
    box-shadow: 0 6px 0 #d9bc3d, 0 10px 20px rgba(0, 0, 0, 0.2);
    transition: all 0.2s ease;
    cursor: pointer;
    text-decoration: none;
    overflow: hidden;
  }

  .smile-transformations-btn-3d::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(rgba(255, 255, 255, 0.2), transparent);
    transform: rotate(45deg);
    transition: all 0.5s ease;
  }

  .smile-transformations-btn-3d:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 0 #d9bc3d, 0 12px 25px rgba(0, 0, 0, 0.25);
    background: #ffec85;
  }

  .smile-transformations-btn-3d:active {
    transform: translateY(4px);
    box-shadow: 0 2px 0 #d9bc3d, 0 5px 10px rgba(0, 0, 0, 0.2);
  }

  .smile-transformations-btn-3d:hover::before {
    left: 100%;
  }
</style>

<section class="smile-transformations">
  <div class="container">
    <div class="section-title text-center">
      <h2 class="wow fadeInUp">Real Smile Transformations</h2>
      <p class="text-anime-style-3" data-cursor="-opaque">See the results of our expert dental treatments through real
        patient before and after cases.</p>
    </div>

    <div class="transformations-grid">
      <!-- Case 1: Teeth Whitening -->
      <div class="transformation-card wow fadeInUp" data-wow-delay="0.1s">
        <div class="ba-image-container">
          <div class="ba-img-box before-box">
            <span class="ba-label ba-label-before">Before</span>
            <!-- Placeholder images from gallery, replace with actual teeth photos -->
            <img src="images/before-after-imgs/teeth-whitening-before.jpg" alt="Teeth Whitening Before">
          </div>
          <div class="ba-img-box after-box">
            <span class="ba-label ba-label-after">After</span>
            <img src="images/before-after-imgs/teeth-whitening-after.jpg" alt="Teeth Whitening After">
          </div>
        </div>
        <div class="transformation-info">
          <h4>Teeth Whitening</h4>
          <p><strong>Concern:</strong> Stained & discolored teeth</p>
          <p><strong>Result:</strong> Brighter, confident smile</p>
        </div>
      </div>

      <!-- Case 2: Smile Designing -->
      <div class="transformation-card wow fadeInUp" data-wow-delay="0.2s">
        <div class="ba-image-container">
          <div class="ba-img-box before-box">
            <span class="ba-label ba-label-before">Before</span>
            <img src="images/before-after-imgs/smile-design-before.png" alt="Smile Designing Before">
          </div>
          <div class="ba-img-box after-box">
            <span class="ba-label ba-label-after">After</span>
            <img src="images/before-after-imgs/smile-design-after.png" alt="Smile Designing After">
          </div>
        </div>
        <div class="transformation-info">
          <h4>Smile Designing</h4>
          <p><strong>Concern:</strong> Irregular & unaligned smile</p>
          <p><strong>Result:</strong> Perfectly proportioned natural smile</p>
        </div>
      </div>

      <!-- Case 3: Dental Implants -->
      <div class="transformation-card wow fadeInUp" data-wow-delay="0.3s">
        <div class="ba-image-container">
          <div class="ba-img-box before-box">
            <span class="ba-label ba-label-before">Before</span>
            <img src="images/before-after-imgs/dental-implants-before.jpg" alt="Dental Implants Before">
          </div>
          <div class="ba-img-box after-box">
            <span class="ba-label ba-label-after">After</span>
            <img src="images/before-after-imgs/dental-implants-after.jpg" alt="Dental Implants After">
          </div>
        </div>
        <div class="transformation-info">
          <h4>Dental Implants</h4>
          <p><strong>Concern:</strong> Missing teeth</p>
          <p><strong>Result:</strong> Restored full smile & chewing ability</p>
        </div>
      </div>

      <!-- Case 4: Braces / Invisalign -->
      <div class="transformation-card wow fadeInUp" data-wow-delay="0.4s">
        <div class="ba-image-container">
          <div class="ba-img-box before-box">
            <span class="ba-label ba-label-before">Before</span>
            <img src="images/before-after-imgs/braces-before.jpg" alt="Braces Before">
          </div>
          <div class="ba-img-box after-box">
            <span class="ba-label ba-label-after">After</span>
            <img src="images/before-after-imgs/braces-after.jpg" alt="Braces After">
          </div>
        </div>
        <div class="transformation-info">
          <h4>Braces / Invisalign</h4>
          <p><strong>Concern:</strong> Crooked & crowded teeth</p>
          <p><strong>Result:</strong> Straight, properly aligned teeth</p>
        </div>
      </div>

      <!-- Case 5: Veneers -->
      <div class="transformation-card wow fadeInUp" data-wow-delay="0.5s">
        <div class="ba-image-container">
          <div class="ba-img-box before-box">
            <span class="ba-label ba-label-before">Before</span>
            <img src="images/before-after-imgs/veneers-before.jpg" alt="Veneers Before">
          </div>
          <div class="ba-img-box after-box">
            <span class="ba-label ba-label-after">After</span>
            <img src="images/before-after-imgs/veneers-after.jpg" alt="Veneers After">
          </div>
        </div>
        <div class="transformation-info">
          <h4>Veneers</h4>
          <p><strong>Concern:</strong> Chipped & worn out teeth</p>
          <p><strong>Result:</strong> Flawless shape and color restored</p>
        </div>
      </div>

      <!-- Case 6: Gap Closure -->
      <div class="transformation-card wow fadeInUp" data-wow-delay="0.6s">
        <div class="ba-image-container">
          <div class="ba-img-box before-box">
            <span class="ba-label ba-label-before">Before</span>
            <img src="images/before-after-imgs/gap-closure-before.png" alt="Gap Closure Before">
          </div>
          <div class="ba-img-box after-box">
            <span class="ba-label ba-label-after">After</span>
            <img src="images/before-after-imgs/gap-closure-after.png" alt="Gap Closure After">
          </div>
        </div>
        <div class="transformation-info">
          <h4>Gap Closure</h4>
          <p><strong>Concern:</strong> Noticeable gaps between teeth</p>
          <p><strong>Result:</strong> Seamless, closed & unified smile</p>
        </div>
      </div>
    </div>
    <div class="slider-dots" id="sliderDots"></div>

    <!-- Footer CTA and Disclaimer -->
    <div class="text-center wow fadeInUp" data-wow-delay="0.8s">
      <p class="ba-disclaimer"><em>*Results may vary from patient to patient</em></p>
      <a href="contact.php" class="smile-transformations-btn-3d">Want similar results? Book your consultation today <i
          class="fa-solid fa-arrow-right" style="margin-left: 8px;"></i></a>
    </div>

  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const slider = document.querySelector('.transformations-grid');
    const cards = document.querySelectorAll('.transformation-card');
    const dotsContainer = document.getElementById('sliderDots');

    if (slider && cards.length && dotsContainer) {
      // Create dots
      cards.forEach((_, i) => {
        const dot = document.createElement('span');
        if (i === 0) dot.classList.add('active');
        dot.addEventListener('click', () => {
          slider.scrollTo({
            left: cards[i].offsetLeft,
            behavior: 'smooth'
          });
        });
        dotsContainer.appendChild(dot);
      });

      const dots = dotsContainer.querySelectorAll('span');

      // Update dots logic
      function updateActiveDot() {
        const scrollPos = slider.scrollLeft;
        const cardWidth = slider.clientWidth;
        // Use a threshold to update the dot when the card is mostly in view
        const activeIndex = Math.round(scrollPos / cardWidth);

        dots.forEach((dot, i) => {
          if (i === activeIndex) {
            dot.classList.add('active');
          } else {
            dot.classList.remove('active');
          }
        });
      }

      // Update dots on scroll
      slider.addEventListener('scroll', () => {
        // Debounce or throttle isn't strictly necessary for simple class toggling,
        // but it helps performance. Using requestAnimationFrame for smoothness.
        window.requestAnimationFrame(updateActiveDot);
      }, { passive: true });

      // Initial check just in case
      updateActiveDot();
    }
  });
</script>
<!-- ===================== SMILE TRANSFORMATIONS SECTION END ===================== -->






<!-- Our Testimonial Section Start -->
<style>
  .our-testimonials-new {
    padding: 100px 0;
    background: #f8f8f8;
  }

  .mini-trust-strip {
    display: inline-block;
    padding: 8px 24px;
    background: rgba(253, 219, 83, 0.15);
    border: 1px solid rgba(253, 219, 83, 0.5);
    border-radius: 30px;
    color: #3a3737;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 25px;
    backdrop-filter: blur(5px);
  }

  .mini-trust-strip i {
    color: #eeb100;
    margin-right: 8px;
    font-size: 15px;
    vertical-align: baseline;
  }

  .our-testimonials-new .section-title {
    text-align: center;
    max-width: 850px;
    margin: 0 auto;
  }

  .our-testimonials-new .section-title h2 {
    line-height: 1.3;
    color: #3a3737;
    margin-bottom: 20px;
    font-weight: 700;
    font-size: 28px !important;
  }

  .our-testimonials-new .section-title p {
    font-size: 16px;
    color: #555;
    line-height: 1.6;
    margin-bottom: 0;
    font-size: 16px !important;
  }

  @media (max-width: 768px) {
    .our-testimonials-new .section-title h2 {
      color: #3a3737;
      font-size: 20px !important;
    }

    .our-testimonials-new .section-title p {
      font-size: 14px !important;
      margin-top: 10px;
    }
  }

  /* Equal height swiper slides & Glassmorphism Card Layout */
  .our-testimonials-new .swiper {
    padding-top: 50px;
    /* space for avatar */
    padding-bottom: 20px;
    /* space for hover shadows */
  }

  .our-testimonials-new .swiper-wrapper {
    align-items: stretch;
  }

  .our-testimonials-new .swiper-slide {
    height: auto;
    display: flex;
  }

  .testimonial-card-new {
    width: 100%;
    background: linear-gradient(145deg, #ffffff, rgba(255, 255, 255, 0.6));
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 65px 30px 40px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08), inset 0 2px 0 rgba(255, 255, 255, 1);
    border: 1px solid rgba(255, 255, 255, 0.8);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
    text-align: center;
    align-items: center;
    margin-top: 5px;
  }

  @media (hover: hover) and (pointer: fine) {
    .testimonial-card-new:hover {
      transform: translateY(-12px);
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.12),
        inset 0 2px 0 rgba(255, 255, 255, 1);
      border-color: #fddb53;
    }
  }

  .testimonial-text-new {
    font-size: 16px;
    line-height: 1.7;
    color: #4a4a4a;
    font-style: italic;
    flex-grow: 1;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .testimonial-stars {
    color: #fddb53;
    font-size: 14px;
    margin-top: 15px;
    letter-spacing: 2px;
  }

  .testimonial-author-img,
  .testimonial-author-icon {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    position: absolute;
    top: -45px;
    left: 50%;
    transform: translateX(-50%);
    border: 4px solid #fff;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    object-fit: cover;
    z-index: 2;
    flex-shrink: 0;
    background: #fff;
    /* Solid background to hide the border underneath */
  }

  .testimonial-author-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff8da;
    /* Solid light yellow instead of translucent */
    color: #eeb100;
    font-size: 35px;
  }

  .testimonial-author-info {
    width: 100%;
  }

  .testimonial-author-info h4 {
    font-size: 19px;
    font-weight: 700;
    color: #3a3737;
    margin-bottom: 5px;
  }

  .testimonial-author-info p {
    font-size: 14px;
    color: #888;
    margin: 0;
    font-weight: 500;
  }

  /* Swiper Pagination Styling (replacing arrows for cleaner look) */
  .our-testimonials-new .swiper-pagination {
    position: relative;
    margin-top: 50px;
  }

  .our-testimonials-new .swiper-pagination-bullet {
    width: 10px;
    height: 10px;
    background: #ccc;
    opacity: 1;
    transition: all 0.3s ease;
  }

  .our-testimonials-new .swiper-pagination-bullet-active {
    background: #fddb53;
    width: 25px;
    border-radius: 5px;
  }

  @media (max-width: 767px) {
    .our-testimonials-new {
      padding: 80px 0 0px;
    }

    .testimonial-card-new {
      padding: 45px 10px 40px;
    }

    our-testimonials-new .section-title p {
      margin-bottom: 0;
    }

  }
</style>

<div class="our-testimonials-new">
  <div class="container">
    <div class="row section-row mb-5">
      <div class="col-lg-12">
        <div class="section-title">
          <!-- Mini Trust Strip -->
          <div class="mini-trust-strip wow fadeInUp">
            <i class="fa-solid fa-shield-halved"></i> Trusted by 5,000+ Happy Smiles
          </div>
          <h2 class="text-anime-style-3" data-cursor="-opaque">Real Patient Reviews – Trusted Dental Clinic in Hyderabad
          </h2>
          <p class="wow fadeInUp" data-wow-delay="0.25s">See what our happy patients say about their experience with our
            dental treatments in Secunderabad and Jubilee Hills.</p>
        </div>
      </div>
    </div>

    <?php
    // Fetch testimonials from database
    try {
      $testimonials_sql = "SELECT * FROM testimonials WHERE status = 'active' ORDER BY testimonial_id ASC";
      $testimonials = fetchAll($testimonials_sql);
    } catch (Exception $e) {
      $testimonials = [];
    }
    ?>

    <div class="row">
      <div class="col-lg-12">
        <!-- Testimonial Slider Start -->
        <div class="testimonial-slider">
          <div class="swiper">
            <div class="swiper-wrapper">

              <?php if (empty($testimonials)): ?>

                <!-- Fallback Case 1: Highlighted User Example -->
                <div class="swiper-slide">
                  <div class="testimonial-card-new">
                    <img src="images/fav.png" alt="Anjali Reddy" class="testimonial-author-img">
                    <div class="testimonial-text-new">
                      “I was very nervous about my treatment, but the doctors made me feel comfortable. The results are
                      amazing!”
                    </div>
                    <div class="testimonial-author-info">
                      <h4>Anjali Reddy</h4>
                      <p>Smile Designing</p>
                      <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                          class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Fallback Case 2 -->
                <div class="swiper-slide">
                  <div class="testimonial-card-new">
                    <img src="images/fav.png" alt="Royal Saikumar" class="testimonial-author-img">
                    <div class="testimonial-text-new">
                      “This service over here is really great, best place to come for dental care.”
                    </div>
                    <div class="testimonial-author-info">
                      <h4>Royal Saikumar</h4>
                      <p>Teeth Whitening</p>
                      <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                          class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Fallback Case 3 -->
                <div class="swiper-slide">
                  <div class="testimonial-card-new">
                    <img src="images/fav.png" alt="Madhusudhana" class="testimonial-author-img">
                    <div class="testimonial-text-new">
                      “Excellent & professional doctors, staff are so friendly vibes.”
                    </div>
                    <div class="testimonial-author-info">
                      <h4>Madhusudhana</h4>
                      <p>General Dentistry</p>
                      <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                          class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                          class="fa-solid fa-star-half-stroke"></i></div>
                    </div>
                  </div>
                </div>

                <!-- Fallback Case 4 -->
                <div class="swiper-slide">
                  <div class="testimonial-card-new">
                    <img src="images/fav.png" alt="Kuncham Kumar" class="testimonial-author-img">
                    <div class="testimonial-text-new">
                      “Doctor William is very good, he assisted me very well. Had a great experience.”
                    </div>
                    <div class="testimonial-author-info">
                      <h4>Kuncham Kumar</h4>
                      <p>Dental Implants</p>
                      <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                          class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                      </div>
                    </div>
                  </div>
                </div>

              <?php else: ?>
                <!-- Database Testimonials -->
                <?php foreach ($testimonials as $testimonial): ?>
                  <div class="swiper-slide">
                    <div class="testimonial-card-new">
                      <?php if (!empty($testimonial['image'])): ?>
                        <img src="/estheti-hospital/<?= htmlspecialchars($testimonial['image']) ?>"
                          alt="<?= htmlspecialchars($testimonial['patient_name']) ?>" class="testimonial-author-img">
                      <?php else: ?>
                        <div class="testimonial-author-icon"><i class="fa-solid fa-user"></i></div>
                      <?php endif; ?>

                      <div class="testimonial-text-new">
                        “<?= htmlspecialchars($testimonial['testimonial_text']) ?>”
                      </div>

                      <div class="testimonial-author-info">
                        <h4><?= htmlspecialchars($testimonial['patient_name']) ?></h4>
                        <p>
                          <?= !empty($testimonial['treatment']) ? htmlspecialchars($testimonial['treatment']) : 'Patient' ?>
                        </p>
                        <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>

            </div>
            <!-- Testimonial Slider Pagination -->
            <div class="swiper-pagination"></div>
          </div>
        </div>
        <!-- Testimonial Slider End -->
      </div>
    </div>
  </div>
</div>
<!-- Our Testimonial Section End -->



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
          <p class="final-cta-text">Book your appointment with our expert dentists in Hyderabad and get the best dental
            care at our Secunderabad and Jubilee Hills clinics.</p>

          <div class="final-cta-buttons">
            <a href="contact.php" class="btn-yellow-solid"><i class="fa-regular fa-calendar-check"></i> Book
              Appointment</a>
            <a href="tel:+919581006663" class="btn-glass-outline"><i class="fa-solid fa-phone"></i> Call Now</a>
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