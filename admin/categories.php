<?php
$pageTitle = 'Category Management';
$activeAdminPage = 'categories';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = getDatabaseConnection();
$categories = $pdo ? $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll() : [];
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
            <button class="admin-icon-btn" type="button" aria-label="Notifications"><i class="bi bi-bell"></i><span class="admin-notification-dot"></span></button>
            <div class="admin-profile">
                <div class="admin-avatar">AI</div>
                <div class="admin-profile-copy"><strong>Administrator</strong><small>Admin</small></div>
            </div>
        </div>
    </header>

    <div class="admin-content">
        <div class="admin-page-heading">
            <div><h1>Category Management</h1><p>Organize products into website categories</p></div>
            <button class="admin-primary-btn" type="button" data-bs-toggle="modal" data-bs-target="#categoryModal" id="addCategoryButton">
                <i class="bi bi-plus-lg"></i> Add Category
            </button>
        </div>

        <section class="admin-panel category-manager">
            <div class="category-toolbar">
                <label class="blog-search">
                    <i class="bi bi-search"></i>
                    <input type="search" id="categorySearch" placeholder="Search categories..." aria-label="Search categories">
                </label>
            </div>

            <div class="table-responsive">
                <table class="admin-table category-table" id="categoryTable">
                    <thead>
                        <tr><th>Category</th><th>Description</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                                                    <tr data-id="<?php echo (int)$category['id']; ?>" data-image="<?php echo htmlspecialchars($category['image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                <td>
                                    <div class="category-name-cell">
                                        <img src="<?php echo htmlspecialchars($category['image'] ? '../'.ltrim($category['image'],'/') : '../assets/images/products/ss-round-pipe.jpg', ENT_QUOTES, 'UTF-8'); ?>" alt="">
                                        <strong><?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($category['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <span class="admin-status category-status <?php echo $category['status'] === 'inactive' ? 'inactive' : ''; ?>">
                                        <?php echo ucfirst($category['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="blog-actions">
                                        <button class="blog-action-btn category-edit" type="button" title="Edit" data-bs-toggle="modal" data-bs-target="#categoryModal"><i class="bi bi-pencil"></i></button>
                                        <button class="blog-action-btn category-delete" type="button" title="Delete"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>

<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content blog-modal">
            <div class="modal-header">
                <div><span class="blog-modal-eyebrow">Product category</span><h2 class="modal-title" id="categoryModalLabel">Add Category</h2></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="categoryForm">
                <div class="modal-body">
                    <div class="admin-form-group">
                        <label for="categoryName">Category name</label>
                        <input type="text" id="categoryName" placeholder="Enter category name" required>
                    </div>
                    <div class="admin-form-group">
                        <label for="categoryDescription">Description</label>
                        <textarea id="categoryDescription" rows="4" placeholder="Enter category description"></textarea>
                    </div>
                    <div class="admin-form-group">
                        <label for="categoryImage">Category image</label>
                        <label class="category-image-upload" for="categoryImage">
                            <img id="categoryImagePreview" src="../assets/images/products/ss-round-pipe.jpg" alt="Image preview">
                            <span><i class="bi bi-upload"></i> Choose image</span>
                        </label>
                        <input type="file" id="categoryImage" accept="image/png,image/jpeg" hidden>
                    </div>
                    <div class="admin-form-group">
                        <label for="categoryStatus">Status</label>
                        <select id="categoryStatus">
                            <option>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="admin-secondary-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="admin-primary-btn">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
