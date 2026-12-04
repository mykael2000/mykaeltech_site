<?php
/**
 * Contact / quote request storage - /data/contact_requests.json
 */

require_once __DIR__ . '/config.php';

function requests_file(): string {
    return DATA_PATH . '/contact_requests.json';
}

function requests_all(): array {
    if (!file_exists(requests_file())) {
        return [];
    }
    $data = json_decode((string) file_get_contents(requests_file()), true);
    return is_array($data) ? $data : [];
}

function requests_save(array $items): bool {
    if (!is_dir(DATA_PATH)) {
        mkdir(DATA_PATH, 0755, true);
    }
    $json = json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return $json !== false && file_put_contents(requests_file(), $json, LOCK_EX) !== false;
}

/**
 * Record a form submission. Returns the new request id.
 */
function request_create(array $data): string {
    $items = requests_all();
    $id = 'r' . time() . '_' . bin2hex(random_bytes(4));
    $items[] = [
        'id' => $id,
        'type' => ($data['type'] ?? 'contact') === 'quote' ? 'quote' : 'contact',
        'name' => (string) ($data['name'] ?? ''),
        'email' => (string) ($data['email'] ?? ''),
        'phone' => (string) ($data['phone'] ?? ''),
        'service' => (string) ($data['service'] ?? ''),
        'budget' => (string) ($data['budget'] ?? ''),
        'message' => (string) ($data['message'] ?? ''),
        'status' => 'new',
        'created_at' => date('Y-m-d H:i:s'),
    ];
    requests_save($items);
    return $id;
}

function request_update(string $id, array $fields): bool {
    $items = requests_all();
    foreach ($items as &$item) {
        if (($item['id'] ?? '') === $id) {
            $item = array_merge($item, $fields);
            requests_save($items);
            return true;
        }
    }
    unset($item);
    return false;
}

function request_delete(string $id): bool {
    $items = requests_all();
    $items = array_values(array_filter($items, fn($r) => ($r['id'] ?? '') !== $id));
    return requests_save($items);
}
