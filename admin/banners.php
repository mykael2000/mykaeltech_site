<?php
/**
 * Admin: Homepage banners CRUD
 * Banners render as a promo strip on the front page.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

$banners = load_collection('banners', default_banners());

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = ($_POST['id'] ?? '') !== '' ? (int) $_POST['id'] : null;
        $item = [
            'title' => trim($_POST['title'] ?? ''),
            'text' => trim($_POST['text'] ?? ''),
            'cta_label' => trim($_POST['cta_label'] ?? ''),
            'cta_url' => trim($_POST['cta_url'] ?? ''),
            'style' => in_array($_POST['style'] ?? '', ['info', 'promo', 'alert'], true) ? $_POST['style'] : 'info',
            'enabled' => isset($_POST['enabled']) ? true : false,
        ];
        if ($item['title'] === '') {
            admin_set_flash('error', 'Banner title is required.');
        } else {
            if ($id !== null && isset($banners[$id])) {
                $banners[$id] = $item;
                admin_set_flash('success', 'Banner updated.');
            } else {
                $banners[] = $item;
                admin_set_flash('success', 'Banner created.');
            }
            save_collection('banners', $banners);
        }
        header('Location: /admin/banners.php');
        exit;
    }
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? -1);
        if (isset($banners[$id])) {
            $title = $banners[$id]['title'] ?? '';
            array_splice($banners, $id, 1);
            save_collection('banners', $banners);
            admin_set_flash('success', 'Banner "' . $title . '" deleted.');
        }
        header('Location: /admin/banners.php');
        exit;
    }
    if ($action === 'toggle') {
        $id = (int) ($_POST['id'] ?? -1);
        if (isset($banners[$id])) {
            $banners[$id]['enabled'] = empty($banners[$id]['enabled']);
            save_collection('banners', $banners);
            admin_set_flash('success', 'Banner visibility updated.');
        }
        header('Location: /admin/banners.php');
        exit;
    }
}

$edit = null;
if (($_GET['action'] ?? '') === 'add') {
    $edit = ['title' => '', 'text' => '', 'cta_label' => '', 'cta_url' => '', 'style' => 'info', 'enabled' => true];
} elseif (($_GET['action'] ?? '') === 'edit' && isset($banners[(int) ($_GET['id'] ?? -1)])) {
    $edit = $banners[(int) $_GET['id']];
    $edit['id'] = (int) $_GET['id'];
}

admin_header('Banners', 'banners');
admin_flash();
?>
<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>All Banners (<?php echo count($banners); ?>)</h2>
        <a class="admin-btn admin-btn-sm" href="/admin/banners.php?action=add"><i class="fas fa-plus"></i>Add Banner</a>
    </div>
    <?php if (!$banners): ?>
        <div class="admin-empty">No banners yet. <a href="/admin/banners.php?action=add">Add the first one</a>.</div>
    <?php else: ?>
    <table class="admin-table">
        <thead><tr><th style="width:3rem;">#</th><th>Title</th><th>Text</th><th>Style</th><th>Status</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($banners as $i => $b): ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td><strong><?php echo e($b['title'] ?? ''); ?></strong></td>
                <td><?php echo e(mb_strimwidth($b['text'] ?? '', 0, 60, '…')); ?></td>
                <td><span class="admin-badge"><?php echo e($b['style'] ?? 'info'); ?></span></td>
                <td><span class="admin-badge <?php echo !empty($b['enabled']) ? 'admin-badge-on' : 'admin-badge-off'; ?>"><?php echo !empty($b['enabled']) ? 'Live' : 'Hidden'; ?></span></td>
                <td class="actions">
                    <a class="admin-btn admin-btn-sm admin-btn-secondary" href="/admin/banners.php?action=edit&id=<?php echo $i; ?>"><i class="fas fa-edit"></i>Edit</a>
                    <form method="post" action="/admin/banners.php" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="id" value="<?php echo $i; ?>">
                        <button class="admin-btn admin-btn-sm admin-btn-secondary" type="submit"><?php echo !empty($b['enabled']) ? 'Hide' : 'Show'; ?></button>
                    </form>
                    <form method="post" action="/admin/banners.php" style="display:inline;" onsubmit="return confirm('Delete this banner?');">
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
    <div class="admin-panel-head"><h2><?php echo isset($edit['id']) ? 'Edit Banner' : 'New Banner'; ?></h2></div>
    <div class="admin-panel-body">
        <form method="post" action="/admin/banners.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?php echo e(isset($edit['id']) ? (string) $edit['id'] : ''); ?>">
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">Title *</label>
                    <input class="admin-input" type="text" name="title" required value="<?php echo e($edit['title'] ?? ''); ?>">
                </div>
                <div class="admin-field">
                    <label class="admin-label">Style</label>
                    <select class="admin-select" name="style">
                        <?php foreach (['info' => 'Info (blue)', 'promo' => 'Promo (gradient)', 'alert' => 'Alert (warm)'] as $val => $lbl): ?>
                        <option value="<?php echo $val; ?>" <?php echo ($edit['style'] ?? 'info') === $val ? 'selected' : ''; ?>><?php echo $lbl; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="admin-field">
                <label class="admin-label">Text</label>
                <textarea class="admin-textarea" name="text" style="min-height:80px;"><?php echo e($edit['text'] ?? ''); ?></textarea>
            </div>
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">Button label</label>
                    <input class="admin-input" type="text" name="cta_label" value="<?php echo e($edit['cta_label'] ?? ''); ?>" placeholder="Learn more">
                </div>
                <div class="admin-field">
                    <label class="admin-label">Button link</label>
                    <input class="admin-input" type="text" name="cta_url" value="<?php echo e($edit['cta_url'] ?? ''); ?>" placeholder="contact.php or https://…">
                </div>
            </div>
            <div class="admin-field">
                <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.9rem;">
                    <input type="checkbox" name="enabled" <?php echo !isset($edit['enabled']) || !empty($edit['enabled']) ? 'checked' : ''; ?>>
                    Enabled (visible on the front page)
                </label>
            </div>
            <button class="admin-btn" type="submit"><i class="fas fa-save"></i>Save Banner</button>
            <a class="admin-btn admin-btn-secondary" href="/admin/banners.php">Cancel</a>
        </form>
    </div>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
