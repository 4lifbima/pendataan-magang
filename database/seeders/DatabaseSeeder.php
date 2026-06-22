<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Magang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin
        User::create([
            'name' => 'Administrator Utama',
            'email' => 'admin@magang.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Seed Mahasiswa Test
        $mahasiswaTest = User::create([
            'name' => 'Ahmad Rian',
            'email' => 'mahasiswa@magang.com',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);

        // Link magang record to Mahasiswa Test
        Magang::create([
            'nim_anggota_1' => '2209106015',
            'nama_anggota_1' => 'Ahmad Rian',
            'nim_anggota_2' => '2209106030',
            'nama_anggota_2' => 'Siti Rahma',
            'instansi' => 'Badan Perencanaan Pembangunan Daerah (BAPPEDA)',
            'kecamatan' => 'Samarinda Kota',
            'kabupaten_kota' => 'Kota Samarinda',
            'rencana_aplikasi' => "Sistem Informasi Geografis Pemetaan Fasilitas Publik Kota Samarinda.\n\nAplikasi berbasis web ini memetakan fasilitas umum seperti sekolah, rumah sakit, dan kantor polisi untuk kebutuhan analisis tata ruang.",
            'durasi' => '4 Bulan',
            'status_lokasi' => 'Belum Fix',
            'is_verified' => false,
            'user_id' => $mahasiswaTest->id,
        ]);

        // 3. Seed 10 other dummy Mahasiswas & Magangs
        $dummyStudents = [
            [
                'name' => 'Dwi Saputra',
                'email' => 'dwi@magang.com',
                'nim_1' => '2209106001',
                'nim_2' => '2209106002',
                'nama_2' => 'Eka Wijaya',
                'instansi' => 'Dinas Komunikasi dan Informatika (Diskominfo)',
                'kecamatan' => 'Samarinda Ulu',
                'kabupaten_kota' => 'Kota Samarinda',
                'rencana_aplikasi' => 'Pengembangan Portal Pengaduan Masyarakat Terintegrasi.',
                'durasi' => '4 Bulan',
                'status_lokasi' => 'Fix',
                'is_verified' => true,
            ],
            [
                'name' => 'Fajar Nugraha',
                'email' => 'fajar@magang.com',
                'nim_1' => '2209106003',
                'nim_2' => null,
                'nama_2' => null,
                'instansi' => 'Kantor Imigrasi Kelas I Samarinda',
                'kecamatan' => 'Sungai Pinang',
                'kabupaten_kota' => 'Kota Samarinda',
                'rencana_aplikasi' => 'Sistem Antrean Online Berbasis WhatsApp Gateway.',
                'durasi' => '1.5 Bulan',
                'status_lokasi' => 'Belum Fix',
                'is_verified' => false,
            ],
            [
                'name' => 'Gita Lestari',
                'email' => 'gita@magang.com',
                'nim_1' => '2209106005',
                'nim_2' => '2209106006',
                'nama_2' => 'Hadi Wibowo',
                'instansi' => 'Dinas Pendidikan dan Kebudayaan',
                'kecamatan' => 'Tenggarong',
                'kabupaten_kota' => 'Kabupaten Kutai Kartanegara',
                'rencana_aplikasi' => 'Sistem Informasi Pendataan Beasiswa Daerah Prestasi.',
                'durasi' => '4 Bulan',
                'status_lokasi' => 'Fix',
                'is_verified' => true,
            ],
            [
                'name' => 'Indra Lesmana',
                'email' => 'indra@magang.com',
                'nim_1' => '2209106008',
                'nim_2' => '2209106009',
                'nama_2' => 'Julia Kartika',
                'instansi' => 'Rumah Sakit Umum Daerah AWS',
                'kecamatan' => 'Samarinda Ulu',
                'kabupaten_kota' => 'Kota Samarinda',
                'rencana_aplikasi' => 'Sistem Manajemen Inventaris Alat Medis Berbasis Web.',
                'durasi' => '4 Bulan',
                'status_lokasi' => 'Belum Fix',
                'is_verified' => false,
            ],
            [
                'name' => 'Kurniawan Pratama',
                'email' => 'kurnia@magang.com',
                'nim_1' => '2209106012',
                'nim_2' => null,
                'nama_2' => null,
                'instansi' => 'Dinas Perpustakaan dan Kearsipan Daerah',
                'kecamatan' => 'Palaran',
                'kabupaten_kota' => 'Kota Samarinda',
                'rencana_aplikasi' => 'Katalog Digital Buku Langka dan Naskah Kuno.',
                'durasi' => '1.5 Bulan',
                'status_lokasi' => 'Fix',
                'is_verified' => true,
            ],
            [
                'name' => 'Larasati Putri',
                'email' => 'laras@magang.com',
                'nim_1' => '2209106018',
                'nim_2' => '2209106019',
                'nama_2' => 'Muhammad Rizky',
                'instansi' => 'Kantor Wilayah Kementerian Agama',
                'kecamatan' => 'Loa Janan Ilir',
                'kabupaten_kota' => 'Kota Samarinda',
                'rencana_aplikasi' => 'Aplikasi Pendaftaran Nikah Online Terintegrasi.',
                'durasi' => '4 Bulan',
                'status_lokasi' => 'Belum Fix',
                'is_verified' => false,
            ],
            [
                'name' => 'Novi Haryanti',
                'email' => 'novi@magang.com',
                'nim_1' => '2209106021',
                'nim_2' => '2209106022',
                'nama_2' => 'Oki Setiawan',
                'instansi' => 'Dinas Kehutanan Provinsi',
                'kecamatan' => 'Tenggarong Seberang',
                'kabupaten_kota' => 'Kabupaten Kutai Kartanegara',
                'rencana_aplikasi' => 'Sistem Pemantauan Titik Panas Hutan (Hotspot) Realtime.',
                'durasi' => '4 Bulan',
                'status_lokasi' => 'Fix',
                'is_verified' => true,
            ],
            [
                'name' => 'Putra Ramadhan',
                'email' => 'putra@magang.com',
                'nim_1' => '2209106024',
                'nim_2' => null,
                'nama_2' => null,
                'instansi' => 'Dinas Sosial Kota Balikpapan',
                'kecamatan' => 'Balikpapan Kota',
                'kabupaten_kota' => 'Kota Balikpapan',
                'rencana_aplikasi' => 'Aplikasi Pengajuan Bantuan Logistik Bencana Alam.',
                'durasi' => '1.5 Bulan',
                'status_lokasi' => 'Belum Fix',
                'is_verified' => false,
            ],
            [
                'name' => 'Qori Anisa',
                'email' => 'qori@magang.com',
                'nim_1' => '2209106026',
                'nim_2' => '2209106027',
                'nama_2' => 'Rian Hidayat',
                'instansi' => 'Badan Pusat Statistik (BPS)',
                'kecamatan' => 'Sungai Kunjang',
                'kabupaten_kota' => 'Kota Samarinda',
                'rencana_aplikasi' => 'Visualisasi Data Sensus Penduduk Berbasis Peta Interaktif.',
                'durasi' => '4 Bulan',
                'status_lokasi' => 'Fix',
                'is_verified' => true,
            ],
            [
                'name' => 'Syarif Hidayat',
                'email' => 'syarif@magang.com',
                'nim_1' => '2209106032',
                'nim_2' => '2209106033',
                'nama_2' => 'Tania Amelia',
                'instansi' => 'Dinas Lingkungan Hidup',
                'kecamatan' => 'Sambutan',
                'kabupaten_kota' => 'Kota Samarinda',
                'rencana_aplikasi' => 'Sistem Jadwal Pengangkutan Sampah dan Pengaduan TPS.',
                'durasi' => '4 Bulan',
                'status_lokasi' => 'Belum Fix',
                'is_verified' => false,
            ]
        ];

        foreach ($dummyStudents as $key => $student) {
            $user = User::create([
                'name' => $student['name'],
                'email' => $student['email'],
                'password' => bcrypt('password'),
                'role' => 'mahasiswa',
            ]);

            Magang::create([
                'nim_anggota_1' => $student['nim_1'],
                'nama_anggota_1' => $student['name'],
                'nim_anggota_2' => $student['nim_2'],
                'nama_anggota_2' => $student['nama_2'],
                'instansi' => $student['instansi'],
                'kecamatan' => $student['kecamatan'],
                'kabupaten_kota' => $student['kabupaten_kota'],
                'rencana_aplikasi' => $student['rencana_aplikasi'],
                'durasi' => $student['durasi'],
                'status_lokasi' => $student['status_lokasi'],
                'is_verified' => $student['is_verified'],
                'user_id' => $user->id,
            ]);
        }
    }
}
