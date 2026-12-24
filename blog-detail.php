<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/blogs-data.php';
require_once __DIR__ . '/config/content.php';

$slug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : 'ss-202-vs-ss-304-pipes-guide';
$databaseBlog = dbBlogBySlug($slug);
if ($databaseBlog) {
    $post = [
        'slug'=>$databaseBlog['slug'],
        'title'=>$databaseBlog['title'],
        'meta_desc'=>$databaseBlog['meta_description'] ?: '',
        'category'=>$databaseBlog['category_name'] ?: 'News',
        'cat_slug'=>$databaseBlog['category_slug'] ?: 'all',
        'date'=>date('F j, Y', strtotime($databaseBlog['published_at'] ?: $databaseBlog['created_at'])),
        'read_time'=>$databaseBlog['read_time'] ?: '4 min read',
        'author'=>$databaseBlog['author'] ?: 'Ambika Industries Team',
        'image'=>$databaseBlog['image'] ?: 'assets/images/products/ss-round-pipe.jpg',
        'excerpt'=>$databaseBlog['excerpt'] ?: substr((string)$databaseBlog['content'], 0, 180),
        'tags'=>array_values(array_filter(array_map('trim', explode(',', (string)($databaseBlog['tags'] ?? ''))))),
        'sections'=>[['heading'=>'Article', 'body'=>$databaseBlog['content'] ?: '']],
    ];
} else {
    $post = $blogsCatalog[$slug] ?? reset($blogsCatalog);
}

$pageTitle = $post['title'];
$pageDescription = $post['meta_desc'];
$activePage = 'blog';

$relatedPosts = array_values(array_filter($blogsCatalog, function ($item) use ($post) {
    return $item['slug'] !== $post['slug'];
}));
$relatedPosts = array_slice($relatedPosts, 0, 2);

$waShareText = $post['title'] . ' — Read guide from ' . SITE_NAME;
$waShareUrl = 'https://wa.me/?text=' . rawurlencode($waShareText);
$waEnquiryUrl = 'https://wa.me/' . rawurlencode($siteContact['whatsapp'])
    . '?text=' . rawurlencode('Hello Ambika Industries, I read "' . $post['title'] . '" and would like a quotation.');

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/topbar.php';
require_once __DIR__ . '/includes/header.php';
?>

<nav class="page-breadcrumb" aria-label="breadcrumb">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                <?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?>
            </li>
        </ol>
    </div>
</nav>

<main id="mainContent" class="bg-white py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Article Body -->
            <article class="col-lg-8">
                <div class="mb-3">
                    <span class="catalog-card-badge position-static d-inline-block mb-2">
                        <?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <h1 class="h2 fw-bold mb-3"><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
                    <div class="d-flex flex-wrap align-items-center gap-3 small text-muted pb-3 border-bottom">
                        <span><i class="bi bi-person-fill text-warning me-1"></i><?php echo htmlspecialchars($post['author'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span><i class="bi bi-calendar3 text-warning me-1"></i><?php echo htmlspecialchars($post['date'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span><i class="bi bi-clock text-warning me-1"></i><?php echo htmlspecialchars($post['read_time'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="border rounded-3 overflow-hidden bg-white p-3 mb-4 text-center shadow-sm">
                    <img src="<?php echo htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>"
                         class="img-fluid rounded"
                         style="max-height: 400px; object-fit: contain;">
                </div>

                <!-- Lead Excerpt -->
                <p class="lead text-dark fw-medium mb-4">
                    <?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?>
                </p>

                <!-- Structured Article Sections -->
                <div class="blog-article-body">
                    <?php foreach ($post['sections'] as $section): ?>
                        <h2 class="h4 fw-bold mt-4 mb-2"><?php echo htmlspecialchars($section['heading'], ENT_QUOTES, 'UTF-8'); ?></h2>
                        <p class="text-muted mb-3"><?php echo htmlspecialchars($section['body'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endforeach; ?>
                </div>

                <!-- Tags & Share Row -->
                <div class="border-top border-bottom py-3 my-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($post['tags'] as $tag): ?>
                            <span class="pd-app-chip py-1 px-2 small">#<?php echo htmlspecialchars($tag, ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="small text-muted fw-semibold">Share:</span>
                        <a href="<?php echo htmlspecialchars($waShareUrl, ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-sm btn-whatsapp-solid" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="copyArticleLinkBtn" title="Copy page link">
                            <i class="bi bi-link-45deg"></i> Copy Link
                        </button>
                    </div>
                </div>

                <!-- Related Articles -->
                <section class="pt-2">
                    <h2 class="h4 fw-bold mb-4">Related Articles</h2>
                    <div class="row g-4">
                        <?php foreach ($relatedPosts as $rel): ?>
                            <div class="col-md-6">
                                <article class="catalog-card">
                                    <a href="blog-detail.php?slug=<?php echo urlencode($rel['slug']); ?>" class="catalog-card-media text-decoration-none">
                                        <img src="<?php echo htmlspecialchars($rel['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                             alt="<?php echo htmlspecialchars($rel['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                             loading="lazy">
                                    </a>
                                    <div class="catalog-card-body">
                                        <div class="catalog-card-cat"><?php echo htmlspecialchars($rel['category'], ENT_QUOTES, 'UTF-8'); ?></div>
                                        <h3 class="catalog-card-title fs-6">
                                            <a href="blog-detail.php?slug=<?php echo urlencode($rel['slug']); ?>">
                                                <?php echo htmlspecialchars($rel['title'], ENT_QUOTES, 'UTF-8'); ?>
                                            </a>
                                        </h3>
                                        <a href="blog-detail.php?slug=<?php echo urlencode($rel['slug']); ?>" class="small fw-bold text-primary mt-auto">
                                            Read More <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </article>

            <!-- Sticky Sidebar -->
            <aside class="col-lg-4">
                <div class="pd-seller-card sticky-lg-top" style="top: 96px;">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="<?php echo htmlspecialchars(SITE_LOGO_ICON, ENT_QUOTES, 'UTF-8'); ?>"
                             alt="<?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?> Logo"
                             class="brand-logo-icon" width="42" height="42">
                        <div>
                            <div class="fw-bold text-dark"><?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?></div>
                            <span class="pd-verified-badge"><i class="bi bi-shield-check"></i> <?php echo htmlspecialchars(SITE_SUBTITLE, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </div>
                    <p class="small text-muted mb-3">
                        Looking for SS 202 / SS 304 pipes, slotted tubes, sheets, or angles? Get direct pricing from our Padavla G.I.D.C., Rajkot facility.
                    </p>
                    <div class="small mb-2">
                        <?php foreach ($siteContact['contacts'] as $c): ?>
                            <div class="mb-1">
                                <span class="text-muted"><?php echo htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8'); ?>:</span>
                                <a href="<?php echo htmlspecialchars($c['phone_href'], ENT_QUOTES, 'UTF-8'); ?>" class="fw-semibold text-primary">
                                    <?php echo htmlspecialchars($c['phone'], ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="d-grid gap-2 mt-3">
                        <a href="<?php echo htmlspecialchars($waEnquiryUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-whatsapp-solid" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp me-1"></i> WhatsApp Enquiry
                        </a>
                        <a href="products.php" class="btn btn-ai-navy">
                            View All Products
                        </a>
                        <a href="blog.php" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Back to Blogs
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/scripts.php';
?>
