<?php
/**
 * Admin: Registered users - list, delete, and jump to notify.
 */
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/auth/functions.php';
require_once dirname(__DIR__) . '/includes/cv.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $username = trim($_POST['username'] ?? '');
        $file = getUserFilePath($username);
        if ($username !== '' && file_exists($file)) {
            unlink($file);
            // Remove the user's CV too
            $cvFile = cv_path($username);
            if (file_exists($cvFile)) {
                unlink($cvFile);
            }
            admin_set_flash('success', 'User "' . $username . '" deleted.');
        } else {
            admin_set_flash('error', 'User not found.');
        }
        header('Location: /admin/users.php');
        exit;
    }
}

$users = getAllUsers();
usort($users, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));

admin_header('Users', 'users');
admin_flash();
?>
<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>Registered Users (<?php echo count($users); ?>)</h2>
        <a class="admin-btn admin-btn-sm" href="/admin/notifications.php"><i class="fas fa-paper-plane"></i>Send Notification</a>
    </div>
    <?php if (!$users): ?>
        <div class="admin-empty">No registered users yet.</div>
    <?php else: ?>
    <table class="admin-table">
        <thead><tr><th>Username</th><th>Full Name</th><th>Email</th><th>Joined</th><th>Last Login</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><strong>@<?php echo e($u['username'] ?? ''); ?></strong></td>
                <td><?php echo e($u['full_name'] ?? '—'); ?></td>
                <td><?php echo e($u['email'] ?? '—'); ?></td>
                <td><?php echo e($u['created_at'] ?? '—'); ?></td>
                <td><?php echo e($u['last_login'] ?? 'Never'); ?></td>
                <td class="actions">
                    <a class="admin-btn admin-btn-sm admin-btn-secondary" href="/admin/notifications.php?user=<?php echo urlencode($u['username'] ?? ''); ?>"><i class="fas fa-bell"></i>Notify</a>
                    <form method="post" action="/admin/users.php" style="display:inline;" onsubmit="return confirm('Delete user <?php echo e($u['username'] ?? ''); ?> and their CV? This cannot be undone.');">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="username" value="<?php echo e($u['username'] ?? ''); ?>">
                        <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit"><i class="fas fa-trash"></i>Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
<?php admin_footer(); ?>
