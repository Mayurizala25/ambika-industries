<?php
$pageTitle = 'Dashboard';
$activeAdminPage = 'dashboard';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin();

require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getDatabaseConnection();
$counts = ['blogs'=>0,'categories'=>0,'products'=>0,'gallery'=>0,'leads'=>0];
if ($pdo) {
    foreach ($counts as $table=>$value) {
        $queryTable = $table === 'leads' ? 'enquiries' : $table;
        $counts[$table] = (int)$pdo->query("SELECT COUNT(*) FROM $queryTable")->fetchColumn();
    }
}

$summaryCards = [
    ['label' => 'Total Blogs', 'value' => (string)$counts['blogs'], 'trend' => 'Live', 'icon' => 'bi-journal-text'],
    ['label' => 'Categories', 'value' => (string)$counts['categories'], 'trend' => 'Live', 'icon' => 'bi-tags'],
    ['label' => 'Products', 'value' => (string)$counts['products'], 'trend' => 'Live', 'icon' => 'bi-box-seam'],
    ['label' => 'Gallery Photos', 'value' => (string)$counts['gallery'], 'trend' => 'Live', 'icon' => 'bi-images'],
    ['label' => 'Leads', 'value' => (string)$counts['leads'], 'trend' => 'Live', 'icon' => 'bi-person-lines-fill'],
];

$recentEnquiries = [
    ['name' => 'Rajesh Patel', 'phone' => '+91 98765 43210', 'interest' => 'SS Round Pipe', 'date' => '24 Dec 2026', 'status' => 'New'],
    ['name' => 'Vikas Shah', 'phone' => '+91 98240 12567', 'interest' => 'Mirror Finish Sheet', 'date' => '23 Dec 2026', 'status' => 'New'],
    ['name' => 'Om Traders', 'phone' => '+91 99091 44518', 'interest' => 'Slotted Railing Pipe', 'date' => '22 Dec 2026', 'status' => 'Contacted'],
    ['name' => 'Shree Ganesh Steel', 'phone' => '+91 97277 60231', 'interest' => 'SS Square Pipe', 'date' => '21 Dec 2026', 'status' => 'Contacted'],
];
?>
<main class="admin-main">
    <header class="admin-navbar">
        <button class="admin-menu-btn" id="adminMenuButton" type="button" aria-label="Open navigation" aria-controls="adminSidebar">
            <i class="bi bi-list"></i>
        </button>
        <label class="admin-search">
            <i class="bi bi-search"></i>
            <input type="search" placeholder="Search anything..." aria-label="Search">
        </label>
        <div class="admin-actions">
            <button class="admin-icon-btn" type="button" aria-label="Notifications">
                <i class="bi bi-bell"></i>
                <span class="admin-notification-dot"></span>
            </button>
            <div class="admin-profile">
                <div class="admin-avatar">AI</div>
                <div class="admin-profile-copy">
                    <strong>Administrator</strong>
                    <small>Admin</small>
                </div>
            </div>
        </div>
    </header>

    <div class="admin-content">
        <div class="admin-page-heading">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome back to Ambika Industries Admin Panel</p>
            </div>
        </div>

        <section class="admin-stat-grid" aria-label="Overview statistics">
            <?php foreach ($summaryCards as $card): ?>
                <article class="admin-stat-card">
                    <div class="admin-stat-top">
                        <span class="admin-stat-icon"><i class="bi <?php echo htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i></span>
                        <span class="admin-stat-trend"><?php echo htmlspecialchars($card['trend'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <h2><?php echo htmlspecialchars($card['value'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p><?php echo htmlspecialchars($card['label'], ENT_QUOTES, 'UTF-8'); ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="admin-panel-grid">
            <article class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Recent Enquiries</h2>
                    <a href="#">View all</a>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr><th>Customer</th><th>Phone</th><th>Interest</th><th>Date</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentEnquiries as $enquiry): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($enquiry['name'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                    <td><?php echo htmlspecialchars($enquiry['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($enquiry['interest'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($enquiry['date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><span class="admin-status <?php echo $enquiry['status'] === 'Contacted' ? 'contacted' : ''; ?>"><?php echo htmlspecialchars($enquiry['status'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </article>
            <article class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Quick Actions</h2>
                </div>
                <div class="admin-quick-actions">
                    <a href="#" class="admin-quick-action"><i class="bi bi-plus-circle"></i><span>Add Blog</span></a>
                    <a href="#" class="admin-quick-action"><i class="bi bi-plus-circle"></i><span>Add Product</span></a>
                    <a href="#" class="admin-quick-action"><i class="bi bi-cloud-upload"></i><span>Upload Photo</span></a>
                    <a href="#" class="admin-quick-action"><i class="bi bi-tag"></i><span>Add Category</span></a>
                </div>
            </article>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
