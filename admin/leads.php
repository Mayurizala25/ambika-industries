<?php
$pageTitle = 'Lead Management';
$activeAdminPage = 'leads';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$leads = [
    ['id'=>'AI-1001','name'=>'Rajesh Patel','phone'=>'+91 98765 43210','email'=>'rajesh.patel@example.com','product'=>'Stainless Steel Round Pipe','quantity'=>'500 kg','message'=>'Need SS 304 round pipes for a railing project in Rajkot.','status'=>'New','date'=>'24 Dec 2026'],
    ['id'=>'AI-1002','name'=>'Vikas Shah','phone'=>'+91 98240 12567','email'=>'vikas.shah@example.com','product'=>'Mirror Finish Sheet','quantity'=>'100 sheets','message'=>'Looking for No. 8 mirror finish sheets for interior cladding.','status'=>'Contacted','date'=>'23 Dec 2026'],
    ['id'=>'AI-1003','name'=>'Om Traders','phone'=>'+91 99091 44518','email'=>'sales@omtraders.example','product'=>'Slotted Railing Pipe','quantity'=>'300 kg','message'=>'Please share quotation and available sizes for slotted railing pipe.','status'=>'Converted','date'=>'22 Dec 2026'],
    ['id'=>'AI-1004','name'=>'Shree Ganesh Steel','phone'=>'+91 97277 60231','email'=>'info@shreeganeshsteel.example','product'=>'Stainless Steel Angle','quantity'=>'200 kg','message'=>'Requirement is for SS 202 equal angles.','status'=>'Closed','date'=>'21 Dec 2026'],
];
?>
<main class="admin-main">
<header class="admin-navbar">
<button class="admin-menu-btn" id="adminMenuButton" type="button" aria-label="Open navigation"><i class="bi bi-list"></i></button>
<label class="admin-search"><i class="bi bi-search"></i><input type="search" placeholder="Search anything..." aria-label="Search"></label>
<div class="admin-actions"><button class="admin-icon-btn" type="button" aria-label="Notifications"><i class="bi bi-bell"></i><span class="admin-notification-dot"></span></button><div class="admin-profile"><div class="admin-avatar">AI</div><div class="admin-profile-copy"><strong>Administrator</strong><small>Admin</small></div></div></div>
</header>
<div class="admin-content">
<div class="admin-page-heading"><div><h1>Lead Management</h1><p>Review and manage customer enquiries</p></div></div>
<section class="admin-panel lead-manager">
<div class="lead-toolbar">
<label class="blog-search"><i class="bi bi-search"></i><input type="search" id="leadSearch" placeholder="Search leads..." aria-label="Search leads"></label>
<select class="admin-filter" id="leadStatusFilter" aria-label="Filter by status"><option value="">All statuses</option><option>New</option><option>Contacted</option><option>Converted</option><option>Closed</option></select>
</div>
<div class="table-responsive"><table class="admin-table lead-table" id="leadTable"><thead><tr><th>Customer</th><th>Phone</th><th>Product</th><th>Quantity</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($leads as $lead): ?>
<tr data-status="<?php echo htmlspecialchars($lead['status'], ENT_QUOTES, 'UTF-8'); ?>" data-email="<?php echo htmlspecialchars($lead['email'], ENT_QUOTES, 'UTF-8'); ?>" data-message="<?php echo htmlspecialchars($lead['message'], ENT_QUOTES, 'UTF-8'); ?>">
<td><strong><?php echo htmlspecialchars($lead['name'], ENT_QUOTES, 'UTF-8'); ?></strong><small class="lead-email"><?php echo htmlspecialchars($lead['email'], ENT_QUOTES, 'UTF-8'); ?></small></td>
<td><?php echo htmlspecialchars($lead['phone'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars($lead['product'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars($lead['quantity'], ENT_QUOTES, 'UTF-8'); ?></td>
<td><select class="lead-status-select lead-status-<?php echo strtolower($lead['status']); ?>" aria-label="Change status"><option <?php echo $lead['status']==='New'?'selected':''; ?>>New</option><option <?php echo $lead['status']==='Contacted'?'selected':''; ?>>Contacted</option><option <?php echo $lead['status']==='Converted'?'selected':''; ?>>Converted</option><option <?php echo $lead['status']==='Closed'?'selected':''; ?>>Closed</option></select></td>
<td><?php echo htmlspecialchars($lead['date'], ENT_QUOTES, 'UTF-8'); ?></td>
<td><div class="blog-actions"><button class="blog-action-btn lead-view" type="button" title="View" data-bs-toggle="modal" data-bs-target="#leadModal"><i class="bi bi-eye"></i></button><button class="blog-action-btn lead-edit" type="button" title="Edit" data-bs-toggle="modal" data-bs-target="#leadModal"><i class="bi bi-pencil"></i></button><button class="blog-action-btn lead-delete" type="button" title="Delete"><i class="bi bi-trash"></i></button></div></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
</section></div></main>

<div class="modal fade" id="leadModal" tabindex="-1" aria-labelledby="leadModalLabel" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"><div class="modal-content blog-modal">
<div class="modal-header"><div><span class="blog-modal-eyebrow">Customer enquiry</span><h2 class="modal-title" id="leadModalLabel">Lead Details</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
<form id="leadForm"><div class="modal-body"><div class="blog-form-grid"><div class="blog-form-main">
<div class="admin-form-group"><label for="leadName">Customer name</label><input type="text" id="leadName" required></div>
<div class="admin-form-group"><label for="leadPhone">Phone</label><input type="tel" id="leadPhone"></div>
<div class="admin-form-group"><label for="leadEmail">Email</label><input type="email" id="leadEmail"></div>
<div class="admin-form-group"><label for="leadMessage">Message</label><textarea id="leadMessage" rows="5"></textarea></div>
</div><div class="blog-form-side">
<div class="admin-form-group"><label for="leadProduct">Product</label><input type="text" id="leadProduct"></div>
<div class="admin-form-group"><label for="leadQuantity">Quantity</label><input type="text" id="leadQuantity"></div>
<div class="admin-form-group"><label for="leadStatus">Status</label><select id="leadStatus"><option>New</option><option>Contacted</option><option>Converted</option><option>Closed</option></select></div>
</div></div></div><div class="modal-footer"><button type="button" class="admin-secondary-btn" data-bs-dismiss="modal">Close</button><button type="submit" class="admin-primary-btn" id="leadSaveButton">Save Changes</button></div></form>
</div></div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
