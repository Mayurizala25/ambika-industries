<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/database.php';

$quoteSuccess = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $pdo = getDatabaseConnection();
    if ($pdo && $name !== '' && $phone !== '') {
        $stmt = $pdo->prepare('INSERT INTO enquiries (customer_name,phone,email,product,quantity,message,status) VALUES (?,?,?,?,?,?,\'new\')');
        $stmt->execute([
            trim((string)($_POST['name'] ?? '')),
            trim((string)($_POST['phone'] ?? '')),
            trim((string)($_POST['email'] ?? '')),
            trim((string)($_POST['product'] ?? 'General Quote')),
            trim((string)($_POST['quantity'] ?? '')),
            trim((string)($_POST['message'] ?? '')),
        ]);
        $quoteSuccess = true;
    }
}

$pageTitle = 'Request a Quote';
$pageDescription = 'Submit a frontend quote enquiry for stainless steel products from ' . SITE_NAME . '.';
$activePage = 'quote';

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/topbar.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/breadcrumb.php';
?>

<main id="mainContent">
    <section class="py-5">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-8">
                    <div class="border rounded-3 p-4 bg-white shadow-sm">
                        <h1 class="h3 fw-bold mb-3">Request a Quote</h1>
                        <?php if ($quoteSuccess): ?><div class="alert alert-success">Your enquiry has been submitted.</div><?php endif; ?>
                        <form method="post">
                            <div class="row g-3">
                                <div class="col-sm-6"><label class="form-label" for="quoteName">Your Name *</label><input class="form-control" id="quoteName" name="name" required></div>
                                <div class="col-sm-6"><label class="form-label" for="quotePhone">Phone *</label><input class="form-control" id="quotePhone" name="phone" required></div>
                                <div class="col-sm-6"><label class="form-label" for="quoteEmail">Email</label><input type="email" class="form-control" id="quoteEmail" name="email"></div>
                                <div class="col-sm-6"><label class="form-label" for="quoteProduct">Product</label><input class="form-control" id="quoteProduct" name="product" placeholder="Product name"></div>
                                <div class="col-12"><label class="form-label" for="quoteQuantity">Quantity / MOQ</label><input class="form-control" id="quoteQuantity" name="quantity" placeholder="Grade, size, thickness and quantity"></div>
                                <div class="col-12"><label class="form-label" for="quoteMessage">Message</label><textarea class="form-control" id="quoteMessage" name="message" rows="4"></textarea></div>
                                <div class="col-12"><button type="submit" class="btn btn-ai-navy">Submit Enquiry</button></div>
                            </div>
                        </form>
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
