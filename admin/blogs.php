<?php
$pageTitle = 'Blog Management';
$activeAdminPage = 'blogs';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$pdo = getDatabaseConnection();
$blogs = $pdo ? $pdo->query("SELECT b.*, c.name AS category_name, c.id AS category_id FROM blogs b LEFT JOIN categories c ON c.id=b.category_id ORDER BY b.id DESC")->fetchAll() : [];
$categories = $pdo ? $pdo->query("SELECT id,name FROM categories WHERE status='active' ORDER BY name")->fetchAll() : [];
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
            <div><h1>Blog Management</h1><p>Create, edit and publish website articles</p></div>
            <button class="admin-primary-btn" type="button" data-bs-toggle="modal" data-bs-target="#blogModal" id="addBlogButton">
                <i class="bi bi-plus-lg"></i> Add Blog
            </button>
        </div>

        <section class="admin-panel blog-manager">
            <div class="blog-toolbar">
                <label class="blog-search">
                    <i class="bi bi-search"></i>
                    <input type="search" id="blogSearch" placeholder="Search blogs..." aria-label="Search blogs">
                </label>
                <select class="admin-filter" id="blogCategoryFilter" aria-label="Filter by category">
                    <option value="">All categories</option>
                    <?php foreach ($categories as $category): ?><option value="<?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?></option><?php endforeach; ?>
                </select>
            </div>

            <div class="table-responsive">
                <table class="admin-table blog-table" id="blogTable">
                    <thead>
                        <tr><th>Blog</th><th>Category</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($blogs as $blog): ?>
                                                    <tr data-id="<?php echo (int)$blog['id']; ?>" data-category="<?php echo htmlspecialchars($blog['category_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-category-id="<?php echo (int)($blog['category_id'] ?? 0); ?>" data-excerpt="<?php echo htmlspecialchars($blog['excerpt'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-content="<?php echo htmlspecialchars($blog['content'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-author="<?php echo htmlspecialchars($blog['author'] ?? 'Ambika Industries Team', ENT_QUOTES, 'UTF-8'); ?>" data-read-time="<?php echo htmlspecialchars($blog['read_time'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-tags="<?php echo htmlspecialchars($blog['tags'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-seo="<?php echo htmlspecialchars($blog['seo_title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-meta="<?php echo htmlspecialchars($blog['meta_description'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" data-image="<?php echo htmlspecialchars($blog['image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                        <td><strong><?php echo htmlspecialchars($blog['title'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                                        <td><?php echo htmlspecialchars($blog['category_name'] ?? 'Uncategorized', ENT_QUOTES, 'UTF-8'); ?></td>
                                                        <td><span class="admin-status blog-status <?php echo $blog['status'] === 'draft' ? 'draft' : ''; ?>"><?php echo ucfirst($blog['status']); ?></span></td>
                                                        <td><?php echo htmlspecialchars(date('d M Y', strtotime($blog['published_at'] ?: $blog['created_at'])), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <div class="blog-actions">
                                        <button class="blog-action-btn publish-action" type="button" title="Publish"><i class="bi bi-send"></i></button>
                                        <button class="blog-action-btn edit-action" type="button" title="Edit" data-bs-toggle="modal" data-bs-target="#blogModal"><i class="bi bi-pencil"></i></button>
                                        <button class="blog-action-btn delete-action" type="button" title="Delete"><i class="bi bi-trash"></i></button>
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

<div class="modal fade" id="blogModal" tabindex="-1" aria-labelledby="blogModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content blog-modal">
            <div class="modal-header">
                <div><span class="blog-modal-eyebrow">Blog post</span><h2 class="modal-title" id="blogModalLabel">Add New Blog</h2></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="blogForm">
                <div class="modal-body">
                    <div class="blog-form-grid">
                        <div class="blog-form-main">
                            <div class="admin-form-group">
                                <label for="blogTitle">Blog title</label>
                                <input type="text" id="blogTitle" placeholder="Enter blog title" required>
                            </div>
                            <div class="admin-form-group">
                                <label for="blogContent">Content</label>
                                <textarea id="blogContent" rows="8" placeholder="Write blog content..." required></textarea>
                            </div>
                            <div class="admin-form-group">
                                <label for="blogExcerpt">Excerpt</label>
                                <textarea id="blogExcerpt" rows="3" maxlength="500" placeholder="Short article summary"></textarea>
                            </div>
                            <div class="admin-form-group">
                                <label for="blogTags">Tags</label>
                                <input type="text" id="blogTags" placeholder="Comma-separated tags">
                            </div>
                            <div class="admin-form-group">
                                <label for="blogSeoTitle">SEO title</label>
                                <input type="text" id="blogSeoTitle" placeholder="Search engine title">
                            </div>
                            <div class="admin-form-group">
                                <label for="blogMetaDescription">Meta description</label>
                                <textarea id="blogMetaDescription" rows="3" maxlength="160" placeholder="Short search description (maximum 160 characters)"></textarea>
                            </div>
                        </div>
                        <div class="blog-form-side">
                            <div class="admin-form-group">
                                <label for="blogCategory">Category</label>
                                <select id="blogCategory">
                                    <option value="">Uncategorized</option>
                                    <?php foreach ($categories as $category): ?><option value="<?php echo (int)$category['id']; ?>"><?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?></option><?php endforeach; ?>
                                </select>
                            </div>
                            <div class="admin-form-group">
                                <label for="blogImage">Featured image</label>
                                <div class="blog-image-field">
                                    <img id="blogImagePreview" class="blog-image-preview" alt="Blog featured image preview">
                                    <label class="blog-image-upload" for="blogImage">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                        <strong>Choose image</strong>
                                        <span>PNG or JPG, up to 5 MB</span>
                                    </label>
                                </div>
                                <input type="file" id="blogImage" accept="image/png,image/jpeg" hidden>
                            </div>
                            <div class="admin-form-group">
                                <label for="blogStatus">Status</label>
                                <select id="blogStatus">
                                    <option>Draft</option>
                                    <option>Published</option>
                                </select>
                            </div>
                            <div class="admin-form-group">
                                <label for="blogAuthor">Author</label>
                                <input type="text" id="blogAuthor" value="Ambika Industries Team">
                            </div>
                            <div class="admin-form-group">
                                <label for="blogReadTime">Read time</label>
                                <input type="text" id="blogReadTime" placeholder="4 min read">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="admin-secondary-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="admin-primary-btn">Save Blog</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
