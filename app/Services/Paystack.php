<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class Paystack
{
    private const BASE = 'https://api.paystack.co';

    public static function secretKey(): string
    {
        return (string) config('services.paystack.secret_key');
    }

    public static function isConfigured(): bool
    {
        return self::secretKey() !== '';
    }

    /**
     * Initialize a transaction. Returns the Paystack response payload
     * (contains authorization_url and reference).
     */
    public static function initialize(array $payload): array
    {
        $response = Http::withToken(self::secretKey())
            ->acceptJson()
            ->post(self::BASE.'/transaction/initialize', $payload);

        $data = $response->json();

        if (! $response->successful() || ! ($data['status'] ?? false)) {
            throw new RuntimeException($data['message'] ?? 'Paystack initialize failed');
        }

        return $data['data'];
    }

    /**
     * Verify a transaction by reference. Returns the transaction data.
     */
    public static function verify(string $reference): array
    {
        $response = Http::withToken(self::secretKey())
            ->acceptJson()
            ->get(self::BASE.'/transaction/verify/'.rawurlencode($reference));

        $data = $response->json();

        if (! $response->successful() || ! ($data['status'] ?? false)) {
            throw new RuntimeException($data['message'] ?? 'Paystack verify failed');
        }

        return $data['data'];
    }
}
