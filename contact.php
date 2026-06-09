<?php
$pageTitle = "Contact us | Esthetix Dental";
$metaDescription = "Contact Esthetix Dental in West Marredpally, Secunderabad, Jubilee Hills, and Hyderabad for expert dental care and personalized treatment. Book an appointment, get directions, or speak with our friendly team for implants, Invisalign, cosmetic dentistry, and complete oral health solutions.";
require_once 'includes/mail_handler.php';

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact'])) {
    $mail_handler = new MailHandler();

    // Sanitize input data
    $data = $mail_handler->sanitizeInput($_POST);

    // Validate required fields
    $required_fields = ['fullname', 'email', 'phone', 'location', 'message'];
    $errors = $mail_handler->validateRequiredFields($data, $required_fields);

    // Validate email
    if (!empty($data['email']) && !$mail_handler->validateEmail($data['email'])) {
        $errors[] = 'Please enter a valid email address';
    }

    // Validate phone number (basic validation)
    if (!empty($data['phone']) && !preg_match('/^[0-9+\-\s()]{10,15}$/', $data['phone'])) {
        $errors[] = 'Please enter a valid phone number';
    }

    // Validate message length
    if (!empty($data['message']) && strlen($data['message']) < 10) {
        $errors[] = 'Message must be at least 10 characters long';
    }

    // Validate name length
    if (!empty($data['fullname']) && strlen($data['fullname']) < 2) {
        $errors[] = 'Name must be at least 2 characters long';
    }

    if (empty($errors)) {
        try {
            // Send emails
            $results = $mail_handler->sendContactEmails($data);

            if ($results['admin']['success'] && $results['user']['success']) {
                $message = 'Thank you! Your message has been sent successfully. We will get back to you within 24 hours.';
                $message_type = 'success';

                // Clear form data after successful submission
                $_POST = [];
            } else {
                $message = 'There was an error sending your message. Please try again or contact us directly.';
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
    body {
        background-color: #f8f9fa;
    }
    /* Contact Page Modern Redesign */
    :root {
        --dark-base: #111111;
        --accent-yellow: #fddb53;
        --soft-bg: #fffdec;
        --card-bg: rgba(255, 255, 255, 0.95);
        --glass-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        --accent-shadow: 0 10px 20px rgba(253, 219, 83, 0.3);
    }

    .contact-page-header {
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

    .contact-page-header .page-header-box {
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
        margin-top: 15px;
        margin-bottom: 30px;
    }

    .contact-page-header .page-header-box ol {
        justify-content: center !important;
    }

    .contact-page-header::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.3) 100%);
        pointer-events: none;
    }

    .page-contact-us {
        background: #f8f9fa;
        padding: 100px 0;
        position: relative;
    }

    /* Contact Info Component Upgrade - Minimalist 3D */
    .contact-info-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
        margin-bottom: 50px;
    }

    .modern-info-card {
        background: #fff;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05), 0 6px 6px rgba(0, 0, 0, 0.02);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border-bottom: 4px solid #eaeaea;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        position: relative;
    }

    .modern-info-card:hover {
        transform: translateY(-8px);
        border-bottom: 4px solid var(--accent-yellow);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1), var(--accent-shadow);
    }

    .card-icon {
        width: 50px;
        height: 50px;
        background: var(--dark-base);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .modern-info-card:hover .card-icon {
        transform: scale(1.1) rotate(5deg);
        background: var(--accent-yellow);
    }

    .card-icon i,
    .card-icon img {
        font-size: 20px;
        color: var(--accent-yellow);
        transition: all 0.3s ease;
    }

    .modern-info-card:hover .card-icon i,
    .modern-info-card:hover .card-icon img {
        color: var(--dark-base);
    }

    .modern-info-card h3 {
        font-size: 16px;
        font-weight: 800;
        color: var(--dark-base);
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .modern-info-card p,
    .modern-info-card span {
        color: #666;
        font-size: 14px;
        line-height: 1.5;
    }

    .location-details {
        margin-top: 10px;
        width: 100%;
    }

    .location-group {
        margin-bottom: 15px;
    }

    .location-group strong {
        color: var(--dark-base);
        display: block;
        margin-bottom: 3px;
        font-size: 12px;
        text-transform: uppercase;
    }

    /* Contact Form Modern UI */
    .contact-form-wrapper {
        background: none;
        padding: 50px;
        border-radius: 30px;
        /* box-shadow: var(--glass-shadow); */
        border: 1px solid rgba(0, 0, 0, 0.02);
    }

    .section-title h2 {
        font-size: 42px;
        font-weight: 800;
        color: var(--dark-base);
    }

    .form-group label {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
        color: var(--dark-base);
        margin-bottom: 10px;
        display: block;
    }

    .form-control {
        background: #fcfcfc !important;
        border: 2px solid #eee !important;
        border-radius: 12px !important;
        padding: 15px 20px !important;
        font-size: 15px !important;
        transition: all 0.3s ease !important;
        color: #111 !important;
    }

    .form-control:focus {
        border-color: var(--accent-yellow) !important;
        background: #fff !important;
        box-shadow: 0 10px 20px rgba(253, 219, 83, 0.15) !important;
        outline: none !important;
    }

    .btn-contact-submit {
        background: var(--accent-yellow) !important;
        color: var(--dark-base) !important;
        border: none !important;
        padding: 18px 40px !important;
        border-radius: 14px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 1px !important;
        box-shadow: 0 4px 0 #b38b00, 0 10px 20px rgba(253, 219, 83, 0.3) !important;
        transition: all 0.2s ease !important;
        width: auto !important;
    }

    .btn-contact-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 0 #b38b00, 0 15px 30px rgba(253, 219, 83, 0.4) !important;
    }

    .btn-contact-submit:active {
        transform: translateY(4px);
        box-shadow: 0 0 0 #b38b00 !important;
    }

    /* 3D Social Icons Refinement */
    .contact-info-social-list {
        margin-top: 25px;
        text-align: center;
    }

    .contact-info-social-list ul {
        display: flex;
        justify-content: center;
        gap: 15px;
        list-style: none;
        padding: 0;
    }

    .contact-info-social-list ul li a {
        width: 45px;
        height: 45px;
        background: #fff;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--dark-base);
        font-size: 18px;
        position: relative;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 4px 0 #e0e0e0, 0 8px 15px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.02);
    }

    .contact-info-social-list ul li a:hover {
        background: var(--accent-yellow);
        transform: translateY(-4px);
        box-shadow: 0 4px 0 #b38b00, 0 12px 25px rgba(253, 219, 83, 0.4);
    }

    .contact-info-social-list ul li a:hover i {
        color: var(--dark-base) !important;
        transform: rotate(8deg);
    }

    .contact-info-social-list ul li a:active {
        transform: translateY(2px);
        box-shadow: 0 0px 0 #b38b00, 0 5px 10px rgba(0, 0, 0, 0.1);
    }

    .contact-info-social-list ul li a i {
        display: block;
        transition: transform 0.3s ease;
        color: var(--dark-base);
        /* Ensure default color is set */
    }

    /* Map Labels Styling */
    .map-section-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--dark-base);
        margin-bottom: 25px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .map-location-label {
        font-size: 14px;
        font-weight: 800;
        color: var(--dark-base);
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .map-location-label::before {
        content: '';
        width: 30px;
        height: 2px;
        background: var(--accent-yellow);
    }

    /* Mobile Responsiveness for Header */
    @media (max-width: 1024px) {
        .contact-page-header {
            height: 60vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }

        .contact-page-header .page-header-box h1 {
            font-size: 40px !important;
        }

        .contact-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 991px) {
        .contact-page-header {
            height: 40vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }

        .contact-page-header .page-header-box h1 {
            font-size: 40px !important;
        }

        .contact-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 767px) {
        .contact-page-header {
            height: 40vh !important;
            clip-path: ellipse(250% 100% at 50% 0%);
            padding: 0 !important;
        }

        .contact-page-header .page-header-box h1 {
            font-size: 26px !important;
        }

        .contact-page-header .header-description {
            font-size: 14px;
        }

        .contact-page-header .page-header-box ol .breadcrumb-item {
            font-size: 12px !important;
        }
    }
</style>

<style>
    @media (max-width: 767px) {
        .page-contact-us {
            padding: 40px 0;
        }

        .section-title h2 {
            font-size: 24px;
            font-weight: 700;
        }

        .section-title p {
            font-size: 14px;
        }


    .contact-form-wrapper {
        padding: 25px 15px !important;
        border-radius: 20px;
    }

    .section-title h2 {
        font-size: 24px !important;
        line-height: 1.3;
    }

    .section-title p {
        font-size: 14px;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 15px !important;
    }

    .form-group label {
        font-size: 11px;
        margin-bottom: 6px;
    }

    .form-control {
        padding: 12px 14px !important;
        font-size: 14px !important;
        border-radius: 10px !important;
    }

    textarea.form-control {
        height: 120px;
    }

    .btn-contact-submit {
        width: 100% !important;
        padding: 14px !important;
        font-size: 14px !important;
        border-radius: 10px !important;
    }
    }

    @media (max-width: 480px) {

    .section-title h2 {
        font-size: 20px !important;
    }

    .form-control {
        padding: 10px 12px !important;
    }

    .btn-contact-submit {
        padding: 12px !important;
        font-size: 13px !important;
    }

     .contact-info-cards-grid {
        gap: 15px;
        margin-top: 40px !important;
    }

    .modern-info-card {
        padding: 15px 12px;
        border-radius: 16px;
    }

    .card-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        margin-bottom: 12px;
    }

    .card-icon i {
        font-size: 16px;
    }

    .modern-info-card h3 {
        font-size: 13px;
        margin-bottom: 8px;
        letter-spacing: 0.5px;
    }

    .modern-info-card p,
    .modern-info-card span {
        font-size: 12px;
        line-height: 1.4;
    }

    .location-group {
        margin-bottom: 10px;
    }

    .location-group strong {
        font-size: 10px;
    }

    .contact-info-social-list ul {
        gap: 10px;
    }

    .contact-info-social-list ul li a {
        width: 36px;
        height: 36px;
        font-size: 14px;
        border-radius: 10px;
    }

}
</style>

