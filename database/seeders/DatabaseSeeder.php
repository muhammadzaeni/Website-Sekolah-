<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Extracurricular;
use App\Models\SchoolHighlight;
use App\Models\SchoolSetting;
use App\Models\User;
use App\Models\VisiMisi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Back Office default
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Sekolah',
                'email' => 'smamanbaulhuda17@gmail.com',
                'password' => Hash::make('admin123'),
                'is_active' => true,
            ]
        );

        // 2. Pengaturan & Identitas Sekolah (sesuai identitas Raport SMAS MANBAUL HUDA)
        SchoolSetting::firstOrCreate([], [
            'nama_sekolah' => 'SMAS MANBAUL HUDA',
            'nama_singkat' => 'SMAS Manbaul Huda',
            'nama_yayasan' => 'Yayasan Pendidikan Islam Manbaul Huda Serena',
            'tagline' => 'Unggul dalam Prestasi, Santun dalam Pekerti, Berlandaskan Nilai Islami',
            'hero_deskripsi' => 'Sekolah Menengah Atas di bawah naungan Yayasan Pendidikan Islam Manbaul Huda Serena, Kabupaten Bogor, yang memadukan Kurikulum Merdeka dengan pembinaan karakter Islami, kedisiplinan, dan pengembangan potensi siswa.',
            'npsn' => '20268232',
            'akreditasi' => 'Terakreditasi B',
            'alamat' => 'Jl. Transyogie Serena, Ds. Sirnasari Kec. Tanjungsari Kab. Bogor 16841',
            'email' => 'smamanbaulhuda17@gmail.com',
            'raport_url' => 'http://127.0.0.1:8001',
            'telepon' => '(021) -',
            'jam_operasional' => 'Senin - Sabtu, 07.00 - 15.00 WIB',
            'logo_path' => 'images/logo-sekolah.jpg',
            'hero_image_path' => 'images/halaman-sekolah.jpeg',
            'tentang_judul' => 'Membangun Generasi Cerdas, Berkarakter, dan Berakhlakul Karimah',
            'tentang_subjudul' => 'Profil & Identitas SMAS MANBAUL HUDA',
            'tentang_deskripsi' => "SMAS MANBAUL HUDA merupakan lembaga pendidikan menengah atas swasta di Kecamatan Tanjungsari, Kabupaten Bogor, di bawah naungan Yayasan Pendidikan Islam Manbaul Huda Serena.\n\nDengan semangat Kurikulum Merdeka, kami berkomitmen menghadirkan lingkungan belajar yang nyaman, religius, adaptif terhadap perkembangan teknologi, serta mendorong setiap peserta didik menemukan minat, bakat, dan prestasi terbaiknya.",
            'sejarah_singkat' => 'Berdiri sebagai wujud pengabdian Yayasan Pendidikan Islam Manbaul Huda Serena dalam memperluas akses pendidikan menengah yang berkualitas dan berlandaskan akhlak mulia bagi masyarakat Tanjungsari dan sekitarnya.',
            'kepsek_nama' => 'Kepala Sekolah SMAS Manbaul Huda',
            'kepsek_jabatan' => 'Kepala Sekolah',
            'kepsek_sambutan' => 'Selamat datang di portal informasi resmi SMAS MANBAUL HUDA. Website ini menjadi jendela informasi mengenai visi misi, profil sekolah, pengembangan minat bakat melalui ekstrakurikuler, serta dokumentasi berbagai kegiatan inspiratif warga sekolah.',
            'visi_utama' => 'Terwujudnya peserta didik yang beriman, bertakwa kepada Tuhan Yang Maha Esa, berakhlak mulia, cerdas, kreatif, mandiri, serta unggul dalam prestasi akademik maupun non-akademik.',
            'visi_keterangan' => 'Menjadi sekolah rujukan yang memadukan kecakapan abad ke-21 dengan karakter Islami yang kokoh.',
        ]);

        // 3. Visi & Misi Dinamis
        if (VisiMisi::count() === 0) {
            $items = [
                [
                    'jenis' => 'visi',
                    'judul' => 'Beriman & Berakhlak Mulia',
                    'isi' => 'Menanamkan keimanan, ketakwaan, serta adab Islami dalam setiap aktivitas belajar dan kehidupan sehari-hari.',
                    'urutan' => 1,
                ],
                [
                    'jenis' => 'visi',
                    'judul' => 'Cerdas & Berdaya Saing',
                    'isi' => 'Mengembangkan nalar kritis, literasi, numerasi, dan penguasaan teknologi informasi untuk menghadapi masa depan.',
                    'urutan' => 2,
                ],
                [
                    'jenis' => 'misi',
                    'judul' => 'Pembelajaran Aktif Kurikulum Merdeka',
                    'isi' => 'Menyelenggarakan proses pembelajaran yang aktif, kreatif, kolaboratif, dan berpihak pada potensi peserta didik sesuai Kurikulum Merdeka.',
                    'urutan' => 1,
                ],
                [
                    'jenis' => 'misi',
                    'judul' => 'Pembinaan Karakter & Ibadah',
                    'isi' => 'Membiasakan budaya religius, disiplin, jujur, dan tanggung jawab melalui kegiatan keagamaan dan keteladanan warga sekolah.',
                    'urutan' => 2,
                ],
                [
                    'jenis' => 'misi',
                    'judul' => 'Pengembangan Bakat & Ekstrakurikuler',
                    'isi' => 'Memfasilitasi minat, bakat, olahraga, seni, dan kepemimpinan peserta didik melalui berbagai kegiatan ekstrakurikuler yang terarah.',
                    'urutan' => 3,
                ],
                [
                    'jenis' => 'misi',
                    'judul' => 'Lingkungan Sekolah Aman & Harmonis',
                    'isi' => 'Menciptakan iklim sekolah yang bersih, aman, inklusif, dan bersinergi erat dengan orang tua serta masyarakat.',
                    'urutan' => 4,
                ],
            ];

            foreach ($items as $item) {
                VisiMisi::create($item + ['is_active' => true]);
            }
        }

        // 4. Keunggulan & Statistik Tentang Sekolah
        if (SchoolHighlight::count() === 0) {
            $highlights = [
                [
                    'tipe' => 'statistik',
                    'judul' => 'Kurikulum',
                    'nilai' => 'Merdeka',
                    'deskripsi' => 'Pembelajaran terdiferensiasi & projek penguatan profil pelajar',
                    'ikon' => 'book',
                    'urutan' => 1,
                ],
                [
                    'tipe' => 'statistik',
                    'judul' => 'Pembinaan Karakter',
                    'nilai' => 'Islami',
                    'deskripsi' => 'Pembiasaan akhlak mulia & kegiatan keagamaan rutin',
                    'ikon' => 'heart',
                    'urutan' => 2,
                ],
                [
                    'tipe' => 'statistik',
                    'judul' => 'Ekstrakurikuler',
                    'nilai' => 'Aktif',
                    'deskripsi' => 'Wadah pengembangan prestasi olahraga, seni & organisasi',
                    'ikon' => 'trophy',
                    'urutan' => 3,
                ],
                [
                    'tipe' => 'keunggulan',
                    'judul' => 'Pembelajaran Kurikulum Merdeka',
                    'nilai' => null,
                    'deskripsi' => 'Mendorong kemandirian belajar, penguatan kompetensi esensial, serta asesmen yang objektif dan terintegrasi.',
                    'ikon' => 'academic',
                    'urutan' => 1,
                ],
                [
                    'tipe' => 'keunggulan',
                    'judul' => 'Lingkungan Religius & Kekeluargaan',
                    'nilai' => null,
                    'deskripsi' => 'Suasana belajar yang hangat, aman, dan menjunjung tinggi adab antara guru, siswa, dan orang tua.',
                    'ikon' => 'sparkles',
                    'urutan' => 2,
                ],
                [
                    'tipe' => 'keunggulan',
                    'judul' => 'Pengembangan Minat & Bakat',
                    'nilai' => null,
                    'deskripsi' => 'Siswa dibimbing aktif dalam kepramukaan, olahraga, seni, serta kegiatan kepemimpinan OSIS.',
                    'ikon' => 'users',
                    'urutan' => 3,
                ],
            ];

            foreach ($highlights as $highlight) {
                SchoolHighlight::create($highlight + ['is_active' => true]);
            }
        }

        // 5. Eskul Sekolah
        if (Extracurricular::count() === 0) {
            $eskuls = [
                [
                    'nama' => 'Pramuka',
                    'slug' => 'pramuka',
                    'kategori' => 'Kepemimpinan',
                    'pembina' => 'Tim Pembina Pramuka',
                    'jadwal' => 'Setiap Jumat, 14.00 - 16.00 WIB',
                    'lokasi' => 'Lapangan Utama Sekolah',
                    'deskripsi' => 'Membentuk jiwa kemandirian, kedisiplinan, kerja sama tim, dan kecintaan terhadap alam serta tanah air.',
                    'foto_path' => 'images/halaman-sekolah.jpeg',
                    'urutan' => 1,
                ],
                [
                    'nama' => 'Futsal & Olahraga',
                    'slug' => 'futsal-olahraga',
                    'kategori' => 'Olahraga',
                    'pembina' => 'Guru PJOK',
                    'jadwal' => 'Setiap Rabu & Sabtu, 15.00 - 17.00 WIB',
                    'lokasi' => 'Lapangan Olahraga SMAS Manbaul Huda',
                    'deskripsi' => 'Melatih kebugaran jasmani, sportivitas, strategi permainan, dan kesiapan bertanding dalam turnamen antar sekolah.',
                    'foto_path' => 'images/halaman-sekolah.jpeg',
                    'urutan' => 2,
                ],
                [
                    'nama' => 'Rohis & Hadroh',
                    'slug' => 'rohis-hadroh',
                    'kategori' => 'Keagamaan',
                    'pembina' => 'Pembina Keagamaan',
                    'jadwal' => 'Setiap Kamis, 14.30 - 16.00 WIB',
                    'lokasi' => 'Mushola / Ruang Kelas',
                    'deskripsi' => 'Wadah pembinaan rohani Islam, kajian keislaman remaja, tahsin Al-Qur\'an, serta seni musik Islami hadroh.',
                    'foto_path' => 'images/halaman-sekolah.jpeg',
                    'urutan' => 3,
                ],
                [
                    'nama' => 'Paskibra & OSIS',
                    'slug' => 'paskibra-osis',
                    'kategori' => 'Kepemimpinan',
                    'pembina' => 'Wakasek Kesiswaan',
                    'jadwal' => 'Setiap Selasa, 14.30 - 16.30 WIB',
                    'lokasi' => 'Halaman Sekolah',
                    'deskripsi' => 'Mengasah kemampuan baris-berbaris, tanggung jawab upacara bendera, serta manajemen organisasi siswa.',
                    'foto_path' => 'images/halaman-sekolah.jpeg',
                    'urutan' => 4,
                ],
            ];

            foreach ($eskuls as $eskul) {
                Extracurricular::create($eskul + ['is_active' => true]);
            }
        }

        // 6. Kegiatan Sekolah
        if (Activity::count() === 0) {
            $activities = [
                [
                    'judul' => 'Pembukaan Masa Pengenalan Lingkungan Sekolah (MPLS)',
                    'slug' => 'pembukaan-mpls-smas-manbaul-huda',
                    'kategori' => 'Kesiswaan',
                    'tanggal' => now()->subDays(28)->toDateString(),
                    'lokasi' => 'Lapangan SMAS Manbaul Huda',
                    'ringkasan' => 'Penyambutan peserta didik baru dengan pengenalan budaya belajar, tata tertib, dan program unggulan sekolah.',
                    'deskripsi' => "Kegiatan Masa Pengenalan Lingkungan Sekolah (MPLS) SMAS MANBAUL HUDA berlangsung hangat dan penuh semangat. Peserta didik baru diperkenalkan pada lingkungan belajar, jajaran guru, program Kurikulum Merdeka, serta pilihan ekstrakurikuler yang tersedia di sekolah.\n\nMelalui kegiatan ini diharapkan seluruh siswa baru dapat beradaptasi dengan cepat dan menumbuhkan rasa bangga sebagai bagian dari keluarga besar SMAS Manbaul Huda.",
                    'foto_utama_path' => 'images/halaman-sekolah.jpeg',
                    'is_featured' => true,
                    'is_published' => true,
                ],
                [
                    'judul' => 'Pekan Olahraga dan Kreativitas Siswa',
                    'slug' => 'pekan-olahraga-dan-kreativitas-siswa',
                    'kategori' => 'Prestasi & Lomba',
                    'tanggal' => now()->subDays(14)->toDateString(),
                    'lokasi' => 'Lapangan Olahraga Sekolah',
                    'ringkasan' => 'Ajang sportivitas dan kebersamaan antar kelas melalui pertandingan futsal, bola voli, dan lomba kreativitas.',
                    'deskripsi' => "Pekan Olahraga dan Kreativitas Siswa digelar untuk mempererat kebersamaan antar kelas sekaligus menjaring bibit prestasi di bidang olahraga dan seni.\n\nSeluruh siswa berpartisipasi dengan antusias dan menjunjung tinggi nilai sportivitas selama rangkaian perlombaan berlangsung.",
                    'foto_utama_path' => 'images/halaman-sekolah.jpeg',
                    'is_featured' => true,
                    'is_published' => true,
                ],
                [
                    'judul' => 'Peringatan Hari Besar Islam & Kajian Karakter',
                    'slug' => 'peringatan-hari-besar-islam-dan-kajian-karakter',
                    'kategori' => 'Keagamaan',
                    'tanggal' => now()->subDays(5)->toDateString(),
                    'lokasi' => 'Aula SMAS Manbaul Huda',
                    'ringkasan' => 'Pembinaan akhlak dan penguatan nilai spiritual seluruh warga sekolah melalui tausiyah dan doa bersama.',
                    'deskripsi' => "Sebagai bagian dari pembinaan karakter Islami, SMAS MANBAUL HUDA rutin menyelenggarakan peringatan hari besar Islam yang diisi dengan pembacaan ayat suci Al-Qur'an, penampilan hadroh siswa, serta tausiyah keagamaan.\n\nKegiatan ini memperkuat nilai adab, hormat kepada guru dan orang tua, serta kepedulian sosial peserta didik.",
                    'foto_utama_path' => 'images/halaman-sekolah.jpeg',
                    'is_featured' => false,
                    'is_published' => true,
                ],
            ];

            foreach ($activities as $act) {
                Activity::create($act);
            }
        }
    }
}
