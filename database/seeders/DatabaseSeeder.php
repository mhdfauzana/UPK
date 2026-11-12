<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\DTOs\ApprovalDecisionData;
use App\DTOs\PengajuanKlaimData;
use App\Enums\HubunganPemohon;
use App\Enums\JenisKreditur;
use App\Enums\UserRole;
use App\Models\DanaTitipanUpk;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\BukuKasService;
use App\Services\KlaimApprovalService;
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
        $klaimService = new KlaimApprovalService($bukuKasService, $auditService);
        $perkaraService = new PerkaraService($bukuKasService, $auditService);

        // 1. Seed System Users for all roles
        $admin = User::firstOrCreate(
            ['email' => 'admin@upk-kepailitan.go.id'],
            [
                'name' => 'Administrator Sistem',
                'password' => Hash::make('password123'),
                'role' => UserRole::Admin,
            ]
        );

        $verifikator = User::firstOrCreate(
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

        $pimpinan = User::firstOrCreate(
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
        ]);
        $div1 = $perkaraService->tetapkanDividen($t1, 1500000000.00, 1, '2025-10-01', 'Dividen Eksekusi Hak Tanggungan Separatis');

        // Kreditur 2: KPP Pratama Jakarta (Preferen Pajak)
        $t2 = $perkaraService->daftarkanTagihanKreditur($perkara1, [
            'nama' => 'Kantor Pelayanan Pajak Pratama Jakarta Pulogadung',
            'nik_npwp' => '00.123.456.7-001.000',
            'alamat' => 'Jl. Pemuda No. 1, Jakarta Timur',
            'jenis_kreditur' => JenisKreditur::Preferen,
            'nominal_tagihan' => 350000000.00,
            'nominal_diakui' => 350000000.00,
        ]);
        $div2 = $perkaraService->tetapkanDividen($t2, 350000000.00, 1, '2025-10-01', 'Dividen Hak Istimewa Piutang Pajak Negara');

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
        $div3 = $perkaraService->tetapkanDividen($t3, 60000000.00, 1, '2025-10-01', 'Dividen Konkuren Prorata Tahap I (50%)');

        // Kreditur 4: CV Mitra Baja Perkasa (Konkuren)
        $t4 = $perkaraService->daftarkanTagihanKreditur($perkara1, [
            'nama' => 'CV Mitra Baja Perkasa',
            'nik_npwp' => '02.987.654.3-015.000',
            'alamat' => 'Jl. Raya Cakung Cilincing No. 88, Jakarta Utara',
            'jenis_kreditur' => JenisKreditur::Konkuren,
            'nominal_tagihan' => 80000000.00,
            'nominal_diakui' => 80000000.00,
        ]);
        $div4 = $perkaraService->tetapkanDividen($t4, 40000000.00, 1, '2025-10-01', 'Dividen Konkuren Prorata Tahap I (50%)');

        // 3. Buat contoh alur klaim aktif pada Perkara 1:
        // Klaim 1: Budi Hartanto mengajukan klaim -> sudah sampai pencairan (Dicairkan / SP2D terbit)
        $klaim1 = $klaimService->ajukanKlaim(new PengajuanKlaimData(
            dividenHakId: $div3->id,
            namaPemohon: 'Budi Hartanto',
            nikPemohon: '3175041208850003',
            hubunganPemohon: HubunganPemohon::DiriSendiri,
            namaBank: 'Bank Central Asia (BCA)',
            nomorRekening: '5420198888',
            atasNamaRekening: 'Budi Hartanto'
        ));
        $klaimService->verifikasiBerkas($klaim1, new ApprovalDecisionData(
            approved: true,
            userId: $verifikator->id,
            catatan: 'KTP, rekening, dan tanda terima tagihan asli telah dicocokkan.'
        ));
        $klaimService->validasiKurator($klaim1, new ApprovalDecisionData(
            approved: true,
            userId: $kurator->id,
            catatan: 'Sah terdaftar dalam daftar pembagian piutang berkekuatan hukum.'
        ));
        $klaimService->setujuiPimpinan($klaim1, new ApprovalDecisionData(
            approved: true,
            userId: $pimpinan->id,
            catatan: 'Disetujui pencairan Rp 60.000.000.'
        ));
        $klaimService->cairkanDana($klaim1, new ApprovalDecisionData(
            approved: true,
            userId: $bendahara->id,
            sp2dNomor: 'SP2D/UPK-JKT/2025/10/001',
            sp2dTanggal: '2025-10-15'
        ));

        // Klaim 2: CV Mitra Baja Perkasa -> sedang di tahap 2 (Menunggu Validasi Kurator)
        $klaim2 = $klaimService->ajukanKlaim(new PengajuanKlaimData(
            dividenHakId: $div4->id,
            namaPemohon: 'Irwan Setiawan, S.H.',
            nikPemohon: '3172081504820005',
            hubunganPemohon: HubunganPemohon::KuasaHukum,
            namaBank: 'Bank Mandiri',
            nomorRekening: '1230008765432',
            atasNamaRekening: 'CV Mitra Baja Perkasa'
        ));
        $klaimService->verifikasiBerkas($klaim2, new ApprovalDecisionData(
            approved: true,
            userId: $verifikator->id,
            catatan: 'Surat Kuasa bermeterai Rp 10.000 dan kartu advokat terverifikasi valid.'
        ));

        // 4. Perkara 2: PT Cipta Sentosa Logistik (PN Niaga Surabaya)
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

        // 5. Perkara 3: Kas Tua untuk Uji Aging Analysis (Penetapan 2 tahun lalu belum diklaim)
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

        // 6. Seed Data Terbuka Dana Titipan UPK untuk Transparansi Publik & Landing Page
        $danaRecords = [
            [
                'nomor_register' => 'REG-UPK/2026/0001',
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
        ];

        foreach ($danaRecords as $item) {
            DanaTitipanUpk::updateOrCreate(
                ['nomor_register' => $item['nomor_register']],
                $item
            );
        }
    }
}
