<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/products-data.php';
require_once __DIR__ . '/config/content.php';

$pageTitle = 'Products';
$pageDescription = 'Explore stainless steel pipes, tubes, sheets, slotted railing pipes, bars, angles, and PVD profiles from Ambika Industries, Rajkot.';
$activePage = 'products';

$databaseProducts = dbProducts();
if ($databaseProducts) {
    $databaseCatalog = [];
    foreach ($databaseProducts as $row) {
        $slug = $row['slug'];
        $databaseCatalog[$slug] = [
            'slug'=>$slug,
            'name'=>$row['name'],
            'category'=>$row['category_name'] ?? 'Product',
            'cat_slug'=>$row['category_slug'] ?? 'all',
            'badge'=>'',
            'price_note'=>$row['price'] ?: 'Contact for Best Price',
            'moq'=>$row['moq'] ?: 'As Required',
            'image'=>$row['image'] ?: 'assets/images/products/ss-round-pipe.jpg',
            'short_desc'=>$row['description'] ?: '',
            'description'=>$row['description'] ?: '',
            'specs'=>array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$row['specifications']))),
        ];
    }
    $productsCatalog = $databaseCatalog;
}

$selectedCategory = isset($_GET['category']) ? trim((string)$_GET['category']) : 'all';
if (!array_key_exists($selectedCategory, $productFilterGroups)) {
    // Allow deep-linking by product slug from homepage/footer
    if (isset($productsCatalog[$selectedCategory])) {
        $selectedCategory = $productsCatalog[$selectedCategory]['cat_slug'];
    } else {
        $selectedCategory = 'all';
    }
}

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/topbar.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/breadcrumb.php';
?>

