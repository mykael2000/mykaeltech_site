<?php
/**
 * Admin: change admin password.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

$username = $_SESSION['admin_user'] ?? '';
$error = '';
$success = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $current = (string) ($_POST['current_password'] ?? '');
    $new = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    $users = admin_users();
    $found = false;
    foreach ($users as &$u) {
        if (hash_equals($u['username'] ?? '', $username)) {
            $found = true;
            if (!password_verify($current, $u['password_hash'] ?? '')) {
                $error = 'Your current password is incorrect.';
            } elseif (strlen($new) < 6) {
                $error = 'New password must be at least 6 characters long.';
            } elseif ($new !== $confirm) {
                $error = 'New passwords do not match.';
            } else {
                $u['password_hash'] = password_hash($new, PASSWORD_DEFAULT);
            }
            break;
        }
    }
    unset($u);

    if ($error === '' && $found) {
        if (file_put_contents(ADMIN_USERS_FILE, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX) !== false) {
            $success = 'Password updated successfully.';
        } else {
            $error = 'Could not save. Check /data permissions.';
        }
    } elseif ($error === '' && !$found) {
        $error = 'Admin account not found.';
    }
}

admin_header('My Profile', 'profile');
admin_flash();
?>
<?php if ($success): ?><div class="admin-flash admin-flash-success"><?php echo e($success); ?></div><?php endif; ?>
<?php if ($error): ?><div class="admin-flash admin-flash-error"><?php echo e($error); ?></div><?php endif; ?>

<div class="admin-panel" style="max-width:560px;">
    <div class="admin-panel-head"><h2>Admin Account</h2></div>
    <div class="admin-panel-body">
        <p style="margin-top:0;color:#64748b;font-size:0.9rem;">
            Signed in as <strong><?php echo e($username); ?></strong>. Admin accounts are managed in <code>/data/admin_users.json</code>.
        </p>
        <form method="post" action="/admin/profile.php">
            <?php echo csrf_field(); ?>
            <div class="admin-field">
                <label class="admin-label">Current Password *</label>
                <input class="admin-input" type="password" name="current_password" required autocomplete="current-password">
            </div>
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">New Password *</label>
                    <input class="admin-input" type="password" name="new_password" required minlength="6" autocomplete="new-password">
                </div>
                <div class="admin-field">
                    <label class="admin-label">Confirm New Password *</label>
                    <input class="admin-input" type="password" name="confirm_password" required minlength="6" autocomplete="new-password">
                </div>
            </div>
            <button class="admin-btn" type="submit"><i class="fas fa-save"></i>Update Password</button>
        </form>
    </div>
</div>
<?php admin_footer(); ?>
