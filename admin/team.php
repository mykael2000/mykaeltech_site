<?php
/**
 * Admin: Team members CRUD
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

$team = load_collection('team', default_team());

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = ($_POST['id'] ?? '') !== '' ? (int) $_POST['id'] : null;
        $item = [
            'name' => trim($_POST['name'] ?? ''),
            'role' => trim($_POST['role'] ?? ''),
            'bio' => trim($_POST['bio'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'github' => trim($_POST['github'] ?? '#'),
            'linkedin' => trim($_POST['linkedin'] ?? '#'),
            'image_placeholder' => trim($_POST['image_placeholder'] ?? ''),
            'skills' => array_values(array_filter(array_map('trim', explode("\n", $_POST['skills'] ?? '')), 'strlen')),
            'is_ceo' => isset($_POST['is_ceo']) ? true : false,
        ];
        if ($item['name'] === '') {
            admin_set_flash('error', 'Member name is required.');
        } else {
            if ($id !== null && isset($team[$id])) {
                $team[$id] = $item;
                admin_set_flash('success', 'Team member updated.');
            } else {
                $team[] = $item;
                admin_set_flash('success', 'Team member added.');
            }
            save_collection('team', $team);
        }
        header('Location: /admin/team.php');
        exit;
    }
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? -1);
        if (isset($team[$id])) {
            $name = $team[$id]['name'] ?? '';
            $wasCeo = !empty($team[$id]['is_ceo']);
            array_splice($team, $id, 1);
            if ($wasCeo && $team) {
                // Keep exactly one CEO flag if we just removed one
                foreach ($team as &$m) { $m['is_ceo'] = false; }
                unset($m);
                $team[0]['is_ceo'] = true;
            }
            save_collection('team', $team);
            admin_set_flash('success', 'Team member "' . $name . '" deleted.');
        }
        header('Location: /admin/team.php');
        exit;
    }
}

$edit = null;
if (($_GET['action'] ?? '') === 'add') {
    $edit = ['name' => '', 'role' => '', 'bio' => '', 'email' => '', 'github' => '#', 'linkedin' => '#', 'image_placeholder' => '', 'skills' => [], 'is_ceo' => false];
} elseif (($_GET['action'] ?? '') === 'edit' && isset($team[(int) ($_GET['id'] ?? -1)])) {
    $edit = $team[(int) $_GET['id']];
    $edit['id'] = (int) $_GET['id'];
}

admin_header('Team', 'team');
admin_flash();
?>
<div class="admin-panel">
    <div class="admin-panel-head">
        <h2>Team Members (<?php echo count($team); ?>)</h2>
        <a class="admin-btn admin-btn-sm" href="/admin/team.php?action=add"><i class="fas fa-plus"></i>Add Member</a>
    </div>
    <table class="admin-table">
        <thead><tr><th style="width:3rem;">#</th><th>Avatar</th><th>Name</th><th>Role</th><th>Email</th><th>Skills</th><th class="actions">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($team as $i => $m): ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td style="font-weight:700;"><?php echo e($m['image_placeholder'] ?? '?'); ?><?php if (!empty($m['is_ceo'])): ?> <span class="admin-badge admin-badge-on">CEO</span><?php endif; ?></td>
                <td><strong><?php echo e($m['name'] ?? ''); ?></strong></td>
                <td><?php echo e($m['role'] ?? ''); ?></td>
                <td><?php echo e($m['email'] ?? '—'); ?></td>
                <td><?php echo count($m['skills'] ?? []); ?></td>
                <td class="actions">
                    <a class="admin-btn admin-btn-sm admin-btn-secondary" href="/admin/team.php?action=edit&id=<?php echo $i; ?>"><i class="fas fa-edit"></i>Edit</a>
                    <form method="post" action="/admin/team.php" style="display:inline;" onsubmit="return confirm('Delete this team member?');">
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
</div>

<?php if ($edit !== null): ?>
<div class="admin-panel">
    <div class="admin-panel-head"><h2><?php echo isset($edit['id']) ? 'Edit Team Member' : 'New Team Member'; ?></h2></div>
    <div class="admin-panel-body">
        <form method="post" action="/admin/team.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?php echo e(isset($edit['id']) ? (string) $edit['id'] : ''); ?>">
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">Name *</label>
                    <input class="admin-input" type="text" name="name" required value="<?php echo e($edit['name'] ?? ''); ?>">
                </div>
                <div class="admin-field">
                    <label class="admin-label">Role</label>
                    <input class="admin-input" type="text" name="role" value="<?php echo e($edit['role'] ?? ''); ?>">
                </div>
            </div>
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">Email</label>
                    <input class="admin-input" type="email" name="email" value="<?php echo e($edit['email'] ?? ''); ?>">
                </div>
                <div class="admin-field">
                    <label class="admin-label">Avatar initials</label>
                    <input class="admin-input" type="text" name="image_placeholder" value="<?php echo e($edit['image_placeholder'] ?? ''); ?>" placeholder="SJ" maxlength="4">
                </div>
            </div>
            <div class="admin-field">
                <label class="admin-label">Bio</label>
                <textarea class="admin-textarea" name="bio"><?php echo e($edit['bio'] ?? ''); ?></textarea>
            </div>
            <div class="admin-field-row">
                <div class="admin-field">
                    <label class="admin-label">GitHub URL</label>
                    <input class="admin-input" type="text" name="github" value="<?php echo e($edit['github'] ?? '#'); ?>">
                </div>
                <div class="admin-field">
                    <label class="admin-label">LinkedIn URL</label>
                    <input class="admin-input" type="text" name="linkedin" value="<?php echo e($edit['linkedin'] ?? '#'); ?>">
                </div>
            </div>
            <div class="admin-field">
                <label class="admin-label">Skills (one per line)</label>
                <textarea class="admin-textarea" name="skills" style="min-height:90px;"><?php echo e(implode("\n", $edit['skills'] ?? [])); ?></textarea>
            </div>
            <div class="admin-field">
                <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.9rem;">
                    <input type="checkbox" name="is_ceo" <?php echo !empty($edit['is_ceo']) ? 'checked' : ''; ?>>
                    This member is the CEO / gets the spotlight section
                </label>
            </div>
            <button class="admin-btn" type="submit"><i class="fas fa-save"></i>Save Member</button>
            <a class="admin-btn admin-btn-secondary" href="/admin/team.php">Cancel</a>
        </form>
    </div>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