<main id="mainContent" class="bg-white">
    <!-- Page Header Banner (Clean White + Navy/Gold) -->
    <section class="products-hero-bar">
        <div class="container">
            <div class="row align-items-end g-3">
                <div class="col-lg-8">
                    <span class="eyebrow-gold">Ambika Industries Catalog</span>
                    <h1 class="section-title mb-2">Stainless Steel Products</h1>
                    <p class="section-subtitle">
                        Precision-manufactured welded pipes, decorative sheets, slotted railing tubes, and structural stainless steel sections supplied from Padavla G.I.D.C., Rajkot.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <span class="pd-verified-badge me-2">
                        <i class="bi bi-patch-check-fill"></i> Verified Rajkot Manufacturer
                    </span>
                    <a href="quote.php" class="btn btn-ai-gold mt-2 mt-sm-0">
                        <i class="bi bi-file-earmark-text me-1"></i> Bulk Quote
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Catalog Filter Toolbar & Product Grid -->
    <section class="py-5">
        <div class="container">
            <!-- Category Filter Pills & Live Search -->
            <div class="catalog-toolbar d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter products by category">
                    <?php foreach ($productFilterGroups as $groupKey => $groupLabel): ?>
                        <button type="button"
                                class="filter-pill-btn<?php echo $selectedCategory === $groupKey ? ' active' : ''; ?>"
                                data-filter="<?php echo htmlspecialchars($groupKey, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($groupLabel, ENT_QUOTES, 'UTF-8'); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="position-relative" style="min-width: 240px;">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted small"></i>
                    <input type="search"
                           id="productSearchInput"
                           class="form-control form-control-sm ps-5 rounded-pill border-secondary-subtle"
                           placeholder="Search SS pipes, sheets, bars..."
                           aria-label="Search products">
                </div>
            </div>

            <!-- Products Grid -->
            <div class="row g-4" id="productsCatalogGrid">
                <?php foreach ($productsCatalog as $product):
                    $waMessage = 'Hello Ambika Industries, I am interested in ' . $product['name'] . '. Please share price and availability.';
                    $waProductUrl = 'https://wa.me/' . rawurlencode($siteContact['whatsapp']) . '?text=' . rawurlencode($waMessage);
                    $hasLocalImg = is_file(__DIR__ . '/' . $product['image']);
                    $hiddenClass = ($selectedCategory !== 'all' && $product['cat_slug'] !== $selectedCategory) ? ' d-none' : '';
                ?>
                    <div class="col-md-6 col-lg-4 catalog-item<?php echo $hiddenClass; ?>"
                         data-category="<?php echo htmlspecialchars($product['cat_slug'], ENT_QUOTES, 'UTF-8'); ?>"
                         data-search="<?php echo htmlspecialchars(strtolower($product['name'] . ' ' . $product['category'] . ' ' . $product['short_desc']), ENT_QUOTES, 'UTF-8'); ?>">
                        <article class="catalog-card">
                            <a href="product-detail.php?slug=<?php echo urlencode($product['slug']); ?>" class="catalog-card-media text-decoration-none">
                                <?php if (!empty($product['badge'])): ?>
                                    <span class="catalog-card-badge"><?php echo htmlspecialchars($product['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endif; ?>
                                <?php if ($hasLocalImg): ?>
                                    <img src="<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                         alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="product-photo-fallback">
                                        <i class="bi bi-image"></i>
                                        <span class="small fw-semibold"><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <span class="small text-muted"><?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                <?php endif; ?>
                            </a>

                            <div class="catalog-card-body">
                                <div class="catalog-card-cat"><?php echo htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <h2 class="catalog-card-title">
                                    <a href="product-detail.php?slug=<?php echo urlencode($product['slug']); ?>">
                                        <?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h2>
                                <p class="catalog-card-specs">
                                    <?php echo htmlspecialchars($product['short_desc'], ENT_QUOTES, 'UTF-8'); ?>
                                </p>

                                <div class="catalog-card-meta">
                                    <span class="catalog-price-note">
                                        <i class="bi bi-tag-fill text-warning me-1"></i><?php echo htmlspecialchars($product['price_note'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                    <span class="text-muted">MOQ: <?php echo htmlspecialchars($product['moq'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>

                                <div class="d-grid gap-2">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <a href="product-detail.php?slug=<?php echo urlencode($product['slug']); ?>"
                                               class="btn btn-sm btn-ai-navy w-100">
                                                View Details
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <a href="<?php echo htmlspecialchars($waProductUrl, ENT_QUOTES, 'UTF-8'); ?>"
                                               class="btn btn-sm btn-whatsapp-solid w-100"
                                               target="_blank" rel="noopener noreferrer">
                                                <i class="bi bi-whatsapp me-1"></i> Enquire
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Empty Search Result Notice -->
            <div class="text-center py-5 d-none" id="noProductsMessage">
                <i class="bi bi-search display-6 text-muted"></i>
                <p class="mt-2 mb-3 text-muted">No products match your search or category filter.</p>
                <button type="button" class="btn btn-sm btn-ai-navy" id="resetProductFiltersBtn">Show All Products</button>
            </div>
        </div>
    </section>

    <!-- Bottom Bulk Order Strip -->
    <section class="py-5 bg-white border-top">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2 class="h4 fw-bold mb-1">Looking for Custom Sizes, Thicknesses, or Bulk Rates?</h2>
                    <p class="text-muted mb-0">
                        Send us your SS grade, pipe dimensions, wall thickness, and quantity on WhatsApp or via our Quote form for a quick trade quotation.
                    </p>
                </div>
                <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="quote.php" class="btn btn-ai-gold">
                        <i class="bi bi-file-earmark-text me-1"></i> Request Quote
                    </a>
                    <a href="https://wa.me/<?php echo rawurlencode($siteContact['whatsapp']); ?>?text=<?php echo rawurlencode($siteContact['whatsapp_text']); ?>"
                       class="btn btn-whatsapp-solid"
                       target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-whatsapp me-1"></i> WhatsApp Now
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/scripts.php';
?>
