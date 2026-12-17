# Website Resmi & Back Office CMS — SMAS MANBAUL HUDA

Website profil sekolah berbasis **Laravel 11** untuk **SMAS MANBAUL HUDA** (Yayasan Pendidikan Islam Manbaul Huda Serena, Kabupaten Bogor), dilengkapi **Back Office CMS** agar seluruh konten dapat dikelola tanpa coding serta terintegrasi dengan portal **e-Rapor**.

## Fitur Utama

### Website Publik
- **Menu Utama:** Visi Misi, Tentang Sekolah, Eskul Sekolah, Kegiatan Sekolah, dan **Raport** (terhubung ke portal e-Rapor).
- **Desain Elegan & Transisi Modern:** Glassmorphic navbar, animasi *scroll-reveal*, filter kategori Eskul & Kegiatan, modal detail ekstrakurikuler, serta galeri foto kegiatan dengan *lightbox*.

### Back Office CMS (`/login` & `/admin`)
- **Visi & Misi:** Edit visi utama dan kelola daftar poin visi & misi (tambah, ubah, urutan, tampil/sembunyikan, hapus).
- **Tentang Sekolah:** Edit profil sekolah, sejarah singkat, sambutan & foto Kepala Sekolah, statistik singkat, dan kartu keunggulan.
- **Eskul Sekolah:** Kelola daftar ekstrakurikuler, pembina, jadwal, lokasi, deskripsi, dan foto.
- **Kegiatan & Galeri Foto:** Tambah/edit kegiatan, upload foto utama, multi-upload foto dokumentasi, dan edit keterangan foto.
- **Identitas, Logo, Hero & Link Raport:** Ubah nama sekolah, alamat, kontak, logo, gambar hero, dan URL portal Raport langsung dari Back Office.
- **Akun Admin:** Kelola user pengelola Back Office.

## Instalasi Lokal (Windows)

```bat
cd smas-manbaul-huda
setup.bat
```

Atau jalankan Website Sekolah + e-Rapor sekaligus:

```bat
jalankan-website-dan-raport.bat
```

- Website Sekolah: `http://127.0.0.1:8000`
- Back Office Login: `http://127.0.0.1:8000/login` (default seeder: `admin` / `admin123`)
