<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visi_misis', function (Blueprint $table) {
            $table->id();
            $table->string('jenis', 20)->default('misi'); // 'visi' | 'misi'
            $table->string('judul')->nullable();
            $table->text('isi');
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('school_highlights', function (Blueprint $table) {
            $table->id();
            $table->string('tipe', 20)->default('keunggulan'); // 'keunggulan' | 'statistik'
            $table->string('judul');
            $table->string('nilai')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('ikon', 40)->default('sparkles');
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_highlights');
        Schema::dropIfExists('visi_misis');
    }
};
