<?php
require_once __DIR__ . '/config/site.php';

$pageTitle = 'About Us';
$pageDescription = 'Learn about Ambika Industries — Quality And Perfection. Manufacturer of SS Pipe in Padavla G.I.D.C., Rajkot, Gujarat. GSTIN: ' . SITE_GSTIN . '.';
$activePage = 'about';

$waUrl = 'https://wa.me/' . rawurlencode($siteContact['whatsapp'])
    . '?text=' . rawurlencode($siteContact['whatsapp_text']);

$values = [
    [
        'icon'  => 'bi-gem',
        'title' => 'Quality And Perfection',
        'desc'  => 'Every pipe, sheet, and structural section is supplied with consistent wall thickness, finish quality, and dimensional accuracy.',
    ],
    [
        'icon'  => 'bi-shield-check',
        'title' => 'Trusted SS Grades',
        'desc'  => 'Available in popular stainless steel grades including SS 202 and SS 304 tailored to indoor, outdoor, and industrial requirements.',
    ],
    [
        'icon'  => 'bi-clock-history',
        'title' => 'Reliable Dispatch',
        'desc'  => 'Well-connected location in Padavla G.I.D.C., Rajkot enabling smooth transport and timely deliveries across Gujarat and India.',
    ],
    [
        'icon'  => 'bi-people',
        'title' => 'Direct Leadership Support',
        'desc'  => 'Direct communication with our proprietors for transparent pricing, bulk trade orders, and custom size enquiries.',
    ],
];

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/topbar.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/breadcrumb.php';
?>

