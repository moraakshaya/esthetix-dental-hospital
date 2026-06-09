<?php 
$pageTitle = "Patient Testimonials | Esthetix Dental";
$metaDescription = "Read what our patients have to say about their experience at Esthetix Dental. We take pride in providing the best dental care in Hyderabad.";
include 'header.php'; 

// Database connection
require_once 'config/database.php';
?>

<!-- Page Header Start -->
<div class="page-header testimonial-page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box text-center" style="padding-left: 0;">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Patient Testimonials</h1>
                    <nav class="wow fadeInUp" style="display: flex; justify-content: center;">
                        <ol class="breadcrumb" style="justify-content: center !important;">
                            <li class="breadcrumb-item"><a href="index">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">testimonials</li>
                        </ol>
                    </nav>
                    <p class="header-description wow fadeInUp" data-wow-delay="0.2s"
                        style="margin-left: auto; margin-right: auto;">
                        Real stories from our patients about their journey to a healthier, more beautiful smile. 
                        We take pride in providing compassionate, high-quality dental care that makes a difference.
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
        background-color: #fdfae6;
    }

    .testimonial-page-header {
        background: linear-gradient(135deg, rgba(17, 17, 17, 0.92) 0%, rgba(17, 17, 17, 0.55) 100%),
            url('images/gallery-imgs/clinic/clinic-03.jpeg') no-repeat center center / cover !important;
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

    .testimonial-page-header .page-header-box ol {
        justify-content: flex-start !important;
    }

    .testimonial-page-header::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.3) 100%);
        pointer-events: none;
    }

    /* Testimonial Section & Card Styling */
    .page-testimonials {
        /* background: #fdfae6;  */
        padding: 80px 0;
    }

    .testimonial-box-item {
        background: linear-gradient(135deg, rgba(253, 219, 83, 0.15) 0%, rgba(253, 219, 83, 0.05) 100%);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(253, 219, 83, 0.3);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05), inset 0 2px 0 rgba(255, 255, 255, 0.8), inset 2px 0 0 rgba(255, 255, 255, 0.3);
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: calc(100% - 30px);
        display: flex;
        flex-direction: column;
    }

    .testimonial-box-item:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1), inset 0 2px 0 rgba(255, 255, 255, 0.9), inset 2px 0 0 rgba(255, 255, 255, 0.5);
    }

    .testimonial-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 5px;
        position: relative;
        z-index: 1;
    }

    .testimonial-header .author-box-image {
        flex-shrink: 0;
    }

    .testimonial-header .author-box-image figure img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .author-box-content h3 {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 4px;
        color: #3a3737;
    }

    .author-box-content p.treatment {
        font-size: 13px;
        color: #666;
        margin: 0 0 6px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .testimonial-rating {
        color: var(--accent-color);
        font-size: 12px;
    }

    .testimonial-separator {
        border: none;
        border-top: 1px dashed rgba(17, 16, 16, 0.6);
        margin: 15px 0;
        position: relative;
        z-index: 1;
    }

    .testimonial-box-content {
        position: relative;
        z-index: 1;
        flex-grow: 1;
    }

    .testimonial-box-content p {
        font-size: 15px;
        line-height: 1.7;
        color: #444;
        font-style: italic;
        margin: 0;
    }

    /* Pagination Styles */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 50px;
        margin-bottom: 30px;
    }

    .pagination {
        display: flex;
        list-style: none;
        gap: 12px;
        padding: 0;
        margin: 0;
    }

    .pagination li a {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border-radius: 50%;
        color: #333;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border: 1px solid rgba(253, 219, 83, 0.2);
    }

    .pagination li.active a {
        background: var(--accent-color);
        color: #111;
        border-color: var(--accent-color);
        box-shadow: 0 10px 20px rgba(253, 219, 83, 0.4);
        transform: scale(1.1);
    }

    .pagination li a:hover {
        background: var(--accent-color);
        color: #111;
        border-color: var(--accent-color);
        box-shadow: 0 8px 20px rgba(253, 219, 83, 0.3);
        transform: translateY(-3px);
    }

    /* Mobile Responsiveness for Header */
    @media (max-width: 1024px) {
        .testimonial-page-header {
            height: 60vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }
        .testimonial-page-header .page-header-box h1 {
            font-size: 40px !important;
        }
        .testimonial-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }
    
    @media (max-width: 991px) {
        .testimonial-page-header {
            height: 40vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }
        .testimonial-page-header .page-header-box h1 {
            font-size: 40px !important;
        }
        .testimonial-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 767px) {
        .testimonial-page-header {
            height: 40vh !important;
            clip-path: ellipse(250% 100% at 50% 0%);
            padding: 0 !important;
        }
        .testimonial-page-header .page-header-box h1 {
            font-size: 26px !important;
        }
        .testimonial-page-header .header-description {
            font-size: 14px;
        }
        .testimonial-page-header .page-header-box ol .breadcrumb-item {
            font-size: 12px !important;
        }
    }
