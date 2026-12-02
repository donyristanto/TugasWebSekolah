<?php

namespace Database\Seeders;

use App\Models\BukuTamu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuTamuSeeder extends Seeder
{
    /** Seed realistic sample visits with fictional identities and phone numbers. */
    public function run(): void
    {
        $legacyDummyNames = [
            'DUMMY - Andi Pratama',
            'DUMMY - Siti Rahmawati',
            'DUMMY - Budi Santoso',
            'DUMMY - Rina Kurnia',
            'DUMMY - Agus Setiawan',
            'DUMMY - Maya Lestari',
            'DUMMY - Dedi Firmansyah',
            'DUMMY - Nur Aisyah',
            'DUMMY - Fajar Hidayat',
            'DUMMY - Lina Marlina',
        ];

        $entries = [
            ['nama' => 'Andi Pratama', 'instansi' => 'Orang tua siswa', 'nomor_telepon' => '0812-7643-9185', 'status_pengunjung' => 'Orang tua/wali', 'alamat' => 'Kel. Beru, Kec. Wlingi, Kab. Blitar', 'pihak_yg_dituju' => 'Tata Usaha', 'tujuan' => 'Menyerahkan berkas pengajuan surat keterangan aktif sekolah.', 'keterangan' => 'Berkas sudah diterima untuk diperiksa oleh petugas tata usaha.', 'days_ago' => 0, 'hour' => 8, 'minute' => 15],
            ['nama' => 'Siti Rahmawati', 'instansi' => 'Orang tua siswa', 'nomor_telepon' => '0857-3196-4820', 'status_pengunjung' => 'Orang tua/wali', 'alamat' => 'Ds. Jegu, Kec. Sutojayan, Kab. Blitar', 'pihak_yg_dituju' => 'Bimbingan Konseling (BK)', 'tujuan' => 'Berkonsultasi mengenai kehadiran dan perkembangan belajar anak.', 'keterangan' => 'Datang sesuai jadwal konsultasi yang telah disepakati dengan guru BK.', 'days_ago' => 0, 'hour' => 9, 'minute' => 5],
            ['nama' => 'Budi Santoso', 'instansi' => 'Ikatan Alumni SMK PGRI Wlingi', 'nomor_telepon' => '0821-6749-2358', 'status_pengunjung' => 'Alumni', 'alamat' => 'Kel. Babadan, Kec. Wlingi, Kab. Blitar', 'pihak_yg_dituju' => 'Kepala Sekolah', 'tujuan' => 'Menyampaikan undangan kegiatan temu alumni dan berbagi karier.', 'keterangan' => 'Undangan dititipkan di bagian tata usaha untuk diteruskan kepada kepala sekolah.', 'days_ago' => 1, 'hour' => 10, 'minute' => 20],
            ['nama' => 'Rina Kurniawati', 'instansi' => 'PT Mitra Karya Nusantara', 'nomor_telepon' => '0813-9527-4061', 'status_pengunjung' => 'Mitra industri', 'alamat' => 'Kec. Sananwetan, Kota Blitar', 'pihak_yg_dituju' => 'Wakil Kepala Sekolah', 'tujuan' => 'Koordinasi penempatan siswa untuk praktik kerja lapangan semester depan.', 'keterangan' => 'Membawa rancangan jadwal dan kuota peserta untuk dibahas bersama pihak sekolah.', 'days_ago' => 1, 'hour' => 11, 'minute' => 10],
            ['nama' => 'Agus Setiawan', 'instansi' => 'Orang tua siswa', 'nomor_telepon' => '0852-4831-7694', 'status_pengunjung' => 'Orang tua/wali', 'alamat' => 'Ds. Tegalrejo, Kec. Selopuro, Kab. Blitar', 'pihak_yg_dituju' => 'Guru', 'tujuan' => 'Menyerahkan surat izin dan dokumen pendukung ketidakhadiran siswa.', 'keterangan' => 'Dokumen diserahkan langsung kepada wali kelas.', 'days_ago' => 2, 'hour' => 8, 'minute' => 40],
            ['nama' => 'Maya Lestari', 'instansi' => 'SMP asal calon peserta didik', 'nomor_telepon' => '0819-2068-5371', 'status_pengunjung' => 'Calon siswa', 'alamat' => 'Kel. Talun, Kec. Talun, Kab. Blitar', 'pihak_yg_dituju' => 'Tata Usaha', 'tujuan' => 'Meminta informasi persyaratan dan jadwal pendaftaran peserta didik baru.', 'keterangan' => 'Informasi brosur dan alur pendaftaran sudah diberikan kepada pengunjung.', 'days_ago' => 2, 'hour' => 9, 'minute' => 25],
            ['nama' => 'Dedi Firmansyah', 'instansi' => 'Dinas Pendidikan Kabupaten Blitar', 'nomor_telepon' => '0822-5984-1637', 'status_pengunjung' => 'Instansi pemerintah', 'alamat' => 'Kec. Kanigoro, Kab. Blitar', 'pihak_yg_dituju' => 'Kepala Sekolah', 'tujuan' => 'Koordinasi jadwal sosialisasi program pendidikan dan pendataan sekolah.', 'keterangan' => 'Pertemuan berlangsung di ruang kepala sekolah.', 'days_ago' => 3, 'hour' => 10, 'minute' => 0],
            ['nama' => 'Nur Aisyah', 'instansi' => 'Orang tua siswa', 'nomor_telepon' => '0856-7319-8042', 'status_pengunjung' => 'Orang tua/wali', 'alamat' => 'Ds. Ngadirenggo, Kec. Wlingi, Kab. Blitar', 'pihak_yg_dituju' => 'Guru', 'tujuan' => 'Menyerahkan dokumen persyaratan pengajuan bantuan pendidikan.', 'keterangan' => 'Dokumen akan diverifikasi oleh wali kelas sebelum diteruskan ke bagian terkait.', 'days_ago' => 4, 'hour' => 8, 'minute' => 30],
            ['nama' => 'Fajar Hidayat', 'instansi' => 'Alumni SMK PGRI Wlingi', 'nomor_telepon' => '0812-4937-6580', 'status_pengunjung' => 'Alumni', 'alamat' => 'Kel. Garum, Kec. Garum, Kab. Blitar', 'pihak_yg_dituju' => 'Tata Usaha', 'tujuan' => 'Mengajukan permohonan salinan ijazah untuk melengkapi persyaratan kerja.', 'keterangan' => 'Pengunjung diminta melengkapi formulir permohonan dan menunjukkan identitas.', 'days_ago' => 5, 'hour' => 13, 'minute' => 15],
            ['nama' => 'Lina Marlina', 'instansi' => 'CV Mitra Teknik Blitar', 'nomor_telepon' => '0851-8624-3907', 'status_pengunjung' => 'Mitra industri', 'alamat' => 'Kec. Kepanjenkidul, Kota Blitar', 'pihak_yg_dituju' => 'Wakil Kepala Sekolah', 'tujuan' => 'Menyampaikan informasi lowongan kerja teknisi bagi lulusan sekolah.', 'keterangan' => 'Informasi lowongan dan kualifikasi kandidat dititipkan untuk diteruskan kepada alumni.', 'days_ago' => 6, 'hour' => 14, 'minute' => 5],
        ];

        DB::transaction(function () use ($entries, $legacyDummyNames): void {
            foreach ($entries as $entry) {
                $daysAgo = $entry['days_ago'];
                $hour = $entry['hour'];
                $minute = $entry['minute'];
                unset($entry['days_ago'], $entry['hour'], $entry['minute']);

                $visitTime = now()->subDays($daysAgo)->setTime($hour, $minute);
                $attributes = $entry + [
                    'waktu_kunjungan' => $visitTime,
                    'created_at' => $visitTime,
                    'updated_at' => $visitTime,
                ];

                BukuTamu::updateOrCreate(['nama' => $entry['nama']], $attributes);
            }

            BukuTamu::whereIn('nama', $legacyDummyNames)->delete();
        });
    }
}
