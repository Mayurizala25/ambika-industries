<?php
$pageTitle = 'Lead Management';
$activeAdminPage = 'leads';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/site.php';

$pdo = getDatabaseConnection();
$leads = [];
$leadLoadError = !$pdo;
if ($pdo) {
    try {
        $leads = $pdo->query('SELECT id, customer_name, phone, email, product, quantity, message, status, created_at FROM enquiries ORDER BY created_at DESC, id DESC')->fetchAll();
    } catch (Throwable $e) {
        $leadLoadError = true;
    }
}
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
function leadValue(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<main class="admin-main">
    <header class="admin-navbar">
        <button class="admin-menu-btn" id="adminMenuButton" type="button" aria-label="Open navigation"><i class="bi bi-list"></i></button>
        <label class="admin-search"><i class="bi bi-search"></i><input type="search" placeholder="Search anything..." aria-label="Search"></label>
        <div class="admin-actions"><button class="admin-icon-btn" type="button" aria-label="Notifications"><i class="bi bi-bell"></i><span class="admin-notification-dot"></span></button><div class="admin-profile"><div class="admin-avatar">AI</div><div class="admin-profile-copy"><strong><?php echo leadValue($_SESSION['admin_name'] ?? 'Administrator'); ?></strong><small>Admin</small></div></div></div>
    </header>
    <div class="admin-content">
        <div class="admin-page-heading"><div><h1>Lead Management</h1><p>View, add, update, and remove customer enquiries</p></div><button class="admin-primary-btn" id="addLeadButton" type="button" data-bs-toggle="modal" data-bs-target="#leadModal"><i class="bi bi-plus-lg"></i> Add Lead</button></div>
        <?php if ($leadLoadError): ?><div class="alert alert-danger">Could not load leads. Check the database connection and enquiries table.</div><?php endif; ?>
        <section class="admin-panel lead-manager">
            <div class="lead-toolbar">
                <label class="blog-search"><i class="bi bi-search"></i><input type="search" id="leadSearch" placeholder="Search leads..." aria-label="Search leads"></label>
                <select class="admin-filter" id="leadStatusFilter" aria-label="Filter by status"><option value="">All statuses</option><option value="new">New</option><option value="contacted">Contacted</option><option value="converted">Converted</option><option value="closed">Closed</option></select>
            </div>
            <div class="table-responsive"><table class="admin-table lead-table" id="leadTable"><thead><tr><th>Customer</th><th>Phone</th><th>Product</th><th>Quantity</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($leads as $lead): $status = strtolower((string)$lead['status']); ?>
                <tr data-id="<?php echo (int)$lead['id']; ?>" data-name="<?php echo leadValue($lead['customer_name']); ?>" data-phone="<?php echo leadValue($lead['phone']); ?>" data-email="<?php echo leadValue($lead['email']); ?>" data-product="<?php echo leadValue($lead['product']); ?>" data-quantity="<?php echo leadValue($lead['quantity']); ?>" data-message="<?php echo leadValue($lead['message']); ?>" data-status="<?php echo leadValue($status); ?>">
                    <td><strong><?php echo leadValue($lead['customer_name']); ?></strong><small class="lead-email"><?php echo leadValue($lead['email']); ?></small></td>
                    <td><?php echo leadValue($lead['phone']); ?></td><td><?php echo leadValue($lead['product']); ?></td><td><?php echo leadValue($lead['quantity']); ?></td>
                    <td><select class="lead-status-select lead-status-<?php echo leadValue($status); ?>" aria-label="Change lead status"><option value="new" <?php echo $status === 'new' ? 'selected' : ''; ?>>New</option><option value="contacted" <?php echo $status === 'contacted' ? 'selected' : ''; ?>>Contacted</option><option value="converted" <?php echo $status === 'converted' ? 'selected' : ''; ?>>Converted</option><option value="closed" <?php echo $status === 'closed' ? 'selected' : ''; ?>>Closed</option></select></td>
                    <td><?php echo leadValue(date('d M Y', strtotime((string)$lead['created_at']))); ?></td>
                    <td><div class="blog-actions"><button class="blog-action-btn lead-view" type="button" title="View lead" data-bs-toggle="modal" data-bs-target="#leadModal"><i class="bi bi-eye"></i></button><button class="blog-action-btn lead-edit" type="button" title="Edit lead" data-bs-toggle="modal" data-bs-target="#leadModal"><i class="bi bi-pencil"></i></button><button class="blog-action-btn lead-delete" type="button" title="Delete lead"><i class="bi bi-trash"></i></button></div></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$leads && !$leadLoadError): ?><tr class="lead-empty-row"><td colspan="7" class="text-center py-4">No leads yet. Website enquiries will appear here.</td></tr><?php endif; ?>
            </tbody></table></div>
        </section>
    </div>
</main>

<div class="modal fade" id="leadModal" tabindex="-1" aria-labelledby="leadModalLabel" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"><div class="modal-content blog-modal">
    <div class="modal-header"><div><span class="blog-modal-eyebrow">Customer enquiry</span><h2 class="modal-title" id="leadModalLabel">Lead Details</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <form id="leadForm"><div class="modal-body"><div class="blog-form-grid"><div class="blog-form-main">
        <div class="admin-form-group"><label for="leadName">Customer name</label><input type="text" id="leadName" maxlength="120" required></div>
        <div class="admin-form-group"><label for="leadPhone">Phone</label><input type="tel" id="leadPhone" maxlength="30"></div>
        <div class="admin-form-group"><label for="leadEmail">Email</label><input type="email" id="leadEmail" maxlength="190"></div>
        <div class="admin-form-group"><label for="leadMessage">Message</label><textarea id="leadMessage" rows="5"></textarea></div>
    </div><div class="blog-form-side">
        <div class="admin-form-group"><label for="leadProduct">Product</label><input type="text" id="leadProduct" maxlength="180"></div>
        <div class="admin-form-group"><label for="leadQuantity">Quantity</label><input type="text" id="leadQuantity" maxlength="100"></div>
        <div class="admin-form-group"><label for="leadStatus">Status</label><select id="leadStatus"><option value="new">New</option><option value="contacted">Contacted</option><option value="converted">Converted</option><option value="closed">Closed</option></select></div>
    </div></div></div><div class="modal-footer"><button type="button" class="admin-secondary-btn" data-bs-dismiss="modal">Close</button><button type="submit" class="admin-primary-btn" id="leadSaveButton">Save Lead</button></div></form>
</div></div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
