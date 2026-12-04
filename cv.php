<?php
/**
 * CV Builder - logged-in users create/edit/print a professional CV.
 * Data stored per-user in /data/cvs/<sha256(username)>.json
 */
require_once 'includes/config.php';
require_once 'includes/auth/functions.php';
require_once 'includes/cv.php';

requireLogin();

$user = getCurrentUser();
$username = $user['username'] ?? ($_SESSION['username'] ?? '');
$saved = cv_load($username);
$cv = array_replace_recursive(cv_template($user), $saved ?? []);

// ---------- Print / preview view ----------
if (($_GET['print'] ?? '') === '1') {
    $cvPrint = $cv;
    ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($cvPrint['full_name'] ?: 'CV'); ?> - CV</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', Arial, sans-serif; color: #1e293b; background: #f1f5f9; }
    .cv-sheet { max-width: 800px; margin: 24px auto; background: #fff; padding: 48px 56px; box-shadow: 0 10px 40px rgba(0,0,0,0.12); }
    .cv-head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 3px solid #0891b2; padding-bottom: 20px; margin-bottom: 24px; }
    .cv-head h1 { font-size: 32px; color: #0f172a; }
    .cv-head .title { color: #0891b2; font-size: 18px; font-weight: 600; margin-top: 4px; }
    .cv-contact { text-align: right; font-size: 13px; color: #475569; line-height: 1.8; }
    h2 { font-size: 15px; text-transform: uppercase; letter-spacing: 0.08em; color: #0891b2; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px; margin: 26px 0 14px; }
    .item { margin-bottom: 16px; }
    .item-head { display: flex; justify-content: space-between; }
    .item-title { font-weight: 700; font-size: 15px; }
    .item-sub { color: #475569; font-size: 14px; }
    .item-date { color: #64748b; font-size: 13px; white-space: nowrap; }
    .item-desc { color: #334155; font-size: 14px; line-height: 1.6; margin-top: 4px; white-space: pre-line; }
    .skills { display: flex; flex-wrap: wrap; gap: 8px; }
    .skill { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 999px; padding: 4px 14px; font-size: 13px; color: #334155; }
    .summary { font-size: 14px; line-height: 1.7; color: #334155; }
    .toolbar { max-width: 800px; margin: 16px auto 0; display: flex; gap: 10px; }
    .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
    .btn-primary { background: #0891b2; color: #fff; }
    .btn-ghost { background: #fff; color: #334155; border: 1px solid #cbd5e1; }
    @media print {
        body { background: #fff; }
        .cv-sheet { box-shadow: none; margin: 0; max-width: none; }
        .toolbar { display: none; }
    }
</style>
</head>
<body>
<div class="toolbar">
    <button class="btn btn-primary" onclick="window.print()"><i>🖨</i> Print / Save as PDF</button>
    <a class="btn btn-ghost" href="<?php echo url('cv.php'); ?>">← Back to editor</a>
</div>
<div class="cv-sheet">
    <div class="cv-head">
        <div>
            <h1><?php echo htmlspecialchars($cvPrint['full_name'] ?: 'Your Name'); ?></h1>
            <?php if (!empty($cvPrint['job_title'])): ?><div class="title"><?php echo htmlspecialchars($cvPrint['job_title']); ?></div><?php endif; ?>
        </div>
        <div class="cv-contact">
            <?php if (!empty($cvPrint['email'])): ?><div><?php echo htmlspecialchars($cvPrint['email']); ?></div><?php endif; ?>
            <?php if (!empty($cvPrint['phone'])): ?><div><?php echo htmlspecialchars($cvPrint['phone']); ?></div><?php endif; ?>
            <?php if (!empty($cvPrint['location'])): ?><div><?php echo htmlspecialchars($cvPrint['location']); ?></div><?php endif; ?>
            <?php if (!empty($cvPrint['website'])): ?><div><?php echo htmlspecialchars($cvPrint['website']); ?></div><?php endif; ?>
        </div>
    </div>

    <?php if (!empty($cvPrint['summary'])): ?>
    <h2>Summary</h2>
    <p class="summary"><?php echo nl2br(htmlspecialchars($cvPrint['summary'])); ?></p>
    <?php endif; ?>

    <?php if (!empty($cvPrint['skills'])): ?>
    <h2>Skills</h2>
    <div class="skills">
        <?php foreach ($cvPrint['skills'] as $skill): ?><span class="skill"><?php echo htmlspecialchars($skill); ?></span><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($cvPrint['experience'])): ?>
    <h2>Experience</h2>
    <?php foreach ($cvPrint['experience'] as $exp): ?>
    <div class="item">
        <div class="item-head">
            <div>
                <div class="item-title"><?php echo htmlspecialchars($exp['title'] ?? ''); ?></div>
                <div class="item-sub"><?php echo htmlspecialchars(implode(' · ', array_filter([$exp['company'] ?? '', $exp['location'] ?? '']))); ?></div>
            </div>
            <div class="item-date"><?php echo htmlspecialchars(trim(($exp['start'] ?? '') . ($exp['end'] ?? '' ? ' – ' . $exp['end'] : ''), ' –')); ?></div>
        </div>
        <?php if (!empty($exp['description'])): ?><div class="item-desc"><?php echo nl2br(htmlspecialchars($exp['description'])); ?></div><?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($cvPrint['education'])): ?>
    <h2>Education</h2>
    <?php foreach ($cvPrint['education'] as $edu): ?>
    <div class="item">
        <div class="item-head">
            <div>
                <div class="item-title"><?php echo htmlspecialchars($edu['degree'] ?? ''); ?></div>
                <div class="item-sub"><?php echo htmlspecialchars($edu['institution'] ?? ''); ?></div>
            </div>
            <div class="item-date"><?php echo htmlspecialchars($edu['year'] ?? ''); ?></div>
        </div>
        <?php if (!empty($edu['description'])): ?><div class="item-desc"><?php echo nl2br(htmlspecialchars($edu['description'])); ?></div><?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>
    <?php
    exit;
}

// ---------- Edit / save ----------
$message = '';
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $skills = array_values(array_filter(array_map('trim', preg_split('/[\n,]+/', (string) ($_POST['skills'] ?? ''))), 'strlen'));

        $expTitles = (array) ($_POST['exp_title'] ?? []);
        $experience = [];
        foreach ($expTitles as $i => $t) {
            $row = [
                'title' => trim((string) $t),
                'company' => trim((string) ($_POST['exp_company'][$i] ?? '')),
                'location' => trim((string) ($_POST['exp_location'][$i] ?? '')),
                'start' => trim((string) ($_POST['exp_start'][$i] ?? '')),
                'end' => trim((string) ($_POST['exp_end'][$i] ?? '')),
                'description' => trim((string) ($_POST['exp_desc'][$i] ?? '')),
            ];
            if (implode('', $row) !== '') {
                $experience[] = $row;
            }
        }

        $eduDegrees = (array) ($_POST['edu_degree'] ?? []);
        $education = [];
        foreach ($eduDegrees as $i => $d) {
            $row = [
                'degree' => trim((string) $d),
                'institution' => trim((string) ($_POST['edu_institution'][$i] ?? '')),
                'year' => trim((string) ($_POST['edu_year'][$i] ?? '')),
                'description' => trim((string) ($_POST['edu_desc'][$i] ?? '')),
            ];
            if (implode('', $row) !== '') {
                $education[] = $row;
            }
        }

        $data = [
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'job_title' => trim((string) ($_POST['job_title'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'location' => trim((string) ($_POST['location'] ?? '')),
            'website' => trim((string) ($_POST['website'] ?? '')),
            'summary' => trim((string) ($_POST['summary'] ?? '')),
            'skills' => $skills,
            'experience' => $experience,
            'education' => $education,
        ];

        if (cv_save($username, $data)) {
            $cv = $data;
            $message = 'Your CV has been saved.';
        } else {
            $error = 'Could not save your CV. Please try again.';
        }
    }
}

$pageTitle = 'CV Builder';
include 'includes/header/header.php';
?>

<section class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">CV Builder</h1>
                    <p class="text-gray-600 mt-1">Fill in your details, then print or save as PDF.</p>
                </div>
                <a href="<?php echo url('cv.php?print=1'); ?>" target="_blank" class="btn btn-primary">
                    <i class="fas fa-eye mr-2"></i>Preview / Print CV
                </a>
            </div>

            <?php if ($message): ?>
            <div class="alert alert-success mb-6"><i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="alert alert-error mb-6"><i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="" id="cv-form">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">

                <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Personal Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="form-label">Full name *</label>
                        <input type="text" name="full_name" class="form-input" required value="<?php echo htmlspecialchars($cv['full_name'] ?? ''); ?>">
                    </div>
                    <div>
                        <label class="form-label">Job title</label>
                        <input type="text" name="job_title" class="form-input" placeholder="e.g. Software Engineer" value="<?php echo htmlspecialchars($cv['job_title'] ?? ''); ?>">
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" value="<?php echo htmlspecialchars($cv['email'] ?? ''); ?>">
                    </div>
                    <div>
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-input" value="<?php echo htmlspecialchars($cv['phone'] ?? ''); ?>">
                    </div>
                    <div>
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-input" placeholder="City, Country" value="<?php echo htmlspecialchars($cv['location'] ?? ''); ?>">
                    </div>
                    <div>
                        <label class="form-label">Website / LinkedIn</label>
                        <input type="text" name="website" class="form-input" value="<?php echo htmlspecialchars($cv['website'] ?? ''); ?>">
                    </div>
                </div>

                <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Professional Summary</h2>
                <div class="mb-6">
                    <textarea name="summary" class="form-input" rows="4" placeholder="A short paragraph about who you are and what you do…"><?php echo htmlspecialchars($cv['summary'] ?? ''); ?></textarea>
                </div>

                <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Skills</h2>
                <div class="mb-6">
                    <textarea name="skills" class="form-input" rows="3" placeholder="One skill per line or comma-separated — e.g. PHP, MySQL, React"><?php echo htmlspecialchars(implode("\n", $cv['skills'] ?? [])); ?></textarea>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-900 border-b pb-2 flex-1">Experience</h2>
                    <button type="button" class="btn btn-outline text-sm" onclick="addRow('exp')"><i class="fas fa-plus mr-1"></i>Add</button>
                </div>
                <div id="exp-rows">
                    <?php foreach (($cv['experience'] ?? [[]]) as $exp): ?>
                    <div class="cv-row border border-gray-200 rounded-xl p-4 mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><label class="form-label">Job title</label><input type="text" name="exp_title[]" class="form-input" value="<?php echo htmlspecialchars($exp['title'] ?? ''); ?>"></div>
                            <div><label class="form-label">Company</label><input type="text" name="exp_company[]" class="form-input" value="<?php echo htmlspecialchars($exp['company'] ?? ''); ?>"></div>
                            <div><label class="form-label">Location</label><input type="text" name="exp_location[]" class="form-input" value="<?php echo htmlspecialchars($exp['location'] ?? ''); ?>"></div>
                            <div class="grid grid-cols-2 gap-2">
                                <div><label class="form-label">Start</label><input type="text" name="exp_start[]" class="form-input" placeholder="Jan 2020" value="<?php echo htmlspecialchars($exp['start'] ?? ''); ?>"></div>
                                <div><label class="form-label">End</label><input type="text" name="exp_end[]" class="form-input" placeholder="Present" value="<?php echo htmlspecialchars($exp['end'] ?? ''); ?>"></div>
                            </div>
                        </div>
                        <div class="mt-3"><label class="form-label">Description / achievements</label><textarea name="exp_desc[]" class="form-input" rows="2"><?php echo htmlspecialchars($exp['description'] ?? ''); ?></textarea></div>
                        <button type="button" class="btn btn-outline text-sm mt-3 text-red-600" onclick="this.closest('.cv-row').remove()"><i class="fas fa-trash mr-1"></i>Remove</button>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex items-center justify-between mb-4 mt-8">
                    <h2 class="text-xl font-bold text-gray-900 border-b pb-2 flex-1">Education</h2>
                    <button type="button" class="btn btn-outline text-sm" onclick="addRow('edu')"><i class="fas fa-plus mr-1"></i>Add</button>
                </div>
                <div id="edu-rows">
                    <?php foreach (($cv['education'] ?? [[]]) as $edu): ?>
                    <div class="cv-row border border-gray-200 rounded-xl p-4 mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><label class="form-label">Degree / Certificate</label><input type="text" name="edu_degree[]" class="form-input" value="<?php echo htmlspecialchars($edu['degree'] ?? ''); ?>"></div>
                            <div><label class="form-label">Institution</label><input type="text" name="edu_institution[]" class="form-input" value="<?php echo htmlspecialchars($edu['institution'] ?? ''); ?>"></div>
                            <div><label class="form-label">Year / Period</label><input type="text" name="edu_year[]" class="form-input" value="<?php echo htmlspecialchars($edu['year'] ?? ''); ?>"></div>
                        </div>
                        <div class="mt-3"><label class="form-label">Notes</label><textarea name="edu_desc[]" class="form-input" rows="2"><?php echo htmlspecialchars($edu['description'] ?? ''); ?></textarea></div>
                        <button type="button" class="btn btn-outline text-sm mt-3 text-red-600" onclick="this.closest('.cv-row').remove()"><i class="fas fa-trash mr-1"></i>Remove</button>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex gap-3 mt-8">
                    <button type="submit" class="btn btn-primary px-8 py-3"><i class="fas fa-save mr-2"></i>Save CV</button>
                    <a href="<?php echo url('dashboard.php'); ?>" class="btn btn-outline px-8 py-3">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
function addRow(type) {
    const container = document.getElementById(type + '-rows');
    const row = document.createElement('div');
    row.className = 'cv-row border border-gray-200 rounded-xl p-4 mb-4';
    if (type === 'exp') {
        row.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><label class="form-label">Job title</label><input type="text" name="exp_title[]" class="form-input"></div>
                <div><label class="form-label">Company</label><input type="text" name="exp_company[]" class="form-input"></div>
                <div><label class="form-label">Location</label><input type="text" name="exp_location[]" class="form-input"></div>
                <div class="grid grid-cols-2 gap-2">
                    <div><label class="form-label">Start</label><input type="text" name="exp_start[]" class="form-input" placeholder="Jan 2020"></div>
                    <div><label class="form-label">End</label><input type="text" name="exp_end[]" class="form-input" placeholder="Present"></div>
                </div>
            </div>
            <div class="mt-3"><label class="form-label">Description / achievements</label><textarea name="exp_desc[]" class="form-input" rows="2"></textarea></div>
            <button type="button" class="btn btn-outline text-sm mt-3 text-red-600" onclick="this.closest('.cv-row').remove()"><i class="fas fa-trash mr-1"></i>Remove</button>`;
    } else {
        row.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><label class="form-label">Degree / Certificate</label><input type="text" name="edu_degree[]" class="form-input"></div>
                <div><label class="form-label">Institution</label><input type="text" name="edu_institution[]" class="form-input"></div>
                <div><label class="form-label">Year / Period</label><input type="text" name="edu_year[]" class="form-input"></div>
            </div>
            <div class="mt-3"><label class="form-label">Notes</label><textarea name="edu_desc[]" class="form-input" rows="2"></textarea></div>
            <button type="button" class="btn btn-outline text-sm mt-3 text-red-600" onclick="this.closest('.cv-row').remove()"><i class="fas fa-trash mr-1"></i>Remove</button>`;
    }
    container.appendChild(row);
}
</script>

<?php include 'includes/footer/footer.php'; ?>
