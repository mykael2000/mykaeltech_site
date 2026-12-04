<?php
/**
 * Admin: Send notifications to users (single, selected, or all) + history.
 */
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/auth/functions.php';
require_once dirname(__DIR__) . '/includes/mail.php';
require_once dirname(__DIR__) . '/includes/notifications.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

$users = getAllUsers();
usort($users, fn($a, $b) => strcmp($a['username'] ?? '', $b['username'] ?? ''));
$preselect = $_GET['user'] ?? '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'send') {
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $sendEmail = isset($_POST['send_email']);
        $recipients = array_values(array_filter(array_map('trim', (array) ($_POST['recipients'] ?? [])), 'strlen'));

        if ($subject === '' || $message === '') {
            admin_set_flash('error', 'Subject and message are required.');
        } elseif (!$recipients) {
            admin_set_flash('error', 'Select at least one recipient.');
        } else {
            // Validate usernames exist (unless 'all')
            $valid = array_values(array_filter($recipients, fn($r) => $r === 'all' || userExists($r)));
            $skipped = array_diff($recipients, $valid);

            $notifId = notification_create($valid, $subject, $message);

            $emailed = 0;
            $emailFailed = 0;
            if ($sendEmail) {
                $targets = in_array('all', $valid, true)
                    ? $users
                    : array_values(array_filter($users, fn($u) => in_array($u['username'] ?? '', $valid, true)));
                $body = mail_wrap($subject, nl2br(htmlspecialchars($message)) .
                    '<p style="margin-top:20px;"><a href="' . htmlspecialchars(site_absolute_url('dashboard.php')) . '" style="display:inline-block;background:#0891b2;color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:bold;">Open your dashboard</a></p>');
                foreach ($targets as $u) {
                    if (!empty($u['email']) && send_site_mail($u['email'], $subject, $body)) {
                        $emailed++;
                    } else {
                        $emailFailed++;
                    }
                }
            }

            $msg = 'Notification sent to ' . count($valid) . ' recipient group(s).';
            if ($sendEmail) {
                $msg .= " Email delivered to $emailed user(s)" . ($emailFailed ? ", $emailFailed failed (check mail server config)" : '') . '.';
            }
            if ($skipped) {
                $msg .= ' Skipped unknown users: ' . implode(', ', $skipped) . '.';
            }
            admin_set_flash('success', $msg);
        }
        header('Location: /admin/notifications.php');
        exit;
    }
    if ($action === 'delete') {
        notification_delete((string) ($_POST['id'] ?? ''));
        admin_set_flash('success', 'Notification removed from history.');
        header('Location: /admin/notifications.php');
        exit;
    }
}

$history = notifications_all();
usort($history, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
$history = array_slice($history, 0, 25);

admin_header('Notifications', 'notifications');
admin_flash();
?>
<div class="admin-panel">
    <div class="admin-panel-head"><h2>Send Notification</h2></div>
    <div class="admin-panel-body">
        <p style="margin-top:0;color:#64748b;font-size:0.88rem;">Notifications appear in the recipient's dashboard. Optionally also email them.</p>
        <form method="post" action="/admin/notifications.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="send">
            <div class="admin-field">
                <label class="admin-label">Recipients</label>
                <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:0.5rem;">
                    <label style="display:inline-flex;align-items:center;gap:0.4rem;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:999px;padding:0.35rem 0.85rem;font-size:0.85rem;cursor:pointer;">
                        <input type="checkbox" name="recipients[]" value="all" <?php echo $preselect === 'all' ? 'checked' : ''; ?>> <strong>All users</strong>
                    </label>
                    <?php foreach ($users as $u): ?>
                    <label style="display:inline-flex;align-items:center;gap:0.4rem;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:999px;padding:0.35rem 0.85rem;font-size:0.85rem;cursor:pointer;">
                        <input type="checkbox" name="recipients[]" value="<?php echo e($u['username'] ?? ''); ?>" <?php echo $preselect === ($u['username'] ?? '') ? 'checked' : ''; ?>> @<?php echo e($u['username'] ?? ''); ?>
                    </label>
                    <?php endforeach; ?>
                </div>
                <p class="admin-help"><?php echo count($users); ?> registered user(s). You can pick several, or "All users" for a broadcast.</p>
            </div>
            <div class="admin-field">
                <label class="admin-label">Subject *</label>
                <input class="admin-input" type="text" name="subject" required maxlength="200" placeholder="e.g. New feature: CV Builder is live">
            </div>
            <div class="admin-field">
                <label class="admin-label">Message *</label>
                <textarea class="admin-textarea" name="message" required placeholder="Write the notification message…"></textarea>
            </div>
            <div class="admin-field">
                <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.9rem;">
                    <input type="checkbox" name="send_email"> Also send as email (requires configured mail server)
                </label>
            </div>
            <button class="admin-btn" type="submit"><i class="fas fa-paper-plane"></i>Send Notification</button>
        </form>
    </div>
</div>

<div class="admin-panel">
    <div class="admin-panel-head"><h2>Recent Notifications (<?php echo count($history); ?>)</h2></div>
    <?php if (!$history): ?>
        <div class="admin-empty">No notifications sent yet.</div>
    <?php else: ?>
    <table class="admin-table">
        <thead><tr><th>Sent</th><th>Subject</th><th>Recipients</th><th>Message</th><th class="actions"></th></tr></thead>
        <tbody>
        <?php foreach ($history as $n): ?>
            <tr>
                <td style="white-space:nowrap;"><?php echo e($n['created_at'] ?? ''); ?></td>
                <td><strong><?php echo e($n['subject'] ?? ''); ?></strong></td>
                <td><?php echo e(in_array('all', $n['recipients'] ?? [], true) ? 'All users' : count($n['recipients'] ?? []) . ' user(s)'); ?></td>
                <td><?php echo e(mb_strimwidth($n['message'] ?? '', 0, 80, '…')); ?></td>
                <td class="actions">
                    <form method="post" action="/admin/notifications.php" style="display:inline;" onsubmit="return confirm('Remove this notification from history? Users will no longer see it.');">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo e($n['id'] ?? ''); ?>">
                        <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
<?php admin_footer(); ?>
