<?php
$pageTitle = 'Gallery Management';
$activeAdminPage = 'gallery';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = getDatabaseConnection();
$photos = $pdo ? $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll() : [];
?>
<main class="admin-main">
<header class="admin-navbar">
<button class="admin-menu-btn" id="adminMenuButton" type="button" aria-label="Open navigation"><i class="bi bi-list"></i></button>
<label class="admin-search"><i class="bi bi-search"></i><input type="search" placeholder="Search anything..." aria-label="Search"></label>
<div class="admin-actions"><button class="admin-icon-btn" type="button" aria-label="Notifications"><i class="bi bi-bell"></i><span class="admin-notification-dot"></span></button><div class="admin-profile"><div class="admin-avatar">AI</div><div class="admin-profile-copy"><strong>Administrator</strong><small>Admin</small></div></div></div>
</header>
<div class="admin-content">
<div class="admin-page-heading"><div><h1>Gallery Management</h1><p>Upload and organize website photos</p></div><button class="admin-primary-btn" id="addPhotoButton" type="button" data-bs-toggle="modal" data-bs-target="#galleryModal"><i class="bi bi-plus-lg"></i> Add Photo</button></div>
<section class="admin-panel gallery-manager">
<div class="product-toolbar">
<label class="blog-search"><i class="bi bi-search"></i><input type="search" id="gallerySearch" placeholder="Search photos..." aria-label="Search photos"></label>
<select class="admin-filter" id="galleryCategoryFilter" aria-label="Filter by category"><option value="">All categories</option><option>Products</option><option>Structurals</option><option>Factory</option></select>
</div>
<div class="gallery-grid" id="galleryGrid">
<?php foreach ($photos as $photo): ?>
<article class="gallery-card" data-id="<?php echo (int)$photo['id']; ?>" data-category="<?php echo htmlspecialchars($photo['category'], ENT_QUOTES, 'UTF-8'); ?>" data-image="<?php echo htmlspecialchars($photo['image'], ENT_QUOTES, 'UTF-8'); ?>">
<div class="gallery-photo"><img src="../<?php echo htmlspecialchars(ltrim($photo['image'],'/'), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($photo['title'], ENT_QUOTES, 'UTF-8'); ?>"><div class="gallery-card-actions"><button class="gallery-action gallery-edit" type="button" title="Edit" data-bs-toggle="modal" data-bs-target="#galleryModal"><i class="bi bi-pencil"></i></button><button class="gallery-action gallery-delete" type="button" title="Delete"><i class="bi bi-trash"></i></button></div></div>
<div class="gallery-card-copy"><strong><?php echo htmlspecialchars($photo['title'], ENT_QUOTES, 'UTF-8'); ?></strong><span><?php echo htmlspecialchars($photo['category'], ENT_QUOTES, 'UTF-8'); ?></span></div>
</article>
<?php endforeach; ?>
</div>
</section></div></main>

<div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content blog-modal">
<div class="modal-header"><div><span class="blog-modal-eyebrow">Gallery photo</span><h2 class="modal-title" id="galleryModalLabel">Add Photo</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
<form id="galleryForm"><div class="modal-body">
<div class="admin-form-group"><label for="galleryTitle">Photo title</label><input type="text" id="galleryTitle" placeholder="Enter photo title" required></div>
<div class="admin-form-group"><label for="galleryCategory">Category</label><select id="galleryCategory"><option>Products</option><option>Structurals</option><option>Factory</option></select></div>
<div class="admin-form-group"><label for="galleryImage">Photo</label><label class="category-image-upload" for="galleryImage"><img id="galleryImagePreview" src="../assets/images/products/ss-round-pipe.jpg" alt="Image preview"><span><i class="bi bi-upload"></i> Choose image</span></label><input type="file" id="galleryImage" accept="image/png,image/jpeg" hidden></div>
</div><div class="modal-footer"><button type="button" class="admin-secondary-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="admin-primary-btn">Save Photo</button></div></form>
</div></div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
