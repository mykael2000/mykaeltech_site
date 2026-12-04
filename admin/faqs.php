<?php
/**
 * Admin: FAQ CRUD - questions can target Home, Services, Contact, or All pages.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

$faqs = load_collection('faqs', default_faqs());
$PAGES = ['home' => 'Home', 'services' => 'Services', 'contact' => 'Contact', 'all' => 'All pages'];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = ($_POST['id'] ?? '') !== '' ? (int) $_POST['id'] : null;
        $page = in_array($_POST['page'] ?? '', array_keys($PAGES), true) ? $_POST['page'] : 'all';
        $item = [
            'question' => trim($_POST['question'] ?? ''),
            'answer' => trim($_POST['answer'] ?? ''),
            'page' => $page,
        ];
        if ($item['question'] === '' || $item['answer'] === '') {
            admin_set_flash('error', 'Question and answer are required.');
        } else {
            if ($id !== null && isset($faqs[$id])) {
                $faqs[$id] = $item;
                admin_set_flash('success', 'FAQ updated.');
            } else {
                $faqs[] = $item;
                admin_set_flash('success', 'FAQ created.');
            }
            save_collection('faqs', $faqs);
        }
        header('Location: /admin/faqs.php');
        exit;
    }
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? -1);
        if (isset($faqs[$id])) {
            array_splice($faqs, $id, 1);
            save_collection('faqs', $faqs);
            admin_set_flash('success', 'FAQ deleted.');
        }
        header('Location: /admin/faqs.php');
        exit;
    }
}

$edit = null;
if (($_GET['action'] ?? '') === 'add') {
    $edit = ['question' => '', 'answer' => '', 'page' => 'all'];
} elseif (($_GET['action'] ?? '') === 'edit' && isset($faqs[(int) ($_GET['id'] ?? -1)])) {
    $edit = $faqs[(int) $_GET['id']];
    $edit['id'] = (int) $_GET['id'];
}

admin_header('FAQs', 'faqs');
admin_flash();
?>
<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>All FAQs (<?php echo count($faqs); ?>)</h2>
        <a class="admin-btn admin-btn-sm" href="/admin/faqs.php?action=add"><i class="fas fa-plus"></i>Add FAQ</a>
    </div>
    <?php if (!$faqs): ?>
        <div class="admin-empty">No FAQs yet. <a href="/admin/faqs.php?action=add">Add the first one</a>.</div>
    <?php else: ?>
    <table class="admin-table">
        <thead><tr><th style="width:3rem;">#</th><th>Question</th><th>Shows on</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($faqs as $i => $f): ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td><strong><?php echo e($f['question'] ?? ''); ?></strong></td>
                <td><span class="admin-badge"><?php echo e($PAGES[$f['page'] ?? 'all'] ?? 'All pages'); ?></span></td>
                <td class="actions">
                    <a class="admin-btn admin-btn-sm admin-btn-secondary" href="/admin/faqs.php?action=edit&id=<?php echo $i; ?>"><i class="fas fa-edit"></i>Edit</a>
                    <form method="post" action="/admin/faqs.php" style="display:inline;" onsubmit="return confirm('Delete this FAQ?');">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $i; ?>">
                        <button class="admin-btn admin-btn-sm admin-btn-danger" type="submit"><i class="fas fa-trash"></i>Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php if ($edit !== null): ?>
<div class="admin-panel">
    <div class="admin-panel-head"><h2><?php echo isset($edit['id']) ? 'Edit FAQ' : 'New FAQ'; ?></h2></div>
    <div class="admin-panel-body">
        <form method="post" action="/admin/faqs.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?php echo e(isset($edit['id']) ? (string) $edit['id'] : ''); ?>">
            <div class="admin-field">
                <label class="admin-label">Question *</label>
                <input class="admin-input" type="text" name="question" required value="<?php echo e($edit['question'] ?? ''); ?>">
            </div>
            <div class="admin-field">
                <label class="admin-label">Answer *</label>
                <textarea class="admin-textarea" name="answer" required><?php echo e($edit['answer'] ?? ''); ?></textarea>
            </div>
            <div class="admin-field" style="max-width:260px;">
                <label class="admin-label">Show on page</label>
                <select class="admin-select" name="page">
                    <?php foreach ($PAGES as $val => $lbl): ?>
                    <option value="<?php echo $val; ?>" <?php echo ($edit['page'] ?? 'all') === $val ? 'selected' : ''; ?>><?php echo $lbl; ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="admin-help">“All pages” FAQs appear on the homepage, services, and contact pages.</p>
            </div>
            <button class="admin-btn" type="submit"><i class="fas fa-save"></i>Save FAQ</button>
            <a class="admin-btn admin-btn-secondary" href="/admin/faqs.php">Cancel</a>
        </form>
    </div>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
