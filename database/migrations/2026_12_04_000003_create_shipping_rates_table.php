<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('shipping_rates')) {
            Schema::create('shipping_rates', function (Blueprint $table) {
                $table->id();
                $table->string('name');                       // e.g. "Lagos", "Rest of Nigeria", "International"
                $table->string('match_state')->nullable();    // matches order state_region (case-insensitive)
                $table->string('match_country')->nullable();  // matches order country
                $table->decimal('fee', 12, 2)->default(0);
                $table->boolean('is_default')->default(false); // fallback when nothing matches
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
