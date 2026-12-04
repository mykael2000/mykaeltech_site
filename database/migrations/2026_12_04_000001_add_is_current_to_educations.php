<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('educations') && ! Schema::hasColumn('educations', 'is_current')) {
            Schema::table('educations', function (Blueprint $table) {
                $table->boolean('is_current')->default(false)->after('end_year');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('educations') && Schema::hasColumn('educations', 'is_current')) {
            Schema::table('educations', function (Blueprint $table) {
                $table->dropColumn('is_current');
            });
        }
    }
};
