<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/products-data.php';
require_once __DIR__ . '/config/content.php';

$requestedSlug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : 'ss-square-pipe';
$product = $productsCatalog[$requestedSlug] ?? $productsCatalog['ss-square-pipe'];

$databaseProduct = null;
foreach (dbProducts() as $row) {
    if ($row['slug'] === $requestedSlug) {
        $databaseProduct = $row;
        break;
    }
}
if ($databaseProduct) {
    $specLines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$databaseProduct['specifications'])));
    $specs = [];
    foreach ($specLines as $line) {
        $parts = array_map('trim', explode(':', $line, 2));
        $specs[$parts[0]] = $parts[1] ?? $parts[0];
    }
    if (!$specs) $specs = ['Specifications' => 'Available on request'];
    $image = $databaseProduct['image'] ?: 'assets/images/products/ss-round-pipe.jpg';
    $product = [
        'slug' => $databaseProduct['slug'],
        'name' => $databaseProduct['name'],
        'category' => $databaseProduct['category_name'] ?: 'Pipes & Tubes',
        'cat_slug' => $databaseProduct['category_slug'] ?: 'pipes-tubes',
        'badge' => 'Manufacturer Product',
        'price_note' => $databaseProduct['price'] ?: 'Contact for Best Price',
        'moq' => $databaseProduct['moq'] ?: 'As Required',
        'image' => $image,
        'gallery' => [['src'=>$image,'alt'=>$databaseProduct['name']]],
        'short_desc' => $databaseProduct['description'] ?: 'Stainless steel product supplied by Ambika Industries.',
        'description' => $databaseProduct['description'] ?: 'Quality stainless steel product supplied by Ambika Industries.',
        'specs' => $specs,
        'applications' => ['Architectural Fabrication','Commercial Projects','Industrial Applications'],
        'highlights' => ['Quality-tested stainless steel','Bulk and custom supply','Rajkot manufacturer support'],
    ];
}

$pageTitle = $product['name'];
$pageDescription = $product['short_desc'] . ' — ' . SITE_NAME . ', Rajkot.';
$activePage = 'products';

$waMsg = 'Hello Ambika Industries, I would like a quotation for "' . $product['name'] . '" (Grades: SS 202 / SS 304). Please share price, size chart, and delivery details.';
$waProductUrl = 'https://wa.me/' . rawurlencode($siteContact['whatsapp']) . '?text=' . rawurlencode($waMsg);

// Related products (exclude current, take 3)
$relatedProducts = array_values(array_filter($productsCatalog, function ($item) use ($product) {
    return $item['slug'] !== $product['slug'];
}));
$relatedProducts = array_slice($relatedProducts, 0, 3);

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/topbar.php';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Custom 3-level breadcrumb for Product Detail -->
<nav class="page-breadcrumb" aria-label="breadcrumb">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php">Products</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                <?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>
            </li>
        </ol>
    </div>
</nav>

