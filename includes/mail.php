<?php
/**
 * Mail helper - sends HTML email via PHP mail().
 * Falls back to logging when no MTA is configured so nothing is lost.
 */

require_once __DIR__ . '/config.php';

/**
 * Build an absolute site URL for use inside emails.
 */
function site_absolute_url(string $path = ''): string {
    $base = rtrim(SITE_URL, '/');
    if ($base === '' || strpos($base, 'http') !== 0) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base = $scheme . '://' . $host . BASE_URL;
    }
    return $base . '/' . ltrim($path, '/');
}

/**
 * Wrap a plain-text/HTML body in a branded HTML email shell.
 */
function mail_wrap(string $title, string $bodyHtml): string {
    return '<!DOCTYPE html><html><body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;">'
        . '<div style="max-width:600px;margin:0 auto;padding:24px;">'
        . '<div style="background:#0f172a;border-radius:12px 12px 0 0;padding:20px 28px;">'
        . '<span style="color:#fff;font-size:18px;font-weight:700;">' . htmlspecialchars(SITE_NAME) . '</span></div>'
        . '<div style="background:#ffffff;padding:28px;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 12px 12px;">'
        . '<h2 style="margin:0 0 16px;font-size:20px;color:#0f172a;">' . htmlspecialchars($title) . '</h2>'
        . '<div style="font-size:15px;line-height:1.7;color:#334155;">' . $bodyHtml . '</div>'
        . '<hr style="border:none;border-top:1px solid #e2e8f0;margin:24px 0 16px;">'
        . '<p style="font-size:12px;color:#94a3b8;margin:0;">' . htmlspecialchars(SITE_NAME) . ' &middot; '
        . '<a href="' . htmlspecialchars(site_absolute_url()) . '" style="color:#0891b2;">' . htmlspecialchars(site_absolute_url()) . '</a></p>'
        . '</div></div></body></html>';
}

/**
 * Send an HTML email. Returns true when mail() accepted it.
 */
function send_site_mail(string $to, string $subject, string $bodyHtml, ?string $replyTo = null): bool {
    $to = trim($to);
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $from = SITE_EMAIL ?: 'noreply@localhost';
    $fromName = SITE_NAME;

    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-Type: text/html; charset=UTF-8';
    $headers[] = 'From: ' . mb_encode_mimeheader($fromName, 'UTF-8') . ' <' . $from . '>';
    if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }

    $sent = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $bodyHtml, implode("\r\n", $headers));
    if (!$sent) {
        error_log("send_site_mail failed for $to :: $subject");
    }
    return (bool) $sent;
}
