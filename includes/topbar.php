<?php
/**
 * Shared top utility bar with exact Ambika Industries visiting card details.
 */
?>
<div class="site-topbar d-none d-md-block" id="siteTopbar">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center flex-wrap gap-3 gap-lg-4">
                <?php foreach ($siteContact['contacts'] as $c): ?>
                    <a class="topbar-item" href="<?php echo htmlspecialchars($c['phone_href'], ENT_QUOTES, 'UTF-8'); ?>">
                        <i class="bi bi-telephone-fill"></i>
                        <span><?php echo htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8'); ?>: <?php echo htmlspecialchars($c['phone'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </a>
                <?php endforeach; ?>
                <a class="topbar-item" href="mailto:<?php echo htmlspecialchars($siteContact['email'], ENT_QUOTES, 'UTF-8'); ?>">
                    <i class="bi bi-envelope-fill"></i>
                    <span><?php echo htmlspecialchars($siteContact['email'], ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
            </div>
            <div class="d-none d-xl-flex align-items-center gap-3">
                <span class="topbar-item">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span><?php echo htmlspecialchars($siteContact['address_short'], ENT_QUOTES, 'UTF-8'); ?></span>
                </span>
            </div>
        </div>
    </div>
</div>
