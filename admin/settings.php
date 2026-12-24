<?php
$pageTitle = 'Settings';
$activeAdminPage = 'settings';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin();
require_once __DIR__ . '/../config/database.php';

$settingsMessage = '';
$pdo = getDatabaseConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
    if (isset($_POST['profile_submit']) && $pdo) {
        $stmt = $pdo->prepare('UPDATE admins SET name=?,email=?,phone=? WHERE id=?');
        $stmt->execute([trim((string)$_POST['profile_name']), strtolower(trim((string)$_POST['profile_email'])), trim((string)$_POST['profile_phone']), $_SESSION['admin_id']]);
        $_SESSION['admin_name'] = trim((string)$_POST['profile_name']);
        $_SESSION['admin_email'] = strtolower(trim((string)$_POST['profile_email']));
        $settingsMessage = 'Profile updated.';
    } elseif (isset($_POST['password_submit']) && $pdo) {
        $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id=?');
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch();
        $new = (string)$_POST['new_password'];
        $confirm = (string)$_POST['confirm_password'];
        if (!$admin || !password_verify((string)$_POST['current_password'], $admin['password_hash'])) {
            $settingsMessage = 'Current password is incorrect.';
        } elseif ($new !== $confirm || strlen($new) < 8) {
            $settingsMessage = 'Password must match and contain at least 8 characters.';
        } else {
            $pdo->prepare('UPDATE admins SET password_hash=? WHERE id=?')->execute([password_hash($new,PASSWORD_DEFAULT),$_SESSION['admin_id']]);
            $settingsMessage = 'Password updated.';
        }
    }
}
require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<main class="admin-main">
    <header class="admin-navbar">
        <button class="admin-menu-btn" id="adminMenuButton" type="button" aria-label="Open navigation"><i class="bi bi-list"></i></button>
        <label class="admin-search"><i class="bi bi-search"></i><input type="search" placeholder="Search anything..." aria-label="Search"></label>
        <div class="admin-actions"><button class="admin-icon-btn" type="button" aria-label="Notifications"><i class="bi bi-bell"></i><span class="admin-notification-dot"></span></button><div class="admin-profile"><div class="admin-avatar">AI</div><div class="admin-profile-copy"><strong>Administrator</strong><small>Admin</small></div></div></div>
    </header>
    <div class="admin-content">
        <div class="admin-page-heading"><div><h1>Settings</h1><p>Manage administrator profile and account security</p></div></div>
        <?php if ($settingsMessage): ?><div class="alert alert-success py-2 small"><?php echo htmlspecialchars($settingsMessage, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
        <section class="settings-grid">
            <article class="admin-panel settings-profile-panel">
                <div class="admin-panel-head"><h2>Profile Details</h2></div>
                <form id="profileForm" method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8'); ?>"><input type="hidden" name="profile_submit" value="1">
                    <div class="settings-profile-top">
                        <div class="settings-avatar">AI</div>
                        <div><strong>Administrator</strong><span>Admin account</span><label class="settings-upload" for="profileImage"><i class="bi bi-camera"></i> Change photo</label><input type="file" id="profileImage" accept="image/png,image/jpeg" hidden></div>
                    </div>
                    <div class="settings-form-grid">
                        <div class="admin-form-group"><label for="profileName">Full name</label><input type="text" id="profileName" name="profile_name" value="<?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Administrator', ENT_QUOTES, 'UTF-8'); ?>"></div>
                        <div class="admin-form-group"><label for="profileEmail">Email address</label><input type="email" id="profileEmail" name="profile_email" value="<?php echo htmlspecialchars($_SESSION['admin_email'] ?? 'admin@ambikaindustries.com', ENT_QUOTES, 'UTF-8'); ?>"></div>
                        <div class="admin-form-group"><label for="profilePhone">Phone</label><input type="tel" id="profilePhone" name="profile_phone" value="+91 85019 82460"></div>
                        <div class="admin-form-group"><label for="profileRole">Role</label><input type="text" id="profileRole" value="Administrator" readonly></div>
                    </div>
                    <button type="submit" class="admin-primary-btn"><i class="bi bi-check-lg"></i> Save Profile</button>
                </form>
            </article>
            <article class="admin-panel settings-password-panel">
                <div class="admin-panel-head"><h2>Change Password</h2></div>
                <form id="passwordForm" method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8'); ?>"><input type="hidden" name="password_submit" value="1">
                    <div class="admin-form-group"><label for="currentPassword">Current password</label><div class="admin-input-wrap"><i class="bi bi-lock"></i><input type="password" id="currentPassword" name="current_password" placeholder="Enter current password" required><button type="button" class="password-toggle" aria-label="Show password"><i class="bi bi-eye"></i></button></div></div>
                    <div class="admin-form-group"><label for="newPassword">New password</label><div class="admin-input-wrap"><i class="bi bi-key"></i><input type="password" id="newPassword" name="new_password" placeholder="Enter new password" required><button type="button" class="password-toggle" aria-label="Show password"><i class="bi bi-eye"></i></button></div></div>
                    <div class="admin-form-group"><label for="confirmPassword">Confirm password</label><div class="admin-input-wrap"><i class="bi bi-key-fill"></i><input type="password" id="confirmPassword" name="confirm_password" placeholder="Confirm new password" required><button type="button" class="password-toggle" aria-label="Show password"><i class="bi bi-eye"></i></button></div></div>
                    <button type="submit" class="admin-primary-btn"><i class="bi bi-shield-check"></i> Update Password</button>
                </form>
            </article>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
