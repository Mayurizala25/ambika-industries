<?php
/**
 * Shared public footer partial + floating WhatsApp button & back-to-top button.
 * Uses exact Ambika Industries visiting card details & original logo.
 */
$waUrl = 'https://wa.me/' . rawurlencode($siteContact['whatsapp'])
    . '?text=' . rawurlencode($siteContact['whatsapp_text']);
$footerProducts = array_slice($productCategories, 0, 6);
?>
<footer class="site-footer" id="siteFooter">
    <div class="container">
        <div class="row g-4">
            <!-- Column 1: Original Logo & Overview -->
            <div class="col-lg-4 col-md-6">
                <a class="footer-logo-box d-inline-block mb-3" href="index.php" aria-label="<?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?> Home">
                    <img src="<?php echo htmlspecialchars(SITE_LOGO_FULL, ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo htmlspecialchars(SITE_NAME . ' - ' . SITE_TAGLINE, ENT_QUOTES, 'UTF-8'); ?>"
                         class="footer-logo-img">
                </a>
                <p class="small fw-semibold text-warning mb-2">
                    <?php echo htmlspecialchars(SITE_SUBTITLE, ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <p class="mb-3">
                    Manufacturer and supplier of quality stainless steel welded pipes, tubes, mirror finish sheets, bars, and structural products in Rajkot, Gujarat.
                </p>
                <div class="footer-gstin mb-3">
                    <span class="small text-white-50">GSTIN:</span>
                    <strong class="text-white ms-1"><?php echo htmlspecialchars(SITE_GSTIN, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-sm btn-outline-light" href="<?php echo htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8'); ?>"
                       target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
                        <i class="bi bi-whatsapp me-1"></i> WhatsApp
                    </a>
                    <a class="btn btn-sm btn-ai-accent" href="quote.php">
                        Get Quote
                    </a>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading">Quick Links</h5>
                <ul class="footer-links">
                    <?php foreach ($publicNav as $item): ?>
                        <li>
                            <a href="<?php echo htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8'); ?>">
                                <i class="bi bi-chevron-right small"></i>
                                <?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li>
                        <a href="quote.php">
                            <i class="bi bi-chevron-right small"></i> Request a Quote
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 3: Product Range -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Our Products</h5>
                <ul class="footer-links">
                    <?php foreach ($footerProducts as $cat): ?>
                        <li>
                            <a href="products.php?category=<?php echo urlencode($cat['slug']); ?>">
                                <i class="bi bi-chevron-right small"></i>
                                <?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li>
                        <a href="products.php">
                            <i class="bi bi-arrow-right small"></i> View All Products
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 4: Exact Visiting Card Contact Details -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Contact Us</h5>
                <div class="footer-contact-item">
                    <i class="bi bi-geo-alt-fill"></i>
                    <div>
                        <a href="<?php echo htmlspecialchars($siteContact['maps_url'], ENT_QUOTES, 'UTF-8'); ?>"
                           target="_blank" rel="noopener noreferrer">
                            <?php echo htmlspecialchars($siteContact['address'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                        <div class="mt-1">
                            <a href="<?php echo htmlspecialchars($siteContact['maps_url'], ENT_QUOTES, 'UTF-8'); ?>"
                               class="small text-warning fw-semibold"
                               target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-map me-1"></i>Get Directions on Google Maps
                            </a>
                        </div>
                    </div>
                </div>
                <?php foreach ($siteContact['contacts'] as $c): ?>
                    <div class="footer-contact-item">
                        <i class="bi bi-telephone-fill"></i>
                        <div>
                            <div class="small text-white-50 lh-1 mb-1"><?php echo htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <a href="<?php echo htmlspecialchars($c['phone_href'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($c['phone'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="footer-contact-item">
                    <i class="bi bi-envelope-fill"></i>
                    <a href="mailto:<?php echo htmlspecialchars($siteContact['email'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($siteContact['email'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?>. All rights reserved.</p>
                <p class="mb-0"><?php echo htmlspecialchars($siteContact['address_short'], ENT_QUOTES, 'UTF-8'); ?> &nbsp;|&nbsp; GSTIN: <?php echo htmlspecialchars(SITE_GSTIN, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Back-to-Top Button -->
<button type="button" class="back-to-top" id="backToTopBtn" aria-label="Back to top" title="Back to top">
    <i class="bi bi-arrow-up"></i>
</button>

<!-- Floating WhatsApp Button -->
<a href="<?php echo htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8'); ?>"
   class="whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat with Ambika Industries on WhatsApp"
   title="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>
