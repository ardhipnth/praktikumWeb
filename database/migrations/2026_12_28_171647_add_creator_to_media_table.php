<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('media', 'creator')) {
            Schema::table('media', function (Blueprint $table) {
                $table->string('creator')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('media', 'creator')) {
            Schema::table('media', function (Blueprint $table) {
                $table->dropColumn('creator');
            });
        }
    }
};
