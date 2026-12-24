<?php
$pageTitle = 'Product Management';
$activeAdminPage = 'products';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

require_once __DIR__ . '/../config/database.php';
$pdo = getDatabaseConnection();
$products = $pdo ? $pdo->query("SELECT p.*, c.name AS category_name, c.id AS category_id FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC")->fetchAll() : [];
$categories = $pdo ? $pdo->query("SELECT id,name FROM categories WHERE status='active' ORDER BY name")->fetchAll() : [];
?>
<main class="admin-main">
<header class="admin-navbar">
<button class="admin-menu-btn" id="adminMenuButton" type="button" aria-label="Open navigation"><i class="bi bi-list"></i></button>
<label class="admin-search"><i class="bi bi-search"></i><input type="search" placeholder="Search anything..." aria-label="Search"></label>
<div class="admin-actions"><button class="admin-icon-btn" type="button" aria-label="Notifications"><i class="bi bi-bell"></i><span class="admin-notification-dot"></span></button><div class="admin-profile"><div class="admin-avatar">AI</div><div class="admin-profile-copy"><strong>Administrator</strong><small>Admin</small></div></div></div>
</header>
<div class="admin-content">
<div class="admin-page-heading"><div><h1>Product Management</h1><p>Add and manage Ambika Industries products</p></div><button class="admin-primary-btn" id="addProductButton" type="button" data-bs-toggle="modal" data-bs-target="#productModal"><i class="bi bi-plus-lg"></i> Add Product</button></div>
<section class="admin-panel product-manager">
<div class="product-toolbar">
<label class="blog-search"><i class="bi bi-search"></i><input type="search" id="productSearch" placeholder="Search products..." aria-label="Search products"></label>
<select class="admin-filter" id="productCategoryFilter" aria-label="Filter by category"><option value="">All categories</option><option>Pipes &amp; Tubes</option><option>Sheets</option><option>Railing</option><option>Structurals</option></select>
</div>
<div class="table-responsive"><table class="admin-table product-table" id="productTable"><thead><tr><th>Product</th><th>Category</th><th>Price</th><th>MOQ</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($products as $product): ?>
<tr data-id="<?php echo (int)$product['id']; ?>" data-category="<?php echo htmlspecialchars($product['category_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-category-id="<?php echo (int)($product['category_id'] ?? 0); ?>" data-description="<?php echo htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-specifications="<?php echo htmlspecialchars($product['specifications'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-image="<?php echo htmlspecialchars($product['image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
<td><div class="product-name-cell"><img src="../<?php echo htmlspecialchars(ltrim($product['image'] ?? 'assets/images/products/ss-round-pipe.jpg','/'), ENT_QUOTES, 'UTF-8'); ?>" alt=""><div><strong><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></strong><small><?php echo htmlspecialchars($product['specifications'] ?? '', ENT_QUOTES, 'UTF-8'); ?></small></div></div></td>
<td><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized', ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars($product['price'] ?: 'Contact for price', ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars($product['moq'] ?: 'As Required', ENT_QUOTES, 'UTF-8'); ?></td>
<td><span class="admin-status product-status <?php echo $product['status']==='inactive'?'inactive':''; ?>"><?php echo ucfirst($product['status']); ?></span></td>
<td><div class="blog-actions"><button class="blog-action-btn product-edit" type="button" title="Edit" data-bs-toggle="modal" data-bs-target="#productModal"><i class="bi bi-pencil"></i></button><button class="blog-action-btn product-delete" type="button" title="Delete"><i class="bi bi-trash"></i></button></div></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
</section></div></main>

<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"><div class="modal-content blog-modal">
<div class="modal-header"><div><span class="blog-modal-eyebrow">Product details</span><h2 class="modal-title" id="productModalLabel">Add Product</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
<form id="productForm"><div class="modal-body"><div class="blog-form-grid"><div class="blog-form-main">
<div class="admin-form-group"><label for="productName">Product name</label><input type="text" id="productName" placeholder="Enter product name" required></div>
<div class="admin-form-group"><label for="productDescription">Description</label><textarea id="productDescription" rows="5" placeholder="Enter product description"></textarea></div>
<div class="admin-form-group"><label for="productSpecifications">Specifications</label><textarea id="productSpecifications" rows="4" placeholder="Grade, size, finish, thickness..."></textarea></div>
</div><div class="blog-form-side">
<div class="admin-form-group"><label for="productCategory">Category</label><select id="productCategory"><option value="">Uncategorized</option><?php foreach ($categories as $category): ?><option value="<?php echo (int)$category['id']; ?>"><?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?></option><?php endforeach; ?></select></div>
<div class="admin-form-group"><label for="productPrice">Price</label><input type="text" id="productPrice" placeholder="₹125 / kg"></div>
<div class="admin-form-group"><label for="productMoq">MOQ</label><input type="text" id="productMoq" placeholder="100 kg"></div>
<div class="admin-form-group"><label for="productStatus">Status</label><select id="productStatus"><option>Active</option><option>Inactive</option></select></div>
<div class="admin-form-group"><label for="productImage">Product images</label><label class="category-image-upload" for="productImage"><img id="productImagePreview" src="../assets/images/products/ss-round-pipe.jpg" alt="Image preview"><span><i class="bi bi-upload"></i> Choose image</span></label><input type="file" id="productImage" accept="image/png,image/jpeg" multiple hidden></div>
</div></div></div><div class="modal-footer"><button type="button" class="admin-secondary-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="admin-primary-btn">Save Product</button></div></form>
</div></div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