</style>

<?php
// Pagination configuration
$limit = 9;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

try {
    // Get total count for pagination
    $count_res = fetchOne("SELECT COUNT(*) as total FROM testimonials WHERE status = 'active'");
    $total_items = $count_res['total'] ?? 0;
    $total_pages = ceil($total_items / $limit);

    // Fetch paginated testimonials
    $testimonials = fetchAll("SELECT * FROM testimonials WHERE status = 'active' ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
    
    if ($testimonials === false) {
        throw new Exception("Failed to fetch testimonials");
    }
} catch (Exception $e) {
    // Fallback to static testimonials if database fails (limited to first 9 for testing)
    $testimonials = [
        [
            'patient_name' => 'Royal Saikumar',
            'patient_age' => 28,
            'treatment' => 'General Dentistry',
            'rating' => 5,
            'testimonial_text' => 'This service over here is really great, best place to come for dental care.',
            'image' => 'images/fav.png'
        ],
        [
            'patient_name' => 'Madhusudhana',
            'patient_age' => 35,
            'treatment' => 'Dental Implants',
            'rating' => 5,
            'testimonial_text' => 'Excellent & professional doctors, staff are so friendly vibes.',
            'image' => 'images/fav.png'
        ],
        [
            'patient_name' => 'Renuka',
            'patient_age' => 42,
            'treatment' => 'Cosmetic Dentistry',
            'rating' => 5,
            'testimonial_text' => 'Good clinic. Doctors are great. Had a great experience.',
            'image' => 'images/fav.png'
        ],
        [
            'patient_name' => 'Kuncham Kumar',
            'patient_age' => 31,
            'treatment' => 'General Dentistry',
            'rating' => 5,
            'testimonial_text' => 'Doctor William is very good, he assisted me very well.',
            'image' => 'images/fav.png'
        ]
    ];
    $total_pages = 1;
}
?>

    <!-- Page Testimonial Start -->
    <div class="page-testimonials">
        <div class="container">
            <div class="row">
                <?php 
                $delay = 0;
                foreach ($testimonials as $index => $testimonial): 
                    $delay += 0.2;
                ?>
                <div class="col-lg-4 col-md-6">
                    <!-- Testimonial Box Item Start -->
                    <div class="testimonial-box-item wow fadeInUp" data-wow-delay="<?= $delay ?>s">
                        <div class="testimonial-header">
                            <div class="author-box-image">
                                <figure class="image-anime">
                                    <img src="<?= htmlspecialchars($testimonial['image']) ?>" alt="<?= htmlspecialchars($testimonial['patient_name']) ?>">
                                </figure>
                            </div>            
                            <div class="author-box-content">
                                <h3><?= htmlspecialchars($testimonial['patient_name']) ?></h3>
                                <p class="treatment"><?= htmlspecialchars($testimonial['treatment'] ?? 'General Dentistry') ?></p>
                                <div class="testimonial-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa-solid fa-star<?= $i <= $testimonial['rating'] ? '' : ' empty' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="testimonial-separator">

                        <div class="testimonial-box-content">
                            <p><?= htmlspecialchars($testimonial['testimonial_text']) ?></p>	
                        </div>                    
                    </div>
                    <!-- Testimonial Box Item End -->
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination Start -->
            <?php if ($total_pages > 1): ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="pagination-wrapper wow fadeInUp" data-wow-delay="0.4s">
                        <ul class="pagination">
                            <?php if ($page > 1): ?>
                                <li><a href="?page=<?= $page - 1 ?>"><i class="fa-solid fa-chevron-left"></i></a></li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="<?= $i === $page ? 'active' : '' ?>">
                                    <a href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <li><a href="?page=<?= $page + 1 ?>"><i class="fa-solid fa-chevron-right"></i></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <!-- Pagination End -->
        </div>
    </div> 
    <!-- Page Testimonial End -->   

<?php include 'footer.php'; ?>
