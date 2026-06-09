<?php

$pageTitle = "Book Appointment | Esthetix Dental";
$metaDescription = "Book your appointment at Esthetix Dental in West Marredpally, Secunderabad, Jubilee Hills, and Hyderabad for expert, personalized dental care. Schedule a consultation for implants, Invisalign, root canal treatment, cosmetic dentistry, and complete oral health solutions with our experienced team.";


require_once 'includes/mail_handler.php';

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_appointment'])) {
    $mail_handler = new MailHandler();

    // Sanitize input data
    $data = $mail_handler->sanitizeInput($_POST);

    // Validate required fields
    $required_fields = ['name', 'email', 'phone', 'location', 'treatment'];
    $errors = $mail_handler->validateRequiredFields($data, $required_fields);

    // Validate email
    if (!empty($data['email']) && !$mail_handler->validateEmail($data['email'])) {
        $errors[] = 'Please enter a valid email address';
    }

    // Validate phone number (basic validation)
    if (!empty($data['phone']) && !preg_match('/^[0-9+\-\s()]{10,15}$/', $data['phone'])) {
        $errors[] = 'Please enter a valid phone number';
    }

    // Validate date (should not be in the past)
    if (!empty($data['date']) && strtotime($data['date']) < strtotime('today')) {
        $errors[] = 'Appointment date cannot be in the past';
    }

    if (empty($errors)) {
        try {
            // Send emails
            $results = $mail_handler->sendAppointmentEmails($data);

            if ($results['admin']['success'] && $results['patient']['success']) {
                $message = 'Thank you! Your appointment request has been submitted successfully. We will contact you shortly to confirm your appointment.';
                $message_type = 'success';

                // Clear form data after successful submission
                $_POST = [];
            } else {
                $message = 'There was an error sending your appointment request. Please try again or contact us directly.';
                $message_type = 'error';
            }
        } catch (Exception $e) {
            $message = 'An unexpected error occurred. Please try again or contact us directly.';
            $message_type = 'error';
        }
    } else {
        $message = 'Please correct the following errors:<br>' . implode('<br>', $errors);
        $message_type = 'error';
    }
}

include 'header.php';
?>

