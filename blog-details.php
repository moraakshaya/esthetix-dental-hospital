<?php include 'header.php'; ?>

<?php
// Get blog ID or slug from URL
$blog_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$blog_slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

// Fetch specific blog post from database
$blog = null;
if ($blog_id > 0) {
    try {
        $blog_sql = "SELECT * FROM blog WHERE blog_id = ? AND status = 'active'";
        $blog = fetchRow($blog_sql, [$blog_id]);
    } catch (Exception $e) {
        $blog = null;
    }
} elseif (!empty($blog_slug)) {
    try {
        $blog_sql = "SELECT * FROM blog WHERE slug = ? AND status = 'active'";
        $blog = fetchRow($blog_sql, [$blog_slug]);
    } catch (Exception $e) {
        $blog = null;
    }
}

// If no blog found, redirect to blogs page
if (!$blog) {
    header('Location: blogs');
    exit();
}

// Fetch related blog posts (same category, excluding current)
$related_blogs = [];
try {
    $related_sql = "SELECT blog_id, title, slug, short_desc, featured_image, created_at 
                   FROM blog 
                   WHERE category = ? AND blog_id != ? AND status = 'active' 
                   ORDER BY created_at DESC 
                   LIMIT 3";
    $related_blogs = fetchAll($related_sql, [$blog['category'], $blog['blog_id']]);
} catch (Exception $e) {
    $related_blogs = [];
}
?>

<style>
    .blog-details-page-header {
        background: linear-gradient(135deg, rgba(17, 17, 17, 0.92) 0%, rgba(17, 17, 17, 0.55) 100%),
            url('/estheti-hospital/images/gallery-imgs/clinic/clinic-05.webp') no-repeat center center / cover !important;
        height: 80vh !important;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        /* Curved Shape Bottom */
        clip-path: ellipse(150% 100% at 50% 0%);
    }

    .blog-details-page-header .page-header-box {
        text-align: center !important;
        padding-left: 0;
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
        margin: 25px auto 0;
    }

    .blog-details-page-header .page-header-box ol {
        justify-content: center !important;
    }

    .blog-details-page-header::after {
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
        .blog-details-page-header {
            height: 60vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }

        .blog-details-page-header .page-header-box h1 {
            font-size: 40px !important;
        }

        .blog-details-page-header .header-description {
            display: none;
        }
    }

    @media (max-width: 991px) {
        .blog-details-page-header {
            height: 40vh !important;
            clip-path: ellipse(200% 100% at 50% 0%);
            padding: 0 !important;
        }

        .blog-details-page-header .page-header-box h1 {
            font-size: 40px !important;
        }

        .blog-details-page-header .header-description {
            display: none;
        }
    }

    @media (max-width: 767px) {
        .blog-details-page-header {
            height: 40vh !important;
            clip-path: ellipse(250% 100% at 50% 0%);
            padding: 0 !important;
        }

        .blog-details-page-header .page-header-box h1 {
            font-size: 26px !important;
        }

        .blog-details-page-header .header-description {
            display: none;
        }

        .blog-details-page-header .page-header-box ol .breadcrumb-item {
            font-size: 12px !important;
        }
    }
</style>

<!-- Page Header Start -->
<div class="page-header blog-details-page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box text-center">
                    <h1 class="text-anime-style-3" data-cursor="-opaque"><?= htmlspecialchars($blog['title']) ?></h1>
                    <nav class="wow fadeInUp" style="display: flex; justify-content: center;">
                        <ol class="breadcrumb" style="justify-content: center !important;">
                            <li class="breadcrumb-item"><a href="/estheti-hospital/index">home</a></li>
                            <li class="breadcrumb-item"><a href="/estheti-hospital/blogs">blog</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <?= htmlspecialchars($blog['title']) ?>
                            </li>
                        </ol>
                    </nav>
                    <p class="header-description wow fadeInUp" data-wow-delay="0.2s">
                        Stay updated with the latest in dental care, innovative treatments, and oral health tips from
                        Esthetix Dental. Our experts share their knowledge to help you maintain a perfect smile and
                        better understand the advancements in modern dentistry.
                    </p>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Blog Single Section Start -->
