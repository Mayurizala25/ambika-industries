<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/products-data.php';

$pageTitle = 'Quality And Perfection | Manufacturer of SS Pipe';
$pageDescription = 'Ambika Industries, Padavla G.I.D.C., Rajkot — Manufacturer of stainless steel pipes, tubes, mirror finish sheets, slotted railing pipes, bars, and angles.';
$activePage = 'home';

$waUrl = 'https://wa.me/' . rawurlencode($siteContact['whatsapp'])
    . '?text=' . rawurlencode($siteContact['whatsapp_text']);

$whyChooseUs = [
    [
        'icon'  => 'bi-shield-check',
        'title' => 'Consistent Quality Grades',
        'desc'  => 'Supplied across popular stainless steel grades including SS 202 and SS 304 with uniform wall thickness and surface finish.',
    ],
    [
        'icon'  => 'bi-box-seam',
        'title' => 'Wide Ready Inventory',
        'desc'  => 'From square and round pipes to slotted tubes, sheets, bars, and angles — ready to fulfill bulk and custom orders.',
    ],
    [
        'icon'  => 'bi-truck',
        'title' => 'On-Time Dispatch',
        'desc'  => 'Strategically located in Padavla G.I.D.C., Rajkot for dependable logistics across Gujarat and India.',
    ],
    [
        'icon'  => 'bi-headset',
        'title' => 'Dedicated Trade Support',
        'desc'  => 'Quick quotations, clear product guidance, and responsive support over phone, email, and WhatsApp.',
    ],
];

$industries = [
    ['icon' => 'bi-building',            'label' => 'Architecture & Railings'],
    ['icon' => 'bi-house-door',          'label' => 'Furniture & Interiors'],
    ['icon' => 'bi-gear-wide-connected', 'label' => 'Industrial Fabrication'],
    ['icon' => 'bi-tools',               'label' => 'Construction & Gates'],
    ['icon' => 'bi-droplet',             'label' => 'Plumbing & Utilities'],
    ['icon' => 'bi-shop',                'label' => 'Commercial Fit-Outs'],
];

