<?php
/**
 * Admin: Contact & quote request inbox.
 * Submissions come from the contact form and quote modals (contact.php).
 */
require_once __DIR__ . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/requests.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

$STATUSES = ['new' => 'New', 'read' => 'Read', 'closed' => 'Closed'];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'status') {
        $id = (string) ($_POST['id'] ?? '');
        $status = in_array($_POST['status'] ?? '', array_keys($STATUSES), true) ? $_POST['status'] : 'new';
        if (request_update($id, ['status' => $status])) {
            admin_set_flash('success', 'Request status updated.');
        }
        header('Location: /admin/requests.php' . (!empty($_POST['back']) ? '?view=' . urlencode($id) : ''));
        exit;
    }
    if ($action === 'delete') {
        request_delete((string) ($_POST['id'] ?? ''));
        admin_set_flash('success', 'Request deleted.');
        header('Location: /admin/requests.php');
        exit;
    }
}

$requests = requests_all();
usort($requests, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
$viewId = $_GET['view'] ?? '';
$view = null;
foreach ($requests as $r) {
    if (($r['id'] ?? '') === $viewId) { $view = $r; break; }
}
$filter = $_GET['status'] ?? '';
$list = $filter !== '' ? array_values(array_filter($requests, fn($r) => ($r['status'] ?? 'new') === $filter)) : $requests;
$newCount = count(array_filter($requests, fn($r) => ($r['status'] ?? 'new') === 'new'));

admin_header('Requests', 'requests');
admin_flash();
?>
<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>Contact & Quote Requests (<?php echo count($requests); ?><?php echo $newCount ? " · <span style='color:#dc2626;'>$newCount new</span>" : ''; ?>)</h2>
        <div style="display:flex;gap:0.5rem;">
            <?php foreach (['' => 'All', 'new' => 'New', 'read' => 'Read', 'closed' => 'Closed'] as $val => $lbl): ?>
            <a class="admin-btn admin-btn-sm <?php echo $filter === $val ? '' : 'admin-btn-secondary'; ?>" href="/admin/requests.php<?php echo $val !== '' ? '?status=' . $val : ''; ?>"><?php echo $lbl; ?></a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php if (!$list): ?>
        <div class="admin-empty">No requests<?php echo $filter ? ' with this status' : ' yet'; ?>. Submissions from the contact form and quote modals will appear here.</div>
    <?php else: ?>
    <table class="admin-table">
        <thead><tr><th>Received</th><th>Type</th><th>Name</th><th>Email</th><th>Service / Budget</th><th>Status</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($list as $r): ?>
            <tr style="<?php echo ($r['status'] ?? 'new') === 'new' ? 'background:#fffbeb;' : ''; ?>">
                <td style="white-space:nowrap;"><?php echo e($r['created_at'] ?? ''); ?></td>
                <td><span class="admin-badge <?php echo ($r['type'] ?? '') === 'quote' ? 'admin-badge-on' : ''; ?>"><?php echo ($r['type'] ?? '') === 'quote' ? 'Quote' : 'Contact'; ?></span></td>
                <td><strong><?php echo e($r['name'] ?? ''); ?></strong></td>
                <td><?php echo e($r['email'] ?? ''); ?></td>
                <td><?php echo e(trim(($r['service'] ?? '') . ($r['budget'] ?? '' ? ' · ' . $r['budget'] : ''), ' ·')); ?></td>
                <td><span class="admin-badge <?php echo ($r['status'] ?? 'new') === 'new' ? 'admin-badge-off' : 'admin-badge-on'; ?>"><?php echo e($STATUSES[$r['status'] ?? 'new'] ?? 'New'); ?></span></td>
                <td class="actions">
                    <a class="admin-btn admin-btn-sm admin-btn-secondary" href="/admin/requests.php?view=<?php echo urlencode($r['id'] ?? ''); ?>"><i class="fas fa-eye"></i>View</a>
                    <form method="post" action="/admin/requests.php" style="display:inline;" onsubmit="return confirm('Delete this request?');">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo e($r['id'] ?? ''); ?>">
                        <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php if ($view): ?>
<div class="admin-panel">
    <div class="admin-panel-head"><h2>Request Detail</h2><a class="admin-btn admin-btn-sm admin-btn-secondary" href="/admin/requests.php">Close</a></div>
    <div class="admin-panel-body">
        <table class="admin-table" style="max-width:640px;">
            <tr><th style="width:140px;">Type</th><td><?php echo ($view['type'] ?? '') === 'quote' ? 'Quote request' : 'Contact message'; ?></td></tr>
            <tr><th>Name</th><td><?php echo e($view['name'] ?? ''); ?></td></tr>
            <tr><th>Email</th><td><a href="mailto:<?php echo e($view['email'] ?? ''); ?>"><?php echo e($view['email'] ?? ''); ?></a></td></tr>
            <tr><th>Phone</th><td><?php echo e($view['phone'] ?? '—'); ?></td></tr>
            <?php if (!empty($view['service'])): ?><tr><th>Service</th><td><?php echo e($view['service']); ?></td></tr><?php endif; ?>
            <?php if (!empty($view['budget'])): ?><tr><th>Budget</th><td><?php echo e($view['budget']); ?></td></tr><?php endif; ?>
            <tr><th>Received</th><td><?php echo e($view['created_at'] ?? ''); ?></td></tr>
            <tr><th>Status</th><td><span class="admin-badge"><?php echo e($STATUSES[$view['status'] ?? 'new'] ?? 'New'); ?></span></td></tr>
        </table>
        <div class="admin-field" style="margin-top:1.25rem;">
            <label class="admin-label">Message</label>
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:0.5rem;padding:1rem;font-size:0.92rem;line-height:1.7;color:#334155;white-space:pre-wrap;"><?php echo e($view['message'] ?? ''); ?></div>
        </div>
        <form method="post" action="/admin/requests.php" style="display:flex;gap:0.6rem;align-items:flex-end;">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="status">
            <input type="hidden" name="id" value="<?php echo e($view['id'] ?? ''); ?>">
            <input type="hidden" name="back" value="1">
            <div class="admin-field" style="margin-bottom:0;max-width:200px;">
                <label class="admin-label">Set status</label>
                <select class="admin-select" name="status">
                    <?php foreach ($STATUSES as $val => $lbl): ?>
                    <option value="<?php echo $val; ?>" <?php echo ($view['status'] ?? 'new') === $val ? 'selected' : ''; ?>><?php echo $lbl; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="admin-btn" type="submit"><i class="fas fa-check"></i>Update</button>
        </form>
    </div>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
