<?php

namespace App\Models;

use App\Support\MediaHelper;
use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $fillable = [
        'nama_sekolah',
        'nama_singkat',
        'nama_yayasan',
        'tagline',
        'hero_deskripsi',
        'npsn',
        'akreditasi',
        'alamat',
        'email',
        'raport_url',
        'telepon',
        'jam_operasional',
        'logo_path',
        'hero_image_path',
        'tentang_judul',
        'tentang_subjudul',
        'tentang_deskripsi',
        'sejarah_singkat',
        'kepsek_nama',
        'kepsek_jabatan',
        'kepsek_sambutan',
        'kepsek_foto_path',
        'visi_utama',
        'visi_keterangan',
        'maps_embed_url',
    ];

    public static function current(): self
    {
        return static::first() ?? new static([
            'nama_sekolah' => 'SMAS MANBAUL HUDA',
            'nama_singkat' => 'SMAS Manbaul Huda',
            'nama_yayasan' => 'Yayasan Pendidikan Islam Manbaul Huda Serena',
            'tagline' => 'Berilmu, Berakhlak Mulia, dan Berdaya Saing',
            'alamat' => 'Jl. Transyogie Serena, Ds. Sirnasari Kec. Tanjungsari Kab. Bogor 16841',
            'email' => 'smamanbaulhuda17@gmail.com',
            'logo_path' => 'images/logo-sekolah.jpg',
            'hero_image_path' => 'images/halaman-sekolah.jpeg',
            'visi_utama' => 'Terwujudnya peserta didik yang beriman, bertakwa, berakhlak mulia, cerdas, terampil, dan berdaya saing global.',
        ]);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return MediaHelper::url($this->logo_path, 'images/logo-sekolah.jpg');
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->hero_image_path, 'images/halaman-sekolah.jpeg');
    }

    public function getKepsekFotoUrlAttribute(): ?string
    {
        return MediaHelper::url($this->kepsek_foto_path);
    }

    public function getEffectiveRaportUrlAttribute(): string
    {
        $url = trim((string) ($this->raport_url ?? ''));

        return $url !== '' ? $url : 'http://127.0.0.1:8001';
    }
}
