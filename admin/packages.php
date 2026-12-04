<?php
/**
 * Admin: Service packages / pricing CRUD (websites, apps, platforms)
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

$packages = load_collection('packages', default_packages());
$TYPES = ['Website' => 'Website', 'App' => 'App', 'Platform' => 'Platform', 'Other' => 'Other'];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = ($_POST['id'] ?? '') !== '' ? (int) $_POST['id'] : null;
        $item = [
            'name' => trim($_POST['name'] ?? ''),
            'type' => in_array($_POST['type'] ?? '', array_keys($TYPES), true) ? $_POST['type'] : 'Website',
            'tagline' => trim($_POST['tagline'] ?? ''),
            'price' => trim($_POST['price'] ?? ''),
            'features' => array_values(array_filter(array_map('trim', explode("\n", $_POST['features'] ?? '')), 'strlen')),
            'popular' => isset($_POST['popular']) ? true : false,
        ];
        if ($item['name'] === '' || $item['price'] === '') {
            admin_set_flash('error', 'Package name and price are required.');
        } else {
            if ($id !== null && isset($packages[$id])) {
                $packages[$id] = $item;
                admin_set_flash('success', 'Package updated.');
            } else {
                $packages[] = $item;
                admin_set_flash('success', 'Package created.');
            }
            save_collection('packages', $packages);
        }
        header('Location: /admin/packages.php');
        exit;
    }
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? -1);
        if (isset($packages[$id])) {
            $name = $packages[$id]['name'] ?? '';
            array_splice($packages, $id, 1);
            save_collection('packages', $packages);
            admin_set_flash('success', 'Package "' . $name . '" deleted.');
        }
        header('Location: /admin/packages.php');
        exit;
    }
}

$edit = null;
if (($_GET['action'] ?? '') === 'add') {
    $edit = ['name' => '', 'type' => 'Website', 'tagline' => '', 'price' => '', 'features' => [], 'popular' => false];
} elseif (($_GET['action'] ?? '') === 'edit' && isset($packages[(int) ($_GET['id'] ?? -1)])) {
    $edit = $packages[(int) $_GET['id']];
    $edit['id'] = (int) $_GET['id'];
}

admin_header('Packages & Pricing', 'packages');
admin_flash();
?>
<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>Packages (<?php echo count($packages); ?>)</h2>
        <a class="admin-btn admin-btn-sm" href="/admin/packages.php?action=add"><i class="fas fa-plus"></i>Add Package</a>
    </div>
    <p style="padding:0 1.5rem 1rem;color:#64748b;font-size:0.85rem;margin:0;">Shown in the homepage "Packages &amp; Pricing" section — websites, apps and platforms with prices.</p>
    <?php if (!$packages): ?>
        <div class="admin-empty">No packages yet. <a href="/admin/packages.php?action=add">Add the first one</a>.</div>
    <?php else: ?>
    <table class="admin-table">
        <thead><tr><th style="width:3rem;">#</th><th>Name</th><th>Type</th><th>Price</th><th>Features</th><th>Popular</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($packages as $i => $p): ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td><strong><?php echo e($p['name'] ?? ''); ?></strong><br><span style="font-size:0.78rem;color:#94a3b8;"><?php echo e(mb_strimwidth($p['tagline'] ?? '', 0, 50, '…')); ?></span></td>
                <td><span class="admin-badge"><?php echo e($p['type'] ?? ''); ?></span></td>
                <td><strong><?php echo e($p['price'] ?? ''); ?></strong></td>
                <td><?php echo count($p['features'] ?? []); ?></td>
                <td><?php echo !empty($p['popular']) ? '<span class="admin-badge admin-badge-on">Popular</span>' : '—'; ?></td>
                <td class="actions">
                    <a class="admin-btn admin-btn-sm admin-btn-secondary" href="/admin/packages.php?action=edit&id=<?php echo $i; ?>"><i class="fas fa-edit"></i>Edit</a>
                    <form method="post" action="/admin/packages.php" style="display:inline;" onsubmit="return confirm('Delete this package?');">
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
    <div class="admin-panel-head"><h2><?php echo isset($edit['id']) ? 'Edit Package' : 'New Package'; ?></h2></div>
    <div class="admin-panel-body">
        <form method="post" action="/admin/packages.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?php echo e(isset($edit['id']) ? (string) $edit['id'] : ''); ?>">
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">Name *</label>
                    <input class="admin-input" type="text" name="name" required value="<?php echo e($edit['name'] ?? ''); ?>">
                </div>
                <div class="admin-field">
                    <label class="admin-label">Type</label>
                    <select class="admin-select" name="type">
                        <?php foreach ($TYPES as $val => $lbl): ?>
                        <option value="<?php echo $val; ?>" <?php echo ($edit['type'] ?? 'Website') === $val ? 'selected' : ''; ?>><?php echo $lbl; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="admin-field">
                <label class="admin-label">Tagline</label>
                <input class="admin-input" type="text" name="tagline" value="<?php echo e($edit['tagline'] ?? ''); ?>">
            </div>
            <div class="admin-field" style="max-width:220px;">
                <label class="admin-label">Price *</label>
                <input class="admin-input" type="text" name="price" required value="<?php echo e($edit['price'] ?? ''); ?>" placeholder="$3,500 or Custom">
            </div>
            <div class="admin-field">
                <label class="admin-label">What's included (one per line)</label>
                <textarea class="admin-textarea" name="features" style="min-height:110px;"><?php echo e(implode("\n", $edit['features'] ?? [])); ?></textarea>
            </div>
            <div class="admin-field">
                <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.9rem;">
                    <input type="checkbox" name="popular" <?php echo !empty($edit['popular']) ? 'checked' : ''; ?>>
                    Mark as "Most Popular" (highlighted card)
                </label>
            </div>
            <button class="admin-btn" type="submit"><i class="fas fa-save"></i>Save Package</button>
            <a class="admin-btn admin-btn-secondary" href="/admin/packages.php">Cancel</a>
        </form>
    </div>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
