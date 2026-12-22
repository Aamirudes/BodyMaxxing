<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('exercises', 'thumb_url')) {
            Schema::table('exercises', function (Blueprint $table) {
                $table->string('thumb_url', 500)->nullable()->after('gif_url');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('exercises', 'thumb_url')) {
            Schema::table('exercises', function (Blueprint $table) {
                $table->dropColumn('thumb_url');
            });
        }
    }
};
