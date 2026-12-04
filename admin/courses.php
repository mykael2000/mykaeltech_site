<?php
/**
 * Admin: Courses catalogue CRUD
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

$courses = load_collection('courses', default_courses());

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = ($_POST['id'] ?? '') !== '' ? (int) $_POST['id'] : null;
        $item = [
            'title' => trim($_POST['title'] ?? ''),
            'category' => trim($_POST['category'] ?? ''),
            'level' => in_array($_POST['level'] ?? '', ['Beginner', 'Intermediate', 'Advanced'], true) ? $_POST['level'] : 'Beginner',
            'duration' => trim($_POST['duration'] ?? ''),
            'price' => trim($_POST['price'] ?? ''),
            'icon' => trim($_POST['icon'] ?? '📚'),
            'description' => trim($_POST['description'] ?? ''),
            'features' => array_values(array_filter(array_map('trim', explode("\n", $_POST['features'] ?? '')), 'strlen')),
            'featured' => isset($_POST['featured']) ? true : false,
        ];
        if ($item['title'] === '') {
            admin_set_flash('error', 'Course title is required.');
        } else {
            if ($id !== null && isset($courses[$id])) {
                $courses[$id] = $item;
                admin_set_flash('success', 'Course updated.');
            } else {
                $courses[] = $item;
                admin_set_flash('success', 'Course created.');
            }
            save_collection('courses', $courses);
        }
        header('Location: /admin/courses.php');
        exit;
    }
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? -1);
        if (isset($courses[$id])) {
            $title = $courses[$id]['title'] ?? '';
            array_splice($courses, $id, 1);
            save_collection('courses', $courses);
            admin_set_flash('success', 'Course "' . $title . '" deleted.');
        }
        header('Location: /admin/courses.php');
        exit;
    }
}

$edit = null;
if (($_GET['action'] ?? '') === 'add') {
    $edit = ['title' => '', 'category' => '', 'level' => 'Beginner', 'duration' => '', 'price' => '', 'icon' => '📚', 'description' => '', 'features' => [], 'featured' => false];
} elseif (($_GET['action'] ?? '') === 'edit' && isset($courses[(int) ($_GET['id'] ?? -1)])) {
    $edit = $courses[(int) $_GET['id']];
    $edit['id'] = (int) $_GET['id'];
}

admin_header('Courses', 'courses');
admin_flash();
?>
<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>Courses (<?php echo count($courses); ?>)</h2>
        <a class="admin-btn admin-btn-sm" href="/admin/courses.php?action=add"><i class="fas fa-plus"></i>Add Course</a>
    </div>
    <?php if (!$courses): ?>
        <div class="admin-empty">No courses yet. <a href="/admin/courses.php?action=add">Add the first one</a>.</div>
    <?php else: ?>
    <table class="admin-table">
        <thead><tr><th style="width:3rem;">#</th><th>Icon</th><th>Title</th><th>Category</th><th>Level</th><th>Duration</th><th>Price</th><th>Featured</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($courses as $i => $c): ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td style="font-size:1.3rem;"><?php echo e($c['icon'] ?? '📚'); ?></td>
                <td><strong><?php echo e($c['title'] ?? ''); ?></strong></td>
                <td><?php echo e($c['category'] ?? '—'); ?></td>
                <td><span class="admin-badge"><?php echo e($c['level'] ?? 'Beginner'); ?></span></td>
                <td><?php echo e($c['duration'] ?? '—'); ?></td>
                <td><?php echo e($c['price'] ?? '—'); ?></td>
                <td><?php echo !empty($c['featured']) ? '<span class="admin-badge admin-badge-on">Yes</span>' : '—'; ?></td>
                <td class="actions">
                    <a class="admin-btn admin-btn-sm admin-btn-secondary" href="/admin/courses.php?action=edit&id=<?php echo $i; ?>"><i class="fas fa-edit"></i>Edit</a>
                    <form method="post" action="/admin/courses.php" style="display:inline;" onsubmit="return confirm('Delete this course?');">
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
    <div class="admin-panel-head"><h2><?php echo isset($edit['id']) ? 'Edit Course' : 'New Course'; ?></h2></div>
    <div class="admin-panel-body">
        <form method="post" action="/admin/courses.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?php echo e(isset($edit['id']) ? (string) $edit['id'] : ''); ?>">
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">Title *</label>
                    <input class="admin-input" type="text" name="title" required value="<?php echo e($edit['title'] ?? ''); ?>">
                </div>
                <div class="admin-field">
                    <label class="admin-label">Icon (emoji)</label>
                    <input class="admin-input" type="text" name="icon" value="<?php echo e($edit['icon'] ?? '📚'); ?>">
                </div>
            </div>
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">Category</label>
                    <input class="admin-input" type="text" name="category" value="<?php echo e($edit['category'] ?? ''); ?>" placeholder="Web Development">
                </div>
                <div class="admin-field">
                    <label class="admin-label">Level</label>
                    <select class="admin-select" name="level">
                        <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $lvl): ?>
                        <option value="<?php echo $lvl; ?>" <?php echo ($edit['level'] ?? 'Beginner') === $lvl ? 'selected' : ''; ?>><?php echo $lvl; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">Duration</label>
                    <input class="admin-input" type="text" name="duration" value="<?php echo e($edit['duration'] ?? ''); ?>" placeholder="6 weeks">
                </div>
                <div class="admin-field">
                    <label class="admin-label">Price</label>
                    <input class="admin-input" type="text" name="price" value="<?php echo e($edit['price'] ?? ''); ?>" placeholder="$49 or Free">
                </div>
            </div>
            <div class="admin-field">
                <label class="admin-label">Description</label>
                <textarea class="admin-textarea" name="description"><?php echo e($edit['description'] ?? ''); ?></textarea>
            </div>
            <div class="admin-field">
                <label class="admin-label">What you'll learn (one per line)</label>
                <textarea class="admin-textarea" name="features" style="min-height:90px;"><?php echo e(implode("\n", $edit['features'] ?? [])); ?></textarea>
            </div>
            <div class="admin-field">
                <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.9rem;">
                    <input type="checkbox" name="featured" <?php echo !empty($edit['featured']) ? 'checked' : ''; ?>>
                    Featured course (highlighted on the homepage)
                </label>
            </div>
            <button class="admin-btn" type="submit"><i class="fas fa-save"></i>Save Course</button>
            <a class="admin-btn admin-btn-secondary" href="/admin/courses.php">Cancel</a>
        </form>
    </div>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
