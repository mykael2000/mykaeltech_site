<?php
/**
 * In-app user notifications - stored in /data/notifications.json
 * Each entry: {id, recipients: ['all'] | [username,...], subject, message, created_at}
 */

require_once __DIR__ . '/config.php';

function notifications_file(): string {
    return DATA_PATH . '/notifications.json';
}

function notifications_all(): array {
    if (!file_exists(notifications_file())) {
        return [];
    }
    $data = json_decode((string) file_get_contents(notifications_file()), true);
    return is_array($data) ? $data : [];
}

function notifications_save(array $items): bool {
    if (!is_dir(DATA_PATH)) {
        mkdir(DATA_PATH, 0755, true);
    }
    $json = json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return $json !== false && file_put_contents(notifications_file(), $json, LOCK_EX) !== false;
}

/**
 * Create a notification for one or more users (or everyone via 'all').
 * Returns the created notification id.
 */
function notification_create(array $recipients, string $subject, string $message): string {
    $items = notifications_all();
    $id = 'n' . time() . '_' . bin2hex(random_bytes(4));
    $items[] = [
        'id' => $id,
        'recipients' => array_values($recipients),
        'subject' => $subject,
        'message' => $message,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    notifications_save($items);
    return $id;
}

/** Notifications visible to a given username, newest first. */
function notifications_for_user(string $username): array {
    $out = [];
    foreach (notifications_all() as $n) {
        $recips = $n['recipients'] ?? [];
        if (in_array('all', $recips, true) || in_array($username, $recips, true)) {
            $out[] = $n;
        }
    }
    usort($out, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    return $out;
}

/** Delete a notification by id. */
function notification_delete(string $id): bool {
    $items = notifications_all();
    $items = array_values(array_filter($items, fn($n) => ($n['id'] ?? '') !== $id));
    return notifications_save($items);
}
