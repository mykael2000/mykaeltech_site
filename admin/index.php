<?php
/**
 * Admin Dashboard
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();

$counts = [
    'Homepage' => ['icon' => 'fa-home', 'value' => 'Edit', 'link' => '/admin/homepage.php'],
    'Banners' => ['icon' => 'fa-bullhorn', 'value' => count(load_collection('banners', $GLOBALS['banners'])), 'link' => '/admin/banners.php'],
    'FAQs' => ['icon' => 'fa-circle-question', 'value' => count(load_collection('faqs', $GLOBALS['faqs'])), 'link' => '/admin/faqs.php'],
    'Services' => ['icon' => 'fa-cogs', 'value' => count(load_collection('services', $GLOBALS['services'])), 'link' => '/admin/services.php'],
    'Projects' => ['icon' => 'fa-briefcase', 'value' => count(load_collection('projects', $GLOBALS['projects'])), 'link' => '/admin/projects.php'],
    'Packages' => ['icon' => 'fa-tags', 'value' => count(load_collection('packages', $GLOBALS['packages'])), 'link' => '/admin/packages.php'],
    'Courses' => ['icon' => 'fa-graduation-cap', 'value' => count(load_collection('courses', $GLOBALS['courses'])), 'link' => '/admin/courses.php'],
    'Team' => ['icon' => 'fa-users', 'value' => count(load_collection('team', $GLOBALS['team'])), 'link' => '/admin/team.php'],
    'Requests' => ['icon' => 'fa-inbox', 'value' => count(requests_all_safe()), 'link' => '/admin/requests.php'],
    'Users' => ['icon' => 'fa-user-group', 'value' => count(getAllUsersSafe()), 'link' => '/admin/users.php'],
    'Newsletter' => ['icon' => 'fa-envelope-open-text', 'value' => count(newsletter_all_safe()), 'link' => '/admin/newsletter.php'],
];

admin_header('Dashboard', 'dashboard');
?>
<p style="margin-top:0;color:#64748b;">Welcome back, <strong><?php echo e($_SESSION['admin_user'] ?? 'admin'); ?></strong>. Manage the public site content below.</p>

<div class="admin-stat-grid">
    <?php foreach ($counts as $label => $c): ?>
    <a href="<?php echo $c['link']; ?>" class="admin-stat" style="text-decoration:none;color:inherit;">
        <span class="admin-stat-icon"><i class="fas <?php echo $c['icon']; ?>"></i></span>
        <span>
            <span class="admin-stat-value"><?php echo $c['value']; ?></span>
            <span class="admin-stat-label" style="display:block;"><?php echo e($label); ?></span>
        </span>
    </a>
    <?php endforeach; ?>
</div>

<div class="admin-panel">
    <div class="admin-panel-head"><h2>Quick Actions</h2></div>
    <div class="admin-panel-body" style="display:flex;gap:0.75rem;flex-wrap:wrap;">
        <a class="admin-btn" href="/admin/banners.php?action=add"><i class="fas fa-plus"></i>New Banner</a>
        <a class="admin-btn admin-btn-secondary" href="/admin/faqs.php?action=add"><i class="fas fa-plus"></i>New FAQ</a>
        <a class="admin-btn admin-btn-secondary" href="/admin/projects.php?action=add"><i class="fas fa-plus"></i>New Project</a>
        <a class="admin-btn admin-btn-secondary" href="/admin/packages.php?action=add"><i class="fas fa-plus"></i>New Package</a>
        <a class="admin-btn admin-btn-secondary" href="/admin/courses.php?action=add"><i class="fas fa-plus"></i>New Course</a>
        <a class="admin-btn admin-btn-secondary" href="/admin/requests.php"><i class="fas fa-inbox"></i>View Requests</a>
        <a class="admin-btn admin-btn-secondary" href="/admin/team.php?action=add"><i class="fas fa-plus"></i>Add Team Member</a>
        <a class="admin-btn admin-btn-secondary" href="/admin/notifications.php"><i class="fas fa-bell"></i>Send Notification</a>
        <a class="admin-btn admin-btn-secondary" href="/admin/newsletter.php"><i class="fas fa-envelope-open-text"></i>Newsletter</a>
        <a class="admin-btn admin-btn-secondary" href="/admin/settings.php"><i class="fas fa-sliders"></i>Edit Site Settings</a>
        <a class="admin-btn admin-btn-secondary" href="/index.php" target="_blank"><i class="fas fa-external-link-alt"></i>View Live Site</a>
    </div>
</div>

<div class="admin-panel">
    <div class="admin-panel-head"><h2>How content flows</h2></div>
    <div class="admin-panel-body" style="color:#475569;font-size:0.92rem;line-height:1.7;">
        <p style="margin-top:0;">Everything you edit here is saved as JSON files inside <code>/data/site/</code> and instantly appears on the public pages. Newsletter subscribers live in <code>/data/newsletter_subscribers.json</code>, user notifications in <code>/data/notifications.json</code>, and CVs in <code>/data/cvs/</code>.</p>
        <p style="margin-bottom:0;">Site-wide details — name, email, phone, address, CEO bio — live under <a href="/admin/settings.php">Site Settings</a>.</p>
    </div>
</div>
<?php admin_footer(); ?>
