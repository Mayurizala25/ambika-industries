<?php
/**
 * Reusable breadcrumb partial for inner public pages.
 * Expected variable: $pageTitle
 */
?>
<!-- Breadcrumb placeholder (design to be added later) -->
<nav class="page-breadcrumb" aria-label="breadcrumb">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                <?php echo htmlspecialchars($pageTitle ?? '', ENT_QUOTES, 'UTF-8'); ?>
            </li>
        </ol>
    </div>
</nav>
