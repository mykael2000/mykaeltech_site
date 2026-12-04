<?php
/**
 * User Profile - edit name, email, and password.
 */
require_once 'includes/config.php';
require_once 'includes/auth/functions.php';

requireLogin();

$user = getCurrentUser();
$username = $user['username'] ?? ($_SESSION['username'] ?? '');
$error = '';
$success = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    $fullName = sanitizeInput($_POST['full_name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $currentPassword = (string) ($_POST['current_password'] ?? '');
    $newPassword = (string) ($_POST['new_password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if (!verifyCsrfToken($csrfToken)) {
        $error = 'Invalid security token. Please try again.';
    } elseif (!validateEmail($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Email must be unique across other users
        $emailTaken = false;
        foreach (getAllUsers() as $other) {
            if (($other['username'] ?? '') !== $username && strtolower($other['email'] ?? '') === strtolower($email)) {
                $emailTaken = true;
                break;
            }
        }
        if ($emailTaken) {
            $error = 'That email address is already registered to another account.';
        } else {
            $wantsPasswordChange = $newPassword !== '' || $confirmPassword !== '';

            if ($wantsPasswordChange) {
                if (!verifyPassword($currentPassword, $user['password'] ?? '')) {
                    $error = 'Your current password is incorrect.';
                } elseif (strlen($newPassword) < 6) {
                    $error = 'New password must be at least 6 characters long.';
                } elseif ($newPassword !== $confirmPassword) {
                    $error = 'New passwords do not match.';
                }
            }

            if ($error === '') {
                $user['full_name'] = $fullName;
                $user['email'] = $email;
                if ($wantsPasswordChange) {
                    $user['password'] = hashPassword($newPassword);
                }

                if (updateUserData($username, $user)) {
                    $_SESSION['email'] = $email;
                    $_SESSION['full_name'] = $fullName;
                    $success = 'Profile updated successfully.';
                    // Refresh local copy
                    $user = getUserData($username);
                } else {
                    $error = 'Could not save your profile. Please try again.';
                }
            }
        }
    }
}

$pageTitle = 'My Profile';
include 'includes/header/header.php';
?>

<section class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-12">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-full mb-4">
                    <i class="fas fa-user-edit text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Profile</h1>
                <p class="text-gray-600">Update your account details — username <strong>@<?php echo htmlspecialchars($username); ?></strong> cannot be changed</p>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-error mb-6"><i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
            <div class="alert alert-success mb-6"><i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="" data-validate>
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">

                <h2 class="text-lg font-bold text-gray-900 mb-4">Account Details</h2>
                <div class="mb-4">
                    <label class="form-label"><i class="fas fa-at mr-2"></i>Username</label>
                    <input type="text" class="form-input bg-gray-100" value="@<?php echo htmlspecialchars($username); ?>" disabled>
                </div>
                <div class="mb-4">
                    <label class="form-label"><i class="fas fa-user mr-2"></i>Full Name</label>
                    <input type="text" name="full_name" class="form-input" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>">
                </div>
                <div class="mb-6">
                    <label class="form-label"><i class="fas fa-envelope mr-2"></i>Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" required class="form-input" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
                </div>

                <h2 class="text-lg font-bold text-gray-900 mb-4 border-t border-gray-200 pt-6">Change Password <span class="text-sm font-normal text-gray-500">(optional)</span></h2>
                <div class="mb-4">
                    <label class="form-label"><i class="fas fa-lock mr-2"></i>Current Password</label>
                    <input type="password" name="current_password" class="form-input" placeholder="Required only if changing password" autocomplete="current-password">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="form-label"><i class="fas fa-key mr-2"></i>New Password</label>
                        <input type="password" name="new_password" class="form-input" placeholder="Min. 6 characters" autocomplete="new-password">
                    </div>
                    <div>
                        <label class="form-label"><i class="fas fa-check mr-2"></i>Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-input" placeholder="Repeat new password" autocomplete="new-password">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full py-3 text-lg">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="<?php echo url('dashboard.php'); ?>" class="text-gray-500 hover:text-gray-700 text-sm">
                    <i class="fas fa-arrow-left mr-1"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer/footer.php'; ?>
