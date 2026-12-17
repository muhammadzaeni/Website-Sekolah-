<?php

namespace App\Models;

use App\Support\MediaHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $fillable = [
        'nama',
        'slug',
        'kategori',
        'pembina',
        'jadwal',
        'lokasi',
        'deskripsi',
        'foto_path',
        'urutan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('nama');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return MediaHelper::url($this->foto_path, 'images/halaman-sekolah.jpeg');
    }
}
