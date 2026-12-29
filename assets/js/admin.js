(function () {
    'use strict';

    var sidebar = document.getElementById('adminSidebar');
    var overlay = document.getElementById('sidebarOverlay');
    var menuButton = document.getElementById('adminMenuButton');

    function closeSidebar() {
        if (sidebar) sidebar.classList.remove('open');
        if (overlay) overlay.classList.remove('open');
    }

    if (menuButton) menuButton.addEventListener('click', function () {
        if (sidebar) sidebar.classList.toggle('open');
        if (overlay) overlay.classList.toggle('open');
    });
    if (overlay) overlay.addEventListener('click', closeSidebar);
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) closeSidebar();
    });

    function csrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function showToast(message, isError) {
        var toast = document.createElement('div');
        toast.className = 'admin-toast ' + (isError ? 'error' : 'success');
        toast.innerHTML = '<i class="bi bi-' + (isError ? 'exclamation-circle' : 'check-circle') + '"></i><span></span>';
        toast.querySelector('span').textContent = message;
        document.body.appendChild(toast);
        requestAnimationFrame(function () { toast.classList.add('show'); });
        setTimeout(function () {
            toast.classList.remove('show');
            setTimeout(function () { toast.remove(); }, 220);
        }, 2600);
    }

    function postCrud(payload, successMessage) {
        payload.append('csrf_token', csrfToken());
        fetch('api.php', { method: 'POST', body: payload, credentials: 'same-origin' })
            .then(function (response) { return response.json().then(function (data) { return { ok: response.ok, data: data }; }); })
            .then(function (result) {
                if (!result.ok || !result.data.success) throw new Error(result.data.error || 'Request failed.');
                showToast(successMessage, false);
                setTimeout(function () { window.location.reload(); }, 350);
            })
            .catch(function (error) { showToast(error.message, true); });
    }

    function deleteRecord(entity, id) {
        if (!window.confirm('Delete this ' + entity.replace(/s$/, '') + '?')) return;
        var payload = new FormData();
        payload.append('entity', entity);
        payload.append('action', 'delete');
        payload.append('id', id);
        postCrud(payload, 'Record deleted.');
    }

    var imageMap = [
        ['productImage', 'productImagePreview'],
        ['categoryImage', 'categoryImagePreview'],
        ['blogImage', 'blogImagePreview'],
        ['galleryImage', 'galleryImagePreview']
    ];
    imageMap.forEach(function (ids) {
        var input = document.getElementById(ids[0]);
        var preview = document.getElementById(ids[1]);
        if (input && preview) input.addEventListener('change', function () {
            if (input.files && input.files[0]) preview.src = URL.createObjectURL(input.files[0]);
        });
    });

    // Category management
    var categoryTable = document.getElementById('categoryTable');
    var categorySearch = document.getElementById('categorySearch');
    var categoryForm = document.getElementById('categoryForm');
    var categoryEditId = 0;
    if (categorySearch && categoryTable) categorySearch.addEventListener('input', function () {
        var term = categorySearch.value.toLowerCase();
        categoryTable.querySelectorAll('tbody tr').forEach(function (row) {
            row.hidden = !row.textContent.toLowerCase().includes(term);
        });
    });
    if (document.getElementById('addCategoryButton')) document.getElementById('addCategoryButton').addEventListener('click', function () {
        categoryEditId = 0;
        document.getElementById('categoryModalLabel').textContent = 'Add Category';
        if (categoryForm) categoryForm.reset();
        document.getElementById('categoryStatus').value = 'Active';
    });
    if (categoryTable) categoryTable.querySelectorAll('.category-edit').forEach(function (button) {
        button.addEventListener('click', function () {
            var row = button.closest('tr');
            categoryEditId = parseInt(row.dataset.id, 10);
            document.getElementById('categoryModalLabel').textContent = 'Edit Category';
            document.getElementById('categoryName').value = row.querySelector('.category-name-cell strong').textContent.trim();
            document.getElementById('categoryDescription').value = row.querySelectorAll('td')[1].textContent.trim();
            document.getElementById('categoryStatus').value = row.querySelector('.category-status').textContent.trim();
            var preview = document.getElementById('categoryImagePreview');
            if (preview) preview.src = row.querySelector('.category-name-cell img').src;
            categoryForm.dataset.existingImage = row.dataset.image || '';
        });
    });
    if (categoryTable) categoryTable.querySelectorAll('.category-delete').forEach(function (button) {
        button.addEventListener('click', function () { deleteRecord('categories', button.closest('tr').dataset.id); });
    });
    if (categoryForm) categoryForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (!categoryForm.checkValidity()) { categoryForm.reportValidity(); return; }
        var payload = new FormData();
        payload.append('entity', 'categories');
        payload.append('action', categoryEditId ? 'update' : 'create');
        if (categoryEditId) payload.append('id', categoryEditId);
        payload.append('name', document.getElementById('categoryName').value.trim());
        payload.append('description', document.getElementById('categoryDescription').value.trim());
        payload.append('status', document.getElementById('categoryStatus').value.toLowerCase());
        payload.append('existing_image', categoryForm.dataset.existingImage || '');
        var file = document.getElementById('categoryImage').files[0];
        if (file) payload.append('image', file);
        postCrud(payload, categoryEditId ? 'Category updated.' : 'Category created.');
    });

    // Product management
    var productTable = document.getElementById('productTable');
    var productSearch = document.getElementById('productSearch');
    var productFilter = document.getElementById('productCategoryFilter');
    var productForm = document.getElementById('productForm');
    var productEditId = 0;
    function filterProducts() {
        if (!productTable) return;
        var term = productSearch ? productSearch.value.toLowerCase() : '';
        var category = productFilter ? productFilter.value : '';
        productTable.querySelectorAll('tbody tr').forEach(function (row) {
            row.hidden = !row.textContent.toLowerCase().includes(term) || (category && row.dataset.category !== category);
        });
    }
    if (productSearch) productSearch.addEventListener('input', filterProducts);
    if (productFilter) productFilter.addEventListener('change', filterProducts);
    if (document.getElementById('addProductButton')) document.getElementById('addProductButton').addEventListener('click', function () {
        productEditId = 0;
        document.getElementById('productModalLabel').textContent = 'Add Product';
        if (productForm) productForm.reset();
    });
    if (productTable) productTable.querySelectorAll('.product-edit').forEach(function (button) {
        button.addEventListener('click', function () {
            var row = button.closest('tr');
            productEditId = parseInt(row.dataset.id, 10);
            document.getElementById('productModalLabel').textContent = 'Edit Product';
            document.getElementById('productName').value = row.querySelector('.product-name-cell strong').textContent.trim();
            document.getElementById('productCategory').value = row.dataset.categoryId || '';
            document.getElementById('productPrice').value = row.querySelectorAll('td')[2].textContent.trim();
            document.getElementById('productMoq').value = row.querySelectorAll('td')[3].textContent.trim();
            document.getElementById('productStatus').value = row.querySelector('.product-status').textContent.trim();
            document.getElementById('productSpecifications').value = row.dataset.specifications || '';
            document.getElementById('productDescription').value = row.dataset.description || '';
            document.getElementById('productImagePreview').src = row.querySelector('.product-name-cell img').src;
            productForm.dataset.existingImage = row.dataset.image || '';
        });
    });
    if (productTable) productTable.querySelectorAll('.product-delete').forEach(function (button) {
        button.addEventListener('click', function () { deleteRecord('products', button.closest('tr').dataset.id); });
    });
    if (productForm) productForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (!productForm.checkValidity()) { productForm.reportValidity(); return; }
        var payload = new FormData();
        payload.append('entity', 'products');
        payload.append('action', productEditId ? 'update' : 'create');
        if (productEditId) payload.append('id', productEditId);
        payload.append('name', document.getElementById('productName').value.trim());
        payload.append('category_id', document.getElementById('productCategory').value);
        payload.append('price', document.getElementById('productPrice').value.trim());
        payload.append('moq', document.getElementById('productMoq').value.trim());
        payload.append('specifications', document.getElementById('productSpecifications').value.trim());
        payload.append('description', document.getElementById('productDescription').value.trim());
        payload.append('status', document.getElementById('productStatus').value.toLowerCase());
        payload.append('existing_image', productForm.dataset.existingImage || '');
        var file = document.getElementById('productImage').files[0];
        if (file) payload.append('image', file);
        postCrud(payload, productEditId ? 'Product updated.' : 'Product created.');
    });

    // Blog management
    var blogTable = document.getElementById('blogTable');
    var blogSearch = document.getElementById('blogSearch');
    var blogFilter = document.getElementById('blogCategoryFilter');
    var blogForm = document.getElementById('blogForm');
    var blogEditId = 0;
    function filterBlogs() {
        if (!blogTable) return;
        var term = blogSearch ? blogSearch.value.toLowerCase() : '';
        var category = blogFilter ? blogFilter.value : '';
        blogTable.querySelectorAll('tbody tr').forEach(function (row) {
            row.hidden = !row.textContent.toLowerCase().includes(term) || (category && row.dataset.category !== category);
        });
    }
    if (blogSearch) blogSearch.addEventListener('input', filterBlogs);
    if (blogFilter) blogFilter.addEventListener('change', filterBlogs);
    if (document.getElementById('addBlogButton')) document.getElementById('addBlogButton').addEventListener('click', function () {
        blogEditId = 0;
        document.getElementById('blogModalLabel').textContent = 'Add New Blog';
        if (blogForm) blogForm.reset();
        document.getElementById('blogAuthor').value = 'Ambika Industries Team';
        document.getElementById('blogStatus').value = 'Draft';
        var blogPreview = document.getElementById('blogImagePreview');
        if (blogPreview) blogPreview.removeAttribute('src');
    });
    if (blogTable) blogTable.querySelectorAll('.edit-action').forEach(function (button) {
        button.addEventListener('click', function () {
            var row = button.closest('tr');
            blogEditId = parseInt(row.dataset.id, 10);
            document.getElementById('blogModalLabel').textContent = 'Edit Blog';
            document.getElementById('blogTitle').value = row.querySelector('td strong').textContent.trim();
            document.getElementById('blogCategory').value = row.dataset.categoryId || '';
            document.getElementById('blogContent').value = row.dataset.content || '';
            document.getElementById('blogExcerpt').value = row.dataset.excerpt || '';
            document.getElementById('blogTags').value = row.dataset.tags || '';
            document.getElementById('blogAuthor').value = row.dataset.author || 'Ambika Industries Team';
            document.getElementById('blogReadTime').value = row.dataset.readTime || '';
            document.getElementById('blogSeoTitle').value = row.dataset.seo || '';
            document.getElementById('blogMetaDescription').value = row.dataset.meta || '';
            document.getElementById('blogStatus').value = row.querySelector('.blog-status').textContent.trim();
            blogForm.dataset.existingImage = row.dataset.image || '';
            var blogPreview = document.getElementById('blogImagePreview');
            if (blogPreview) {
                if (row.dataset.image) blogPreview.src = '../' + row.dataset.image;
                else blogPreview.removeAttribute('src');
            }
        });
    });
    if (blogTable) blogTable.querySelectorAll('.delete-action').forEach(function (button) {
        button.addEventListener('click', function () { deleteRecord('blogs', button.closest('tr').dataset.id); });
    });
    if (blogTable) blogTable.querySelectorAll('.publish-action').forEach(function (button) {
        button.addEventListener('click', function () {
            var row = button.closest('tr');
            var payload = new FormData();
            payload.append('entity', 'blogs');
            payload.append('action', 'update');
            payload.append('id', row.dataset.id);
            payload.append('title', row.querySelector('td strong').textContent.trim());
            payload.append('category_id', row.dataset.categoryId || '');
            payload.append('content', row.dataset.content || '');
            payload.append('excerpt', row.dataset.excerpt || '');
            payload.append('author', row.dataset.author || 'Ambika Industries Team');
            payload.append('read_time', row.dataset.readTime || '');
            payload.append('tags', row.dataset.tags || '');
            payload.append('seo_title', row.dataset.seo || '');
            payload.append('meta_description', row.dataset.meta || '');
            payload.append('status', 'published');
            payload.append('existing_image', row.dataset.image || '');
            postCrud(payload, 'Blog published.');
        });
    });
    if (blogForm) blogForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (!blogForm.checkValidity()) { blogForm.reportValidity(); return; }
        var payload = new FormData();
        payload.append('entity', 'blogs');
        payload.append('action', blogEditId ? 'update' : 'create');
        if (blogEditId) payload.append('id', blogEditId);
        payload.append('title', document.getElementById('blogTitle').value.trim());
        payload.append('category_id', document.getElementById('blogCategory').value);
        payload.append('content', document.getElementById('blogContent').value.trim());
        payload.append('excerpt', document.getElementById('blogExcerpt').value.trim());
        payload.append('author', document.getElementById('blogAuthor').value.trim());
        payload.append('read_time', document.getElementById('blogReadTime').value.trim());
        payload.append('tags', document.getElementById('blogTags').value.trim());
        payload.append('seo_title', document.getElementById('blogSeoTitle').value.trim());
        payload.append('meta_description', document.getElementById('blogMetaDescription').value.trim());
        payload.append('status', document.getElementById('blogStatus').value.toLowerCase());
        payload.append('existing_image', blogForm.dataset.existingImage || '');
        var image = document.getElementById('blogImage');
        if (image && image.files[0]) payload.append('image', image.files[0]);
        postCrud(payload, blogEditId ? 'Blog updated.' : 'Blog created.');
    });

    // Gallery management
    var galleryGrid = document.getElementById('galleryGrid');
    var gallerySearch = document.getElementById('gallerySearch');
    var galleryFilter = document.getElementById('galleryCategoryFilter');
    var galleryForm = document.getElementById('galleryForm');
    var galleryEditId = 0;
    function filterGallery() {
        if (!galleryGrid) return;
        var term = gallerySearch ? gallerySearch.value.toLowerCase() : '';
        var category = galleryFilter ? galleryFilter.value : '';
        galleryGrid.querySelectorAll('.gallery-card').forEach(function (card) {
            card.hidden = !card.textContent.toLowerCase().includes(term) || (category && card.dataset.category !== category);
        });
    }
    if (gallerySearch) gallerySearch.addEventListener('input', filterGallery);
    if (galleryFilter) galleryFilter.addEventListener('change', filterGallery);
    if (document.getElementById('addPhotoButton')) document.getElementById('addPhotoButton').addEventListener('click', function () {
        galleryEditId = 0;
        document.getElementById('galleryModalLabel').textContent = 'Add Photo';
        if (galleryForm) galleryForm.reset();
    });
    if (galleryGrid) galleryGrid.querySelectorAll('.gallery-edit').forEach(function (button) {
        button.addEventListener('click', function () {
            var card = button.closest('.gallery-card');
            galleryEditId = parseInt(card.dataset.id, 10);
            document.getElementById('galleryModalLabel').textContent = 'Edit Photo';
            document.getElementById('galleryTitle').value = card.querySelector('.gallery-card-copy strong').textContent.trim();
            document.getElementById('galleryCategory').value = card.dataset.category;
            document.getElementById('galleryImagePreview').src = card.querySelector('.gallery-photo img').src;
            galleryForm.dataset.existingImage = card.dataset.image || '';
        });
    });
    if (galleryGrid) galleryGrid.querySelectorAll('.gallery-delete').forEach(function (button) {
        button.addEventListener('click', function () { deleteRecord('gallery', button.closest('.gallery-card').dataset.id); });
    });
    if (galleryForm) galleryForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (!galleryForm.checkValidity()) { galleryForm.reportValidity(); return; }
        var payload = new FormData();
        payload.append('entity', 'gallery');
        payload.append('action', galleryEditId ? 'update' : 'create');
        if (galleryEditId) payload.append('id', galleryEditId);
        payload.append('title', document.getElementById('galleryTitle').value.trim());
        payload.append('category', document.getElementById('galleryCategory').value);
        payload.append('existing_image', galleryForm.dataset.existingImage || '');
        var file = document.getElementById('galleryImage').files[0];
        if (file) payload.append('image', file);
        postCrud(payload, galleryEditId ? 'Photo updated.' : 'Photo created.');
    });

    // Lead management uses the same enquiries table as public contact and quote forms.
    var leadTable = document.getElementById('leadTable');
    var leadSearch = document.getElementById('leadSearch');
    var leadStatusFilter = document.getElementById('leadStatusFilter');
    var leadForm = document.getElementById('leadForm');
    var leadEditId = 0;
    var leadReadOnly = false;
    function filterLeads() {
        if (!leadTable) return;
        var term = leadSearch ? leadSearch.value.toLowerCase().trim() : '';
        var status = leadStatusFilter ? leadStatusFilter.value : '';
        leadTable.querySelectorAll('tbody tr:not(.lead-empty-row)').forEach(function (row) {
            row.hidden = !row.textContent.toLowerCase().includes(term) || (status && row.dataset.status !== status);
        });
    }
    if (leadSearch) leadSearch.addEventListener('input', filterLeads);
    if (leadStatusFilter) leadStatusFilter.addEventListener('change', filterLeads);

    function setLeadFormDisabled(disabled) {
        if (!leadForm) return;
        leadForm.querySelectorAll('input, textarea, select').forEach(function (field) { field.disabled = disabled; });
        var save = document.getElementById('leadSaveButton');
        if (save) save.hidden = disabled;
    }
    function populateLeadForm(row, readOnly) {
        leadEditId = row ? parseInt(row.dataset.id, 10) : 0;
        leadReadOnly = !!readOnly;
        document.getElementById('leadModalLabel').textContent = readOnly ? 'View Lead' : (leadEditId ? 'Edit Lead' : 'Add Lead');
        document.getElementById('leadName').value = row ? row.dataset.name : '';
        document.getElementById('leadPhone').value = row ? row.dataset.phone : '';
        document.getElementById('leadEmail').value = row ? row.dataset.email : '';
        document.getElementById('leadProduct').value = row ? row.dataset.product : '';
        document.getElementById('leadQuantity').value = row ? row.dataset.quantity : '';
        document.getElementById('leadMessage').value = row ? row.dataset.message : '';
        document.getElementById('leadStatus').value = row ? row.dataset.status : 'new';
        setLeadFormDisabled(readOnly);
    }
    var addLeadButton = document.getElementById('addLeadButton');
    if (addLeadButton) addLeadButton.addEventListener('click', function () { populateLeadForm(null, false); });
    if (leadTable) {
        leadTable.querySelectorAll('.lead-view').forEach(function (button) {
            button.addEventListener('click', function () { populateLeadForm(button.closest('tr'), true); });
        });
        leadTable.querySelectorAll('.lead-edit').forEach(function (button) {
            button.addEventListener('click', function () { populateLeadForm(button.closest('tr'), false); });
        });
        leadTable.querySelectorAll('.lead-delete').forEach(function (button) {
            button.addEventListener('click', function () { deleteRecord('enquiries', button.closest('tr').dataset.id); });
        });
        leadTable.querySelectorAll('.lead-status-select').forEach(function (select) {
            select.addEventListener('change', function () {
                var row = select.closest('tr');
                var payload = new FormData();
                payload.append('entity', 'enquiries');
                payload.append('action', 'update');
                payload.append('id', row.dataset.id);
                payload.append('customer_name', row.dataset.name);
                payload.append('phone', row.dataset.phone);
                payload.append('email', row.dataset.email);
                payload.append('product', row.dataset.product);
                payload.append('quantity', row.dataset.quantity);
                payload.append('message', row.dataset.message);
                payload.append('status', select.value);
                postCrud(payload, 'Lead status updated.');
            });
        });
    }
    if (leadForm) leadForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (leadReadOnly) return;
        if (!leadForm.checkValidity()) { leadForm.reportValidity(); return; }
        var payload = new FormData();
        payload.append('entity', 'enquiries');
        payload.append('action', leadEditId ? 'update' : 'create');
        if (leadEditId) payload.append('id', leadEditId);
        payload.append('customer_name', document.getElementById('leadName').value.trim());
        payload.append('phone', document.getElementById('leadPhone').value.trim());
        payload.append('email', document.getElementById('leadEmail').value.trim());
        payload.append('product', document.getElementById('leadProduct').value.trim());
        payload.append('quantity', document.getElementById('leadQuantity').value.trim());
        payload.append('message', document.getElementById('leadMessage').value.trim());
        payload.append('status', document.getElementById('leadStatus').value);
        postCrud(payload, leadEditId ? 'Lead updated.' : 'Lead added.');
    });

    // Password visibility and settings remain native form submissions.
    var loginPasswordToggle = document.getElementById('loginPasswordToggle');
    if (loginPasswordToggle) loginPasswordToggle.addEventListener('click', function () {
        var input = document.getElementById('loginPassword');
        input.type = input.type === 'password' ? 'text' : 'password';
    });
    document.querySelectorAll('.password-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = button.parentElement.querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
})();
