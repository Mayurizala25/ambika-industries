/**
 * Ambika Industries - Public Main JavaScript
 * Vanilla JS only — frontend interactions for header, navigation, and back-to-top.
 */

document.addEventListener('DOMContentLoaded', function () {
    const header = document.getElementById('siteHeader');
    const backToTopBtn = document.getElementById('backToTopBtn');
    const mainNav = document.getElementById('mainNav');

    // Sticky header shadow & back-to-top visibility on scroll
    function handleScroll() {
        const scrollY = window.scrollY || window.pageYOffset;

        if (header) {
            header.classList.toggle('is-scrolled', scrollY > 40);
        }

        if (backToTopBtn) {
            backToTopBtn.classList.toggle('show', scrollY > 320);
        }
    }

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    // Back-to-top smooth scroll
    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Auto-close Bootstrap mobile nav when a link is clicked
    if (mainNav && typeof bootstrap !== 'undefined') {
        const navLinks = mainNav.querySelectorAll('.nav-link, .btn');
        navLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                if (mainNav.classList.contains('show')) {
                    const collapse = bootstrap.Collapse.getOrCreateInstance(mainNav);
                    collapse.hide();
                }
            });
        });
    }

    // ----------------------------------------------------------------------
    // Products Catalog: Client-side category filter & live search
    // ----------------------------------------------------------------------
    const filterButtons = document.querySelectorAll('.filter-pill-btn[data-filter]');
    const catalogItems = document.querySelectorAll('.catalog-item');
    const searchInput = document.getElementById('productSearchInput');
    const noProductsMsg = document.getElementById('noProductsMessage');
    const resetFiltersBtn = document.getElementById('resetProductFiltersBtn');

    if (catalogItems.length > 0 && filterButtons.length > 0) {
        let activeCategory = 'all';
        const initialActive = document.querySelector('.filter-pill-btn.active[data-filter]');
        if (initialActive) {
            activeCategory = initialActive.getAttribute('data-filter') || 'all';
        }

        function applyProductFilters() {
            const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            catalogItems.forEach(function (item) {
                const cat = item.getAttribute('data-category') || '';
                const haystack = item.getAttribute('data-search') || '';
                const matchCat = activeCategory === 'all' || cat === activeCategory;
                const matchText = query === '' || haystack.indexOf(query) !== -1;

                if (matchCat && matchText) {
                    item.classList.remove('d-none');
                    visibleCount++;
                } else {
                    item.classList.add('d-none');
                }
            });

            if (noProductsMsg) {
                noProductsMsg.classList.toggle('d-none', visibleCount > 0);
            }
        }

        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                filterButtons.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                activeCategory = btn.getAttribute('data-filter') || 'all';
                applyProductFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyProductFilters);
        }

        if (resetFiltersBtn) {
            resetFiltersBtn.addEventListener('click', function () {
                activeCategory = 'all';
                if (searchInput) searchInput.value = '';
                filterButtons.forEach(function (b) {
                    b.classList.toggle('active', b.getAttribute('data-filter') === 'all');
                });
                applyProductFilters();
            });
        }
    }

    // ----------------------------------------------------------------------
    // Product Detail: Thumbnail gallery switcher & zoom lightbox
    // ----------------------------------------------------------------------
    const pdMainImage = document.getElementById('pdMainImage');
    const pdThumbBtns = document.querySelectorAll('.pd-thumb-btn[data-img-src]');
    const lightboxModalEl = document.getElementById('productLightboxModal');
    const lightboxImg = document.getElementById('productLightboxImg');

    if (pdMainImage && pdThumbBtns.length > 0) {
        pdThumbBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const src = btn.getAttribute('data-img-src');
                const alt = btn.getAttribute('data-img-alt') || '';
                if (src) {
                    pdMainImage.src = src;
                    pdMainImage.alt = alt;
                }
                pdThumbBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
            });
        });
    }

    if (pdMainImage && lightboxModalEl && lightboxImg && typeof bootstrap !== 'undefined') {
        pdMainImage.addEventListener('click', function () {
            lightboxImg.src = pdMainImage.src;
            lightboxImg.alt = pdMainImage.alt;
            bootstrap.Modal.getOrCreateInstance(lightboxModalEl).show();
        });
    }

    // ----------------------------------------------------------------------
    // Quick Enquiry Modal: Frontend-only WhatsApp handoff
    // ----------------------------------------------------------------------
    const quickEnquiryForm = document.getElementById('quickEnquiryForm');
    if (quickEnquiryForm) {
        quickEnquiryForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const waNumber = quickEnquiryForm.getAttribute('data-whatsapp') || '';
            const fd = new FormData(quickEnquiryForm);
            const lines = [
                'Hello Ambika Industries,',
                'Product: ' + (fd.get('product') || ''),
                'Name: ' + (fd.get('name') || ''),
                'Phone: ' + (fd.get('phone') || ''),
                fd.get('size') ? 'Grade/Size: ' + fd.get('size') : '',
                fd.get('qty') ? 'Quantity: ' + fd.get('qty') : '',
                fd.get('notes') ? 'Notes: ' + fd.get('notes') : '',
            ].filter(Boolean);

            const successBox = document.getElementById('quickEnquirySuccess');
            if (successBox) {
                successBox.classList.remove('d-none');
            }

            if (waNumber) {
                const url = 'https://wa.me/' + encodeURIComponent(waNumber) + '?text=' + encodeURIComponent(lines.join('\n'));
                window.open(url, '_blank', 'noopener,noreferrer');
            }
        });
    }

    // ----------------------------------------------------------------------
    // Gallery: Category filter & Lightbox modal
    // ----------------------------------------------------------------------
    const galleryFilterBtns = document.querySelectorAll('.gallery-filter-btn[data-gallery-filter]');
    const galleryItems = document.querySelectorAll('.gallery-card-item');
    const galleryLightboxEl = document.getElementById('galleryLightboxModal');
    const galleryLightboxImg = document.getElementById('galleryLightboxImg');
    const galleryLightboxTitle = document.getElementById('galleryLightboxTitle');

    if (galleryFilterBtns.length > 0 && galleryItems.length > 0) {
        galleryFilterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const filter = btn.getAttribute('data-gallery-filter') || 'all';
                galleryFilterBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                galleryItems.forEach(function (item) {
                    const cat = item.getAttribute('data-gallery-cat') || '';
                    item.classList.toggle('d-none', filter !== 'all' && cat !== filter);
                });
            });
        });
    }

    if (galleryLightboxEl && galleryLightboxImg && typeof bootstrap !== 'undefined') {
        document.querySelectorAll('.gallery-photo-card[data-lightbox-src]').forEach(function (card) {
            card.addEventListener('click', function () {
                galleryLightboxImg.src = card.getAttribute('data-lightbox-src') || '';
                const title = card.getAttribute('data-lightbox-title') || '';
                galleryLightboxImg.alt = title;
                if (galleryLightboxTitle) galleryLightboxTitle.textContent = title;
                bootstrap.Modal.getOrCreateInstance(galleryLightboxEl).show();
            });
        });
    }

    // ----------------------------------------------------------------------
    // Contact Page Form: Frontend-only WhatsApp handoff
    // ----------------------------------------------------------------------
    const contactPageForm = document.getElementById('contactPageForm');
    if (contactPageForm) {
        contactPageForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const waNumber = contactPageForm.getAttribute('data-whatsapp') || '';
            const fd = new FormData(contactPageForm);
            const lines = [
                'Hello Ambika Industries,',
                'Name: ' + (fd.get('name') || ''),
                'Phone: ' + (fd.get('phone') || ''),
                fd.get('email') ? 'Email: ' + fd.get('email') : '',
                'Subject: ' + (fd.get('product') || 'General Enquiry'),
                'Message: ' + (fd.get('message') || ''),
            ].filter(Boolean);

            const ok = document.getElementById('contactFormSuccess');
            if (ok) ok.classList.remove('d-none');

            fetch(contactPageForm.action || 'contact.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams(new FormData(contactPageForm)).toString()
            }).catch(function () {});

            if (waNumber) {
                const url = 'https://wa.me/' + encodeURIComponent(waNumber) + '?text=' + encodeURIComponent(lines.join('\n'));
                window.open(url, '_blank', 'noopener,noreferrer');
            }
        });
    }

    // ----------------------------------------------------------------------
    // SEO Blogs: Client-side category filter, search & copy link
    // ----------------------------------------------------------------------
    const blogFilterBtns = document.querySelectorAll('.blog-filter-btn[data-blog-filter]');
    const blogItems = document.querySelectorAll('.blog-card-item');
    const blogSearchInput = document.getElementById('blogSearchInput');
    const noBlogsMsg = document.getElementById('noBlogsMessage');
    const resetBlogBtn = document.getElementById('resetBlogFiltersBtn');

    if (blogFilterBtns.length > 0 && blogItems.length > 0) {
        let activeBlogCat = 'all';

        function applyBlogFilters() {
            const q = (blogSearchInput ? blogSearchInput.value : '').trim().toLowerCase();
            let shown = 0;
            blogItems.forEach(function (item) {
                const cat = item.getAttribute('data-blog-cat') || '';
                const text = item.getAttribute('data-blog-search') || '';
                const match = (activeBlogCat === 'all' || cat === activeBlogCat) && (q === '' || text.indexOf(q) !== -1);
                item.classList.toggle('d-none', !match);
                if (match) shown++;
            });
            if (noBlogsMsg) noBlogsMsg.classList.toggle('d-none', shown > 0);
        }

        blogFilterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                blogFilterBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                activeBlogCat = btn.getAttribute('data-blog-filter') || 'all';
                applyBlogFilters();
            });
        });

        if (blogSearchInput) {
            blogSearchInput.addEventListener('input', applyBlogFilters);
        }

        if (resetBlogBtn) {
            resetBlogBtn.addEventListener('click', function () {
                activeBlogCat = 'all';
                if (blogSearchInput) blogSearchInput.value = '';
                blogFilterBtns.forEach(function (b) {
                    b.classList.toggle('active', b.getAttribute('data-blog-filter') === 'all');
                });
                applyBlogFilters();
            });
        }
    }

    const copyLinkBtn = document.getElementById('copyArticleLinkBtn');
    if (copyLinkBtn && navigator.clipboard) {
        copyLinkBtn.addEventListener('click', function () {
            navigator.clipboard.writeText(window.location.href).then(function () {
                const orig = copyLinkBtn.innerHTML;
                copyLinkBtn.innerHTML = '<i class="bi bi-check2"></i> Copied';
                setTimeout(function () { copyLinkBtn.innerHTML = orig; }, 1800);
            });
        });
    }
});
