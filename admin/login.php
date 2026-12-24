<?php
$pageTitle = 'Admin Login';
require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/../config/auth.php';

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['login_attempts'] = (int)($_SESSION['login_attempts'] ?? 0);
    if (!verifyCsrf()) {
        $loginError = 'Invalid or expired form request.';
    } elseif (!empty($_SESSION['login_locked_until']) && time() < (int)$_SESSION['login_locked_until']) {
        $loginError = 'Too many login attempts. Please try again later.';
    } elseif (loginAdmin($_POST['email'] ?? '', $_POST['password'] ?? '')) {
        unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['login_attempts']++;
        if ($_SESSION['login_attempts'] >= 5) $_SESSION['login_locked_until'] = time() + 900;
        $loginError = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle . ' | Admin', ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="icon" type="image/png" href="../assets/images/branding/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-login-page">
<main class="admin-login-wrap">
    <section class="admin-login-card">
        <div class="admin-login-brand">
            <img src="../assets/images/branding/logo-icon.png" alt="Ambika Industries">
            <div><strong>Ambika Industries</strong><span>ADMIN PANEL</span></div>
        </div>
        <div class="admin-login-heading">
            <h1>Welcome back</h1>
            <p>Sign in to manage Ambika Industries</p>
        </div>
        <?php if ($loginError): ?><div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
        <form id="adminLoginForm" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
            <div class="admin-form-group">
                <label for="loginEmail">Email address</label>
                <div class="admin-input-wrap"><i class="bi bi-envelope"></i><input type="email" id="loginEmail" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter email address" required></div>
            </div>
            <div class="admin-form-group">
                <div class="admin-label-row"><label for="loginPassword">Password</label><a href="#">Forgot password?</a></div>
                <div class="admin-input-wrap"><i class="bi bi-lock"></i><input type="password" id="loginPassword" name="password" placeholder="Enter password" required><button type="button" id="loginPasswordToggle" aria-label="Show password"><i class="bi bi-eye"></i></button></div>
            </div>
            <label class="admin-check"><input type="checkbox" checked><span>Remember me</span></label>
            <button type="submit" class="admin-primary-btn admin-login-submit">Sign In <i class="bi bi-arrow-right"></i></button>
        </form>
    </section>
</main>
<script src="../assets/js/admin.js"></script>
</body>
</html>
