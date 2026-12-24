<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/blogs-data.php';
require_once __DIR__ . '/config/content.php';

$pageTitle = 'SEO Blogs & Guides';
$pageDescription = 'Stainless steel buying guides, SS 202 vs SS 304 comparisons, railing tips, and fabrication insights from Ambika Industries, Rajkot.';
$activePage = 'blog';

$databaseBlogs = dbBlogs();
if ($databaseBlogs) {
    $databaseCatalog = [];
    foreach ($databaseBlogs as $row) {
        $databaseCatalog[$row['slug']] = [
            'slug'=>$row['slug'],
            'title'=>$row['title'],
            'meta_desc'=>$row['meta_description'] ?: '',
            'category'=>$row['category_name'] ?: 'News',
            'cat_slug'=>$row['category_slug'] ?: 'all',
            'date'=>date('F j, Y', strtotime($row['published_at'] ?: $row['created_at'])),
            'read_time'=>$row['read_time'] ?: '4 min read',
            'author'=>$row['author'] ?: 'Ambika Industries Team',
            'image'=>$row['image'] ?: 'assets/images/products/ss-round-pipe.jpg',
            'excerpt'=>$row['excerpt'] ?: substr((string)$row['content'], 0, 180),
            'tags'=>array_values(array_filter(array_map('trim', explode(',', (string)($row['tags'] ?? ''))))),
        ];
    }
    $blogsCatalog = $databaseCatalog;
    $blogFilterGroups = ['all'=>'All Articles'];
    foreach ($databaseBlogs as $row) {
        if (!empty($row['category_slug'])) $blogFilterGroups[$row['category_slug']] = $row['category_name'];
    }
}

$featuredBlog = reset($blogsCatalog);
$waUrl = 'https://wa.me/' . rawurlencode($siteContact['whatsapp'])
    . '?text=' . rawurlencode($siteContact['whatsapp_text']);

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/topbar.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/breadcrumb.php';
?>

<main id="mainContent" class="bg-white">
    <!-- Header Banner -->
    <section class="products-hero-bar">
        <div class="container">
            <div class="row align-items-end g-3">
                <div class="col-lg-8">
                    <span class="eyebrow-gold">Knowledge Hub</span>
                    <h1 class="section-title mb-2">Stainless Steel Blogs &amp; Guides</h1>
                    <p class="section-subtitle">
                        Practical technical articles, grade comparisons, railing guides, and fabrication tips curated by <?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?>.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="products.php" class="btn btn-ai-navy">
                        Browse Products <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <!-- Filter Toolbar -->
            <div class="catalog-toolbar d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter blog articles">
                    <?php foreach ($blogFilterGroups as $gKey => $gLabel): ?>
                        <button type="button"
                                class="filter-pill-btn blog-filter-btn<?php echo $gKey === 'all' ? ' active' : ''; ?>"
                                data-blog-filter="<?php echo htmlspecialchars($gKey, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($gLabel, ENT_QUOTES, 'UTF-8'); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="position-relative" style="min-width: 240px;">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted small"></i>
                    <input type="search"
                           id="blogSearchInput"
                           class="form-control form-control-sm ps-5 rounded-pill border-secondary-subtle"
                           placeholder="Search articles..."
                           aria-label="Search blog articles">
                </div>
            </div>

            <div class="row g-4">
                <!-- Main Articles Column -->
                <div class="col-lg-8">
                    <div class="row g-4" id="blogsGrid">
                        <?php foreach ($blogsCatalog as $post): ?>
                            <div class="col-md-6 blog-card-item"
                                 data-blog-cat="<?php echo htmlspecialchars($post['cat_slug'], ENT_QUOTES, 'UTF-8'); ?>"
                                 data-blog-search="<?php echo htmlspecialchars(strtolower($post['title'] . ' ' . $post['category'] . ' ' . $post['excerpt'] . ' ' . implode(' ', $post['tags'])), ENT_QUOTES, 'UTF-8'); ?>">
                                <article class="catalog-card">
                                    <a href="blog-detail.php?slug=<?php echo urlencode($post['slug']); ?>" class="catalog-card-media text-decoration-none">
                                        <span class="catalog-card-badge"><?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <img src="<?php echo htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                             alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                             loading="lazy">
                                    </a>
                                    <div class="catalog-card-body">
                                        <div class="small text-muted mb-2">
                                            <i class="bi bi-calendar3 text-warning me-1"></i><?php echo htmlspecialchars($post['date'], ENT_QUOTES, 'UTF-8'); ?>
                                            <span class="mx-1">&bull;</span>
                                            <i class="bi bi-clock me-1"></i><?php echo htmlspecialchars($post['read_time'], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                        <h2 class="catalog-card-title">
                                            <a href="blog-detail.php?slug=<?php echo urlencode($post['slug']); ?>">
                                                <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>
                                            </a>
                                        </h2>
                                        <p class="catalog-card-specs">
                                            <?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                        <a href="blog-detail.php?slug=<?php echo urlencode($post['slug']); ?>" class="btn btn-sm btn-ai-navy mt-auto">
                                            Read Article <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="text-center py-5 d-none" id="noBlogsMessage">
                        <i class="bi bi-journal-x display-6 text-muted"></i>
                        <p class="mt-2 mb-3 text-muted">No articles match your search or category filter.</p>
                        <button type="button" class="btn btn-sm btn-ai-navy" id="resetBlogFiltersBtn">Show All Articles</button>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="col-lg-4">
                    <!-- Recent Posts -->
                    <div class="border rounded-3 p-4 mb-4 bg-white shadow-sm">
                        <h3 class="h6 fw-bold text-uppercase mb-3 pb-2 border-bottom">
                            <i class="bi bi-journal-text text-warning me-2"></i>Recent Guides
                        </h3>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($blogsCatalog as $recent): ?>
                                <li class="mb-3 pb-3 border-bottom last-border-none">
                                    <a href="blog-detail.php?slug=<?php echo urlencode($recent['slug']); ?>" class="fw-semibold small text-dark d-block mb-1 hover-blue">
                                        <?php echo htmlspecialchars($recent['title'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                    <span class="small text-muted"><?php echo htmlspecialchars($recent['date'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Enquiry CTA Card -->
                    <div class="pd-seller-card">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <img src="<?php echo htmlspecialchars(SITE_LOGO_ICON, ENT_QUOTES, 'UTF-8'); ?>"
                                 alt="<?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?> Logo"
                                 class="brand-logo-icon" width="40" height="40">
                            <div>
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?></div>
                                <div class="small text-muted"><?php echo htmlspecialchars(SITE_SUBTITLE, ENT_QUOTES, 'UTF-8'); ?></div>
                            </div>
                        </div>
                        <p class="small text-muted mb-3">
                            Need help selecting the right SS grade, pipe size, or railing finish? Talk directly with our Rajkot team.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="<?php echo htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-whatsapp-solid btn-sm" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-whatsapp me-1"></i> WhatsApp Enquiry
                            </a>
                            <a href="contact.php" class="btn btn-ai-gold btn-sm">
                                Contact Us
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/scripts.php';
?>
