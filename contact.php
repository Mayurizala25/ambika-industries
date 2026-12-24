<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/database.php';

$enquirySuccess = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));
    $pdo = getDatabaseConnection();
    if ($pdo && $name !== '' && $phone !== '' && $message !== '') {
        $stmt = $pdo->prepare('INSERT INTO enquiries (customer_name,phone,email,product,quantity,message,status) VALUES (?,?,?,?,?,?,\'new\')');
        $stmt->execute([
            trim((string)($_POST['name'] ?? '')),
            trim((string)($_POST['phone'] ?? '')),
            trim((string)($_POST['email'] ?? '')),
            trim((string)($_POST['product'] ?? 'General Enquiry')),
            trim((string)($_POST['quantity'] ?? '')),
            trim((string)($_POST['message'] ?? '')),
        ]);
        $enquirySuccess = true;
    }
}

$pageTitle = 'Contact Us';
$pageDescription = 'Contact Ambika Industries in Padavla G.I.D.C., Rajkot, Gujarat. Call Dineshbhai Vora (+91 85019 82460) or Bhavin Vora (+91 70325 55528).';
$activePage = 'contact';

$waUrl = 'https://wa.me/' . rawurlencode($siteContact['whatsapp'])
    . '?text=' . rawurlencode($siteContact['whatsapp_text']);

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/topbar.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/breadcrumb.php';
?>

<main id="mainContent" class="bg-white">
    <section class="products-hero-bar">
        <div class="container">
            <span class="eyebrow-gold">Get In Touch</span>
            <h1 class="section-title mb-2">Contact <?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?></h1>
            <p class="section-subtitle">
                Reach out directly for stainless steel pipe quotations, custom thickness enquiries, bulk orders, or factory visit directions at Padavla G.I.D.C., Rajkot.
            </p>
        </div>
    </section>

    <!-- Top Contact Info Cards -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <!-- Phone Numbers -->
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info-card h-100">
                        <div class="product-icon-box mb-3"><i class="bi bi-telephone-fill"></i></div>
                        <h2 class="h6 fw-bold mb-2">Call Us Directly</h2>
                        <?php foreach ($siteContact['contacts'] as $c): ?>
                            <div class="small mb-2">
                                <div class="text-muted lh-1 mb-1"><?php echo htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <a href="<?php echo htmlspecialchars($c['phone_href'], ENT_QUOTES, 'UTF-8'); ?>" class="fw-bold text-primary">
                                    <?php echo htmlspecialchars($c['phone'], ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Email -->
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info-card h-100">
                        <div class="product-icon-box mb-3"><i class="bi bi-envelope-fill"></i></div>
                        <h2 class="h6 fw-bold mb-2">Email Enquiry</h2>
                        <a href="mailto:<?php echo htmlspecialchars($siteContact['email'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="small fw-semibold text-primary text-break">
                            <?php echo htmlspecialchars($siteContact['email'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                        <div class="small text-muted mt-2">
                            <i class="bi bi-clock me-1"></i><?php echo htmlspecialchars($siteContact['hours'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info-card h-100">
                        <div class="product-icon-box mb-3"><i class="bi bi-geo-alt-fill"></i></div>
                        <h2 class="h6 fw-bold mb-2">Factory Address</h2>
                        <p class="small text-muted mb-2">
                            <?php echo htmlspecialchars($siteContact['address'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                        <a href="<?php echo htmlspecialchars($siteContact['maps_url'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="small fw-semibold text-primary"
                           target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-geo-alt me-1"></i>View on Google Maps
                        </a>
                    </div>
                </div>

                <!-- GSTIN & WhatsApp -->
                <div class="col-md-6 col-lg-3">
                    <div class="contact-info-card h-100">
                        <div class="product-icon-box mb-3"><i class="bi bi-patch-check-fill"></i></div>
                        <h2 class="h6 fw-bold mb-2">Business Details</h2>
                        <p class="small mb-2">
                            <span class="text-muted">GSTIN:</span><br>
                            <strong class="text-dark"><?php echo htmlspecialchars(SITE_GSTIN, ENT_QUOTES, 'UTF-8'); ?></strong>
                        </p>
                        <a href="<?php echo htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-sm btn-whatsapp-solid"
                           target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp me-1"></i> WhatsApp Chat
                        </a>
                    </div>
                </div>
            </div>

            <!-- Form + Map Row -->
            <div class="row g-4">
                <!-- Contact Form (Frontend-only WhatsApp Handoff) -->
                <div class="col-lg-6">
                    <div class="border rounded-3 p-4 bg-white shadow-sm h-100">
                        <h2 class="h4 fw-bold mb-1">Send Us a Message</h2>
                        <p class="small text-muted mb-4">
                            Frontend enquiry form — submitting opens your message directly in WhatsApp for instant response.
                        </p>
                        <form id="contactPageForm" data-whatsapp="<?php echo htmlspecialchars($siteContact['whatsapp'], ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="form-label small fw-semibold" for="contactName">Your Name *</label>
                                    <input type="text" class="form-control" id="contactName" name="name" required placeholder="Full name">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label small fw-semibold" for="contactPhone">Phone / WhatsApp *</label>
                                    <input type="tel" class="form-control" id="contactPhone" name="phone" required placeholder="+91 98XXXXXXXX">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold" for="contactEmail">Email Address</label>
                                    <input type="email" class="form-control" id="contactEmail" name="email" placeholder="you@company.com">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold" for="contactProduct">Product / Subject</label>
                                    <select class="form-select" id="contactProduct" name="product">
                                        <option value="General Enquiry">General Enquiry</option>
                                        <?php foreach ($productCategories as $cat): ?>
                                            <option value="<?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold" for="contactMessage">Message / Requirement *</label>
                                    <textarea class="form-control" id="contactMessage" name="message" rows="4" required placeholder="Share SS grade, size, thickness, quantity, or question..."></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="alert alert-success small py-2 d-none" id="contactFormSuccess">
                                        Ready! Your enquiry has been prepared for WhatsApp (frontend-only preview).
                                    </div>
                                    <button type="submit" class="btn btn-whatsapp-solid w-100 btn-lg">
                                        <i class="bi bi-whatsapp me-2"></i> Send Enquiry via WhatsApp
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Map Embed -->
                <div class="col-lg-6">
                    <div class="border rounded-3 overflow-hidden shadow-sm h-100 d-flex flex-column bg-white">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold text-dark small"><i class="bi bi-geo-alt-fill text-warning me-1"></i> Padavla G.I.D.C., Rajkot</div>
                                <div class="small text-muted">Near Adhir Technocast, Opp. 133 KV Substation</div>
                            </div>
                            <a href="<?php echo htmlspecialchars($siteContact['maps_url'], ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-outline-dark"
                               target="_blank" rel="noopener noreferrer">
                                Open Map <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        </div>
                        <div class="flex-grow-1" style="min-height: 360px;">
                            <iframe
                                title="Ambika Industries Location - Padavla G.I.D.C., Rajkot"
                                src="<?php echo htmlspecialchars($siteContact['maps_embed'], ENT_QUOTES, 'UTF-8'); ?>"
                                width="100%"
                                height="100%"
                                style="border: 0; min-height: 360px;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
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
