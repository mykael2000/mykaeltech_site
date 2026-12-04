<?php
/**
 * CV storage - one JSON file per user in /data/cvs/<sha256(username)>.json
 */

require_once __DIR__ . '/config.php';

function cv_dir(): string {
    return DATA_PATH . '/cvs';
}

function cv_path(string $username): string {
    return cv_dir() . '/' . hash('sha256', $username) . '.json';
}

function cv_load(string $username): ?array {
    $file = cv_path($username);
    if (!file_exists($file)) {
        return null;
    }
    $data = json_decode((string) file_get_contents($file), true);
    return is_array($data) ? $data : null;
}

function cv_save(string $username, array $data): bool {
    if (!is_dir(cv_dir())) {
        mkdir(cv_dir(), 0755, true);
    }
    $data['updated_at'] = date('Y-m-d H:i:s');
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return $json !== false && file_put_contents(cv_path($username), $json, LOCK_EX) !== false;
}

/** Blank CV template used to pre-fill the builder form. */
function cv_template(array $user): array {
    return [
        'full_name' => $user['full_name'] ?? $user['username'] ?? '',
        'job_title' => '',
        'email' => $user['email'] ?? '',
        'phone' => '',
        'location' => '',
        'website' => '',
        'summary' => '',
        'skills' => [],
        'experience' => [],
        'education' => [],
    ];
}
