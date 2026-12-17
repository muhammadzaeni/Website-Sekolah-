<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah')->default('SMAS MANBAUL HUDA');
            $table->string('nama_singkat')->default('SMAS Manbaul Huda');
            $table->string('nama_yayasan')->nullable();
            $table->string('tagline')->nullable();
            $table->text('hero_deskripsi')->nullable();
            $table->string('npsn')->nullable();
            $table->string('akreditasi')->nullable();
            $table->text('alamat')->nullable();
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();
            $table->string('jam_operasional')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('hero_image_path')->nullable();
            $table->string('tentang_judul')->nullable();
            $table->string('tentang_subjudul')->nullable();
            $table->longText('tentang_deskripsi')->nullable();
            $table->longText('sejarah_singkat')->nullable();
            $table->string('kepsek_nama')->nullable();
            $table->string('kepsek_jabatan')->default('Kepala Sekolah');
            $table->longText('kepsek_sambutan')->nullable();
            $table->string('kepsek_foto_path')->nullable();
            $table->longText('visi_utama')->nullable();
            $table->text('visi_keterangan')->nullable();
            $table->text('maps_embed_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_settings');
    }
};