<main id="mainContent" class="bg-white py-5">
    <div class="container">
        <!-- IndiaMART-Style Primary Product Showcase -->
        <div class="pd-shell mb-5">
            <div class="row g-4 g-lg-5 align-items-start">
                <!-- Left Column: Image Gallery + Thumbnails -->
                <div class="col-lg-5">
                    <div class="pd-main-stage" id="pdMainStage">
                        <?php if (!empty($product['badge'])): ?>
                            <span class="catalog-card-badge"><?php echo htmlspecialchars($product['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php endif; ?>
                        <?php if (is_file(__DIR__ . '/' . $product['image'])): ?>
                            <img id="pdMainImage"
                                 src="<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                 alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                 role="button"
                                 title="Click to zoom">
                        <?php else: ?>
                            <div class="product-photo-fallback">
                                <i class="bi bi-image"></i>
                                <span class="fw-semibold"><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="small text-muted"><?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Thumbnail Strip -->
                    <div class="pd-thumbs" role="list" aria-label="Product image gallery thumbnails">
                        <?php foreach ($product['gallery'] as $idx => $img): ?>
                            <?php if (is_file(__DIR__ . '/' . $img['src'])): ?>
                                <button type="button"
                                        class="pd-thumb-btn<?php echo $idx === 0 ? ' active' : ''; ?>"
                                        data-img-src="<?php echo htmlspecialchars($img['src'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-img-alt="<?php echo htmlspecialchars($img['alt'], ENT_QUOTES, 'UTF-8'); ?>"
                                        aria-label="View <?php echo htmlspecialchars($img['alt'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <img src="<?php echo htmlspecialchars($img['src'], ENT_QUOTES, 'UTF-8'); ?>"
                                         alt="<?php echo htmlspecialchars($img['alt'], ENT_QUOTES, 'UTF-8'); ?>">
                                </button>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <p class="small text-muted mt-2 mb-0 text-center">
                        <i class="bi bi-zoom-in me-1"></i> Click main photo to enlarge
                    </p>
                </div>

                <!-- Right Column: Title, Price Box, Quick Specs & CTAs -->
                <div class="col-lg-7">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="catalog-card-cat mb-0"><?php echo htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="text-muted">•</span>
                        <span class="pd-verified-badge"><i class="bi bi-patch-check-fill"></i> Direct Manufacturer Supply</span>
                    </div>

                    <h1 class="h2 fw-bold mb-3"><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h1>

                    <!-- IndiaMART-style Price / Enquiry Strip -->
                    <div class="pd-price-box d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                        <div>
                            <div class="small text-uppercase fw-bold text-muted">Approximate Price</div>
                            <div class="fs-5 fw-bold text-dark"><?php echo htmlspecialchars($product['price_note'], ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div class="text-sm-end">
                            <div class="small text-muted">Minimum Order Quantity</div>
                            <div class="fw-semibold text-dark"><?php echo htmlspecialchars($product['moq'], ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    </div>

                    <p class="text-muted mb-3">
                        <?php echo htmlspecialchars($product['short_desc'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>

                    <!-- Key Highlights -->
                    <ul class="check-list mb-4">
                        <?php foreach ($product['highlights'] as $hl): ?>
                            <li>
                                <i class="bi bi-check-circle-fill text-warning"></i>
                                <span><?php echo htmlspecialchars($hl, ENT_QUOTES, 'UTF-8'); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- Primary Action Buttons -->
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="<?php echo htmlspecialchars($waProductUrl, ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-whatsapp-solid btn-lg"
                           target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp me-2"></i> WhatsApp Enquiry
                        </a>
                        <button type="button"
                                class="btn btn-ai-gold btn-lg"
                                data-bs-toggle="modal"
                                data-bs-target="#quickEnquiryModal">
                            <i class="bi bi-envelope-paper me-2"></i> Get Latest Price
                        </button>
                        <a href="<?php echo htmlspecialchars($siteContact['phone_href'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-outline-dark btn-lg">
                            <i class="bi bi-telephone me-1"></i> Call Now
                        </a>
                    </div>

                    <!-- Quick Spec Snapshot (First 4 rows) -->
                    <div class="border rounded overflow-hidden">
                        <table class="pd-specs-table mb-0">
                            <tbody>
                                <?php foreach (array_slice($product['specs'], 0, 4, true) as $specKey => $specVal): ?>
                                    <tr>
                                        <th><?php echo htmlspecialchars($specKey, ENT_QUOTES, 'UTF-8'); ?></th>
                                        <td><?php echo htmlspecialchars($specVal, ENT_QUOTES, 'UTF-8'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Specifications + Seller Card (IndiaMART 2-column bottom layout) -->
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <!-- Full Specification Table -->
                <div class="border rounded-3 p-4 mb-4 bg-white">
                    <h2 class="h4 fw-bold mb-3 pb-2 border-bottom">
                        <i class="bi bi-list-check text-warning me-2"></i> Product Specifications
                    </h2>
                    <div class="table-responsive">
                        <table class="pd-specs-table">
                            <tbody>
                                <?php foreach ($product['specs'] as $specKey => $specVal): ?>
                                    <tr>
                                        <th><?php echo htmlspecialchars($specKey, ENT_QUOTES, 'UTF-8'); ?></th>
                                        <td><?php echo htmlspecialchars($specVal, ENT_QUOTES, 'UTF-8'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Product Description & Applications -->
                <div class="border rounded-3 p-4 bg-white">
                    <h2 class="h4 fw-bold mb-3 pb-2 border-bottom">
                        <i class="bi bi-info-circle text-warning me-2"></i> Product Overview &amp; Applications
                    </h2>
                    <p class="text-muted mb-4">
                        <?php echo htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                    <h3 class="h6 fw-bold text-uppercase text-muted mb-3">Common Applications</h3>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($product['applications'] as $app): ?>
                            <span class="pd-app-chip">
                                <i class="bi bi-check2-circle"></i>
                                <?php echo htmlspecialchars($app, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Right Sticky Seller Info Card -->
            <div class="col-lg-4">
                <div class="pd-seller-card sticky-lg-top" style="top: 96px;">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="<?php echo htmlspecialchars(SITE_LOGO_ICON, ENT_QUOTES, 'UTF-8'); ?>"
                             alt="<?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?> Logo"
                             class="brand-logo-icon" width="44" height="44">
                        <div>
                            <div class="fw-bold text-dark"><?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?></div>
                            <span class="pd-verified-badge"><i class="bi bi-shield-check"></i> <?php echo htmlspecialchars(SITE_SUBTITLE, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </div>
                    <p class="small text-muted mb-3">
                        <?php echo htmlspecialchars(SITE_TAGLINE, ENT_QUOTES, 'UTF-8'); ?> — stainless steel welded pipes, tubes, decorative sheets, bars, and railing profiles supplied from Padavla G.I.D.C., Rajkot.
                    </p>
                    <div class="small mb-2 d-flex gap-2">
                        <i class="bi bi-geo-alt-fill text-warning mt-1"></i>
                        <span><?php echo htmlspecialchars($siteContact['address'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <?php foreach ($siteContact['contacts'] as $c): ?>
                        <div class="small mb-2 d-flex gap-2">
                            <i class="bi bi-telephone-fill text-warning mt-1"></i>
                            <div>
                                <span class="text-muted"><?php echo htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8'); ?>:</span>
                                <a href="<?php echo htmlspecialchars($c['phone_href'], ENT_QUOTES, 'UTF-8'); ?>" class="text-dark fw-semibold ms-1">
                                    <?php echo htmlspecialchars($c['phone'], ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="small mb-2 d-flex gap-2">
                        <i class="bi bi-envelope-fill text-warning mt-1"></i>
                        <a href="mailto:<?php echo htmlspecialchars($siteContact['email'], ENT_QUOTES, 'UTF-8'); ?>" class="text-dark">
                            <?php echo htmlspecialchars($siteContact['email'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </div>
                    <div class="small mb-3 d-flex gap-2">
                        <i class="bi bi-file-earmark-check-fill text-warning mt-1"></i>
                        <span><strong>GSTIN:</strong> <?php echo htmlspecialchars(SITE_GSTIN, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="<?php echo htmlspecialchars($waProductUrl, ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-whatsapp-solid"
                           target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp me-1"></i> Chat on WhatsApp
                        </a>
                        <a href="quote.php" class="btn btn-ai-navy">
                            <i class="bi bi-file-earmark-text me-1"></i> Send Bulk Enquiry
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <section class="pt-4 border-top">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 fw-bold mb-0">Related Stainless Steel Products</h2>
                <a href="products.php" class="small fw-bold text-primary">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                <?php foreach ($relatedProducts as $rel): ?>
                    <div class="col-md-4">
                        <article class="catalog-card">
                            <a href="product-detail.php?slug=<?php echo urlencode($rel['slug']); ?>" class="catalog-card-media text-decoration-none">
                                <?php if (is_file(__DIR__ . '/' . $rel['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($rel['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                         alt="<?php echo htmlspecialchars($rel['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="product-photo-fallback">
                                        <i class="bi bi-image"></i>
                                        <span class="small fw-semibold"><?php echo htmlspecialchars($rel['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                <?php endif; ?>
                            </a>
                            <div class="catalog-card-body">
                                <div class="catalog-card-cat"><?php echo htmlspecialchars($rel['category'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <h3 class="catalog-card-title">
                                    <a href="product-detail.php?slug=<?php echo urlencode($rel['slug']); ?>">
                                        <?php echo htmlspecialchars($rel['name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h3>
                                <a href="product-detail.php?slug=<?php echo urlencode($rel['slug']); ?>" class="btn btn-sm btn-ai-navy mt-auto">
                                    View Details
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>

<!-- Quick Enquiry Modal (Frontend-Only WhatsApp Handoff / Demo Confirmation) -->
<div class="modal fade" id="quickEnquiryModal" tabindex="-1" aria-labelledby="quickEnquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-navy text-white">
                <h5 class="modal-title text-white" id="quickEnquiryModalLabel">
                    <i class="bi bi-envelope-paper text-warning me-2"></i>Get Latest Price
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="quickEnquiryForm" data-whatsapp="<?php echo htmlspecialchars($siteContact['whatsapp'], ENT_QUOTES, 'UTF-8'); ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Product</label>
                        <input type="text" class="form-control bg-light" name="product" value="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>" readonly>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Your Name *</label>
                            <input type="text" class="form-control" name="name" required placeholder="Full name">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Phone / WhatsApp *</label>
                            <input type="tel" class="form-control" name="phone" required placeholder="+91 98XXXXXXXX">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Grade / Size</label>
                            <input type="text" class="form-control" name="size" placeholder="e.g. SS 304, 1.5 inch">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold">Quantity</label>
                            <input type="text" class="form-control" name="qty" placeholder="e.g. 500 Kg / 100 pcs">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Requirement Notes</label>
                        <textarea class="form-control" name="notes" rows="2" placeholder="Thickness, finish, delivery city..."></textarea>
                    </div>
                    <div class="alert alert-success py-2 small d-none mb-0" id="quickEnquirySuccess">
                        Frontend preview ready! Click below to send this enquiry via WhatsApp.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-whatsapp-solid">
                        <i class="bi bi-whatsapp me-1"></i> Send via WhatsApp
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Product Image Zoom Lightbox Modal -->
<div class="modal fade" id="productLightboxModal" tabindex="-1" aria-label="Product image zoom preview" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-white">
            <div class="modal-header border-bottom-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pt-0 pb-4">
                <img id="productLightboxImg" src="" alt="">
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/scripts.php';
?>
