<?php

namespace App\Models;

use App\Support\MediaHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'tanggal',
        'lokasi',
        'ringkasan',
        'deskripsi',
        'foto_utama_path',
        'is_featured',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ActivityPhoto::class)->orderBy('urutan')->orderBy('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getFotoUtamaUrlAttribute(): ?string
    {
        return MediaHelper::url($this->foto_utama_path, 'images/halaman-sekolah.jpeg');
    }
}