$galleryPreview = [
    ['src' => 'assets/images/products/ss-round-pipe.jpg',       'title' => 'SS Round & Square Pipes',    'cat' => 'Pipes & Tubes'],
    ['src' => 'assets/images/products/mirror-finish-sheet.jpg', 'title' => 'No. 8 Mirror Finish Sheets', 'cat' => 'Sheets & Decorative'],
    ['src' => 'assets/images/products/ss-round-slotted.jpg',    'title' => 'Slotted Railing Tubes',      'cat' => 'Railing Systems'],
    ['src' => 'assets/images/products/ss-angle.jpg',            'title' => 'Bars, Angles & Patti',       'cat' => 'Bars & Structurals'],
];

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/topbar.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="mainContent" class="bg-white">
    <!-- 1. Hero Section (Pure White Background) -->
    <section class="hero-section">
        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-badge">
                        <i class="bi bi-geo-alt-fill"></i>
                        <?php echo htmlspecialchars(SITE_SUBTITLE, ENT_QUOTES, 'UTF-8'); ?> &bull; Rajkot, Gujarat
                    </div>
                    <h1 class="hero-title">
                        <span><?php echo htmlspecialchars(SITE_TAGLINE, ENT_QUOTES, 'UTF-8'); ?></span> in Stainless Steel Pipes
                    </h1>
                    <p class="hero-lead">
                        Ambika Industries manufactures and supplies precision stainless steel square &amp; round pipes, mirror finish sheets, slotted railing tubes, bars, angles, and PVD profiles from Padavla G.I.D.C., Rajkot.
                    </p>
                    <div class="hero-actions d-flex flex-wrap gap-3">
                        <a href="products.php" class="btn btn-ai-navy btn-lg">
                            Explore Products <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="quote.php" class="btn btn-ai-gold btn-lg">
                            Request a Quote
                        </a>
                    </div>

                    <div class="hero-stats row g-3">
                        <div class="col-4">
                            <div class="hero-stat-num">9+</div>
                            <div class="hero-stat-label">Product Categories</div>
                        </div>
                        <div class="col-4">
                            <div class="hero-stat-num">202 / 304</div>
                            <div class="hero-stat-label">Core SS Grades</div>
                        </div>
                        <div class="col-4">
                            <div class="hero-stat-num">Pan-India</div>
                            <div class="hero-stat-label">Supply &amp; Dispatch</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual-card">
                        <div class="hero-photo-stage mb-3">
                            <img src="assets/images/products/ss-round-pipe.jpg"
                                 alt="Ambika Industries Stainless Steel Welded Pipes">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="hero-mini-tile d-flex align-items-center gap-2">
                                    <img src="assets/images/products/ss-round-slotted.jpg" alt="SS Slotted Pipes" width="48" height="48" class="rounded" style="object-fit: contain;">
                                    <div>
                                        <div class="small fw-bold text-dark">SS Pipes &amp; Slotted</div>
                                        <div class="small text-muted">Round, Square &amp; Railing</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="hero-mini-tile d-flex align-items-center gap-2">
                                    <img src="assets/images/products/mirror-finish-sheet.jpg" alt="Mirror Finish Sheets" width="48" height="48" class="rounded" style="object-fit: contain;">
                                    <div>
                                        <div class="small fw-bold text-dark">Sheets &amp; Structurals</div>
                                        <div class="small text-muted">Mirror #8, Bars &amp; Angles</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Trust Strip -->
    <section class="trust-strip" aria-label="Company highlights">
        <div class="container">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="trust-item">
                        <span class="trust-icon"><i class="bi bi-award"></i></span>
                        <div>
                            <div class="fw-bold small text-dark">Quality And Perfection</div>
                            <div class="small text-muted">Consistent finish &amp; dimensions</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="trust-item">
                        <span class="trust-icon"><i class="bi bi-check2-circle"></i></span>
                        <div>
                            <div class="fw-bold small text-dark">Bulk &amp; Custom Orders</div>
                            <div class="small text-muted">Flexible quantities for every buyer</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="trust-item">
                        <span class="trust-icon"><i class="bi bi-whatsapp"></i></span>
                        <div>
                            <div class="fw-bold small text-dark">Fast Quote Support</div>
                            <div class="small text-muted">
                                <a href="<?php echo htmlspecialchars($siteContact['phone_href'], ENT_QUOTES, 'UTF-8'); ?>" class="text-muted"><?php echo htmlspecialchars($siteContact['phone'], ENT_QUOTES, 'UTF-8'); ?></a> /
                                <a href="<?php echo htmlspecialchars($siteContact['phone_2_href'], ENT_QUOTES, 'UTF-8'); ?>" class="text-muted"><?php echo htmlspecialchars($siteContact['phone_2'], ENT_QUOTES, 'UTF-8'); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. About / Company Overview (Pure White) -->
    <section class="section-padding bg-white border-bottom">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <div class="p-3 border rounded-4 bg-white shadow-sm">
                        <div class="hero-photo-stage">
                            <img src="assets/images/products/ss-round-square-bar.jpg"
                                 alt="Stainless Steel Pipes and Structural Bars - Ambika Industries">
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3 px-1">
                            <span class="small fw-bold text-dark"><i class="bi bi-geo-alt-fill text-warning me-1"></i>Padavla G.I.D.C., Rajkot</span>
                            <span class="pd-verified-badge"><i class="bi bi-patch-check-fill"></i> GSTIN Verified</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <span class="section-eyebrow">About Ambika Industries</span>
                    <h2 class="section-title">Your Trusted Partner for Stainless Steel Pipes &amp; Profiles</h2>
                    <p class="text-muted mb-3">
                        Based in <strong>Padavla G.I.D.C., Rajkot</strong>, <strong>Ambika Industries</strong> is a trusted <strong>Manufacturer of SS Pipe</strong> supplying stainless steel welded pipes, tubes, decorative sheets, and structural sections tailored to modern fabrication, furniture, railing, and industrial needs.
                    </p>
                    <p class="text-muted mb-4">
                        With a focus on dependable finish, accurate sizing, and prompt customer service, we support fabricators, architects, wholesalers, and contractors with no-compromise material quality.
                    </p>
                    <div class="row g-2 mb-4">
                        <div class="col-sm-6">
                            <ul class="check-list">
                                <li><i class="bi bi-check-circle-fill"></i> Stainless Steel Pipes &amp; Tubes</li>
                                <li><i class="bi bi-check-circle-fill"></i> Decorative &amp; Mirror Finishes</li>
                            </ul>
                        </div>
                        <div class="col-sm-6">
                            <ul class="check-list">
                                <li><i class="bi bi-check-circle-fill"></i> Railing &amp; Furniture Profiles</li>
                                <li><i class="bi bi-check-circle-fill"></i> Prompt Quotation &amp; Dispatch</li>
                            </ul>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="about.php" class="btn btn-ai-navy">
                            Read More About Us <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="contact.php" class="btn btn-outline-secondary fw-semibold">
                            Contact Our Team
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Product Categories Grid (9 Core Lines with Real Industrial Photos, Om Shiv Steel Layout) -->
    <section class="section-padding bg-white border-bottom" id="products">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
                <div>
                    <span class="section-eyebrow">Our Product Range</span>
                    <h2 class="section-title mb-2">Stainless Steel Solutions</h2>
                    <p class="section-subtitle">
                        Explore our comprehensive lineup of stainless steel pipes, sheets, slotted tubes, bars, angles, and PVD-coated profiles.
                    </p>
                </div>
                <a href="products.php" class="btn btn-ai-navy flex-shrink-0">
                    View All Products <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                <?php foreach ($productCategories as $category):
                    $catSlug = $category['slug'];
                    $catImg  = $productsCatalog[$catSlug]['image'] ?? 'assets/images/products/ss-round-pipe.jpg';
                ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="catalog-card">
                            <a href="product-detail.php?slug=<?php echo urlencode($catSlug); ?>" class="catalog-card-media text-decoration-none">
                                <span class="catalog-card-badge"><?php echo htmlspecialchars($category['tag'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <img src="<?php echo htmlspecialchars($catImg, ENT_QUOTES, 'UTF-8'); ?>"
                                     alt="<?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                     loading="lazy">
                            </a>
                            <div class="catalog-card-body">
                                <h3 class="catalog-card-title">
                                    <a href="product-detail.php?slug=<?php echo urlencode($catSlug); ?>">
                                        <?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h3>
                                <p class="catalog-card-specs mb-3"><?php echo htmlspecialchars($category['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <a href="product-detail.php?slug=<?php echo urlencode($catSlug); ?>" class="product-card-link mt-auto">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 5. Services (Reference-style industry services section) -->
    <section class="section-padding bg-white border-bottom">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow justify-content-center">About Industry</span>
                <h2 class="section-title">Our Services</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card text-center h-100">
                        <div class="feature-icon mx-auto"><i class="bi bi-bullseye"></i></div>
                        <h3 class="h5 fw-bold">Our Mission</h3>
                        <p class="small text-muted mb-0">To meet customer expectations through dependable material, practical expertise, and value-driven service.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center h-100">
                        <div class="feature-icon mx-auto"><i class="bi bi-eye"></i></div>
                        <h3 class="h5 fw-bold">Our Vision</h3>
                        <p class="small text-muted mb-0">To grow consistently and remain a trusted stainless steel supplier for customers across India.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center h-100">
                        <div class="feature-icon mx-auto"><i class="bi bi-award"></i></div>
                        <h3 class="h5 fw-bold">Our Values</h3>
                        <p class="small text-muted mb-0">Quality, accurate supply, prompt support, and customer satisfaction guide every order.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Why Choose Us (Pure White) -->
    <section class="section-padding bg-white border-bottom">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow justify-content-center">Why Choose Us</span>
                <h2 class="section-title">Built for Reliability, Quality &amp; Speed</h2>
                <p class="section-subtitle mx-auto">
                    We combine practical manufacturing experience with responsive service to keep your fabrication and supply schedules on track.
                </p>
            </div>
            <div class="row g-4">
                <?php foreach ($whyChooseUs as $item): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-card">
                            <div class="feature-icon" aria-hidden="true">
                                <i class="bi <?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>
                            </div>
                            <h3 class="h6 fw-bold mb-2"><?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p class="small text-muted mb-0"><?php echo htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 7. Industries Served (Pure White) -->
    <section class="section-padding bg-white border-bottom">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-5">
                    <span class="section-eyebrow">Applications</span>
                    <h2 class="section-title">Serving Diverse Industries</h2>
                    <p class="text-muted mb-0">
                        From architectural glass railings and home interiors to heavy fabrication and commercial infrastructure, our stainless steel range fits every requirement.
                    </p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <?php foreach ($industries as $ind): ?>
                            <div class="col-sm-6">
                                <div class="industry-pill">
                                    <i class="bi <?php echo htmlspecialchars($ind['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>
                                    <span><?php echo htmlspecialchars($ind['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Gallery Preview (Real Industrial Photos, Pure White) -->
    <section class="section-padding bg-white border-bottom">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
                <div>
                    <span class="section-eyebrow">Photo Gallery</span>
                    <h2 class="section-title mb-2">Product &amp; Inventory Showcase</h2>
                    <p class="section-subtitle">
                        Clean studio views of our stainless steel pipes, slotted tubes, mirror sheets, and structural bars.
                    </p>
                </div>
                <a href="gallery.php" class="btn btn-outline-dark fw-semibold flex-shrink-0">
                    Open Gallery <i class="bi bi-images ms-1"></i>
                </a>
            </div>
            <div class="row g-4">
                <?php foreach ($galleryPreview as $tile): ?>
                    <div class="col-sm-6 col-lg-3">
                        <a href="gallery.php" class="catalog-card text-decoration-none">
                            <div class="catalog-card-media">
                                <img src="<?php echo htmlspecialchars($tile['src'], ENT_QUOTES, 'UTF-8'); ?>"
                                     alt="<?php echo htmlspecialchars($tile['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                     loading="lazy">
                            </div>
                            <div class="p-3">
                                <div class="catalog-card-cat mb-1"><?php echo htmlspecialchars($tile['cat'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <div class="fw-bold text-dark small"><?php echo htmlspecialchars($tile['title'], ENT_QUOTES, 'UTF-8'); ?></div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 8. Request a Quote CTA Banner -->
    <section class="section-padding bg-white">
        <div class="container">
            <div class="cta-banner">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="mb-2">Need Stainless Steel Pricing or Bulk Supply?</h2>
                        <p class="text-white-50 mb-0">
                            Share your required product category, grade, size, and quantity. Our team will respond quickly with competitive pricing and availability.
                        </p>
                    </div>
                    <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end justify-content-center">
                        <a href="quote.php" class="btn btn-ai-accent">
                            <i class="bi bi-file-earmark-text me-1"></i> Request a Quote
                        </a>
                        <a href="<?php echo htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-ai-outline-light"
                           target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp me-1"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/scripts.php';
?>
