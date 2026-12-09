<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\JenisKreditur;
use App\Enums\JenisUpk;
use App\Enums\UserRole;
use App\Models\DanaTitipanUpk;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\BukuKasService;
use App\Services\PerkaraService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $auditService = new AuditLogService;
        $bukuKasService = new BukuKasService($auditService);
        $perkaraService = new PerkaraService($bukuKasService, $auditService);

        // 1. Seed System Users for all roles
        User::firstOrCreate(
            ['email' => 'admin@upk-kepailitan.go.id'],
            [
                'name' => 'Administrator Sistem',
                'password' => Hash::make('password123'),
                'role' => UserRole::Admin,
            ]
        );

        User::firstOrCreate(
            ['email' => 'verifikator@upk-kepailitan.go.id'],
            [
                'name' => 'Ahmad Fathoni, S.H. (Staf Verifikator)',
                'password' => Hash::make('password123'),
                'role' => UserRole::Verifikator,
            ]
        );

        $kurator = User::firstOrCreate(
            ['email' => 'kurator@upk-kepailitan.go.id'],
            [
                'name' => 'Bambang Sudiro, S.H., M.Kn. (Kurator)',
                'password' => Hash::make('password123'),
                'role' => UserRole::Kurator,
            ]
        );

        User::firstOrCreate(
            ['email' => 'pimpinan@upk-kepailitan.go.id'],
            [
                'name' => 'Dr. H. Hendra Wijaya, S.H., M.H. (Pimpinan Pengawas)',
                'password' => Hash::make('password123'),
                'role' => UserRole::Pimpinan,
            ]
        );

        $bendahara = User::firstOrCreate(
            ['email' => 'bendahara@upk-kepailitan.go.id'],
            [
                'name' => 'Siti Rahmawati, S.E., Ak. (Bendahara UPK)',
                'password' => Hash::make('password123'),
                'role' => UserRole::Bendahara,
            ]
        );

        // 2. Perkara 1: PT Nusantara Steel Industri (Pemberesan di PN Niaga Jakarta Pusat)
        $perkara1 = $perkaraService->daftarkanPerkara([
            'nama_debitur' => 'PT Nusantara Steel Industri (Dalam Pailit)',
            'identitas_debitur' => '01.345.678.9-012.000',
            'alamat_debitur' => 'Kawasan Industri Pulogadung Kav. 12, Jakarta Timur',
            'nomor_register_niaga' => '15/Pdt.Sus-Pailit/2025/PN.Niaga.Jkt.Pst',
            'pengadilan_niaga' => 'Pengadilan Niaga pada Pengadilan Negeri Jakarta Pusat',
            'tanggal_putusan_pailit' => '2025-05-10',
            'kurator_id' => $kurator->id,
            'deskripsi' => 'Kepailitan perseroan produsen baja konstruksi dengan likuidasi boedel lelang pabrik dan inventaris.',
            'agenda_sidang' => [
                ['tanggal' => '2025-06-05', 'agenda' => 'Rapat Pencocokan Piutang & Verifikasi Pajak', 'lokasi' => 'Ruang Sidang Verifikasi PN Niaga'],
                ['tanggal' => '2025-09-12', 'agenda' => 'Lelang Eksekusi Boedel Tahap I (Tanah & Bangunan)', 'lokasi' => 'KPKNL Jakarta I'],
                ['tanggal' => '2026-04-10', 'agenda' => 'Sidang Pembagian Dividen Tahap Akhir', 'lokasi' => 'Ruang Tirta PN Niaga'],
            ],
            'aset_lelang' => [
                [
                    'nama' => 'Tanah & Bangunan Pabrik Baja (SHGB No. 112)',
                    'kategori' => 'Tanah & Bangunan',
                    'nilai_limit' => 2800000000.00,
                    'lokasi' => 'Kawasan Industri Pulogadung Kav. 12, Jakarta Timur',
                    'status' => 'Terjual Lelang KPKNL',
                    'gambar' => '/images/aset-lelang/pabrik-baja.svg',
                ],
                [
                    'nama' => '2 Unit Mesin Pemotong Baja CNC & Crane Pabrik',
                    'kategori' => 'Mesin & Inventaris',
                    'nilai_limit' => 700000000.00,
                    'lokasi' => 'Gudang II Pulogadung, Jakarta Timur',
                    'status' => 'Dalam Proses Lelang',
                    'gambar' => '/images/aset-lelang/mesin-cnc.svg',
                ],
            ],
            'pengumuman_resmi' => 'Diumumkan dalam Berita Negara RI No. 45/2025. Batas akhir pendaftaran tagihan telah lewat. Pembagian dividen tahap I & II sedang berlangsung.',
        ]);

        // Setor dana hasil lelang boedel ke Kas UPK Perkara 1: Rp 3.500.000.000
        $perkaraService->setorDanaUpk(
            perkara: $perkara1,
            nominal: 3500000000.00,
            keterangan: 'Hasil lelang eksekusi boedel pabrik baja via KPKNL Jakarta I',
            referensiVoucher: 'KPKNL-JKT1-2025/089',
            userId: $bendahara->id
        );

        // Kreditur 1: Bank Mandiri (Separatis)
        $t1 = $perkaraService->daftarkanTagihanKreditur($perkara1, [
            'nama' => 'PT Bank Mandiri (Persero) Tbk',
            'nik_npwp' => '01.000.012.1-093.000',
            'alamat' => 'Jl. Jend. Gatot Subroto Kav. 36-38, Jakarta',
            'telepon' => '021-5265045',
            'email' => 'special_asset@bankmandiri.co.id',
            'jenis_kreditur' => JenisKreditur::Separatis,
            'nominal_tagihan' => 1500000000.00,
            'nominal_diakui' => 1500000000.00,
            'repo_dokumen' => 'Akta Hak Tanggungan & BA Pencocokan #01',
        ]);
        $perkaraService->tetapkanDividen($t1, 1500000000.00, 1, '2025-10-01', 'Dividen Eksekusi Hak Tanggungan Separatis');

        // Kreditur 2: KPP Pratama Jakarta (Preferen Pajak)
        $t2 = $perkaraService->daftarkanTagihanKreditur($perkara1, [
            'nama' => 'Kantor Pelayanan Pajak Pratama Jakarta Pulogadung',
            'nik_npwp' => '00.123.456.7-001.000',
            'alamat' => 'Jl. Pemuda No. 1, Jakarta Timur',
            'jenis_kreditur' => JenisKreditur::Preferen,
            'nominal_tagihan' => 350000000.00,
            'nominal_diakui' => 350000000.00,
        ]);
        $perkaraService->tetapkanDividen($t2, 350000000.00, 1, '2025-10-01', 'Dividen Hak Istimewa Piutang Pajak Negara');

        // Kreditur 3: Budi Hartanto (Konkuren Supplier Logam)
        $t3 = $perkaraService->daftarkanTagihanKreditur($perkara1, [
            'nama' => 'Budi Hartanto (Toko Besi Maju)',
            'nik_npwp' => '3175041208850003',
            'alamat' => 'Jl. Bekasi Timur Raya No. 45, Jakarta Timur',
            'telepon' => '081234567890',
            'email' => 'budihartanto@gmail.com',
            'jenis_kreditur' => JenisKreditur::Konkuren,
            'nominal_tagihan' => 120000000.00,
            'nominal_diakui' => 120000000.00,
        ]);
        $perkaraService->tetapkanDividen($t3, 60000000.00, 1, '2025-10-01', 'Dividen Konkuren Prorata Tahap I (50%)');

        // Kreditur 4: CV Mitra Baja Perkasa (Konkuren)
        $t4 = $perkaraService->daftarkanTagihanKreditur($perkara1, [
            'nama' => 'CV Mitra Baja Perkasa',
            'nik_npwp' => '02.987.654.3-015.000',
            'alamat' => 'Jl. Raya Cakung Cilincing No. 88, Jakarta Utara',
            'jenis_kreditur' => JenisKreditur::Konkuren,
            'nominal_tagihan' => 80000000.00,
            'nominal_diakui' => 80000000.00,
        ]);
        $perkaraService->tetapkanDividen($t4, 40000000.00, 1, '2025-10-01', 'Dividen Konkuren Prorata Tahap I (50%)');

        // 3. Perkara 2: PT Cipta Sentosa Logistik (PN Niaga Surabaya)
        $perkara2 = $perkaraService->daftarkanPerkara([
            'nama_debitur' => 'PT Cipta Sentosa Logistik (Pailit)',
            'identitas_debitur' => '02.456.789.0-604.000',
            'alamat_debitur' => 'Jl. Tanjung Perak Barat No. 200, Surabaya',
            'nomor_register_niaga' => '08/Pdt.Sus-Pailit/2026/PN.Niaga.Sby',
            'pengadilan_niaga' => 'Pengadilan Niaga pada Pengadilan Negeri Surabaya',
            'tanggal_putusan_pailit' => '2026-01-18',
            'kurator_id' => $kurator->id,
            'deskripsi' => 'Kepailitan operator pergudangan logistik pelabuhan.',
            'agenda_sidang' => [
                ['tanggal' => '2026-02-28', 'agenda' => 'Rapat Kreditur Pertama', 'lokasi' => 'PN Niaga Surabaya'],
                ['tanggal' => '2026-04-15', 'agenda' => 'Pencocokan Piutang', 'lokasi' => 'PN Niaga Surabaya'],
            ],
            'aset_lelang' => [
                [
                    'nama' => 'Gudang Logistik & Kontainer Pelabuhan (SHGB No. 88)',
                    'kategori' => 'Tanah & Bangunan',
                    'nilai_limit' => 1250000000.00,
                    'lokasi' => 'Jl. Tanjung Perak Barat No. 200, Surabaya',
                    'status' => 'Siap Lelang KPKNL',
                    'gambar' => '/images/aset-lelang/gudang-logistik.svg',
                ],
                [
                    'nama' => '4 Unit Truk Kontainer Trailer Hino',
                    'kategori' => 'Kendaraan Operasional',
                    'nilai_limit' => 640000000.00,
                    'lokasi' => 'Pool Tanjung Perak, Surabaya',
                    'status' => 'Terdaftar Boedel',
                    'gambar' => '/images/aset-lelang/truk-kontainer.svg',
                ],
            ],
            'pengumuman_resmi' => 'Panggilan rapat pencocokan piutang bagi kreditur preferen & konkuren.',
        ]);

        $perkaraService->setorDanaUpk(
            perkara: $perkara2,
            nominal: 850000000.00,
            keterangan: 'Pencairan rekening bank debitur yang disita kurator',
            referensiVoucher: 'BCA-SBY-SITA/2026',
            userId: $bendahara->id
        );

        $t5 = $perkaraService->daftarkanTagihanKreditur($perkara2, [
            'nama' => 'Agus Priyono',
            'nik_npwp' => '3578011203770002',
            'alamat' => 'Jl. Kertajaya Indah No. 15, Surabaya',
            'telepon' => '081333444555',
            'email' => 'agus_priyono@yahoo.com',
            'jenis_kreditur' => JenisKreditur::Konkuren,
            'nominal_tagihan' => 150000000.00,
            'nominal_diakui' => 150000000.00,
        ]);
        $perkaraService->tetapkanDividen($t5, 50000000.00, 1, '2026-02-01', 'Dividen Tahap I');

        // 4. Perkara 3: Kas Tua untuk Uji Aging Analysis (Penetapan 2 tahun lalu belum diklaim)
        $perkara3 = $perkaraService->daftarkanPerkara([
            'nama_debitur' => 'PT Tekstil Sentosa Raya (Pailit)',
            'nomor_register_niaga' => '02/Pdt.Sus-Pailit/2023/PN.Niaga.Smg',
            'pengadilan_niaga' => 'Pengadilan Niaga Semarang',
            'tanggal_putusan_pailit' => '2023-03-10',
        ]);
        $perkaraService->setorDanaUpk($perkara3, 200000000.00, 'Sisa dividen konsinyasi tak terambil', 'KONSINYASI-SMG-23');

        $t6 = $perkaraService->daftarkanTagihanKreditur($perkara3, [
            'nama' => 'Suwandi (Pekerja / Upah Tertunggak)',
            'nik_npwp' => '3374021509650001',
            'jenis_kreditur' => JenisKreditur::Preferen,
            'nominal_tagihan' => 35000000.00,
            'nominal_diakui' => 35000000.00,
        ]);
        // Ditetapkan 22 bulan lalu (Kategori Peringatan 1-3 Tahun)
        $perkaraService->tetapkanDividen(
            tagihan: $t6,
            nominalDividen: 35000000.00,
            tahapPembagian: 1,
            tanggalPenetapan: Carbon::now()->subMonths(22)->toDateString(),
            keterangan: 'Dana UPK titipan sisa upah buruh belum diambil'
        );

        // 5. Seed Data Terbuka Dana Titipan UPK untuk Transparansi Publik & Landing Page
        $danaRecords = [
            [
                'nomor_register' => 'REG-UPK/2026/0001',
                'jenis_upk' => JenisUpk::SisaKepailitan,
                'nama_subjek_hukum' => 'PT Nusantara Steel Industri (Dalam Pailit)',
                'asal_perolehan' => 'Hasil Penjualan Lelang Eksekusi Boedel Pabrik via KPKNL',
                'nominal' => 3500000000.00,
                'tanggal_perolehan' => Carbon::now()->subMonths(2)->toDateString(), // < 6 Bulan
                'dasar_hukum' => 'Putusan PN Niaga No. 15/Pdt.Sus-Pailit/2025/PN.Niaga.Jkt.Pst jo. Risalah Lelang KPKNL No. 402/2025',
                'batas_daluwarsa' => Carbon::now()->subMonths(2)->addYears(30)->toDateString(),
                'status' => 'tersimpan',
                'perkara_id' => $perkara1->id,
                'keterangan' => 'Dana titipan kas hasil lelang eksekusi hak tanggungan boedel pabrik baja.',
            ],
            [
                'nomor_register' => 'REG-UPK/2025/0014',
                'jenis_upk' => JenisUpk::TransferDana,
                'nama_subjek_hukum' => 'PT Bahtera Logistik Gemilang',
                'asal_perolehan' => 'Penutupan Rekening Giro Operasional Debitur Pailit Bank BNI',
                'nominal' => 750000000.00,
                'tanggal_perolehan' => Carbon::now()->subMonths(8)->toDateString(), // 6 - 12 Bulan
                'dasar_hukum' => 'Penetapan Hakim Pengawas No. 08/PHP/2025/PN.Niaga.Sby',
                'batas_daluwarsa' => Carbon::now()->subMonths(8)->addYears(30)->toDateString(),
                'status' => 'tersimpan',
                'perkara_id' => $perkara2->id,
                'keterangan' => 'Saldo likuidasi kas rekening bank perseroan debitur.',
            ],
            [
                'nomor_register' => 'REG-UPK/2024/0029',
                'jenis_upk' => JenisUpk::Jht,
                'nama_subjek_hukum' => 'Suwandi (Kreditur Preferen Tenaga Kerja)',
                'asal_perolehan' => 'Sisa Pembagian Dividen Hak Upah Buruh Tidak Diambil',
                'nominal' => 35000000.00,
                'tanggal_perolehan' => Carbon::now()->subMonths(22)->toDateString(), // 1 - 3 Tahun
                'dasar_hukum' => 'Daftar Pembagian Tahap I No. 02/DP-Pailit/2023/PN.Niaga.Smg',
                'batas_daluwarsa' => Carbon::now()->subMonths(22)->addYears(30)->toDateString(),
                'status' => 'tersimpan',
                'perkara_id' => $perkara3->id,
                'keterangan' => 'Kreditur belum melengkapi rekening transfer untuk pencairan hak upah.',
            ],
            [
                'nomor_register' => 'REG-UPK/2022/0005',
                'jenis_upk' => JenisUpk::HartaLainnya,
                'nama_subjek_hukum' => 'H. Rahmat Effendi (Pihak Ketiga Konsinyasi)',
                'asal_perolehan' => 'Uang Titipan Konsinyasi Sengketa Kepemilikan Lahan Boedel',
                'nominal' => 180000000.00,
                'tanggal_perolehan' => Carbon::now()->subMonths(42)->toDateString(), // > 3 Tahun (Kritis)
                'dasar_hukum' => 'Penetapan Konsinyasi No. 19/Pdt.P/2022/PN.Jkt.Pst',
                'batas_daluwarsa' => Carbon::now()->subMonths(42)->addYears(30)->toDateString(),
                'status' => 'tersimpan',
                'perkara_id' => null,
                'keterangan' => 'Dana konsinyasi ganti rugi pembebasan lahan yang dititipkan di BHP.',
            ],
            [
                'nomor_register' => 'REG-UPK/2026/0002',
                'jenis_upk' => JenisUpk::SisaKepailitan,
                'nama_subjek_hukum' => 'CV Multi Sarana Tehnik',
                'asal_perolehan' => 'Uang Jaminan Penawaran Lelang Boedel Pailit (Wanprestasi)',
                'nominal' => 95000000.00,
                'tanggal_perolehan' => Carbon::now()->subDays(25)->toDateString(), // < 6 Bulan (Baru)
                'dasar_hukum' => 'Berita Acara Pembatalan Pemenang Lelang KPKNL No. 11/2026',
                'batas_daluwarsa' => Carbon::now()->subDays(25)->addYears(30)->toDateString(),
                'status' => 'tersimpan',
                'perkara_id' => $perkara1->id,
                'keterangan' => 'Jaminan lelang hangus yang disetorkan ke rekening kas penampungan UPK.',
            ],
            [
                'nomor_register' => 'REG-UPK/2023/0011',
                'jenis_upk' => JenisUpk::Afwezigheid,
                'nama_subjek_hukum' => 'Darmawan Siregar (Afwezig)',
                'asal_perolehan' => 'Pengamanan Tabungan Pemilik Tidak Diketahui Keberadaannya',
                'nominal' => 210000000.00,
                'tanggal_perolehan' => Carbon::now()->subMonths(30)->toDateString(),
                'dasar_hukum' => 'Penetapan PN Medan No. 77/Pdt.P/2023/PN.Mdn',
                'batas_daluwarsa' => Carbon::now()->subMonths(30)->addYears(30)->toDateString(),
                'status' => 'tersimpan',
                'perkara_id' => null,
                'keterangan' => 'Harta afwezigheid yang pengurusannya diserahkan kepada BHP.',
            ],
            [
                'nomor_register' => 'REG-UPK/2025/0021',
                'jenis_upk' => JenisUpk::HartaTakTerurus,
                'nama_subjek_hukum' => 'Alm. Sutrisno Hadi',
                'asal_perolehan' => 'Hasil Penjualan Harta Peninggalan Tidak Terurus',
                'nominal' => 125000000.00,
                'tanggal_perolehan' => Carbon::now()->subMonths(5)->toDateString(),
                'dasar_hukum' => 'Penetapan PN Medan No. 152/Pdt.P/2025/PN.Mdn',
                'batas_daluwarsa' => Carbon::now()->subMonths(5)->addYears(30)->toDateString(),
                'status' => 'tersimpan',
                'perkara_id' => null,
                'keterangan' => 'Harta peninggalan yang tidak diurus ahli waris (Pasal 1126 KUHPerdata).',
            ],
            [
                'nomor_register' => 'REG-UPK/2026/0008',
                'jenis_upk' => JenisUpk::Pailit,
                'nama_subjek_hukum' => 'PT Andalas Karya Mandiri (Dalam Pailit)',
                'asal_perolehan' => 'Penyetoran Boedel Pailit Hasil Pencairan Deposito Perusahaan',
                'nominal' => 485000000.00,
                'tanggal_perolehan' => Carbon::now()->subMonths(3)->toDateString(), // < 6 Bulan
                'dasar_hukum' => 'Putusan PN Niaga Medan No. 04/Pdt.Sus-Pailit/2026/PN.Niaga.Mdn',
                'batas_daluwarsa' => Carbon::now()->subMonths(3)->addYears(30)->toDateString(),
                'status' => 'tersimpan',
                'perkara_id' => $perkara1->id,
                'keterangan' => 'Dana boedel pailit yang diamankan pada rekening penampungan UPK BHP Medan.',
            ],
            [
                'nomor_register' => 'REG-UPK/2025/0033',
                'jenis_upk' => JenisUpk::Pailit,
                'nama_subjek_hukum' => 'CV Sumatra Jaya Konstruksi (Dalam Pailit)',
                'asal_perolehan' => 'Hasil Eksekusi Aset Kendaraan Operasional Debitur Pailit',
                'nominal' => 315000000.00,
                'tanggal_perolehan' => Carbon::now()->subMonths(10)->toDateString(), // 6 - 12 Bulan
                'dasar_hukum' => 'Putusan PN Niaga Medan No. 19/Pdt.Sus-Pailit/2025/PN.Niaga.Mdn jo. Risalah Lelang No. 88/2025',
                'batas_daluwarsa' => Carbon::now()->subMonths(10)->addYears(30)->toDateString(),
                'status' => 'tersimpan',
                'perkara_id' => $perkara2->id,
                'keterangan' => 'Hasil lelang aset bergerak milik debitur pailit menunggu daftar pembagian.',
            ],
            [
                'nomor_register' => 'REG-UPK/2024/0041',
                'jenis_upk' => JenisUpk::Pailit,
                'nama_subjek_hukum' => 'PT Medan Agro Sejahtera (Dalam Pailit)',
                'asal_perolehan' => 'Pelunasan Piutang Debitur Pailit dari Pihak Ketiga',
                'nominal' => 620000000.00,
                'tanggal_perolehan' => Carbon::now()->subMonths(18)->toDateString(), // 1 - 3 Tahun
                'dasar_hukum' => 'Penetapan Hakim Pengawas No. 12/PHP/2024/PN.Niaga.Mdn',
                'batas_daluwarsa' => Carbon::now()->subMonths(18)->addYears(30)->toDateString(),
                'status' => 'tersimpan',
                'perkara_id' => $perkara3->id,
                'keterangan' => 'Tagihan piutang usaha debitur pailit yang berhasil ditagih oleh kurator BHP.',
            ],
        ];

        foreach ($danaRecords as $item) {
            DanaTitipanUpk::updateOrCreate(
                ['nomor_register' => $item['nomor_register']],
                $item
            );
        }
    }
}
