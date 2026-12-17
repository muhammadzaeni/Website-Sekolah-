<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('school_settings', 'raport_url')) {
            Schema::table('school_settings', function (Blueprint $table) {
                $table->string('raport_url', 500)->nullable()->after('email');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('school_settings', 'raport_url')) {
            Schema::table('school_settings', function (Blueprint $table) {
                $table->dropColumn('raport_url');
            });
        }
    }
};
