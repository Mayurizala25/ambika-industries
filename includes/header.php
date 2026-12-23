<?php
/**
 * Shared public sticky header / responsive navbar with original Ambika Industries logo.
 * Expected optional variable: $activePage
 */
$current = $activePage ?? '';
?>
<header class="site-header" id="siteHeader">
    <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <img src="<?php echo htmlspecialchars(SITE_LOGO_ICON, ENT_QUOTES, 'UTF-8'); ?>"
                     alt="<?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?> Logo"
                     class="brand-logo-icon"
                     width="44" height="44">
                <span class="brand-text-wrap">
                    <span class="brand-name"><?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="brand-sub"><?php echo htmlspecialchars(SITE_TAGLINE, ENT_QUOTES, 'UTF-8'); ?></span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <?php foreach ($publicNav as $item): ?>
                        <li class="nav-item">
                            <a class="nav-link<?php echo $current === $item['key'] ? ' active' : ''; ?>"
                               href="<?php echo htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8'); ?>"
                               <?php echo $current === $item['key'] ? 'aria-current="page"' : ''; ?>>
                                <?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-ai-accent w-100 w-lg-auto" href="quote.php">
                            <i class="bi bi-file-earmark-text me-1"></i> Request a Quote
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
