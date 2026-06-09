<?php
$pageTitle = "Blogs | Esthetix Dental";
$metaDescription = "Read the latest blogs from Esthetix Dental for expert tips on oral health, dental treatments, smile care, and preventive dentistry. Stay informed about implants, Invisalign, cosmetic procedures, and advanced dental solutions from trusted dentists in Hyderabad.";
include 'header.php';

// Fetch blog posts from database
try {
    // Select content as well so we can create an excerpt if short_desc is empty.
    $blog_sql = "SELECT blog_id, title, slug, short_desc, content, featured_image, author, category, created_at
                 FROM blog
                 WHERE status = 'active'
                 ORDER BY created_at DESC";
    $blogs = fetchAll($blog_sql);
} catch (Exception $e) {
    // Log the exception if you have a logger, otherwise keep $blogs empty so page still renders.
    $blogs = [];
}
?>

<style>
    .blogs-page-header {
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

    .blogs-page-header .page-header-box {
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

    .blogs-page-header .page-header-box ol {
        justify-content: center !important;
    }

    .blogs-page-header::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.3) 100%);
        pointer-events: none;
    }

    /* 3D Blog Card Styles */
    .page-blog {
        padding: 100px 0;
        background-color: #fcfcfc;
    }

    .blog-item {
        background: var(--white-color);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 1px solid rgba(0, 0, 0, 0.03);
    }

    .blog-item:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border-color: rgba(253, 219, 83, 0.3);
    }

    /* Inner 3D Container */
    .blog-item-inner {
        transform-style: preserve-3d;
        perspective: 1000px;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .post-featured-image {
        margin: 0;
        position: relative;
        overflow: hidden;
        border-radius: 20px 20px 0 0;
        padding-top: 65%;
        /* Aspect Ratio */
    }

    .post-featured-image figure {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        margin: 0;
    }

    .post-featured-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        backface-visibility: hidden;
        will-change: transform;
    }

    .blog-item:hover .post-featured-image img {
        transform: scale(1.08);
        /* Zoom effect */
    }

    /* Floating Category Pill */
    .category-pill {
        position: absolute;
        top: 20px;
        left: 20px;
        background: rgba(255, 255, 255, 0.95);
        color: var(--primary-color);
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        z-index: 10;
        border: 1px solid rgba(255, 255, 255, 0.4);
    }

    .post-item-body {
        padding: 30px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        background: var(--white-color);
        z-index: 2;
        border-radius: 0 0 20px 20px;
    }

    .meta-tray {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
        font-size: 14px;
        color: #777;
    }

    .meta-tray span {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .meta-tray i {
        color: var(--accent-color);
    }
 
    .post-title {
        margin-bottom: 15px;
    }

    .post-title h3 {
        font-size: 22px;
        line-height: 1.4;
        margin: 0;
        font-weight: 700;
        color: var(--primary-color);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .post-excerpt {
        margin-bottom: 25px;
        color: #666;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex-grow: 1;
    }

    .blog-read-more {
        font-size: 14px;
        font-weight: 700;
        color: var(--accent-color);
        text-transform: uppercase;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        margin-top: auto;
        text-decoration: none;
    }

    .blog-read-more:hover {
        color: var(--primary-color);
        gap: 12px;
        text-decoration: none;
    }

    .blog-read-more::after {
        content: '\f178';
        font-family: 'FontAwesome';
        font-size: 14px;
    }

    /* Mobile Responsiveness for Header */
    @media (max-width: 1024px) {
        .blogs-page-header {
            height: 60vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }

        .blogs-page-header .page-header-box h1 {
            font-size: 40px !important;
        }

        .blogs-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 991px) {
        .blogs-page-header {
            height: 40vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }

        .blogs-page-header .page-header-box h1 {
            font-size: 40px !important;
        }

        .blogs-page-header .header-description {
            font-size: 16px;
            max-width: 90%;
            margin: 10px auto 20px;
        }
    }

    @media (max-width: 767px) {
        .blogs-page-header {
            height: 40vh !important;
            clip-path: ellipse(250% 100% at 50% 0%);
            padding: 0 !important;
        }

        .blogs-page-header .page-header-box h1 {
            font-size: 26px !important;
        }

        .blogs-page-header .header-description {
            font-size: 14px;
        }

        .blogs-page-header .page-header-box ol .breadcrumb-item {
            font-size: 12px !important;
        }

        .meta-tray {
            font-size: 12px;
            margin-bottom: 8px;
        }

        .page-blog {
            padding: 50px 0;
            background-color: #fcfcfc;
        }

        .post-title {
            margin-bottom: 8px;
        }

        .post-title h3 {
            font-size: 18px;
        }

        .post-excerpt {
            font-size: 14px;
            margin-bottom: 10px !important;
        }

        .post-excerpt p {
            margin-bottom: 5px;
        }

        .blog-read-more {
            font-size: 10px;0p;/
        }
    }
</style>

<!-- Page Header Start -->
<div class="page-header blogs-page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box text-center">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Our Blog</h1>
                    <nav class="wow fadeInUp" style="display: flex; justify-content: center;">
                        <ol class="breadcrumb" style="justify-content: center !important;">
                            <li class="breadcrumb-item"><a href="index">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">blog</li>
                        </ol>
                    </nav>
                    <p class="header-description wow fadeInUp" data-wow-delay="0.2s">
                        Stay informed with the latest dental insights. Our blog features expert advice on oral hygiene,
                        revolutionary treatments, and practical tips for maintaining a healthy, radiant smile for life.
                    </p>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Blog Archive Section Start -->
<div class="page-blog">
    <div class="container">
        <div class="row">
            <?php if (!empty($blogs)): ?>
                <?php foreach ($blogs as $index => $blog):
                    // Safe values and defaults
                    $blogId = (int) ($blog['blog_id'] ?? 0);
                    $title = htmlspecialchars($blog['title'] ?? 'Untitled');
                    $slug = !empty($blog['slug']) ? urlencode($blog['slug']) : '';
                    $featured = !empty($blog['featured_image']) ? '/estheti-hospital/' . htmlspecialchars($blog['featured_image']) : '/estheti-hospital/images/blog-default.jpg';
                    $author = htmlspecialchars($blog['author'] ?? 'Admin');
                    $category = !empty($blog['category']) ? htmlspecialchars($blog['category']) : '';
                    // created_at handling and formatting fallback
                    $createdAtRaw = $blog['created_at'] ?? null;
                    $createdAt = 'Unknown date';
                    if (!empty($createdAtRaw) && strtotime($createdAtRaw) !== false) {
                        $createdAt = date('M d, Y', strtotime($createdAtRaw));
                    }

                    // Excerpt logic: prefer short_desc; fallback to content; finally strip tags and limit length
                    $rawExcerptSource = !empty($blog['short_desc']) ? $blog['short_desc'] : ($blog['content'] ?? '');
                    $rawExcerptSource = trim($rawExcerptSource);
                    if ($rawExcerptSource === '') {
                        $excerpt = ''; // no excerpt available
                    } else {
                        $excerptText = strip_tags($rawExcerptSource);
                        // limit to 150 chars without cutting words badly
                        if (mb_strlen($excerptText) > 150) {
                            $excerpt = htmlspecialchars(mb_substr($excerptText, 0, 150)) . '...';
                        } else {
                            $excerpt = htmlspecialchars($excerptText);
                        }
                    }

                    // safe wow delay (0, 0.2, 0.4)
                    $delay = number_format(($index % 3) * 0.2, 1);
                    $delayAttr = $delay . 's';

                    // blog details URL
                    if (!empty($slug)) {
                        $detailsUrl = "/estheti-hospital/blogs/" . $slug;
                    } else {
                        $detailsUrl = "/estheti-hospital/blog-details?id={$blogId}";
                    }
                    ?>
                    <div class="col-lg-4 col-md-6 mb-5">
                        <!-- Blog Item Start -->
                        <div class="blog-item wow fadeInUp" data-wow-delay="<?= $delayAttr ?>">
                            <div class="blog-item-inner">
                                <!-- Post Featured Image Start -->
                                <div class="post-featured-image">
                                    <?php if ($category): ?>
                                        <div class="category-pill"><?= $category ?></div>
                                    <?php endif; ?>
                                    <figure>
                                        <a href="<?= $detailsUrl ?>">
                                            <img src="<?= $featured ?>" alt="<?= $title ?>" class="img-fluid" loading="lazy"
                                                decoding="async"
                                                onerror="this.onerror=null;this.src='/estheti-hospital/images/fav.png';">
                                        </a>
                                    </figure>
                                </div>
                                <!-- Post Featured Image End -->

                                <!-- Post Item Body Start -->
                                <div class="post-item-body">
                                    <!-- Post Meta Start -->
                                    <div class="meta-tray">
                                        <span><i class="fa-regular fa-calendar-days"></i> <?= $createdAt ?></span>
                                        <span><i class="fa-regular fa-user"></i> <?= $author ?></span>
                                    </div>
                                    <!-- Post Meta End -->

                                    <!-- Post Title Start -->
                                    <div class="post-title">
                                        <h3><?= $title ?></h3>
                                    </div>
                                    <!-- Post Title End -->

                                    <!-- Post Excerpt Start -->
                                    <?php if ($excerpt !== ''): ?>
                                        <div class="post-excerpt">
                                            <p><?= $excerpt ?></p>
                                        </div>
                                    <?php endif; ?>
                                    <!-- Post Excerpt End -->

                                    <!-- Post Read More Start -->
                                    <a href="<?= $detailsUrl ?>" class="blog-read-more">read more</a>
                                    <!-- Post Read More End -->
                                </div>
                                <!-- Post Item Body End -->
                            </div>
                        </div>
                        <!-- Blog Item End -->
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- No Blog Posts Message -->
                <div class="col-lg-12">
                    <div class="text-center" style="padding: 80px 20px;">
                        <i class="fas fa-blog" style="font-size: 64px; color: #ddd; margin-bottom: 20px;"></i>
                        <h3 style="color: #3a3737; margin-bottom: 15px;">No Blog Posts Available</h3>
                        <p style="color: #527282;">Check back soon for new blog posts about dental care and oral health.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Blog Archive Section End -->

<?php include 'footer.php'; ?>