<?php
/**
 * Admin: Newsletter subscribers + bulk email sender.
 */
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/newsletter.php';
require_once dirname(__DIR__) . '/includes/mail.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        newsletter_remove((string) ($_POST['email'] ?? ''));
        admin_set_flash('success', 'Subscriber removed.');
        header('Location: /admin/newsletter.php');
        exit;
    }
    if ($action === 'send') {
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');
        if ($subject === '' || $message === '') {
            admin_set_flash('error', 'Subject and message are required.');
        } else {
            $subs = array_values(array_filter(newsletter_all(), fn($s) => ($s['status'] ?? 'active') === 'active'));
            if (!$subs) {
                admin_set_flash('error', 'No active subscribers to email.');
            } else {
                $body = mail_wrap($subject, nl2br(htmlspecialchars($message)) .
                    '<p style="margin-top:20px;font-size:13px;color:#94a3b8;">You received this because you subscribed to the ' . htmlspecialchars(SITE_NAME) . ' newsletter.</p>');
                $sent = 0;
                $failed = 0;
                foreach ($subs as $sub) {
                    if (send_site_mail($sub['email'], $subject, $body)) {
                        $sent++;
                    } else {
                        $failed++;
                    }
                }
                admin_set_flash($failed && !$sent ? 'error' : 'success',
                    "Newsletter \"$subject\" sent to $sent of " . count($subs) . " subscriber(s)" . ($failed ? " ($failed failed — check mail server config)" : '') . '.');
            }
        }
        header('Location: /admin/newsletter.php');
        exit;
    }
}

$subs = newsletter_all();
usort($subs, fn($a, $b) => strcmp($b['subscribed_at'] ?? '', $a['subscribed_at'] ?? ''));
$active = count(array_filter($subs, fn($s) => ($s['status'] ?? 'active') === 'active'));

admin_header('Newsletter', 'newsletter');
admin_flash();
?>
<div class="admin-stat-grid">
    <div class="admin-stat">
        <span class="admin-stat-icon"><i class="fas fa-users"></i></span>
        <span><span class="admin-stat-value"><?php echo count($subs); ?></span><span class="admin-stat-label" style="display:block;">Total subscribers</span></span>
    </div>
    <div class="admin-stat">
        <span class="admin-stat-icon"><i class="fas fa-check-circle"></i></span>
        <span><span class="admin-stat-value"><?php echo $active; ?></span><span class="admin-stat-label" style="display:block;">Active</span></span>
    </div>
</div>

<div class="admin-panel">
    <div class="admin-panel-head"><h2>Subscribers (<?php echo count($subs); ?>)</h2></div>
    <?php if (!$subs): ?>
        <div class="admin-empty">No subscribers yet. The signup form lives in the site footer.</div>
    <?php else: ?>
    <table class="admin-table">
        <thead><tr><th>Email</th><th>Name</th><th>Status</th><th>Subscribed</th><th class="actions"></th></tr></thead>
        <tbody>
        <?php foreach ($subs as $s): ?>
            <tr>
                <td><strong><?php echo e($s['email'] ?? ''); ?></strong></td>
                <td><?php echo e($s['name'] ?? '—'); ?></td>
                <td><span class="admin-badge <?php echo ($s['status'] ?? 'active') === 'active' ? 'admin-badge-on' : 'admin-badge-off'; ?>"><?php echo e($s['status'] ?? 'active'); ?></span></td>
                <td><?php echo e($s['subscribed_at'] ?? '—'); ?></td>
                <td class="actions">
                    <form method="post" action="/admin/newsletter.php" style="display:inline;" onsubmit="return confirm('Remove <?php echo e($s['email'] ?? ''); ?> from the newsletter?');">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="email" value="<?php echo e($s['email'] ?? ''); ?>">
                        <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit"><i class="fas fa-trash"></i>Remove</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div class="admin-panel">
    <div class="admin-panel-head"><h2>Send Newsletter Email</h2></div>
    <div class="admin-panel-body">
        <p style="margin-top:0;color:#64748b;font-size:0.88rem;">Emails all <?php echo $active; ?> active subscriber(s). Requires a working mail server (SMTP) — on localhost, mail() may fail silently; check your PHP/mail config.</p>
        <form method="post" action="/admin/newsletter.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="send">
            <div class="admin-field">
                <label class="admin-label">Subject *</label>
                <input class="admin-input" type="text" name="subject" required maxlength="200" placeholder="e.g. What's new at MykaelTech">
            </div>
            <div class="admin-field">
                <label class="admin-label">Message *</label>
                <textarea class="admin-textarea" name="message" required placeholder="Write your newsletter…"></textarea>
            </div>
            <button class="admin-btn" type="submit" <?php echo $active ? '' : 'disabled'; ?>><i class="fas fa-paper-plane"></i>Send to All Subscribers</button>
        </form>
    </div>
</div>
<?php admin_footer(); ?>