<!-- Page Header Start -->
<div class="page-header contact-page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box text-center" style="padding-left: 0;">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Contact Us</h1>
                    <nav class="wow fadeInUp" style="display: flex; justify-content: center;">
                        <ol class="breadcrumb" style="justify-content: center !important;">
                            <li class="breadcrumb-item"><a href="index">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">contact us</li>
                        </ol>
                    </nav>
                    <p class="header-description wow fadeInUp" data-wow-delay="0.2s"
                        style="margin-left: auto; margin-right: auto;">
                        Whether you have a question about our treatments, need to book an appointment, or simply want to
                        learn more about our world-class facilities, we're here to help. Reach out to our friendly team
                        at any of our convenient locations for personalized dental care.
                    </p>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Page Contact Us Start -->
<div class="page-contact-us">
    <div class="container">


        <div class="row">
            <!-- Left Side: Contact Form -->
            <div class="col-lg-7">
                <!-- Contact Form Start -->
                <div class="contact-form-wrapper wow fadeInUp" data-wow-delay="0.8s">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Reach out for questions</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s">We take the time to understand your individual
                            needs and goals, creating customized treatment plans to help you achieve optimal oral
                            health.</p>

                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?>"
                                role="alert">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- Section Title End -->

                    <form id="contactForm" action="contact.php" method="POST" data-toggle="validator"
                        class="wow fadeInUp" data-wow-delay="0.5s" novalidate>
                        <div class="row">
                            <div class="form-group col-md-12 mb-4">
                                <label>full name</label>
                                <input type="text" name="fullname" class="form-control" id="fullname"
                                    placeholder="Enter Your Name"
                                    value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>"
                                    required="">
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <label>your email</label>
                                <input type="email" name="email" class="form-control" id="email"
                                    placeholder="Enter Your Email"
                                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                    required="">
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group col-md-6 mb-4">
                                <label>phone number</label>
                                <input type="text" name="phone" class="form-control" id="phone"
                                    placeholder="Enter Your Number"
                                    value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                                    required="">
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group col-md-12 mb-4">
                                <label>preferred location</label>
                                <select name="location" class="form-control" id="location" required="">
                                    <option value="">Select Location</option>
                                    <option value="secunderabad" <?php echo (isset($_POST['location']) && $_POST['location'] == 'secunderabad') ? 'selected' : ''; ?>>Secunderabad</option>
                                    <option value="jubilee-hills" <?php echo (isset($_POST['location']) && $_POST['location'] == 'jubilee-hills') ? 'selected' : ''; ?>>Jubilee Hills
                                    </option>
                                </select>
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group col-md-12 mb-4">
                                <label>message</label>
                                <textarea name="message" class="form-control" id="message" rows="7"
                                    placeholder="write Message..."
                                    required=""><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="col-lg-12">
                                <div class="contact-form-btn">
                                    <button type="submit" name="submit_contact" class="btn-contact-submit">submit
                                        now</button>
                                    <div id="msgSubmit" class="h3 hidden"></div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- Contact Form End -->
            </div>

            <!-- Right Side: Location Maps Stacked -->
            <div class="col-lg-5">
                <!-- <h3 class="map-section-title wow fadeInUp" data-wow-delay="0.9s">How to Reach Us</h3> -->

                <div class="stacked-maps-container wow fadeInUp" data-wow-delay="1.0s">
                    <!-- Secunderabad Map -->
                    <div class="map-wrapper">
                        <label class="map-location-label">Secunderabad</label>
                        <div class="google-map-iframe">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.1234567890!2d78.5000000!3d17.4500000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb9a1234567890%3A0xabcdef1234567890!2sWest%20Marredpally%2C%20Secunderabad%2C%20Telangana!5e0!3m2!1sen!2sin!4v1703158537552!5m2!1sen!2sin"
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                    <!-- Jubilee Hills Map -->
                    <div class="map-wrapper">
                        <label class="map-location-label" style="margin-top: 20px;">Jubilee Hills</label>
                        <div class="google-map-iframe">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.1234567890!2d78.4000000!3d17.4000000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb9a1234567890%3A0xabcdef1234567890!2sJubilee%20Hills%2C%20Hyderabad%2C%20Telangana!5e0!3m2!1sen!2sin!4v1703158537552!5m2!1sen!2sin"
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Cards Grid Moved to Bottom -->
        <div class="contact-info-cards-grid" style="margin-top: 80px;">
            <!-- Location Card -->
            <div class="modern-info-card wow fadeInUp" data-wow-delay="0.2s">
                <div class="card-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <h3>Our Locations</h3>
                <div class="location-details">
                    <div class="location-group">
                        <strong>SECUNDERABAD</strong>
                        <span># 4-12-050, AOC Main Rd, West Marredpally<br>Contact: 9581006663</span>
                    </div>
                    <div class="location-group">
                        <strong>JUBILEE HILLS</strong>
                        <span>Plot No. 293, Rd No. 78, Film Nagar<br>Contact: 8341497999</span>
                    </div>
                </div>
            </div>

            <!-- Email Card -->
            <div class="modern-info-card wow fadeInUp" data-wow-delay="0.4s">
                <div class="card-icon">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <h3>Email Us</h3>
                <p>Reach out for inquiries via email</p>
                <strong>info@esthetixdental.in</strong>
            </div>

            <!-- Support Card -->
            <div class="modern-info-card wow fadeInUp" data-wow-delay="0.6s">
                <div class="card-icon">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <h3>Quick Support</h3>
                <p>We are available to help you</p>
                <div class="contact-info-social-list">
                    <ul>
                        <li><a href="https://www.facebook.com/esthetixdental.in" title="Facebook"><i
                                    class="fa-brands fa-facebook-f"></i></a></li>
                        <li><a href="https://www.instagram.com/esthetixdental.in" title="Instagram"><i
                                    class="fa-brands fa-instagram"></i></a></li>
                        <li><a href="https://www.youtube.com/@esthetix.dental" title="YouTube"><i
                                    class="fa-brands fa-youtube"></i></a></li>
                        <li><a href="#" title="Twitter (X)"><i class="fa-brands fa-x-twitter"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Contact Us End -->