<main id="mainContent" class="bg-white">
    <!-- Hero Intro Bar -->
    <section class="products-hero-bar">
        <div class="container">
            <div class="row align-items-end g-3">
                <div class="col-lg-8">
                    <span class="eyebrow-gold"><?php echo htmlspecialchars(SITE_TAGLINE, ENT_QUOTES, 'UTF-8'); ?></span>
                    <h1 class="section-title mb-2">About <?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?></h1>
                    <p class="section-subtitle">
                        <?php echo htmlspecialchars(SITE_SUBTITLE, ENT_QUOTES, 'UTF-8'); ?> based in Padavla G.I.D.C., Rajkot, Gujarat — delivering dependable stainless steel pipes, sheets, bars, and railing profiles with precision finish.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <span class="pd-verified-badge">
                        <i class="bi bi-file-earmark-check-fill"></i> GSTIN: <?php echo htmlspecialchars(SITE_GSTIN, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Company Story & Industrial Photography -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="p-3 border rounded-4 bg-white shadow-sm">
                        <div class="hero-photo-stage mb-3">
                            <img src="assets/images/products/ss-round-pipe.jpg"
                                 alt="Ambika Industries Stainless Steel Welded Pipes">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="border rounded-3 p-2 bg-white text-center">
                                    <img src="assets/images/products/ss-round-slotted.jpg"
                                         alt="S.S. Slotted Railing Pipes"
                                         class="img-fluid" style="height: 90px; object-fit: contain;">
                                    <div class="small fw-semibold text-dark mt-1">Slotted Pipes</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded-3 p-2 bg-white text-center">
                                    <img src="assets/images/products/mirror-finish-sheet.jpg"
                                         alt="No. 8 Mirror Finish Stainless Steel Sheets"
                                         class="img-fluid" style="height: 90px; object-fit: contain;">
                                    <div class="small fw-semibold text-dark mt-1">Mirror Finish Sheets</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="eyebrow-gold d-inline-flex align-items-center gap-2 small fw-bold text-uppercase mb-2" style="color: var(--ai-gold-hover);">
                        Our Story
                    </span>
                    <h2 class="section-title mb-3">Committed to <?php echo htmlspecialchars(SITE_TAGLINE, ENT_QUOTES, 'UTF-8'); ?> in Every Length</h2>
                    <p class="text-muted mb-3">
                        Located in the industrial zone of <strong>Padavla G.I.D.C., Rajkot, Gujarat</strong>, <strong><?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?></strong> is a dedicated <strong><?php echo htmlspecialchars(SITE_SUBTITLE, ENT_QUOTES, 'UTF-8'); ?></strong> serving fabricators, wholesalers, architects, builders, and industrial buyers.
                    </p>
                    <p class="text-muted mb-4">
                        Our product portfolio spans welded stainless steel square &amp; round pipes, slotted railing tubes, No. 8 mirror finish sheets, solid round &amp; square bars, angles, flat bars/patti, and premium PVD-coated finishes—engineered for durability, corrosion resistance, and refined visual appeal.
                    </p>

                    <!-- Direct Leadership Contacts -->
                    <div class="border rounded-3 p-3 bg-light mb-4">
                        <div class="small fw-bold text-uppercase text-muted mb-2">Direct Contact Persons</div>
                        <div class="row g-2">
                            <?php foreach ($siteContact['contacts'] as $c): ?>
                                <div class="col-sm-6">
                                    <div class="bg-white border rounded-2 p-2 px-3">
                                        <div class="fw-bold small text-dark"><?php echo htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                        <a href="<?php echo htmlspecialchars($c['phone_href'], ENT_QUOTES, 'UTF-8'); ?>" class="small fw-semibold text-primary">
                                            <i class="bi bi-telephone-fill text-warning me-1"></i><?php echo htmlspecialchars($c['phone'], ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="products.php" class="btn btn-ai-navy">
                            Explore Products <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="<?php echo htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-whatsapp-solid" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp me-1"></i> WhatsApp Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-5 bg-white border-top border-bottom">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="bg-white border rounded-3 p-4 h-100 shadow-sm" style="border-top: 3px solid var(--ai-navy) !important;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="product-icon-box"><i class="bi bi-bullseye"></i></span>
                            <h3 class="h5 fw-bold mb-0">Our Mission</h3>
                        </div>
                        <p class="text-muted mb-0">
                            To manufacture and supply dependable stainless steel pipes and structural profiles that meet exact dimensional, grade, and surface-finish expectations—backed by honest pricing, quick quotations, and timely delivery.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-white border rounded-3 p-4 h-100 shadow-sm" style="border-top: 3px solid var(--ai-gold) !important;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="product-icon-box"><i class="bi bi-eye"></i></span>
                            <h3 class="h5 fw-bold mb-0">Our Vision</h3>
                        </div>
                        <p class="text-muted mb-0">
                            To be recognized across Gujarat and India as a preferred stainless steel pipe manufacturer synonymous with <em><?php echo htmlspecialchars(SITE_TAGLINE, ENT_QUOTES, 'UTF-8'); ?></em>, long-term customer relationships, and continuous improvement.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Strengths -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-eyebrow justify-content-center">Why Ambika Industries</span>
                <h2 class="section-title">Strengths That Set Us Apart</h2>
            </div>
            <div class="row g-4">
                <?php foreach ($values as $v): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="bi <?php echo htmlspecialchars($v['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i></div>
                            <h3 class="h6 fw-bold mb-2"><?php echo htmlspecialchars($v['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p class="small text-muted mb-0"><?php echo htmlspecialchars($v['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Company Fact Sheet -->
    <section class="py-5 bg-white border-top">
        <div class="container">
            <div class="bg-white border rounded-3 p-4 shadow-sm">
                <h2 class="h4 fw-bold mb-3 pb-2 border-bottom">
                    <i class="bi bi-building text-warning me-2"></i>Company Profile &amp; Business Details
                </h2>
                <div class="table-responsive">
                    <table class="pd-specs-table mb-0">
                        <tbody>
                            <tr>
                                <th>Company Name</th>
                                <td><strong><?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                            </tr>
                            <tr>
                                <th>Nature of Business</th>
                                <td><?php echo htmlspecialchars(SITE_SUBTITLE, ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                            <tr>
                                <th>Tagline</th>
                                <td><?php echo htmlspecialchars(SITE_TAGLINE, ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                            <tr>
                                <th>GSTIN</th>
                                <td><strong><?php echo htmlspecialchars(SITE_GSTIN, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                            </tr>
                            <tr>
                                <th>Contact Persons</th>
                                <td>
                                    <?php foreach ($siteContact['contacts'] as $idx => $c): ?>
                                        <?php echo htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8'); ?>:
                                        <a href="<?php echo htmlspecialchars($c['phone_href'], ENT_QUOTES, 'UTF-8'); ?>" class="fw-semibold text-primary">
                                            <?php echo htmlspecialchars($c['phone'], ENT_QUOTES, 'UTF-8'); ?>
                                        </a><?php echo $idx === 0 ? ' &nbsp;|&nbsp; ' : ''; ?>
                                    <?php endforeach; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>
                                    <a href="mailto:<?php echo htmlspecialchars($siteContact['email'], ENT_QUOTES, 'UTF-8'); ?>" class="text-primary">
                                        <?php echo htmlspecialchars($siteContact['email'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>Factory Address</th>
                                <td><?php echo htmlspecialchars($siteContact['address'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/scripts.php';
?>