<div class="page-blog-single">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Blog Single Content Start -->
                <div class="blog-single-content">
                    <!-- Blog Featured Image Start -->
                    <?php if (!empty($blog['featured_image'])): ?>
                        <div class="blog-featured-image">
                            <figure>
                                <img src="/estheti-hospital/<?= htmlspecialchars($blog['featured_image']) ?>"
                                    alt="<?= htmlspecialchars($blog['title']) ?>">
                            </figure>
                        </div>
                        <!-- Blog Featured Image End -->
                    <?php endif; ?>

                    <!-- Blog Meta Start -->
                    <div class="blog-meta">
                        <span><i class="fas fa-calendar-alt"></i>
                            <?= date('F d, Y', strtotime($blog['created_at'])) ?></span>
                        <span><i class="fas fa-user"></i> <?= htmlspecialchars($blog['author'] ?? 'Admin') ?></span>
                        <?php if (!empty($blog['category'])): ?>
                            <span><i class="fas fa-tag"></i> <?= htmlspecialchars($blog['category']) ?></span>
                        <?php endif; ?>
                    </div>
                    <!-- Blog Meta End -->

                    <!-- Blog Title Start -->
                    <div class="blog-title">
                        <h2><?= htmlspecialchars($blog['title']) ?></h2>
                    </div>
                    <!-- Blog Title End -->

                    <!-- Blog Short Description Start -->
                    <?php if (!empty($blog['short_desc'])): ?>
                        <div class="blog-short-desc">
                            <p class="lead"><?= htmlspecialchars($blog['short_desc']) ?></p>
                        </div>
                        <!-- Blog Short Description End -->
                    <?php endif; ?>

                    <!-- Blog Content Start -->
                    <div class="blog-content">
                        <?php if (!empty($blog['content'])): ?>
                            <?= $blog['content'] ?>
                        <?php else: ?>
                            <p>Content coming soon...</p>
                        <?php endif; ?>
                    </div>
                    <!-- Blog Content End -->

                    <!-- Blog Share Start -->
                    <div class="blog-share">
                        <h4>Share this post:</h4>
                        <div class="share-buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>"
                                target="_blank" class="share-btn facebook" title="Share on Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?= urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>&text=<?= urlencode($blog['title']) ?>"
                                target="_blank" class="share-btn twitter" title="Share on Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>&title=<?= urlencode($blog['title']) ?>"
                                target="_blank" class="share-btn linkedin" title="Share on LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="https://wa.me/?text=<?= urlencode($blog['title'] . ' - ' . 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>"
                                target="_blank" class="share-btn whatsapp" title="Share on WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                    <!-- Blog Share End -->
                </div>
                <!-- Blog Single Content End -->
            </div>

            <div class="col-lg-4">
                <!-- Blog Sidebar Start -->
                <div class="blog-sidebar">
                    <!-- Related Posts Start -->
                    <?php if (!empty($related_blogs)): ?>
                        <div class="sidebar-widget">
                            <h3>Related Posts</h3>
                            <div class="related-posts">
                                <?php foreach ($related_blogs as $related): ?>
                                    <div class="related-post-item">
                                        <?php if (!empty($related['featured_image'])): ?>
                                            <div class="related-post-image">
                                                <a
                                                    href="<?= !empty($related['slug']) ? '/estheti-hospital/blogs/' . urlencode($related['slug']) : '/estheti-hospital/blog-details?id=' . $related['blog_id'] ?>">
                                                    <img src="/estheti-hospital/<?= htmlspecialchars($related['featured_image']) ?>"
                                                        alt="<?= htmlspecialchars($related['title']) ?>">
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                        <div class="related-post-content">
                                            <h4><a
                                                    href="<?= !empty($related['slug']) ? '/estheti-hospital/blogs/' . urlencode($related['slug']) : '/estheti-hospital/blog-details?id=' . $related['blog_id'] ?>"><?= htmlspecialchars($related['title']) ?></a>
                                            </h4>
                                            <span class="related-post-date"><i class="fas fa-calendar-alt"></i>
                                                <?= date('M d, Y', strtotime($related['created_at'])) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <!-- Related Posts End -->
                    <?php endif; ?>

                    <!-- Back to Blog Start -->
                    <div class="sidebar-widget">
                        <a href="/estheti-hospital/blogs" class="btn-default btn-highlighted"
                            style="width: 100%; text-align: center; display: block;">
                            <i class="fas fa-arrow-left"></i> Back to Blog
                        </a>
                    </div>
                    <!-- Back to Blog End -->
                </div>
                <!-- Blog Sidebar End -->
            </div>
        </div>
    </div>