<style>
    .stacked-maps-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
        height: 100%;
        justify-content: flex-start;
    }

    .google-map-iframe {
        width: 100%;
        height: 380px;
        /* Reduced to balance with form height */
        padding: 5px;
        background: #fff;
        border-radius: 20px;
        box-shadow: var(--glass-shadow);
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .google-map-iframe iframe {
        width: 100%;
        height: 100%;
        border-radius: 15px;
        border: none;
    }

    @media (max-width: 991px) {
        .stacked-maps-container {
            margin-top: 40px;
        }
    }

    @media (max-width: 768px) {
        .google-map-iframe {
            height: 300px;
        }

        .contact-form-wrapper {
            padding: 30px 20px;
        }
    }
</style>

<?php include 'footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('contactForm');
        const phoneInput = document.getElementById('phone');
        const emailInput = document.getElementById('email');
        const messageInput = document.getElementById('message');
        const fullnameInput = document.getElementById('fullname');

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

        // Character counter for message
        if (messageInput) {
            const maxLength = 500;
            const counter = document.createElement('div');
            counter.className = 'text-muted small mt-1';
            counter.style.textAlign = 'right';
            messageInput.parentNode.appendChild(counter);

            function updateCounter() {
                const remaining = maxLength - messageInput.value.length;
                counter.textContent = `${messageInput.value.length}/${maxLength} characters`;
                counter.style.color = remaining < 50 ? '#dc3545' : '#6c757d';
            }

            messageInput.addEventListener('input', updateCounter);
            updateCounter();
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

                // Validate name length
                if (fullnameInput && fullnameInput.value && fullnameInput.value.length < 2) {
                    isValid = false;
                    fullnameInput.classList.add('is-invalid');
                } else if (fullnameInput) {
                    fullnameInput.classList.remove('is-invalid');
                }

                // Validate message length
                if (messageInput && messageInput.value && messageInput.value.length < 10) {
                    isValid = false;
                    messageInput.classList.add('is-invalid');
                } else if (messageInput) {
                    messageInput.classList.remove('is-invalid');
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
                    submitBtn.textContent = 'Sending...';
                }
            });
        }

        // Clear validation classes on input
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(function (input) {
            input.addEventListener('input', function () {
                this.classList.remove('is-invalid');
            });
        });

        // Auto-resize textarea
        if (messageInput) {
            messageInput.addEventListener('input', function () {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        }
    });
</script>