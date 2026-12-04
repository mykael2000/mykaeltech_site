<?php
/**
 * Newsletter subscribers - stored in /data/newsletter_subscribers.json
 */

require_once __DIR__ . '/config.php';

function newsletter_file(): string {
    return DATA_PATH . '/newsletter_subscribers.json';
}

function newsletter_all(): array {
    if (!file_exists(newsletter_file())) {
        return [];
    }
    $data = json_decode((string) file_get_contents(newsletter_file()), true);
    return is_array($data) ? $data : [];
}

function newsletter_save(array $subs): bool {
    if (!is_dir(DATA_PATH)) {
        mkdir(DATA_PATH, 0755, true);
    }
    $json = json_encode(array_values($subs), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return $json !== false && file_put_contents(newsletter_file(), $json, LOCK_EX) !== false;
}

/**
 * Subscribe (or update) an email. Returns 'added' | 'updated' | 'invalid'.
 */
function newsletter_subscribe(string $email, string $name = ''): string {
    $email = strtolower(trim($email));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'invalid';
    }
    $subs = newsletter_all();
    foreach ($subs as &$sub) {
        if (strtolower($sub['email'] ?? '') === $email) {
            $sub['name'] = $name !== '' ? $name : ($sub['name'] ?? '');
            $sub['status'] = 'active';
            $sub['subscribed_at'] = date('Y-m-d H:i:s');
            newsletter_save($subs);
            return 'updated';
        }
    }
    unset($sub);
    $subs[] = [
        'email' => $email,
        'name' => $name,
        'status' => 'active',
        'subscribed_at' => date('Y-m-d H:i:s'),
    ];
    newsletter_save($subs);
    return 'added';
}

/** Remove a subscriber entirely. */
function newsletter_remove(string $email): bool {
    $subs = newsletter_all();
    $before = count($subs);
    $subs = array_values(array_filter($subs, fn($s) => strtolower($s['email'] ?? '') !== strtolower(trim($email))));
    return count($subs) !== $before && newsletter_save($subs);
}