</div>
<!-- Blog Single Section End -->

<style>
    /* Blog Single Page Styles */
    .page-blog-single {
        padding: 80px 0;
        background: #fff;
    }

    .blog-single-content {
        margin-bottom: 40px;
    }

    .blog-featured-image {
        margin-bottom: 30px;
        border-radius: 12px;
        overflow: hidden;
        width: 100%;
        height: 500px;
    }

    .blog-featured-image img {
        width: 100%;
        height: 100%;
        display: block;
    }

    .blog-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e0e0e0;
    }

    .blog-meta span {
        color: #527282;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .blog-meta span i {
        color: #fddb53;
    }

    .blog-title h2 {
        font-size: 22px;
        font-weight: 700;
        color: #3a3737;
        margin-bottom: 20px;
        line-height: 1.3;
    }

    .blog-short-desc {
        margin-bottom: 30px;
    }

    .blog-short-desc .lead {
        font-size: 16px;
        color: #527282;
        line-height: 1.8;
        font-weight: 400;
    }

    .blog-content {
        margin-bottom: 40px;
        line-height: 1.2;
        color: #3a3737;
    }

    .blog-content p {
        margin-bottom: 20px;
        font-size: 16px;
    }

    .blog-content h1,
    .blog-content h2,
    .blog-content h3,
    .blog-content h4 {
        color: #3a3737;
        margin-top: 30px;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .blog-content h2 {
        font-size: 22px;
    }

    .blog-content h3 {
        font-size: 20px;
    }

    .blog-content h4 {
        font-size: 18px;
    }

    .blog-content ul,
    .blog-content ol {
        padding-left: 30px;
    }

    .blog-content li {}

    .blog-share {
        padding: 30px 0;
        border-top: 1px solid #e0e0e0;
        /* border-bottom: 1px solid #e0e0e0; */
    }

    .blog-share h4 {
        font-size: 18px;
        color: #3a3737;
        margin-bottom: 15px;
    }

    .share-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }

    .share-btn {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        text-decoration: none;
        color: #fff;
        font-size: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        border: none;
        cursor: pointer;
    }

    .share-btn.facebook {
        background: #3b5998;
        box-shadow: 0 4px 0 #2d4373, 0 8px 15px rgba(59, 89, 152, 0.3);
    }

    .share-btn.twitter {
        background: #1da1f2;
        box-shadow: 0 4px 0 #0d85d8, 0 8px 15px rgba(29, 161, 242, 0.3);
    }

    .share-btn.linkedin {
        background: #0077b5;
        box-shadow: 0 4px 0 #005985, 0 8px 15px rgba(0, 119, 181, 0.3);
    }

    .share-btn.whatsapp {
        background: #25d366;
        box-shadow: 0 4px 0 #128c7e, 0 8px 15px rgba(37, 211, 102, 0.3);
    }

    .share-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 0 currentColor, 0 12px 20px rgba(0, 0, 0, 0.2);
        filter: brightness(1.1);
    }

    /* Fixed currentColor logic for shadows on hover */
    .share-btn.facebook:hover {
        box-shadow: 0 6px 0 #2d4373, 0 12px 20px rgba(59, 89, 152, 0.4);
    }

    .share-btn.twitter:hover {
        box-shadow: 0 6px 0 #0d85d8, 0 12px 20px rgba(29, 161, 242, 0.4);
    }

    .share-btn.linkedin:hover {
        box-shadow: 0 6px 0 #005985, 0 12px 20px rgba(0, 119, 181, 0.4);
    }

    .share-btn.whatsapp:hover {
        box-shadow: 0 6px 0 #128c7e, 0 12px 20px rgba(37, 211, 102, 0.4);
    }

    .share-btn:active {
        transform: translateY(4px);
        box-shadow: 0 0px 0 transparent, 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    /* Blog Sidebar Styles */
    .blog-sidebar {
        padding-left: 30px;
    }

    .blog-sidebar .sidebar-widget {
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
    }

    .blog-sidebar .sidebar-widget::before {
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

    .blog-sidebar .sidebar-widget>* {
        position: relative;
        z-index: 2;
    }

    .blog-sidebar .sidebar-widget h3 {
        margin-bottom: 25px;
        font-size: 22px;
        font-weight: 700;
        color: #3a3737;
        border-bottom: 2px dashed rgba(253, 219, 83, 0.4);
        padding-bottom: 15px;
    }

    .btn-highlighted {
        background: rgba(255, 255, 255, 0.5) !important;
        border-radius: 12px !important;
        color: #3a3737 !important;
        font-weight: 600;
        text-transform: capitalize;
        text-decoration: none;
        transition: all 0.3s ease !important;
        border: 1px solid rgba(255, 255, 255, 0.6) !important;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.55), inset 0 1px 0 rgba(255, 255, 255, 1) !important;
        padding: 12px 20px !important;
    }

    .blog-sidebar .sidebar-widget:hover .btn-highlighted,
    .btn-highlighted:hover {
        background: rgba(253, 219, 83, 0.8) !important;
        color: #3a3737 !important;
        transform: translateX(-5px) !important;
        box-shadow: 0 5px 15px rgba(253, 219, 83, 0.3), inset 0 2px 0 rgba(255, 255, 255, 0.5) !important;
        border-color: #fddb53 !important;
    }

    .related-posts {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .related-post-item {
        display: flex;
        gap: 15px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e0e0e0;
    }

    .related-post-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .related-post-image {
        flex-shrink: 0;
        width: 100px;
        height: 80px;
        border-radius: 8px;
        overflow: hidden;
    }

    .related-post-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .related-post-content h4 {
        font-size: 16px;
        margin-bottom: 8px;
    }

    .related-post-content h4 a {
        color: #3a3737;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .related-post-content h4 a:hover {
        color: #fddb53;
    }

    .related-post-date {
        font-size: 12px;
        color: #527282;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Blog Archive Page Styles */
    .page-blog {
        padding: 80px 0;
        background: #fff;
    }

    .blog-item {
        background: #fffdec;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        margin-bottom: 30px;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .blog-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .post-featured-image {
        overflow: hidden;
        height: 250px;
    }

    .post-featured-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
        backface-visibility: hidden;
        will-change: transform;
    }

    .blog-item:hover .post-featured-image img {
        transform: scale(1.05);
    }

    .post-item-body {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .post-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 15px;
        font-size: 13px;
        color: #527282;
    }

    .post-meta span {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .post-meta i {
        color: #fddb53;
        font-size: 12px;
    }

    .post-title h3 {
        font-size: 20px;
        font-weight: 700;
        color: #3a3737;
        margin-bottom: 15px;
        line-height: 1.4;
    }

    .post-title h3 a {
        color: #3a3737;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .post-title h3 a:hover {
        color: #fddb53;
    }

    .post-excerpt {
        margin-bottom: 20px;
        flex-grow: 1;
    }

    .post-excerpt p {
        color: #527282;
        line-height: 1.6;
        font-size: 15px;
    }

    .post-read-more {
        margin-top: auto;
    }

    /* Responsive Styles */
    @media (max-width: 992px) {
        .blog-sidebar {
            padding-left: 0;
            margin-top: 40px;
        }

        .blog-title h2 {
            font-size: 28px;
        }
    }

    @media (max-width: 768px) {

        .page-blog-single {
            padding: 60px 0 0;
        }

        .blog-title h2 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .blog-short-desc {
            margin-bottom: 15px;
        }

        .blog-short-desc .lead {
            font-size: 14px;
        }

        .blog-meta {
            flex-direction: row;
            gap: 10px;
        }

        .blog-featured-image {
            max-height: 500px;
            height: auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .blog-content h1,
        .blog-content h2,
        .blog-content h3,
        .blog-content h4 {
            margin-top: 0px;
            margin-bottom: 10px;
            font-weight: 700;
        }


        .blog-content h2 {
            font-size: 18px;
        }

        .blog-content h3 {
            font-size: 16px;
        }

        .blog-content h4 {
            font-size: 14px;
        }

        .blog-content p {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .blog-content li {
            font-size: 14px !important;
        }

        .blog-content ul,
        .blog-content ol,
        .blog-content li {
            margin-bottom: 5px;
            font-family: var(--body-font);
        }

        .blog-share {
            padding: 5px 0;
        }

        .share-buttons {
            flex-direction: row;
            justify-content: flex-start;
        }

        .share-btn {
            width: 45px;
        }

        .related-post-item {
            flex-direction: column;
        }

        .related-post-image {
            width: 100%;
            height: 200px;
        }

    }
</style>

<?php include 'footer.php'; ?>