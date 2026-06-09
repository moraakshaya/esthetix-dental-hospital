<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
include 'config/database.php';


// Default Meta Values
$pageTitle = $pageTitle ?? "Esthetix - Dentist & Dental Clinic";
$metaDescription = $metaDescription ?? "Best dental clinic in Hyderabad offering advanced dental care services.";

$sidebar_services_sql = "SELECT services_id, service_name, slug FROM services WHERE status = 'active' ORDER BY services_id ASC ";
$sidebar_services = fetchAll($sidebar_services_sql);
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
  <!-- Meta -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="google-site-verification" content="cWE3c_eIe2vh9aa8vDZYXa-vxxQGpVHDNH0EmaFpRvk" />
  <meta name="author" content="Esthetic">
  <!-- Favicon Icon -->
  <link rel="shortcut icon" type="image/x-icon" href="/estheti-hospital/images/fav.png">

  <!-- Page Title -->
  <title><?= htmlspecialchars($pageTitle); ?></title>
  <meta name="description" content="<?= htmlspecialchars($metaDescription); ?>">
  <!--<meta name="keywords" content="<?= htmlspecialchars($metaKeywords); ?>">-->

  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-WG0N2D0FT5"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());

    gtag('config', 'G-WG0N2D0FT5');
  </script>
  <!-- Google Fonts Css-->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
  <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
  <!-- Bootstrap Css -->
  <link href="/estheti-hospital/css/bootstrap.min.css" rel="stylesheet" media="screen">
  <!-- SlickNav Css -->
  <link href="/estheti-hospital/css/slicknav.min.css" rel="stylesheet">
  <!-- Swiper Css -->
  <link rel="stylesheet" href="/estheti-hospital/css/swiper-bundle.min.css">
  <!-- Font Awesome Icon Css-->
  <link href="/estheti-hospital/css/all.css" rel="stylesheet" media="screen">
  <!-- Animated Css -->
  <link href="/estheti-hospital/css/animate.css" rel="stylesheet">
  <!-- Magnific Popup Core Css File -->
  <link rel="stylesheet" href="/estheti-hospital/css/magnific-popup.css">
  <!-- Mouse Cursor Css File -->
  <link rel="stylesheet" href="/estheti-hospital/css/mousecursor.css">
  <!-- Main Custom Css -->
  <link href="/estheti-hospital/css/custom.css" rel="stylesheet" media="screen">
  <style>
    .about-content-list ul li {
      position: relative;
      color: var(--primary-color);
      font-size: 16px;
      font-weight: 600;
      padding-left: 40px;
      margin-bottom: 5px;
    }

    .about-us-content .section-title p {
      max-width: 650px;
      margin: 0 auto 15px;
      color: #555;
      line-height: 1.6;
    }

    .section-row {
      margin-bottom: 0;
    }

    .testimonial-item {
      background-color: #bebebe;
    }

    .service-catagery-list ul li {
      background-color: #fddc5b;
      border: 1px solid #fddc5b;
    }

    .service-catagery-list ul li:hover {
      background-color: #FFF;
      border: 1px solid #FFF;
    }

    .service-catagery-list ul li:hover a {
      color: var(--primary-color);
    }

    .why-choose-counter-box {
      text-align: center;
    }

    .page-header {
      padding: 50px 0;
    }

    .hero.bg-image.hero-slider-layout .hero-slide::before {
      background-color: unset;
    }

    .preloader {
      background-color: #fddc5b;
    }

    .page-faq-accordion .accordion-item .accordion-body p,
    .main-menu ul li a,
    .btn-default,
    .slicknav_nav .slicknav_row,
    .slicknav_nav li a,
    .slicknav_arrow:after {
      color: #3a3737;
    }

    .slicknav_icon .slicknav_icon-bar {
      background-color: #3a3737;
    }

    body {
      color: #3a3737;
    }

    .footer-booking-title h2 {
      font-size: 38px;
    }

    .main-footer {
      background:
        linear-gradient(rgba(58, 55, 55, 0.9), rgba(58, 55, 55, 0.9)),
        /* #3a3737 with 80% opacity */
        url('https://bracesandmore.in/wp-content/uploads/2016/11/banner-image3.jpg') center/cover no-repeat;

    }

    .btn-default::before,
    .team-social-icon,
    .hero-content-footer {
      display: none;
    }

    .btn-default:hover {
      background-color: transparent;
      border: 2px solid var(--accent-color);
    }

    .btn-default::after {
      background: transparent;
    }

    .experience-counter {
      background: #fddb53;
    }

    .job-meta span,
    .section-title h3,
    .our-service .redmore-btn,
    .redmore-btn::before,
    .section-title p,
    .experience-counter .experience-counter-content h3,
    .experience-counter .experience-counter-content p {
      color: #3a3737 !important;
    }

    .service-item:hover .redmore-btn,
    .service-item:hover .redmore-btn::before {
      color: #FFF;
    }

    .section-title h3 {
      display: inline-block;
      position: relative;
      font-size: 24px;
      font-weight: 600;
      line-height: 1.4em;
      text-transform: capitalize;
      color: var(--accent-color);
      padding-left: 30px;
      margin-bottom: 6px;
    }

    .our-service {
      padding: 30px 0 30px;
      background: #fddb53;
    }

    .our-process-item .icon-box {
      position: relative;
      height: 96px;
      width: 96px;
      background-color: #3a3737;
      margin: 12px 42px 0 0;
    }









    /* ===== What We Do Section ===== */
    .what-we-do {
      background-color: #f9d85b;
      padding: 15px 0 0;
      position: relative;
      overflow: hidden;
    }

    .what-we-do-content {
      color: #000;
    }

    .what-we-do .intro-text {
      font-size: 16px;
      font-weight: 500;
      margin-bottom: 10px;
      color: #000;
    }

    .what-we-do h2 {
      font-size: 36px;
      font-weight: 700;
      line-height: 1.3;
      color: #000;
      margin-bottom: 15px;
    }

    .what-we-do .description {
      font-size: 16px;
      color: #333;
      line-height: 1.6;
      margin-bottom: 25px;
    }

    .btn-discover {
      display: inline-block;
      background-color: #fff;
      color: #000;
      font-weight: 600;
      padding: 10px 24px;
      border-radius: 6px;
      text-decoration: none;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .btn-discover:hover {
      background-color: #000;
      color: #fff;
      border-color: #000;
    }

    /* Image Area */
    .what-we-do-image {
      text-align: right;
    }

    .what-we-do-image img {
      max-width: 70%;
      height: auto;
      object-fit: contain;
      position: relative;
      z-index: 2;
      float: left;
    }

    /* Responsive */
    @media (max-width: 992px) {
      .what-we-do {
        text-align: center;
        padding: 60px 0;
      }

      .what-we-do-content {
        margin: 0 auto 30px;
      }

      .what-we-do-image {
        text-align: center;
      }

      .what-we-do h2 {
        font-size: 28px;
      }
    }

    .main-menu ul li a:hover,
    .main-menu ul li a:focus {
      color: #FFF;
    }

    .btn-default.btn-highlighted.book {
      border: 1px solid #3a3737;
    }

    .btn-default.book {
      color: #FFF;
    }

    .btn-default.book {
      background: #3a3737;
    }

    .btn-default.book:hover {
      background: #FFF;
      border: 1px solid #3a3737;
      color: #3a3737;
    }

    .main-menu ul ul {
      width: 250px;
      background-color: #3a3737;
    }

    .sub-menu li a {
      font-size: 14px !important;
      font-weight: 400 !important;
    }

    .sub-menu li a:hover {
      color: #f9d85b !important;
    }


    /* ===== Appointment Section ===== */
    .appointment-section {
      background: #f9d85b;
      padding: 70px 0 50px;
      font-family: "Onest", sans-serif;
      position: relative;
      overflow: hidden;
    }

    .appointment-content {
      padding-right: 30px;
    }

    .appointment-content .subtitle {
      display: inline-block;
      font-size: 15px;
      color: #0096d6;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 10px;
    }

    .appointment-content h2 {
      font-size: 36px;
      font-weight: 700;
      color: #000;
      line-height: 1.3;
      margin-bottom: 18px;
    }

    .appointment-content p {
      color: #333;
      font-size: 16px;
      line-height: 1.7;
      margin-bottom: 25px;
      max-width: 500px;
    }

    .appointment-content ul {
      list-style: none;
      padding: 0;
    }

    .appointment-content ul li {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 15px;
      color: #000;
      margin-bottom: 10px;
      font-weight: 500;
    }

    .appointment-content ul li i {
      color: #0096d6;
      font-size: 14px;
    }

    /* ===== Appointment Card (Form) ===== */
    .appointment-card {
      background: #fff;
      padding: 40px 35px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      position: relative;
      z-index: 2;
    }

    .appointment-card h3 {
      font-size: 22px;
      font-weight: 700;
      color: #000;
      margin-bottom: 25px;
      border-left: 4px solid #0096d6;
      padding-left: 10px;
    }

    .appointment-card .form-row {
      margin-bottom: 18px;
    }

    .appointment-card input,
    .appointment-card select,
    .appointment-card textarea {
      width: 100%;
      background: #f9fafc;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      padding: 12px 15px;
      font-size: 15px;
      transition: all 0.3s ease;
      color: #333;
    }

    .appointment-card textarea {
      resize: none;
      height: 100px;
    }

    .appointment-card input:focus,
    .appointment-card select:focus,
    .appointment-card textarea:focus {
      border-color: #0096d6;
      box-shadow: 0 0 6px rgba(0, 150, 214, 0.25);
      outline: none;
    }

    /* ===== Button ===== */
    .btn-primary {
      background: #0096d6;
      color: #fff;
      font-weight: 600;
      font-size: 15px;
      border: none;
      border-radius: 8px;
      padding: 12px 20px;
      width: 100%;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      box-shadow: 0 5px 15px rgba(0, 150, 214, 0.25);
    }

    .btn-primary:hover {
      background: #000;
      color: #fff;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    /* ===== Responsive ===== */
    @media (max-width: 992px) {
      .appointment-section {
        background: #f9d85b;
        padding: 80px 0;
      }

      .appointment-content {
        padding-right: 0;
        text-align: center;
        margin-bottom: 40px;
      }

      .appointment-content h2 {
        font-size: 28px;
      }
    }


    .our-service .section-row {
      margin-bottom: 0;
    }

    .about-img img {
      object-fit: contain;
    }

    .service-item:hover .redmore-btn,
    .service-item:hover .redmore-btn::before {
      color: #FFF !important;
    }

    .btn-default::after,
    .btn-default::before {
      content: none !important;
    }

    .btn-default {
      padding: 16px;
    }

    .our-process-item {
      margin-bottom: 30px;
    }

    .btn-default.btn-highlighted {
      padding: 16px;
    }

    /* ===== Gallery Section ===== */
    .gallery-section {
      padding: 40px 0 50px;
      background: #f9d85b;
      /* Brand yellow background */
      font-family: "Onest", sans-serif;
    }

    .gallery-section .section-title {
      text-align: center;
      margin-bottom: 50px;
    }

    .gallery-section .section-title h2 {
      font-size: 32px;
      font-weight: 700;
      color: #000;
      margin-bottom: 10px;
    }

    .gallery-section .section-title p {
      color: #333;
      max-width: 650px;
      margin: 0 auto;
      line-height: 1.6;
      font-size: 16px;
    }

    /* ===== Gallery Grid ===== */
    .gallery-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px 0;
    }

    .gallery-item {
      position: relative;
      overflow: hidden;
      border-radius: 12px;
      margin-bottom: 20px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }

    .gallery-item img {
      width: 100%;
      height: 230px;
      object-fit: cover;
      border-radius: 12px;
      transition: transform 0.4s ease, filter 0.4s ease;
    }

    .overlay-content {
      display: none;
    }

    /* ===== Hover Overlay Effect ===== */
    .overlay {
      position: absolute;
      inset: 0;
      background: rgba(255, 241, 150, 0.6);
      /* Light yellow shade overlay */
      opacity: 0;
      transition: opacity 0.4s ease;
      border-radius: 12px;
    }

    .gallery-item:hover .overlay {
      opacity: 1;
    }

    .gallery-item:hover {
      transform: translateY(-4px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    /* ===== No Zoom on Hover ===== */
    .gallery-item:hover img {
      transform: none;
      filter: brightness(1);
    }

    /* ===== Responsive ===== */
    @media (max-width: 1200px) {
      .gallery-item img {
        height: 220px;
      }
    }

    @media (max-width: 992px) {
      .gallery-item img {
        height: 200px;
      }
    }

    @media (max-width: 768px) {
      .gallery-item img {
        height: 180px;
      }
    }

    @media (max-width: 576px) {
      .gallery-item img {
        height: 160px;
      }
    }

    .footer-contact-box .footer-info-box {
      position: relative;
      padding-left: 0;
    }

    .footer-logo {
      margin-bottom: 15px;
    }

    @media(max-width: 991px) {
      .hero.bg-image.hero-slider-layout .hero-slide {
        padding: 90px 0;
      }

      .hero-content-body {
        text-align: left;

        margin-bottom: -30%;
        padding-bottom: 40px;
        border-bottom: 1px solid var(--dark-divider-color);
      }

      .hero.bg-image .hero-content {
        position: relative;
        max-width: inherit;
      }

      .hero-content .btn-default.btn-highlighted {
        margin-top: 5%;
        margin-left: 3%;
        width: 100px;
        font-size: 13px;
        padding: 8px;
        text-align: center;
      }

      .hero.bg-image.hero-slider-layout .hero-pagination {
        bottom: 0px;
      }
    }

    @media (min-width: 992px) {
      .hero.bg-image.hero-slider-layout .hero-slide {
        position: relative;
        padding: 300px 0;
      }

      .hero-content-body {
        text-align: left;

        margin-bottom: -40%;
        padding-bottom: 40px;
        border-bottom: 1px solid var(--dark-divider-color);
      }

      .hero.bg-image .hero-content {
        position: relative;
        max-width: inherit;
      }

      .hero-content .btn-default.btn-highlighted {
        margin-top: 8%;
        margin-left: 3%;
        width: 200px;
        font-size: 18px;
        text-align: center;
      }

      .hero-content .btn-default.btn-highlighted:hover {
        background-color: #FFF;
      }
    }





    /* ===== Transparent Header Wrapper ===== */
    .home-header {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 999;
      background: transparent;
    }

    .inner-header {
      position: relative;
      background: #3a3737;
    }

    /* ===== New Top Bar ===== */
    .new-top-bar {
      background: #3a3737;
      padding: 4px 0 8px;
      border-bottom: none;
    }

    .new-top-bar-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .top-bar-left {
      display: flex;
      align-items: center;
    }

    .top-bar-phone {
      display: flex;
      align-items: center;
      gap: 12px;
      color: #fff;
      font-size: 15px;
      font-weight: 500;
    }

    .top-bar-phone i {
      color: #fddb53;
    }

    .phone-divider {
      color: rgba(255, 255, 255, 0.4);
      margin: 0 5px;
    }

    .top-bar-phone a {
      color: #fff;
      text-decoration: none;
      transition: color 0.3s;
    }

    .top-bar-phone a:hover {
      color: #fddb53;
    }

    .top-bar-right {
      display: flex;
      align-items: center;
      gap: 25px;
    }

    .top-bar-social {
      display: flex;
      gap: 15px;
    }

    .top-bar-social a {
      color: #fddb53;
      font-size: 14px;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 1px solid #fddb53;
      border-radius: 50%;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .top-bar-social a:hover {
      background: #fddb53;
      color: #3a3737;
      transform: translateY(-2px);
    }

    .top-bar-emergency {
      display: flex;
      align-items: center;
      gap: 8px;
      background: #fddb53;
      color: #3a3737;
      padding: 6px 18px;
      border-radius: 30px;
      font-weight: 700;
      font-size: 14px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .top-bar-emergency:hover {
      background: #fff;
      color: #3a3737;
      box-shadow: 0 4px 10px rgba(253, 219, 83, 0.4);
    }

    /* ===== Navbar Styling ===== */
    .main-header {
      background: linear-gradient(90deg, #fddb53 0%, #fcc02a 100%);
      backdrop-filter: none;
      -webkit-backdrop-filter: none;
      border-bottom: none;
    }

    .main-header .navbar {
      padding: 5px 0 !important;
    }

    .main-menu ul li a {
      color: #3a3737 !important;
    }

    .main-menu ul li a:hover {
      color: #000 !important;
    }

    .main-menu ul li {
      margin: 0 3px !important;
    }

    /* Book Appointment Button Styles */
    .header-btn .book {
      background: #3a3737 !important;
      color: #fff !important;
      border: none !important;
      padding: 12px 25px !important;
      border-radius: 30px !important;
      transition: all 0.3s ease !important;
      display: inline-flex;
      align-items: center;
    }

    .header-btn .book i {
      margin-right: 8px;
      color: #fff;
      transition: all 0.3s ease;
    }

    .header-btn .book:hover {
      background: #fff !important;
      color: #3a3737 !important;
    }

    .header-btn .book:hover i {
      color: #3a3737;
    }

    /* Sticky Navbar on Scroll Up */
    .fixed-top-navbar {
      position: fixed !important;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
      /* background: rgba(58, 55, 55, 0.95) !important; */
      backdrop-filter: blur(8px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease-in-out !important;
      transform: translateY(-100%);
    }

    .visible-navbar {
      transform: translateY(0);
    }

    .hidden-navbar {
      transform: translateY(-100%);
    }

    /* Responsive Top Header */
    @media (max-width: 991px) {
      .home-header {
        position: relative;
        background: #3a3737;
      }
      .new-top-bar {
        display: none;
      }
      .main-header {
        padding: 5px 0;
      }
    }

    /* ========================================================
       3-COLUMN MEGA DROPDOWN  +  GLASSMORPHISM HOVER
    ======================================================== */

    /* Allow the wide dropdown to overflow the navbar */
    .navbar,
    .collapse.navbar-collapse.main-menu,
    .nav-menu-wrapper,
    #menu {
      overflow: visible !important;
    }

    /* Submenu container → wide 3-col grid */
    .main-menu ul li.submenu > ul {
      display:               grid !important;
      grid-template-columns: repeat(3, 1fr) !important;
      gap:                   5px !important;
      padding:               18px !important;
      width:                 620px !important;
      min-width:             620px !important;
      background:            linear-gradient(135deg, #fddb53 0%, #fcc02a 100%) !important;
      border:                1px solid rgba(255,255,255,0.55) !important;
      border-radius:         18px !important;
      box-shadow:            0 24px 60px rgba(0,0,0,0.18),
                             0 4px 16px rgba(253,219,83,0.35) !important;
      position:              absolute !important;
      top:                   calc(100% + 6px) !important;
      left:                  50% !important;
      translate:             -50% 0 !important;       /* centres on trigger */
      transform-origin:      top center !important;
      visibility:            hidden !important;
      opacity:               0 !important;
      transform:             scaleY(0.88) !important;
      overflow:              visible !important;
      transition:            opacity .28s ease,
                             transform .28s cubic-bezier(.16,1,.3,1),
                             visibility .28s !important;
      z-index:               9999 !important;
    }

    /* Show on hover */
    .main-menu ul li.submenu:hover > ul {
      visibility: visible !important;
      opacity:    1 !important;
      transform:  scaleY(1) !important;
    }

    /* Reset each cell */
    .main-menu ul li.submenu > ul > li {
      margin:  0 !important;
      padding: 0 !important;
      width:   100% !important;
    }

    /* Link inside each cell */
    .main-menu ul li.submenu > ul > li > a {
      display:        block !important;
      color:          #3a3737 !important;
      font-size:      13px !important;
      font-weight:    600 !important;
      padding:        9px 13px !important;
      border-radius:  10px !important;
      border:         1px solid transparent !important;
      background:     transparent !important;
      white-space:    nowrap !important;
      overflow:       hidden !important;
      text-overflow:  ellipsis !important;
      transition:     all .22s ease !important;
    }

    /* ── Glassmorphism hover ── */
    .main-menu ul li.submenu > ul > li > a:hover {
      color:              #1a1a1a !important;
      background:         rgba(255,255,255,0.52) !important;
      backdrop-filter:    blur(14px) saturate(200%) !important;
      -webkit-backdrop-filter: blur(14px) saturate(200%) !important;
      border-color:       rgba(255,255,255,0.75) !important;
      box-shadow:         0 4px 18px rgba(0,0,0,0.1),
                          inset 0 1px 0 rgba(255,255,255,0.9) !important;
      transform:          translateY(-1px) !important;
    }

    /* Hide mega-menu on mobile (slicknav handles it) */
    @media (max-width: 991px) {
      .main-menu ul li.submenu > ul {
        display: none !important;
      }
    }
  </style>



</head>

<body>

  <!-- Preloader Start -->
  <div class="preloader">
    <div class="loading-container">
      <div class="loading"></div>
      <div id="loading-icon"><img src="images/fav.png" alt=""></div>
    </div>
  </div>
  <!-- Preloader End -->


  <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
  <div class="header-wrapper <?= ($currentPage == 'index.php') ? 'home-header' : 'inner-header' ?>">
    <!-- Top Header Start -->
    <div class="new-top-bar">
      <div class="container">
        <div class="new-top-bar-container">
          <!-- Left: Phones -->
          <div class="top-bar-left">
            <div class="top-bar-phone">
              <i class="fa-solid fa-phone"></i>
              <a href="tel:9581006663">Secunderabad: 9581006663</a>
              <span class="phone-divider">|</span>
              <a href="tel:8341497999">Jubilee Hills: 8341497999</a>
            </div>
          </div>

          <!-- Right: Social & Emergency -->
          <div class="top-bar-right">
            <div class="top-bar-social">
              <a href="https://www.facebook.com/Esthetix.Dental.Clinic" target="_blank" aria-label="Facebook"><i
                  class="fa-brands fa-facebook-f"></i></a>
              <a href="https://www.instagram.com/esthetixdental.in" target="_blank" aria-label="Instagram"><i
                  class="fa-brands fa-instagram"></i></a>
              <a href="https://www.youtube.com/@esthetix.dental" target="_blank" aria-label="YouTube"><i
                  class="fa-brands fa-youtube"></i></a>
              <a href="https://in.pinterest.com/esthetixdentalcare/" target="_blank" aria-label="Twitter"><i
                  class="fa-brands fa-pinterest"></i></a>
            </div>
            <a href="tel:9581006663" class="top-bar-emergency">
              <i class="fa-solid fa-truck-medical"></i> Emergency
            </a>
          </div>
        </div>
      </div>
    </div>
    <!-- Top Header End -->

    <!-- Header Start -->
    <header class="main-header">
      <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
          <div class="container">
            <!-- Logo Start -->
            <a class="navbar-brand" href="/estheti-hospital/index">
              <img src="/estheti-hospital/images/logo-01.png" alt="Esthetix Logo" style="height: 55px; width: auto; object-fit: contain;">
            </a>
            <!-- Logo End -->

            <!-- Main Menu Start -->
            <div class="collapse navbar-collapse main-menu">
              <div class="nav-menu-wrapper">
                <ul class="navbar-nav mr-auto" id="menu">
                  <li class="nav-item"><a class="nav-link" href="/estheti-hospital/about">About</a></li>
                  <li class="nav-item submenu"><a class="nav-link" href="/estheti-hospital/services">Services</a>
                    <ul class="sub-menu">
                      <?php foreach ($sidebar_services as $sidebar_service): ?>
                        <li>
                          <a class="nav-item"
                            href="/estheti-hospital/service-details/<?= urlencode($sidebar_service['slug']) ?>">
                            <?= htmlspecialchars($sidebar_service['service_name']) ?>
                          </a>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  </li>
                  <li class="nav-item"><a class="nav-link" href="/estheti-hospital/doctor">Doctors</a></li>
                  <li class="nav-item"><a class="nav-link" href="/estheti-hospital/gallery">Gallery</a></li>
                  <li class="nav-item"><a class="nav-link" href="/estheti-hospital/blogs">Blog</a></li>
                  <li class="nav-item"><a class="nav-link" href="/estheti-hospital/contact">Contact</a></li>
                  <li class="nav-item mobile-menu-cta"><a href="/estheti-hospital/appointment">Book Appointment</a></li>
                </ul>
              </div>
              <!-- Let's Start Button Start -->
              <div class="header-btn d-inline-flex">
                <a href="/estheti-hospital/appointment" class="btn-default btn-highlighted book"><i
                    class="fa-solid fa-calendar-check"></i> Book Appointment</a>
              </div>
              <!-- Let's Start Button End -->
            </div>
            <!-- Main Menu End -->
            <div class="navbar-toggle"></div>
          </div>
        </nav>
        <div class="responsive-menu"></div>
      </div>
    </header>
    <!-- Header End -->
  </div>

  <!-- Scroll Up Sticky Logic -->
  <style>
    /* Robust Sticky Navbar */
    header.main-header .fixed-top-navbar {
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      width: 100% !important;
      z-index: 9999 !important;
      background: linear-gradient(90deg, #fddb53 0%, #fcc02a 100%) !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
      animation: slideDownNavbar 0.4s ease-in-out forwards !important;
    }

    @keyframes slideDownNavbar {
      from {
        transform: translateY(-100%);
      }

      to {
        transform: translateY(0);
      }
    }

    /* Hide Mobile CTA on Desktop */
    .mobile-menu-cta {
      display: none !important;
    }

    /* Mobile Navbar Redesign - 80/20 Split & 3D Hamburger */
    @media (max-width: 991px) {
      .header-sticky .container {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: nowrap !important;
        padding-top: 0px !important;
        padding-bottom: 0px !important;
      }

      .navbar-brand {
        flex: 0 0 80% !important;
        max-width: 60% !important;
        margin: 0 !important;
        padding: 0 !important;
      }

      .navbar-brand img {
        height: 45px !important;
      }

      .responsive-menu {
        flex: 0 0 20% !important;
        display: flex !important;
        justify-content: flex-end !important;
        position: static !important;
      }

      .slicknav_menu {
        background: transparent !important;
        padding: 0 !important;
        width: 100% !important;
      }

      .slicknav_menutxt {
        display: none !important;
      }

      /* Luxury 3D Button - Liquid Gold Aesthetic */
      .slicknav_btn {
        width: 44px !important;
        height: 44px !important;
        border-radius: 50% !important;
        background: radial-gradient(circle at 35% 35%, #fffef0 0%, #fddb53 45%, #d4b100 100%) !important;
        box-shadow: 
            /* Deep outer shadow for elevation */
            0 12px 24px rgba(179, 139, 0, 0.5), 
            /* Specular highlight for sharp edge */
            inset 2px 2px 4px rgba(255, 255, 255, 0.9),
            /* Soft inner shadows for depth */
            inset -4px -4px 10px rgba(0, 0, 0, 0.1),
            0 4px 6px rgba(0, 0, 0, 0.15) !important;
        border: 1px solid rgba(253, 219, 83, 0.8) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 !important;
        margin: 0 !important;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        position: relative !important;
        z-index: 1001 !important;
      }

      .slicknav_btn:active {
        transform: scale(0.92) !important;
        box-shadow: 
            0 5px 10px rgba(179, 139, 0, 0.3), 
            inset 6px 6px 12px rgba(0, 0, 0, 0.15),
            inset -2px -2px 6px rgba(255, 255, 255, 0.6) !important;
      }

      /* 3D 'Plank' Icon Styling */
      .slicknav_icon {
        width: 20px !important;
        height: 2px !important;
        background: linear-gradient(180deg, #444 0%, #111 100%) !important;
        position: relative !important;
        display: block !important;
        margin: 0 !important;
        float: none !important;
        border-radius: 4px !important;
        box-shadow: 0 3px 5px rgba(0, 0, 0, 0.3) !important;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        border-top: 1px solid rgba(255, 255, 255, 0.2) !important;
      }

      .slicknav_icon:before,
      .slicknav_icon:after {
        content: "" !important;
        position: absolute !important;
        width: 100% !important;
        height: 3px !important;
        background: linear-gradient(180deg, #444 0%, #111 100%) !important;
        left: 0 !important;
        border-radius: 4px !important;
        box-shadow: 0 3px 5px rgba(0, 0, 0, 0.3) !important;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        border-top: 1px solid rgba(255, 255, 255, 0.2) !important;
      }

      .slicknav_icon:before { top: -7px !important; }
      .slicknav_icon:after { bottom: -6px !important; }

      /* Dynamic 'X' State with Elastic Feel */
      .slicknav_btn.slicknav_open .slicknav_icon,
      .slicknav_menu .slicknav_open.slicknav_btn .slicknav_icon {
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
        border-top: none !important;
        border-bottom: none !important;
      }

      .slicknav_btn.slicknav_open .slicknav_icon:before,
      .slicknav_menu .slicknav_open.slicknav_btn .slicknav_icon:before {
        transform: translateY(7px) rotate(45deg) scale(1.1) !important;
        top: -7px !important; /* Matches new user offset */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2) !important;
        background: #111 !important;
      }

      .slicknav_btn.slicknav_open .slicknav_icon:after,
      .slicknav_menu .slicknav_open.slicknav_btn .slicknav_icon:after {
        transform: translateY(-6px) rotate(-45deg) scale(1.1) !important;
        bottom: -6px !important; /* Matches new user offset */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2) !important;
        background: #111 !important;
      }

      /* Hide standard bars if they exist */
      .slicknav_icon-bar {
        display: none !important;
      }

      /* Compact Light Yellow Overlay: Fixed non-scrolling container */
      .slicknav_nav {
        position: fixed !important;
        top: 65px !important;
        left: 0 !important;
        width: 100vw !important;
        height: auto !important;
        max-height: 90vh !important; /* Allow more room for sub-menu growth */
        background: rgba(254, 251, 232, 0.99) !important;
        backdrop-filter: blur(15px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(15px) saturate(180%) !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        justify-content: flex-start !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
        transition: all 0.5s cubic-bezier(0.19, 1, 0.22, 1) !important;
        transform: translateY(-20px) !important;
        z-index: 10000 !important;
        padding: 15px 40px !important;
        margin: 0 !important;
        overflow: visible !important; /* Disable main container scroll */
        border-top: 1px solid rgba(17, 17, 17, 0.08) !important;
        border-radius: 0 0 15px 15px !important;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12) !important;
      }

      /* Reveal: Slide and Fade from Navbar Border */
      body.mobile-menu-active .slicknav_nav {
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
        transform: translateY(0) !important;
      }

      /* Scroll Lock when menu is open */
      body.mobile-menu-active {
        overflow: hidden !important;
        height: 100vh !important;
      }

      .slicknav_nav li {
        width: 100% !important;
        text-align: left !important;
        margin: 4px 0 !important; /* Tighter margins for compact look */
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.5s cubic-bezier(0.19, 1, 0.22, 1) !important;
        list-style: none !important;
      }

      /* Staggered Entrance Overlay - Using body class for maximum reliability */
      body.mobile-menu-active .slicknav_nav li {
        opacity: 1 !important;
        transform: translateY(0) !important;
      }

      body.mobile-menu-active .slicknav_nav li:nth-child(1) { transition-delay: 0.1s !important; }
      body.mobile-menu-active .slicknav_nav li:nth-child(2) { transition-delay: 0.15s !important; }
      body.mobile-menu-active .slicknav_nav li:nth-child(3) { transition-delay: 0.2s !important; }
      body.mobile-menu-active .slicknav_nav li:nth-child(4) { transition-delay: 0.25s !important; }
      body.mobile-menu-active .slicknav_nav li:nth-child(5) { transition-delay: 0.3s !important; }
      body.mobile-menu-active .slicknav_nav li:nth-child(6) { transition-delay: 0.35s !important; }

      .slicknav_nav li a, 
      .slicknav_nav .slicknav_row {
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #111111 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 14px 20px !important;
        text-decoration: none !important;
        position: relative !important;
        overflow: hidden !important;
        
        /* Premium 3D Glassmorphism Card Effect */
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.6) 0%, rgba(255, 255, 255, 0.3) 100%) !important;
        backdrop-filter: blur(15px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(15px) saturate(180%) !important;
        border: 1px solid rgba(255, 255, 255, 0.8) !important;
        border-radius: 12px !important;
        box-shadow: 
            0 6px 15px rgba(0, 0, 0, 0.08),
            inset 0 1px 1px rgba(255, 255, 255, 1) !important;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
        margin-bottom: 2px !important;
        cursor: pointer !important;
      }

      /* Fix for 'Services' nested text background - Ensure transparency on all states */
      .slicknav_nav .slicknav_row a,
      .slicknav_nav .slicknav_item a,
      .slicknav_nav .slicknav_row a:hover,
      .slicknav_nav .slicknav_item a:hover,
      .slicknav_nav .slicknav_row a:active,
      .slicknav_nav .slicknav_item a:active {
          background: transparent !important;
          border: none !important;
          box-shadow: none !important;
          padding: 0 !important;
          margin: 0 !important;
          backdrop-filter: none !important;
          -webkit-backdrop-filter: none !important;
      }

      /* Diagonal Gloss Shine */
      .slicknav_nav li a:before,
      .slicknav_nav .slicknav_row:before {
          content: "";
          position: absolute;
          top: -100%;
          left: -100%;
          width: 200%;
          height: 200%;
          background: linear-gradient(
              45deg,
              transparent 0%,
              rgba(255, 255, 255, 0.1) 45%,
              rgba(255, 255, 255, 0.4) 50%,
              rgba(255, 255, 255, 0.1) 55%,
              transparent 100%
          );
          transform: rotate(-45deg);
          transition: all 0.6s ease;
          pointer-events: none;
      }

      body.mobile-menu-active .slicknav_nav li a:hover:before,
      body.mobile-menu-active .slicknav_nav .slicknav_row:hover:before,
      body.mobile-menu-active .slicknav_nav li a:active:before {
          left: 100%;
          top: 100%;
      }

      /* Pressed & Hover States */
      .slicknav_nav li a:active,
      .slicknav_nav .slicknav_row:active,
      .slicknav_nav li a:hover,
      .slicknav_nav .slicknav_row:hover {
          transform: scale(0.96) translateY(2px) !important;
          background: #fddb53 !important; /* Solid Brand Yellow */
          color: #111111 !important;
          border-color: #e6c547 !important; /* Slightly darker yellow border */
          box-shadow: 
              0 2px 8px rgba(0, 0, 0, 0.1),
              inset 0 1px 0 rgba(255, 255, 255, 0.5) !important;
      }

      /* Hover Glow Shine Effect Shift */
      body.mobile-menu-active .slicknav_nav li a:hover:before,
      body.mobile-menu-active .slicknav_nav .slicknav_row:hover:before {
          left: 100%;
          top: 100%;
          background: linear-gradient(
              45deg,
              transparent 0%,
              rgba(255, 255, 255, 0.4) 50%,
              transparent 100%
          ) !important;
      }
      
      /* '+' Icon for Parent Items */
      .slicknav_arrow {
          display: inline-block !important;
          font-size: 0 !important;
          position: relative !important;
          width: 20px !important;
          height: 20px !important;
      }

      .slicknav_arrow:after {
          content: '+' !important;
          font-family: inherit !important;
          font-size: 20px !important;
          font-weight: 400 !important;
          color: #111111 !important;
          position: absolute !important;
          right: 0 !important;
          top: -2px !important;
          transition: all 0.3s ease !important;
      }

      /* Change to Minus when Open */
      .slicknav_open > .slicknav_item .slicknav_arrow:after,
      .slicknav_open > .slicknav_row .slicknav_arrow:after {
          content: '-' !important;
          transform: rotate(180deg) !important;
      }

      /* Show Mobile CTA on Mobile */
      .mobile-menu-cta {
          display: block !important;
          margin-top: 20px !important;
          width: 100% !important;
      }

        .slicknav_nav .mobile-menu-cta a {
            background: #111111 !important;
            color: #fddb53 !important;
            text-align: center !important;
            justify-content: center !important;
            border-radius: 12px !important;
            padding: 16px !important;
            margin-top: 15px !important;
            font-weight: 800 !important;
            letter-spacing: 1px !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
            border: none !important;
            transform: scale(1) !important;
        }

        .slicknav_nav .mobile-menu-cta a:active {
            transform: scale(0.96) translateY(2px) !important;
        }

        .slicknav_nav .mobile-menu-cta a:after {
            display: none !important; /* Hide '+' icon for button */
        }

        /* Scrollable Sub-menu for Services */
        .slicknav_nav .sub-menu {
            max-height: 220px !important;
            overflow-y: auto !important;
            background: rgba(0, 0, 0, 0.02) !important;
            border-radius: 12px !important;
            margin: 15px 0 !important;
            padding: 10px !important; /* Proper container padding */
            border-left: 3px solid #fddb53 !important;
        }

        /* Premium Scrollbar Styling */
        .slicknav_nav .sub-menu::-webkit-scrollbar {
            width: 4px !important;
        }
        .slicknav_nav .sub-menu::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05) !important;
        }
        .slicknav_nav .sub-menu::-webkit-scrollbar-thumb {
            background: #fddb53 !important;
            border-radius: 10px !important;
        }
        
        .slicknav_nav .sub-menu li {
            margin-bottom: 10px !important; /* Vertical spacing between cards */
        }

        .slicknav_nav .sub-menu li a {
            font-size: 13px !important;
            text-transform: capitalize !important;
            letter-spacing: 0.5px !important;
            padding: 10px 15px !important; /* Breathable card padding */
            border: 1px solid rgba(255, 255, 255, 0.5) !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04) !important;
        }
        
        .slicknav_nav .sub-menu li:last-child {
            margin-bottom: 0 !important;
        }
      }
    
  </style>

  
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const navbar = document.querySelector(".header-sticky");
      const headerParent = document.querySelector(".main-header");

      // Safety check just in case
      if (!navbar || !headerParent) return;

      function handleScroll() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > 50) {
          // Apply min-height to prevent layout jumping
          if (!headerParent.style.minHeight) {
            headerParent.style.minHeight = navbar.offsetHeight + "px";
          }
          // Always fix at top once past threshold
          navbar.classList.add("fixed-top-navbar");
        } else {
          // Remove state when near the top
          headerParent.style.minHeight = "";
          navbar.classList.remove("fixed-top-navbar");
        }
      }

      // Initial check on load
      handleScroll();

      window.addEventListener("scroll", handleScroll, { passive: true });
    });
  </script>