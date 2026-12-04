<?php
/**
 * Newsletter signup endpoint.
 * POST: email, name (optional), action (subscribe|unsubscribe), redirect (optional local path)
 * Redirects back with ?newsletter=added|updated|removed|invalid|error
 */
require_once 'includes/config.php';
require_once 'includes/newsletter.php';

$redirect = $_POST['redirect'] ?? 'index.php';
// Only allow local relative redirects (no open redirects)
if (!is_string($redirect) || $redirect === '' || strpos($redirect, '//') !== false || preg_match('#^[a-z][a-z0-9+.-]*:#i', $redirect)) {
    $redirect = 'index.php';
}
$redirect = preg_replace('/[?#].*$/', '', $redirect);

$status = 'error';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $name = trim((string) ($_POST['name'] ?? ''));
    $action = ($_POST['action'] ?? 'subscribe') === 'unsubscribe' ? 'unsubscribe' : 'subscribe';

    if ($action === 'subscribe') {
        $result = newsletter_subscribe($email, $name);
        $status = in_array($result, ['added', 'updated'], true) ? $result : 'invalid';
    } else {
        if (newsletter_remove($email)) {
            $status = 'removed';
        } else {
            $status = 'invalid';
        }
    }
}

$sep = strpos($redirect, '.php') !== false ? '?' : '';
header('Location: ' . $redirect . $sep . 'newsletter=' . urlencode($status));
exit;