<style>
    .appointment-page-header {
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

    .appointment-page-header .page-header-box {
        text-align: center !important;
        padding-left: 0;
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
        margin: 15px auto 30px;
    }

    .appointment-page-header .page-header-box ol {
        justify-content: center !important;
    }

    .appointment-page-header::after {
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
        .appointment-page-header {
            height: 60vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }

        .page-header-box h1 {
            font-size: 40px !important;
        }

        .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 991px) {
        .appointment-page-header {
            height: 40vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }

        .page-header-box h1 {
            font-size: 40px !important;
        }

        .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 767px) {
        .appointment-page-header {
            height: 40vh !important;
            clip-path: ellipse(250% 100% at 50% 0%);
            padding: 0 !important;
        }

        .page-header-box h1 {
            font-size: 26px !important;
        }

        .header-description {
            font-size: 14px;
        }

        .page-header-box ol .breadcrumb-item {
            font-size: 12px !important;
        }
    }

    /* Form light yellow background */
    .appointment-form {
        background: #fffdf0 !important;
    }

    /* Input / select / textarea yellow hover & focus border */
    .appointment-form .form-control:hover {
        border-color: #fddb53 !important;
        outline: none;
    }

    .appointment-form .form-control:focus {
        border-color: #fddb53 !important;
        box-shadow: 0 0 0 3px rgba(253, 219, 83, 0.25) !important;
        outline: none;
    }


    @media (max-width: 767px) {
        .section-title {
            margin-bottom: 10px !important;
        }

        .section-title h3 {
            font-size: 14px !important;
            line-height: 1.4;
            text-align: left;
        }

        .section-title h2 {
            font-size: 20px !important;
            line-height: 1.3;
            text-align: left;
        }

        .section-title h3::before {
            background: none;
        }

        .section-title h3 {
            padding-left: 0;
            margin-bottom: 10px;
        }
    }

    @media (max-width: 767px) {

        /* Form container */
        .appointment-form {
            padding: 10px !important;
            border-radius: 12px;
            overflow: hidden;
        }

        /* Inputs */
        .appointment-form .form-control {
            height: 48px !important;
            font-size: 14px;
            padding: 10px 15px !important;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box;
        }

        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-size: 12px;
            background-position: right 15px center;
            background-repeat: no-repeat;
        }

        /* Textarea */
        .appointment-form textarea.form-control {
            height: auto !important;
            min-height: 100px;
        }

        /* Button */
        .appointment-form .btn-default {
            font-size: 16px !important;
            padding: 12px !important;
        }

        /* Stack spacing */
        .form-group {
            margin-bottom: 15px !important;
        }

        .form-group.col-lg-6,
        .form-group.col-md-6 {
            width: 100%;
        }

        .quick-contact-glass {
            padding: 8px 0px !important;
        }

        .qc-title {
            font-size: 16px !important;
        }

        .qc-subtitle {
            font-size: 12px !important;
        }

        .qc-contact-chip {
            font-size: 12px !important;
            padding: 8px 12px !important;
        }

        .qc-icon-ring {
            width: 40px !important;
            height: 40px !important;
            font-size: 15px !important;
        }

        .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        .form-group {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .qc-glass-inner {
            padding: 0px 0px !important;
        }

        .qc-contact-chip i {
            font-size: 11px !important;
        }
    }


    .trust-line {
        color: #444;
        font-size: 16px;
        margin: 15px 0;
    }

    .trust-line i {
        margin-right: 5px;
    }

    @media (max-width: 767px) {
        .trust-line {
            font-size: 12px !important;
            line-height: 1.6;
        }
    }

    .quick-contact-glass {
        margin-top: 20px;
        border-radius: 20px;
        padding: 3px;
        background: rgba(255, 255, 255, 0.25);
        border: 1.5px solid rgba(253, 219, 83, 0.45);
        box-shadow:
            0 20px 60px rgba(253, 219, 83, 0.15),
            0 8px 24px rgba(0, 0, 0, 0.08),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        transform: perspective(800px) rotateX(2deg);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .quick-contact-glass:hover {
        transform: perspective(800px) rotateX(0deg) translateY(-4px);
        box-shadow:
            0 30px 70px rgba(253, 219, 83, 0.22),
            0 12px 30px rgba(0, 0, 0, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
    }

    .qc-glass-inner {
        background: linear-gradient(145deg,
                rgba(255, 255, 255, 0.90) 0%,
                rgba(255, 255, 255, 0.75) 60%,
                rgba(255, 253, 240, 0.85) 100%);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-radius: 18px;
        padding: 32px 28px 28px;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.95);
        position: relative;
        overflow: hidden;
    }

    .qc-glass-inner::before {
        content: '';
        position: absolute;
        top: -40%;
        left: -20%;
        width: 60%;
        height: 80%;
        background: radial-gradient(ellipse, rgba(255, 255, 255, 0.7) 0%, transparent 70%);
        pointer-events: none;
    }

    .qc-icon-ring {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #fddb53;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        box-shadow: 0 6px 20px rgba(253, 219, 83, 0.5), 0 2px 6px rgba(0, 0, 0, 0.08);
        font-size: 22px;
        color: #111;
    }

    .qc-title {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 6px;
    }

    .qc-subtitle {
        font-size: 14px;
        color: #666;
        margin-bottom: 20px;
        letter-spacing: 0.3px;
    }

    .qc-contact-row {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .qc-contact-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fddb53;
        color: #111;
        font-weight: 600;
        font-size: 16px;
        padding: 12px 24px;
        border-radius: 50px;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(253, 219, 83, 0.4), 0 2px 6px rgba(0, 0, 0, 0.07);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .qc-contact-chip:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(253, 219, 83, 0.55), 0 4px 10px rgba(0, 0, 0, 0.1);
        color: #111;
        text-decoration: none;
    }

    .qc-contact-chip i {
        font-size: 15px;
    }


    /* Final CTA Section Styles from Index */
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
        font-size: 34px;
        font-weight: 700;
        color: #fff !important;
        margin-bottom: 12px;
    }

    .final-cta-title span {
        color: #fddb53 !important;
    }

    .final-cta-text {
        font-size: 15px;
        color: rgba(255, 255, 255, 0.8) !important;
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
        text-decoration: none !important;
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
        text-decoration: none !important;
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
        border: none !important;
    }

    @media (max-width: 767px) {

        .final-cta-section {
            padding: 60px 0 30px;
        }

        .final-cta-section .container {
            padding: 0;
            margin: 0;
        }

        .final-cta-title {
            font-size: 22px !important;
            font-weight: 700;
            color: #fff !important;
            margin-bottom: 12px;
        }

        .final-cta-content {
            padding: 34px 0px;
        }

        .final-cta-text {
            font-size: 14px !important;
        }

        .final-cta-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .btn-yellow-solid {
            padding: 10px 20px !important;
            font-size: 14px;
        }

        .btn-glass-outline {
            padding: 10px 20px !important;
            font-size: 14px;
        }

        .final-cta-wave svg {
            height: 40px;
        }
    }
</style>




<!-- Page Header Start -->
<div class="page-header appointment-page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box text-center">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Book Your Appointment</h1>
                    <nav class="wow fadeInUp" style="display: flex; justify-content: center;">
                        <ol class="breadcrumb" style="justify-content: center !important;">
                            <li class="breadcrumb-item"><a href="index">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Book appointment</li>
                        </ol>
                    </nav>
                    <p class="header-description wow fadeInUp" data-wow-delay="0.2s">
                        Schedule your visit with our dental experts for safe and comfortable treatment.
                    </p>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->



<!-- Page Book Appointment Section Start -->
<div class="page-book-appointment">
    <div class="container">
        <div class="row section-row align-items-center">
            <div class="col-lg-12">
                <!-- Section Title Start -->
                <div class="section-title text-center" style="margin-bottom: 40px;">
                     <h2 class="text-anime-style-3" data-cursor="-opaque">Schedule Your Visit</h2>
                    <h3 class="wow fadeInUp"
                        style="text-transform: none; font-size: 18px; color: #555; font-weight: normal; margin-bottom: 15px;">
                        Book your dental appointment and choose your preferred time. Our team will confirm your visit
                        shortly.</h3>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <!-- Appointment Form Start -->
                <div class="appointment-form wow fadeInUp"
                    style="padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 15px; background: #fff;">
                    <div class="appointment-form-content">
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?>"
                                role="alert">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- Form Start -->
                    <form id="appointmentForm" action="appointment.php" method="POST" data-toggle="validator"
                        novalidate>
                        <div class="row">
                            <div class="form-group col-lg-12 mb-4">
                                <input type="text" name="name" class="form-control" id="name" placeholder="Full Name"
                                    value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                                    required=""
                                    style="height: 55px; border-radius: 8px; border: 1px solid #ddd; padding: 10px 20px;">
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-lg-6 col-md-6 mb-4">
                                <input type="text" name="phone" class="form-control" id="phone"
                                    placeholder="Phone Number"
                                    value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                                    required=""
                                    style="height: 55px; border-radius: 8px; border: 1px solid #ddd; padding: 10px 20px;">
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-lg-6 col-md-6 mb-4">
                                <input type="email" name="email" class="form-control" id="email" placeholder="Email ID"
                                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                    required=""
                                    style="height: 55px; border-radius: 8px; border: 1px solid #ddd; padding: 10px 20px;">
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-lg-6 col-md-6 mb-4">
                                <select name="location" class="form-control" id="location" required
                                    style="height: 55px; border-radius: 8px; border: 1px solid #ddd; padding: 10px 20px; color: #555; width: 100%;">
                                    <option value="" disabled selected>Preferred Location</option>
                                    <option value="Secunderabad">Secunderabad</option>
                                    <option value="Jubilee Hills">Jubilee Hills</option>
                                </select>
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-lg-6 col-md-6 mb-4">
                                <select name="treatment" class="form-control" id="treatment" required
                                    style="height: 55px; border-radius: 8px; border: 1px solid #ddd; padding: 10px 20px; color: #555; width: 100%;">
                                    <option value="" disabled selected>Select Treatment</option>
                                    <option value="General Consultation">General Consultation</option>
                                    <?php
                                    if (isset($sidebar_services) && !empty($sidebar_services)) {
                                        foreach ($sidebar_services as $service) {
                                            echo '<option value="' . htmlspecialchars($service['service_name']) . '">' . htmlspecialchars($service['service_name']) . '</option>';
                                        }
                                    } else {
                                        ?>
                                        <option value="Teeth Whitening">Teeth Whitening</option>
                                        <option value="Dental Implants">Dental Implants</option>
                                        <option value="Root Canal">Root Canal</option>
                                        <option value="Orthodontics/Braces">Orthodontics/Braces</option>
                                        <option value="Cosmetic Dentistry">Cosmetic Dentistry</option>
                                        <option value="Pediatric Dentistry">Pediatric Dentistry</option>
                                        <option value="Gum Treatment">Gum Treatment</option>
                                        <option value="Smile Designing">Smile Designing</option>
                                    <?php } ?>
                                    <option value="Other">Other</option>
                                </select>
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-lg-12 mb-4">
                                <textarea rows="4" name="message" class="form-control" id="message"
                                    placeholder="Message (Optional)"
                                    style="border-radius: 8px; border: 1px solid #ddd; padding: 15px 20px; width: 100%;"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                            </div>
                            <div class="col-md-12 text-center mt-2">
                                <button type="submit" name="submit_appointment" class="btn-default"
                                    style="width: 100%; padding: 15px; font-size: 18px; border-radius: 8px;">Book
                                    Appointment</button>
                                <div id="msgSubmit" class="h3 hidden"></div>
                            </div>

                            <!-- Small Trust Line -->
                            <div class="col-md-12 text-center mt-4 pt-2">
                                <p class="trust-line">
                                    <strong>
                                        <i class="fa fa-check text-success"></i> Quick confirmation
                                        &nbsp;&nbsp;•&nbsp;&nbsp;
                                        <i class="fa fa-check text-success"></i> Minimal waiting time
                                        &nbsp;&nbsp;•&nbsp;&nbsp;
                                        <i class="fa fa-check text-success"></i> Comfortable care
                                    </strong>
                                </p>
                            </div>

                            <!-- Quick Contact Option -->
                            <div class="col-md-12">
                                <div class="quick-contact-glass">
                                    <div class="qc-glass-inner">
                                        <div class="qc-icon-ring">
                                            <i class="fa fa-headphones"></i>
                                        </div>
                                        <h4 class="qc-title">Need help booking?</h4>
                                        <p class="qc-subtitle">Our team is ready to assist you</p>
                                        <div class="qc-contact-row">
                                            <a href="tel:+918008044704" class="qc-contact-chip">
                                                <i class="fa fa-phone"></i>
                                                <span>+91 80080 44704</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <!-- Form End -->
                </div>
                <!-- Appointment Form End -->
            </div>
        </div>
    </div>
</div>
<!-- Book Appointment Section End -->



<!-- ===================== FINAL CTA SECTION START ===================== -->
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
                    <h2 class="final-cta-title">Start Your <span>Dental Care</span> Today</h2>
                    <p class="final-cta-text">Book your appointment now and get expert treatment without delay.</p>

                    <div class="final-cta-buttons">
                        <a href="#appointmentForm" class="btn-yellow-solid"><i class="fa-regular fa-calendar-check"></i>
                            Book Now</a>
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('appointmentForm');
        const dateInput = document.getElementById('date');
        const phoneInput = document.getElementById('phone');
        const emailInput = document.getElementById('email');

        // Set minimum date to today
        if (dateInput) {
            const today = new Date().toISOString().split('T')[0];
            dateInput.setAttribute('min', today);
        }

        // Phone number formatting
        if (phoneInput) {
            phoneInput.addEventListener('input', function (e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 0) {
                    if (value.length <= 3) {
                        value = value;
                    } else if (value.length <= 6) {
                        value = value.slice(0, 3) + '-' + value.slice(3);
                    } else if (value.length <= 10) {
                        value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6);
                    } else {
                        value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
                    }
                }
                e.target.value = value;
            });
        }

        // Form submission handling
        if (form) {
            form.addEventListener('submit', function (e) {
                // Basic client-side validation
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(function (field) {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });

                // Validate email
                if (emailInput && emailInput.value) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(emailInput.value)) {
                        isValid = false;
                        emailInput.classList.add('is-invalid');
                    } else {
                        emailInput.classList.remove('is-invalid');
                    }
                }

                // Validate phone
                if (phoneInput && phoneInput.value) {
                    const phoneRegex = /^[0-9+\-\s()]{10,15}$/;
                    if (!phoneRegex.test(phoneInput.value)) {
                        isValid = false;
                        phoneInput.classList.add('is-invalid');
                    } else {
                        phoneInput.classList.remove('is-invalid');
                    }
                }

                // Validate date
                if (dateInput && dateInput.value) {
                    const selectedDate = new Date(dateInput.value);
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);

                    if (selectedDate < today) {
                        isValid = false;
                        dateInput.classList.add('is-invalid');
                    } else {
                        dateInput.classList.remove('is-invalid');
                    }
                }

                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields correctly.');
                    return false;
                }

                // Show loading state
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Submitting...';
                }
            });
        }

        // Clear validation classes on input
        const inputs = form.querySelectorAll('input, select');
        inputs.forEach(function (input) {
            input.addEventListener('input', function () {
                this.classList.remove('is-invalid');
            });
        });
    });
</script>