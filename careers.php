<?php include 'header.php'; ?>

    <!-- Page Header Start -->
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1>Careers</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active">Careers</li>
                        </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Careers Section Start -->
    <div class="page-faqs">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title text-center">
                        <h3 class="wow fadeInUp">Join Our Team</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Build Your Career with Esthetix Dental</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s">We're always looking for talented individuals who share our passion for providing exceptional dental care. Join our growing team and make a difference in people's lives through quality healthcare.</p>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Job Listings Accordion Start -->
                    <?php
                    // Fetch careers from database
                    try {
                        $careers_sql = "SELECT * FROM careers WHERE status = 'active' ORDER BY career_id ASC";
                        $careers = fetchAll($careers_sql);
                    } catch (Exception $e) {
                        $careers = [];
                    }
                    ?>
                    <div class="page-faq-accordion">
                        <?php if (!empty($careers)): ?>
                            <?php foreach ($careers as $index => $job): ?>
                            <div class="accordion-item">
                                <div class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#job<?= $index + 1 ?>" aria-expanded="false" aria-controls="job<?= $index + 1 ?>">
                                        <div class="job-header">
                                            <h3><?= htmlspecialchars($job['title']) ?></h3>
                                            <div class="job-meta">
                                                <?php if (!empty($job['location'])): ?>
                                                    <span class="job-location"><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($job['location']) ?></span>
                                                <?php endif; ?>
                                                <?php if (!empty($job['experience'])): ?>
                                                    <span class="job-experience"><i class="fa-solid fa-user-graduate"></i> <?= htmlspecialchars($job['experience']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </button>
                                </div>
                                <div id="job<?= $index + 1 ?>" class="accordion-collapse collapse" data-bs-parent=".page-faq-accordion">
                                    <div class="accordion-body">
                                        <div class="job-details">
                                            <div class="job-description">
                                                <?php if (!empty($job['short_desc'])): ?>
                                                    <p><?= nl2br(htmlspecialchars($job['short_desc'])) ?></p>
                                                <?php endif; ?>
                                                <?php if (!empty($job['description'])): ?>
                                                    <?= nl2br(htmlspecialchars($job['description'])) ?>
                                                <?php endif; ?>
                                            </div>
                                            <div class="job-apply">
                                                <a href="mailto:careers@esthetixdental.in?subject=Application for <?= rawurlencode($job['title']) ?>" class="btn-default<?= $index === 0 ? ' btn-highlighted book' : '' ?>">Apply Now</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Fallback static jobs if no database careers -->
                            <div class="accordion-item">
                                <div class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#job1" aria-expanded="false" aria-controls="job1">
                                        <div class="job-header">
                                            <h3>Senior Dental Surgeon</h3>
                                            <div class="job-meta">
                                                <span class="job-location"><i class="fa-solid fa-location-dot"></i> Hyderabad</span>
                                                <span class="job-experience"><i class="fa-solid fa-user-graduate"></i> 5+ years</span>
                                            </div>
                                        </div>
                                    </button>
                                </div>
                                <div id="job1" class="accordion-collapse collapse" data-bs-parent=".page-faq-accordion">
                                    <div class="accordion-body">
                                        <div class="job-details">
                                            <div class="job-description">
                                                <p>We are seeking an experienced Senior Dental Surgeon to join our team.</p>
                                            </div>
                                            <div class="job-apply">
                                                <a href="mailto:careers@esthetixdental.in?subject=Application for Senior Dental Surgeon" class="btn-default btn-highlighted book">Apply Now</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- Job Listings Accordion End -->
                </div>

                <div class="col-lg-4">
                    <!-- Career Benefits Sidebar Start -->
                    <div class="career-benefits-sidebar">
                        <div class="benefits-box">
                            <h3>Why Join Esthetix Dental?</h3>
                            <ul class="benefits-list">
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    <span>Competitive salary packages</span>
                                </li>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    <span>Health insurance coverage</span>
                                </li>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    <span>Professional development opportunities</span>
                                </li>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    <span>Modern clinic environment</span>
                                </li>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    <span>Flexible working hours</span>
                                </li>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    <span>Team collaboration and support</span>
                                </li>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    <span>Career advancement opportunities</span>
                                </li>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    <span>Continuing education support</span>
                                </li>
                            </ul>
                        </div>

                        <div class="contact-info-box">
                            <h3>Get in Touch</h3>
                            <div class="contact-item">
                                <i class="fa-solid fa-envelope"></i>
                                <div>
                                    <strong>Email</strong>
                                    <p>careers@esthetixdental.in</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fa-solid fa-phone"></i>
                                <div>
                                    <strong>Phone</strong>
                                    <p>+91 9581006663</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fa-solid fa-location-dot"></i>
                                <div>
                                    <strong>Location</strong>
                                    <p>Secunderabad & Jubilee Hills<br>Hyderabad, India</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Career Benefits Sidebar End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Careers Section End -->

    <!-- Custom CSS for Careers Page -->
    <style>
        .page-faqs {
            padding: 100px 0;
            background: var(--secondary-color);
        }

        .job-header {
            width: 100%;
        }

        .job-header h3 {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .job-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .job-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            color: var(--text-color);
        }

        .job-meta i {
            color: var(--accent-color);
            font-size: 12px;
        }

        .job-details {
            padding: 20px 0;
        }

        .job-description h4 {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary-color);
            margin: 20px 0 10px 0;
        }

        .job-description h4:first-child {
            margin-top: 0;
        }

        .job-description p {
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .job-description ul {
            margin: 10px 0 20px 0;
            padding-left: 20px;
        }

        .job-description ul li {
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .job-apply {
            margin-top: 30px;
            text-align: center;
        }

        .career-benefits-sidebar {
            position: sticky;
            top: 20px;
        }

        .benefits-box {
            background: var(--white-color);
            border: 1px solid var(--divider-color);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .benefits-box h3 {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .benefits-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .benefits-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            font-size: 15px;
            color: var(--text-color);
        }

        .benefits-list li:last-child {
            margin-bottom: 0;
        }

        .benefits-list i {
            color: var(--accent-color);
            font-size: 14px;
        }

        .contact-info-box {
            background: var(--white-color);
            border: 1px solid var(--divider-color);
            border-radius: 20px;
            padding: 30px;
        }

        .contact-info-box h3 {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }

        .contact-item:last-child {
            margin-bottom: 0;
        }

        .contact-item i {
            color: var(--accent-color);
            font-size: 18px;
            margin-top: 2px;
        }

        .contact-item strong {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .contact-item p {
            margin: 0;
            font-size: 14px;
            color: var(--text-color);
            line-height: 1.4;
        }

        /* Responsive Design */
        @media (max-width: 991px) {
            .career-benefits-sidebar {
                position: initial;
                margin-top: 40px;
            }
            
            .job-meta {
                gap: 15px;
            }
            
            .benefits-box,
            .contact-info-box {
                padding: 20px;
            }
        }

        @media (max-width: 767px) {
            .page-faqs {
                padding: 50px 0;
            }
            
            .job-meta {
                flex-direction: column;
                gap: 8px;
            }
            
            .job-header h3 {
                font-size: 18px;
            }
        }
    </style>

<?php include 'footer.php'; ?>
