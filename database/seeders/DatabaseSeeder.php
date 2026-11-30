<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Doctor;
use App\Models\OperationalHour;
use App\Models\Poli;
use App\Models\QueueTicket;
use App\Models\Schedule;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $staffRole = Role::firstOrCreate(['name' => 'staff']);
        $pasienRole = Role::firstOrCreate(['name' => 'pasien']);

        $admin = User::create([
            'name' => 'Administrator Puskesmas Cimanggung',
            'email' => 'admin@pkmcimanggung.go.id',
            'nip' => '19720514 200212 2 003',
            'no_hp' => '0812-9587-4439',
            'alamat' => 'Jl. Raya Parakanmuncang - Simpang No. 209, Cimanggung',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole($adminRole);

        $staff = User::create([
            'name' => 'Petugas Loket Pendaftaran',
            'email' => 'petugas@pkmcimanggung.go.id',
            'nip' => '19910412 201903 1 004',
            'no_hp' => '0813-4567-8910',
            'alamat' => 'Desa Sindangpakuon, Kec. Cimanggung',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);
        $staff->assignRole($staffRole);

        $pasien = User::create([
            'name' => 'Asep Saepudin',
            'email' => 'pasien@pkmcimanggung.go.id',
            'no_hp' => '0857-1234-5678',
            'alamat' => 'Desa Cimanggung RT 03/RW 02, Sumedang',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);
        $pasien->assignRole($pasienRole);

        SiteSetting::create([
            'nama' => 'UPTD Puskesmas Cimanggung',
            'dinas' => 'Dinas Kesehatan Kabupaten Sumedang',
            'tagline' => 'Melayani Dengan Hati dan Senyuman untuk Masyarakat Cimanggung yang Sehat & Mandiri',
            'alamat' => 'Jl. Raya Parakanmuncang - Simpang No. 209, Desa Sindangpakuon, Kec. Cimanggung, Kab. Sumedang, Jawa Barat 45364',
            'telepon' => '(022) 7792-341',
            'telepon_darurat' => '0812-9587-4439',
            'whatsapp' => '6281295874439',
            'email' => 'puskesmascimanggung@gmail.com',
            'kepala_puskesmas' => 'dr. Hj. Heti Supriati, M.K.M.',
            'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Puskesmas+Cimanggung+Sumedang',
            'status_override' => 'AUTO',
        ]);

        $poliUmum = Poli::create([
            'nama' => 'Poli Umum',
            'kode' => 'UMM',
            'deskripsi' => 'Pemeriksaan kesehatan umum, diagnosis medis, pengobatan, dan surat rujukan FKTP untuk masyarakat umum dan lansia.',
            'ikon' => '🩺',
            'kuota_per_hari' => 80,
            'ruangan' => 'Ruang 01',
        ]);

        $poliGigi = Poli::create([
            'nama' => 'Poli Gigi & Mulut',
            'kode' => 'GIG',
            'deskripsi' => 'Pelayanan kesehatan gigi, penambalan, pencabutan gigi susu dan dewasa, serta pembersihan karang gigi (scaling).',
            'ikon' => '🦷',
            'kuota_per_hari' => 30,
            'ruangan' => 'Ruang 02',
        ]);

        $poliKia = Poli::create([
            'nama' => 'Poli KIA / KB & USG',
            'kode' => 'KIA',
            'deskripsi' => 'Pemeriksaan ibu hamil (ANC), USG dasar kehamilan, pelayanan KB (Suntik, Implan, IUD), dan pemantauan pasca persalinan.',
            'ikon' => '🤱',
            'kuota_per_hari' => 40,
            'ruangan' => 'Ruang 03',
        ]);

        $poliAnak = Poli::create([
            'nama' => 'Poli MTBS & Imunisasi Anak',
            'kode' => 'ANK',
            'deskripsi' => 'Manajemen Terpadu Balita Sakit, pemantauan tumbuh kembang anak, pencegahan stunting, dan imunisasi rutin lengkap.',
            'ikon' => '👶',
            'kuota_per_hari' => 40,
            'ruangan' => 'Ruang 04',
        ]);

        $poliLab = Poli::create([
            'nama' => 'Laboratorium Patologi',
            'kode' => 'LAB',
            'deskripsi' => 'Pemeriksaan darah lengkap, tes urine rutin, gula darah sewaktu/puasa, kolesterol, asam urat, dan tes dahak TB.',
            'ikon' => '🔬',
            'kuota_per_hari' => 50,
            'ruangan' => 'Ruang 05',
        ]);

        $poliGizi = Poli::create([
            'nama' => 'Poli Konsultasi Gizi & CKG',
            'kode' => 'GZI',
            'deskripsi' => 'Konseling gizi balita stunting/gizi kurang, diet penyakit degeneratif (DM, Hipertensi), dan Cek Kesehatan Gratis (CKG).',
            'ikon' => '🥗',
            'kuota_per_hari' => 25,
            'ruangan' => 'Ruang 06',
        ]);

        $poliUgd = Poli::create([
            'nama' => 'UGD & PONED 24 Jam',
            'kode' => 'UGD',
            'deskripsi' => 'Penanganan kegawatdaruratan medis, kecelakaan, pertolongan pertama, heacting luka, dan pelayanan persalinan 24 jam PONED.',
            'ikon' => '🚑',
            'kuota_per_hari' => 100,
            'ruangan' => 'Gedung UGD Barat',
        ]);

        $drHeti = Doctor::create([
            'poli_id' => $poliUmum->id,
            'nama' => 'dr. Hj. Heti Supriati, M.K.M.',
            'nip' => '19720514 200212 2 003',
            'sip' => '446.1/SIP.042/Dinkes/2021',
            'spesialisasi' => 'Dokter Umum / Kepala Puskesmas',
            'no_hp' => '0813-2211-9081',
        ]);

        $drDimas = Doctor::create([
            'poli_id' => $poliUmum->id,
            'nama' => 'dr. Dimas Aditya Pratama',
            'nip' => '19880922 201503 1 002',
            'sip' => '446.1/SIP.119/Dinkes/2022',
            'spesialisasi' => 'Dokter Umum',
            'no_hp' => '0812-4433-2211',
        ]);

        $drSiti = Doctor::create([
            'poli_id' => $poliUmum->id,
            'nama' => 'dr. Siti Nurhalizah',
            'nip' => '19920310 201902 2 005',
            'sip' => '446.1/SIP.204/Dinkes/2023',
            'spesialisasi' => 'Dokter Umum',
            'no_hp' => '0813-9988-7766',
        ]);

        $drgRina = Doctor::create([
            'poli_id' => $poliGigi->id,
            'nama' => 'drg. Rina Kartika Dewi',
            'nip' => '19850711 201001 2 007',
            'sip' => '446.2/SIP.055/Dinkes/2021',
            'spesialisasi' => 'Dokter Gigi & Mulut',
            'no_hp' => '0821-3322-1199',
        ]);

        $bdnEli = Doctor::create([
            'poli_id' => $poliKia->id,
            'nama' => 'Bdn. Eli Herlina, S.Tr.Keb.',
            'nip' => '19810419 200604 2 011',
            'sip' => '446.3/SIPB.089/Dinkes/2020',
            'spesialisasi' => 'Bidan Koordinator KIA / KB',
            'no_hp' => '0852-9988-1122',
        ]);

        $bdnAi = Doctor::create([
            'poli_id' => $poliAnak->id,
            'nama' => 'Bdn. Ai Nurlaela, Amd.Keb.',
            'nip' => '19940815 202012 2 008',
            'sip' => '446.3/SIPB.140/Dinkes/2022',
            'spesialisasi' => 'Bidan Pelaksana MTBS & Imunisasi',
            'no_hp' => '0812-7766-5544',
        ]);

        $drArya = Doctor::create([
            'poli_id' => $poliUgd->id,
            'nama' => 'dr. Arya Kusuma',
            'nip' => '19901103 201701 1 004',
            'sip' => '446.1/SIP.167/Dinkes/2022',
            'spesialisasi' => 'Dokter Jaga UGD & Emergency',
            'no_hp' => '0811-2233-4455',
        ]);

        $schedulesData = [
            ['doctor_id' => $drHeti->id, 'poli_id' => $poliUmum->id, 'hari_ke' => 1, 'nama_hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '12:00', 'status' => 'HADIR', 'catatan' => 'Pemeriksaan umum & rujukan'],
            ['doctor_id' => $drDimas->id, 'poli_id' => $poliUmum->id, 'hari_ke' => 1, 'nama_hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '13:30', 'status' => 'HADIR', 'catatan' => 'Layanan umum & lansia'],
            ['doctor_id' => $drgRina->id, 'poli_id' => $poliGigi->id, 'hari_ke' => 1, 'nama_hari' => 'Senin', 'jam_mulai' => '08:30', 'jam_selesai' => '13:00', 'status' => 'HADIR', 'catatan' => 'Perawatan gigi dewasa & anak'],
            ['doctor_id' => $bdnEli->id, 'poli_id' => $poliKia->id, 'hari_ke' => 1, 'nama_hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '13:00', 'status' => 'HADIR', 'catatan' => 'ANC & USG Dasar Kehamilan'],
            ['doctor_id' => $bdnAi->id, 'poli_id' => $poliAnak->id, 'hari_ke' => 1, 'nama_hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '12:30', 'status' => 'HADIR', 'catatan' => 'Imunisasi Dasar & MTBS'],
            ['doctor_id' => $drArya->id, 'poli_id' => $poliUgd->id, 'hari_ke' => 1, 'nama_hari' => 'Senin', 'jam_mulai' => '00:00', 'jam_selesai' => '23:59', 'status' => 'HADIR', 'catatan' => 'Shift Siaga 24 Jam'],
            ['doctor_id' => $drDimas->id, 'poli_id' => $poliUmum->id, 'hari_ke' => 2, 'nama_hari' => 'Selasa', 'jam_mulai' => '08:00', 'jam_selesai' => '13:30', 'status' => 'TUGAS_LUAR', 'catatan' => 'Dinas Luar: Posyandu Desa'],
            ['doctor_id' => $drSiti->id, 'poli_id' => $poliUmum->id, 'hari_ke' => 2, 'nama_hari' => 'Selasa', 'jam_mulai' => '08:00', 'jam_selesai' => '13:30', 'status' => 'DIGANTIKAN', 'catatan' => 'Menggantikan dr. Dimas'],
            ['doctor_id' => $drgRina->id, 'poli_id' => $poliGigi->id, 'hari_ke' => 2, 'nama_hari' => 'Selasa', 'jam_mulai' => '08:30', 'jam_selesai' => '13:00', 'status' => 'HADIR', 'catatan' => 'Penambalan & Cabut Gigi'],
            ['doctor_id' => $drHeti->id, 'poli_id' => $poliUmum->id, 'hari_ke' => 3, 'nama_hari' => 'Rabu', 'jam_mulai' => '08:00', 'jam_selesai' => '12:00', 'status' => 'HADIR', 'catatan' => 'Pemeriksaan umum'],
            ['doctor_id' => $drSiti->id, 'poli_id' => $poliUmum->id, 'hari_ke' => 3, 'nama_hari' => 'Rabu', 'jam_mulai' => '08:00', 'jam_selesai' => '13:30', 'status' => 'CUTI', 'catatan' => 'Cuti Tahunan'],
            ['doctor_id' => $drDimas->id, 'poli_id' => $poliUmum->id, 'hari_ke' => 4, 'nama_hari' => 'Kamis', 'jam_mulai' => '08:00', 'jam_selesai' => '13:30', 'status' => 'HADIR', 'catatan' => 'Pemeriksaan Prolanis'],
            ['doctor_id' => $drDimas->id, 'poli_id' => $poliUmum->id, 'hari_ke' => 5, 'nama_hari' => 'Jumat', 'jam_mulai' => '08:00', 'jam_selesai' => '11:00', 'status' => 'HADIR', 'catatan' => 'Pelayanan Jumat'],
            ['doctor_id' => $drSiti->id, 'poli_id' => $poliUmum->id, 'hari_ke' => 6, 'nama_hari' => 'Sabtu', 'jam_mulai' => '08:00', 'jam_selesai' => '12:00', 'status' => 'HADIR', 'catatan' => 'Pelayanan Sabtu'],
            ['doctor_id' => $drArya->id, 'poli_id' => $poliUgd->id, 'hari_ke' => 7, 'nama_hari' => 'Minggu', 'jam_mulai' => '00:00', 'jam_selesai' => '23:59', 'status' => 'HADIR', 'catatan' => 'Siaga 24 Jam'],
        ];

        foreach ($schedulesData as $item) {
            Schedule::create($item);
        }

        $hours = [
            ['hari_ke' => 1, 'nama_hari' => 'Senin', 'loket_buka' => '07:30', 'loket_tutup' => '11:30', 'layanan_buka' => '08:00', 'layanan_tutup' => '14:00', 'is_closed' => false, 'is_ugd_24h' => true, 'catatan' => 'Pelayanan reguler seluruh poli'],
            ['hari_ke' => 2, 'nama_hari' => 'Selasa', 'loket_buka' => '07:30', 'loket_tutup' => '11:30', 'layanan_buka' => '08:00', 'layanan_tutup' => '14:00', 'is_closed' => false, 'is_ugd_24h' => true, 'catatan' => 'Pelayanan reguler & konsultasi gizi'],
            ['hari_ke' => 3, 'nama_hari' => 'Rabu', 'loket_buka' => '07:30', 'loket_tutup' => '11:30', 'layanan_buka' => '08:00', 'layanan_tutup' => '14:00', 'is_closed' => false, 'is_ugd_24h' => true, 'catatan' => 'Pelayanan reguler & imunisasi rutin'],
            ['hari_ke' => 4, 'nama_hari' => 'Kamis', 'loket_buka' => '07:30', 'loket_tutup' => '11:30', 'layanan_buka' => '08:00', 'layanan_tutup' => '14:00', 'is_closed' => false, 'is_ugd_24h' => true, 'catatan' => 'Pelayanan Prolanis & Cek Kesehatan Gratis'],
            ['hari_ke' => 5, 'nama_hari' => 'Jumat', 'loket_buka' => '07:30', 'loket_tutup' => '10:00', 'layanan_buka' => '08:00', 'layanan_tutup' => '11:00', 'is_closed' => false, 'is_ugd_24h' => true, 'catatan' => 'Waktu pelayanan disesuaikan ibadah Shalat Jumat'],
            ['hari_ke' => 6, 'nama_hari' => 'Sabtu', 'loket_buka' => '07:30', 'loket_tutup' => '11:00', 'layanan_buka' => '08:00', 'layanan_tutup' => '12:30', 'is_closed' => false, 'is_ugd_24h' => true, 'catatan' => 'Pelayanan poli umum, KIA & laboratorium'],
            ['hari_ke' => 7, 'nama_hari' => 'Minggu', 'loket_buka' => '-', 'loket_tutup' => '-', 'layanan_buka' => '-', 'layanan_tutup' => '-', 'is_closed' => true, 'is_ugd_24h' => true, 'catatan' => 'Poli rawat jalan tutup. UGD & PONED siaga 24 Jam.'],
        ];

        foreach ($hours as $hour) {
            OperationalHour::create($hour);
        }

        $announcements = [
            [
                'judul' => 'Cek Kesehatan Gratis (CKG) untuk Seluruh Warga Kecamatan Cimanggung',
                'slug' => 'cek-kesehatan-gratis-ckg-cimanggung',
                'ringkasan' => 'Puskesmas Cimanggung menyelenggarakan program skrining kesehatan gratis meliputi tensi darah, gula darah sewaktu, dan indeks massa tubuh.',
                'isi' => "Pemerintah Kabupaten Sumedang bersama UPTD Puskesmas Cimanggung mengundang warga masyarakat berusia 15 tahun ke atas untuk memanfaatkan program Cek Kesehatan Gratis (CKG).\n\nSyarat cukup membawa fotokopi KTP / KK domisili Kecamatan Cimanggung. Layanan tersedia setiap hari Kamis pukul 08.30 - 12.00 WIB di Poli Konsultasi Gizi & CKG (Ruang 06).",
                'kategori' => 'CKG',
                'is_pinned' => true,
                'penulis' => 'dr. Hj. Heti Supriati, M.K.M.',
                'published_at' => now()->subDays(1),
            ],
            [
                'judul' => 'Jadwal Pekan Imunisasi Balita dan Posyandu Serentak Bulan Ini',
                'slug' => 'jadwal-pekan-imunisasi-balita-posyandu',
                'ringkasan' => 'Pelaksanaan imunisasi dasar lengkap dan penimbangan balita serentak di 12 desa binaan Puskesmas Cimanggung.',
                'isi' => "Diberitahukan kepada seluruh orang tua yang memiliki bayi dan balita di wilayah Kecamatan Cimanggung bahwa pelaksanaan Imunisasi Rutin Lengkap diadakan di masing-masing Posyandu desa mulai tanggal 5 s/d 20 setiap bulannya.\n\nHarap membawa Buku KIA (Buku Pink) saat menghadiri Posyandu.",
                'kategori' => 'POSYANDU',
                'is_pinned' => true,
                'penulis' => 'Bdn. Eli Herlina, S.Tr.Keb.',
                'published_at' => now()->subDays(2),
            ],
            [
                'judul' => 'Pelayanan UGD & Ruang Bersalin (PONED) Siaga Penuh 24 Jam',
                'slug' => 'layanan-ugd-poned-24-jam-cimanggung',
                'ringkasan' => 'Puskesmas Cimanggung tetap melayani kasus gawat darurat dan persalinan normal maupun rujukan selama 24 jam tanpa henti.',
                'isi' => "Sebagai Puskesmas DTP, UPTD Puskesmas Cimanggung memiliki fasilitas Unit Gawat Darurat (UGD) dan PONED yang beroperasi 24 Jam Setiap Hari termasuk hari libur nasional.\n\nHotline Darurat & Ambulans: 0812-9587-4439.",
                'kategori' => 'DARURAT',
                'is_pinned' => false,
                'penulis' => 'dr. Arya Kusuma',
                'published_at' => now()->subDays(3),
            ],
        ];

        foreach ($announcements as $ann) {
            Announcement::create($ann);
        }

        $today = now('Asia/Jakarta')->toDateString();

        $sampleTickets = [
            ['nomor' => 'UMM-001', 'nik' => '3211041205920001', 'nama' => 'Asep Saepudin', 'jk' => 'L', 'hp' => '085712345678', 'poli' => $poliUmum->id, 'user_id' => $pasien->id, 'jenis' => 'BPJS', 'bpjs' => '0001458923412', 'keluhan' => 'Demam dan pusing sejak kemarin', 'status' => 'SELESAI', 'called' => now()->subMinutes(45), 'completed' => now()->subMinutes(20)],
            ['nomor' => 'UMM-002', 'nik' => '3211045408880002', 'nama' => 'Euis Komalasari', 'jk' => 'P', 'hp' => '081322446688', 'poli' => $poliUmum->id, 'user_id' => null, 'jenis' => 'BPJS', 'bpjs' => '0001928374651', 'keluhan' => 'Kontrol tekanan darah rutin', 'status' => 'DIPANGGIL', 'called' => now()->subMinutes(5), 'completed' => null],
            ['nomor' => 'UMM-003', 'nik' => '3211042103950004', 'nama' => 'Dede Kurniawan', 'jk' => 'L', 'hp' => '082133445566', 'poli' => $poliUmum->id, 'user_id' => null, 'jenis' => 'UMUM', 'bpjs' => null, 'keluhan' => 'Batuk berdahak 3 hari', 'status' => 'MENUNGGU', 'called' => null, 'completed' => null],
            ['nomor' => 'GIG-001', 'nik' => '3211046509980003', 'nama' => 'Siti Rohmah', 'jk' => 'P', 'hp' => '085266778899', 'poli' => $poliGigi->id, 'user_id' => null, 'jenis' => 'BPJS', 'bpjs' => '0002019283745', 'keluhan' => 'Sakit gigi geraham kanan bawah', 'status' => 'MENUNGGU', 'called' => null, 'completed' => null],
            ['nomor' => 'KIA-001', 'nik' => '3211044802960005', 'nama' => 'Neng Yanti', 'jk' => 'P', 'hp' => '081299887755', 'poli' => $poliKia->id, 'user_id' => null, 'jenis' => 'BPJS', 'bpjs' => '0002918273645', 'keluhan' => 'Pemeriksaan kehamilan trimester 2', 'status' => 'DIPANGGIL', 'called' => now()->subMinutes(3), 'completed' => null],
            ['nomor' => 'ANK-001', 'nik' => '3211041010240006', 'nama' => 'Rayyan Alfarizi', 'jk' => 'L', 'hp' => '085311223344', 'poli' => $poliAnak->id, 'user_id' => null, 'jenis' => 'UMUM', 'bpjs' => null, 'keluhan' => 'Imunisasi rutin balita & cek berat badan', 'status' => 'MENUNGGU', 'called' => null, 'completed' => null],
        ];

        foreach ($sampleTickets as $t) {
            QueueTicket::create([
                'nomor_antrean' => $t['nomor'],
                'nik' => $t['nik'],
                'nama_pasien' => $t['nama'],
                'jenis_kelamin' => $t['jk'],
                'no_hp' => $t['hp'],
                'alamat' => 'Kec. Cimanggung, Kab. Sumedang',
                'poli_id' => $t['poli'],
                'user_id' => $t['user_id'],
                'tanggal_kunjungan' => $today,
                'jenis_pasien' => $t['jenis'],
                'no_bpjs' => $t['bpjs'],
                'keluhan' => $t['keluhan'],
                'status' => $t['status'],
                'called_at' => $t['called'],
                'completed_at' => $t['completed'],
            ]);
        }
    }
}
