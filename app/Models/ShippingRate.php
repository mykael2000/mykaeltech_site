<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{
    protected $fillable = [
        'name', 'match_state', 'match_country', 'fee', 'is_default', 'is_active',
    ];

    protected $casts = [
        'fee' => 'decimal:2',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Find the shipping fee for a destination. Matching order:
     * state match > country match > default rate > 0.
     */
    public static function feeFor(?string $state, ?string $country): float
    {
        $state = $state ? mb_strtolower(trim($state)) : null;
        $country = $country ? mb_strtolower(trim($country)) : null;

        $rates = static::where('is_active', true)->get();

        if ($state) {
            $match = $rates->first(fn ($r) => $r->match_state && mb_strtolower($r->match_state) === $state);
            if ($match) {
                return (float) $match->fee;
            }
        }

        if ($country) {
            $match = $rates->first(fn ($r) => $r->match_country && mb_strtolower($r->match_country) === $country);
            if ($match) {
                return (float) $match->fee;
            }
        }

        $default = $rates->firstWhere('is_default', true);

        return $default ? (float) $default->fee : 0.0;
    }
}
