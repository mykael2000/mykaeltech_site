<?php
/**
 * Admin: Projects / previous works CRUD
 * Feeds portfolio.php and the homepage "Featured Projects" section.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

$projects = load_collection('projects', default_projects());
$CATEGORIES = ['web' => 'Web', 'mobile' => 'Mobile', 'fintech' => 'Fintech', 'cloud' => 'Cloud', 'design' => 'Design', 'other' => 'Other'];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = ($_POST['id'] ?? '') !== '' ? (int) $_POST['id'] : null;
        $category = in_array($_POST['category'] ?? '', array_keys($CATEGORIES), true) ? $_POST['category'] : 'web';
        $item = [
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'tech_stack' => array_values(array_filter(array_map('trim', explode("\n", $_POST['tech_stack'] ?? '')), 'strlen')),
            'category' => $category,
            'github_url' => trim($_POST['github_url'] ?? ''),
            'demo_url' => trim($_POST['demo_url'] ?? ''),
            'image' => trim($_POST['image'] ?? ''),
            'stars' => max(0, (int) ($_POST['stars'] ?? 0)),
            'forks' => max(0, (int) ($_POST['forks'] ?? 0)),
            'featured' => isset($_POST['featured']) ? true : false,
        ];
        if ($item['name'] === '') {
            admin_set_flash('error', 'Project name is required.');
        } else {
            if ($id !== null && isset($projects[$id])) {
                $projects[$id] = $item;
                admin_set_flash('success', 'Project updated.');
            } else {
                $projects[] = $item;
                admin_set_flash('success', 'Project created.');
            }
            save_collection('projects', $projects);
        }
        header('Location: /admin/projects.php');
        exit;
    }
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? -1);
        if (isset($projects[$id])) {
            $name = $projects[$id]['name'] ?? '';
            array_splice($projects, $id, 1);
            save_collection('projects', $projects);
            admin_set_flash('success', 'Project "' . $name . '" deleted.');
        }
        header('Location: /admin/projects.php');
        exit;
    }
}

$edit = null;
if (($_GET['action'] ?? '') === 'add') {
    $edit = ['name' => '', 'description' => '', 'tech_stack' => [], 'category' => 'web', 'github_url' => '', 'demo_url' => '', 'image' => '', 'stars' => 0, 'forks' => 0, 'featured' => false];
} elseif (($_GET['action'] ?? '') === 'edit' && isset($projects[(int) ($_GET['id'] ?? -1)])) {
    $edit = $projects[(int) $_GET['id']];
    $edit['id'] = (int) $_GET['id'];
}

admin_header('Projects / Works', 'projects');
admin_flash();
?>
<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>All Projects (<?php echo count($projects); ?>)</h2>
        <a class="admin-btn admin-btn-sm" href="/admin/projects.php?action=add"><i class="fas fa-plus"></i>Add Project</a>
    </div>
    <?php if (!$projects): ?>
        <div class="admin-empty">No projects yet. <a href="/admin/projects.php?action=add">Add the first one</a>.</div>
    <?php else: ?>
    <table class="admin-table">
        <thead><tr><th style="width:3rem;">#</th><th>Name</th><th>Category</th><th>Tech</th><th>Featured</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($projects as $i => $p): ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td><strong><?php echo e($p['name'] ?? ''); ?></strong></td>
                <td><span class="admin-badge"><?php echo e($CATEGORIES[$p['category'] ?? 'web'] ?? ucfirst($p['category'] ?? '')); ?></span></td>
                <td><?php echo count($p['tech_stack'] ?? []); ?></td>
                <td><?php echo !empty($p['featured']) ? '<span class="admin-badge admin-badge-on">Yes</span>' : '—'; ?></td>
                <td class="actions">
                    <a class="admin-btn admin-btn-sm admin-btn-secondary" href="/admin/projects.php?action=edit&id=<?php echo $i; ?>"><i class="fas fa-edit"></i>Edit</a>
                    <form method="post" action="/admin/projects.php" style="display:inline;" onsubmit="return confirm('Delete this project?');">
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
    <div class="admin-panel-head"><h2><?php echo isset($edit['id']) ? 'Edit Project' : 'New Project'; ?></h2></div>
    <div class="admin-panel-body">
        <form method="post" action="/admin/projects.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?php echo e(isset($edit['id']) ? (string) $edit['id'] : ''); ?>">
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">Name *</label>
                    <input class="admin-input" type="text" name="name" required value="<?php echo e($edit['name'] ?? ''); ?>">
                </div>
                <div class="admin-field">
                    <label class="admin-label">Category</label>
                    <select class="admin-select" name="category">
                        <?php foreach ($CATEGORIES as $val => $lbl): ?>
                        <option value="<?php echo $val; ?>" <?php echo ($edit['category'] ?? 'web') === $val ? 'selected' : ''; ?>><?php echo $lbl; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="admin-field">
                <label class="admin-label">Description</label>
                <textarea class="admin-textarea" name="description"><?php echo e($edit['description'] ?? ''); ?></textarea>
            </div>
            <div class="admin-field">
                <label class="admin-label">Tech stack (one per line)</label>
                <textarea class="admin-textarea" name="tech_stack" style="min-height:90px;"><?php echo e(implode("\n", $edit['tech_stack'] ?? [])); ?></textarea>
            </div>
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">GitHub URL</label>
                    <input class="admin-input" type="text" name="github_url" value="<?php echo e($edit['github_url'] ?? ''); ?>" placeholder="# or https://…">
                </div>
                <div class="admin-field">
                    <label class="admin-label">Demo URL</label>
                    <input class="admin-input" type="text" name="demo_url" value="<?php echo e($edit['demo_url'] ?? ''); ?>" placeholder="# or https://…">
                </div>
            </div>
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">Image path/URL</label>
                    <input class="admin-input" type="text" name="image" value="<?php echo e($edit['image'] ?? ''); ?>" placeholder="/public/images/work.jpg">
                </div>
                <div class="admin-field-row" style="gap:0.75rem;">
                    <div class="admin-field" style="margin-bottom:0;">
                        <label class="admin-label">Stars</label>
                        <input class="admin-input" type="number" name="stars" min="0" value="<?php echo (int) ($edit['stars'] ?? 0); ?>">
                    </div>
                    <div class="admin-field" style="margin-bottom:0;">
                        <label class="admin-label">Forks</label>
                        <input class="admin-input" type="number" name="forks" min="0" value="<?php echo (int) ($edit['forks'] ?? 0); ?>">
                    </div>
                </div>
            </div>
            <div class="admin-field">
                <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.9rem;">
                    <input type="checkbox" name="featured" <?php echo !empty($edit['featured']) ? 'checked' : ''; ?>>
                    Featured — show in the homepage "Featured Projects" section
                </label>
            </div>
            <button class="admin-btn" type="submit"><i class="fas fa-save"></i>Save Project</button>
            <a class="admin-btn admin-btn-secondary" href="/admin/projects.php">Cancel</a>
        </form>
    </div>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
