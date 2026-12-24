<?php
$activeAdminPage = $activeAdminPage ?? 'dashboard';
$adminNav = [
    ['label' => 'Dashboard',  'icon' => 'bi-grid-1x2-fill', 'key' => 'dashboard', 'href' => 'index.php'],
    ['label' => 'Blogs',      'icon' => 'bi-journal-text',  'key' => 'blogs',     'href' => 'blogs.php'],
    ['label' => 'Categories', 'icon' => 'bi-tags',          'key' => 'categories','href' => 'categories.php'],
    ['label' => 'Products',   'icon' => 'bi-box-seam',      'key' => 'products',  'href' => 'products.php'],
    ['label' => 'Gallery',    'icon' => 'bi-images',        'key' => 'gallery',   'href' => 'gallery.php'],
    ['label' => 'Leads',      'icon' => 'bi-person-lines-fill','key' => 'leads', 'href' => 'leads.php'],
    ['label' => 'Settings',   'icon' => 'bi-gear',          'key' => 'settings',  'href' => 'settings.php'],
];
?>
<aside class="admin-sidebar" id="adminSidebar" aria-label="Admin navigation">
    <a class="admin-brand" href="index.php" aria-label="Ambika Industries Admin">
        <img src="../assets/images/branding/logo-icon.png" alt="Ambika Industries">
        <span>
            <strong>Ambika</strong>
            <small>ADMIN PANEL</small>
        </span>
    </a>
    <nav class="admin-nav">
        <?php foreach ($adminNav as $item): ?>
            <a class="admin-nav-link<?php echo $activeAdminPage === $item['key'] ? ' active' : ''; ?>"
               href="<?php echo htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>"
               <?php echo $activeAdminPage === $item['key'] ? 'aria-current="page"' : ''; ?>>
                <i class="bi <?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>
                <span><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <a class="admin-nav-link admin-view-site" href="../index.php">
        <i class="bi bi-box-arrow-up-right"></i>
        <span>View Website</span>
    </a>
    <a class="admin-nav-link admin-logout" href="logout.php">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
</aside>
<div class="admin-sidebar-overlay" id="sidebarOverlay"></div>
