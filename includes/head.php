<?php
/**
 * Shared <head> partial for public pages.
 * Expected optional variables: $pageTitle, $pageDescription
 */
$fullTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' | ' . SITE_NAME
    : SITE_NAME . ' - ' . SITE_TAGLINE;
$metaDescription = $pageDescription ?? (SITE_NAME . ' — ' . SITE_TAGLINE . ' | ' . SITE_SUBTITLE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($fullTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">

    <!-- Favicon (Original Ambika Industries Logo) -->
    <link rel="icon" type="image/png" href="<?php echo htmlspecialchars(SITE_FAVICON, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="apple-touch-icon" href="<?php echo htmlspecialchars(SITE_LOGO_ICON, ENT_QUOTES, 'UTF-8'); ?>">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS (swap with assets/vendor/bootstrap/css/bootstrap.min.css for offline use) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Project CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
