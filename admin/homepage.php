<?php
/**
 * Admin: Homepage content editor (hero copy, section headings, CTA band)
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/layout.php';
admin_require_login();
csrf_verify();

$defaults = default_homepage();

// key => [label, type]
$FIELDS = [
    'Hero' => [
        'hero_badge' => ['Badge text', 'text'],
        'hero_title' => ['Title (main)', 'text'],
        'hero_title_highlight' => ['Title highlight word', 'text'],
        'typewriter_words' => ['Typewriter words (one per line)', 'lines'],
        'hero_subtitle' => ['Subtitle', 'textarea'],
        'cta_primary_text' => ['Primary button text', 'text'],
        'cta_primary_link' => ['Primary button link', 'text'],
        'cta_secondary_text' => ['Secondary button text', 'text'],
        'cta_secondary_link' => ['Secondary button link', 'text'],
    ],
    'Sections' => [
        'services_kicker' => ['Services kicker', 'text'],
        'services_heading' => ['Services heading', 'text'],
        'services_sub' => ['Services subtitle', 'textarea'],
        'why_kicker' => ['Why-us kicker', 'text'],
        'why_heading' => ['Why-us heading', 'text'],
        'why_sub' => ['Why-us subtitle', 'textarea'],
        'projects_kicker' => ['Projects kicker', 'text'],
        'projects_heading' => ['Projects heading', 'text'],
        'projects_sub' => ['Projects subtitle', 'textarea'],
        'faq_kicker' => ['FAQ kicker', 'text'],
        'faq_heading' => ['FAQ heading', 'text'],
        'faq_sub' => ['FAQ subtitle', 'textarea'],
    ],
    'Call to Action Band' => [
        'cta_band_heading' => ['Heading', 'text'],
        'cta_band_sub' => ['Subtitle', 'textarea'],
    ],
];

if (($_GET['reset'] ?? '') === '1') {
    $file = SITE_DATA_PATH . '/homepage.json';
    if (file_exists($file)) {
        unlink($file);
    }
    admin_set_flash('success', 'Homepage content reset to built-in defaults.');
    header('Location: /admin/homepage.php');
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $data = [];
    foreach ($FIELDS as $group) {
        foreach ($group as $key => [$label, $type]) {
            $raw = $_POST[$key] ?? '';
            if ($type === 'lines') {
                $data[$key] = array_values(array_filter(array_map('trim', explode("\n", $raw)), 'strlen'));
            } else {
                $data[$key] = trim($raw);
            }
        }
    }
    if (save_json('homepage', $data)) {
        admin_set_flash('success', 'Homepage content saved. Changes are live.');
    } else {
        admin_set_flash('error', 'Could not write homepage.json. Check /data/site permissions.');
    }
    header('Location: /admin/homepage.php');
    exit;
}

$current = load_json('homepage', $defaults);

admin_header('Homepage Content', 'homepage');
admin_flash();
?>
<div class="admin-panel">
    <div class="admin-panel-head"><h2>Homepage Content</h2></div>
    <div class="admin-panel-body">
        <p style="margin-top:0;color:#64748b;font-size:0.88rem;">Controls the hero, section headings, and CTA band on the front page. Stored in <code>/data/site/homepage.json</code>.</p>
        <form method="post" action="/admin/homepage.php">
            <?php echo csrf_field(); ?>
            <?php foreach ($FIELDS as $groupName => $group): ?>
            <h3 style="font-size:0.85rem;text-transform:uppercase;letter-spacing:0.06em;color:#0891b2;margin:1.5rem 0 0.75rem;"><?php echo e($groupName); ?></h3>
            <?php foreach ($group as $key => [$label, $type]): ?>
                <div class="admin-field">
                    <label class="admin-label"><?php echo e($label); ?></label>
                    <?php if ($type === 'textarea'): ?>
                        <textarea class="admin-textarea" name="<?php echo e($key); ?>"><?php echo e($current[$key] ?? $defaults[$key] ?? ''); ?></textarea>
                    <?php elseif ($type === 'lines'): ?>
                        <?php $val = $current[$key] ?? $defaults[$key] ?? []; ?>
                        <textarea class="admin-textarea" name="<?php echo e($key); ?>" style="min-height:90px;"><?php echo e(is_array($val) ? implode("\n", $val) : $val); ?></textarea>
                    <?php else: ?>
                        <input class="admin-input" type="text" name="<?php echo e($key); ?>" value="<?php echo e((string) ($current[$key] ?? $defaults[$key] ?? '')); ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <?php endforeach; ?>
            <button class="admin-btn" type="submit" style="margin-top:0.5rem;"><i class="fas fa-save"></i>Save Homepage Content</button>
            <a class="admin-btn admin-btn-secondary" href="/admin/homepage.php?reset=1" onclick="return confirm('Reset homepage content to built-in defaults?');">Reset to Defaults</a>
        </form>
    </div>
</div>
<?php admin_footer(); ?>
