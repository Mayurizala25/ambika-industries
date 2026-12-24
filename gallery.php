<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/content.php';

$pageTitle = 'Gallery';
$pageDescription = 'View stainless steel pipes, mirror sheets, slotted tubes, angles, bars, and Ambika Industries branding gallery.';
$activePage = 'gallery';

$galleryFilters = [
    'all'         => 'All Photos',
    'pipes'       => 'Pipes & Slotted',
    'sheets'      => 'Sheets',
    'structurals' => 'Bars, Angles & Patti',
];

$databaseGallery = dbGallery();
$galleryItems = [];
if ($databaseGallery) {
    foreach ($databaseGallery as $photo) {
        $label = strtolower($photo['category']);
        $cat = str_contains($label, 'sheet') ? 'sheets' : (str_contains($label, 'struct') ? 'structurals' : 'pipes');
        $galleryItems[] = [
            'src'=>$photo['image'],
            'title'=>$photo['title'],
            'cat'=>$cat,
            'label'=>$photo['category'],
        ];
    }
}
if (!$galleryItems) $galleryItems = [
    [
        'src'   => 'assets/images/products/ss-round-pipe.jpg',
        'title' => 'Stainless Steel Round Pipe Bundle',
        'cat'   => 'pipes',
        'label' => 'Pipes & Tubes',
    ],
    [
        'src'   => 'assets/images/products/ss-round-slotted.jpg',
        'title' => 'S.S. Round Slotted Railing Pipe',
        'cat'   => 'pipes',
        'label' => 'Slotted & Railing',
    ],
    [
        'src'   => 'assets/images/products/mirror-finish-sheet.jpg',
        'title' => 'No. 8 Mirror Finish Stainless Steel Sheets',
        'cat'   => 'sheets',
        'label' => 'Sheets & Decorative',
    ],
    [
        'src'   => 'assets/images/products/ss-angle.jpg',
        'title' => 'Stainless Steel Equal L-Angles',
        'cat'   => 'structurals',
        'label' => 'Bars & Structurals',
    ],
    [
        'src'   => 'assets/images/products/ss-round-square-bar.jpg',
        'title' => 'Solid SS Round & Square Bars',
        'cat'   => 'structurals',
        'label' => 'Bars & Structurals',
    ],
    [
        'src'   => 'assets/images/products/ss-flat-bar-patti.jpg',
        'title' => 'Stainless Steel Flat Bar & Patti',
        'cat'   => 'structurals',
        'label' => 'Bars & Structurals',
    ],
];

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/topbar.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/breadcrumb.php';
?>

<main id="mainContent" class="bg-white">
    <section class="products-hero-bar">
        <div class="container">
            <div class="row align-items-end g-3">
                <div class="col-lg-8">
                    <span class="eyebrow-gold">Visual Showcase</span>
                    <h1 class="section-title mb-2">Photo Gallery</h1>
                    <p class="section-subtitle">
                        Browse stainless steel pipes, slotted railing tubes, mirror finish sheets, bars, angles, and official <?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?> identity visuals.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="products.php" class="btn btn-ai-navy">
                        View Product Specs <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <!-- Category Filter Pills -->
            <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Filter gallery photos">
                <?php foreach ($galleryFilters as $fKey => $fLabel): ?>
                    <button type="button"
                            class="filter-pill-btn gallery-filter-btn<?php echo $fKey === 'all' ? ' active' : ''; ?>"
                            data-gallery-filter="<?php echo htmlspecialchars($fKey, ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($fLabel, ENT_QUOTES, 'UTF-8'); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Gallery Grid -->
            <div class="row g-4" id="galleryGrid">
                <?php foreach ($galleryItems as $item): ?>
                    <div class="col-sm-6 col-lg-4 gallery-card-item"
                         data-gallery-cat="<?php echo htmlspecialchars($item['cat'], ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="button"
                                class="gallery-photo-card w-100 text-start border rounded-3 overflow-hidden bg-white p-0"
                                data-lightbox-src="<?php echo htmlspecialchars($item['src'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-lightbox-title="<?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="gallery-photo-media">
                                <img src="<?php echo htmlspecialchars($item['src'], ENT_QUOTES, 'UTF-8'); ?>"
                                     alt="<?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                     loading="lazy">
                                <span class="gallery-zoom-badge" aria-hidden="true"><i class="bi bi-zoom-in"></i></span>
                            </div>
                            <div class="p-3 border-top">
                                <div class="catalog-card-cat mb-1"><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <div class="fw-bold text-dark small"><?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></div>
                            </div>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<!-- Gallery Lightbox Modal -->
<div class="modal fade" id="galleryLightboxModal" tabindex="-1" aria-label="Gallery photo preview" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-white">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fs-6 fw-bold mb-0" id="galleryLightboxTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img id="galleryLightboxImg" src="" alt="" class="img-fluid rounded" style="max-height: 75vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/scripts.php';
?>
