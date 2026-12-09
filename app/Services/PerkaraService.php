<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\MutasiKasData;
use App\Enums\JenisKreditur;
use App\Enums\JenisMutasi;
use App\Enums\PerkaraStatus;
use App\Enums\TagihanStatus;
use App\Models\DaftarTagihan;
use App\Models\DebiturPailit;
use App\Models\DividenHak;
use App\Models\Kreditur;
use App\Models\Perkara;
use App\Models\SubBukuKasUpk;
use Illuminate\Support\Facades\DB;

class PerkaraService
{
    public function __construct(
        public BukuKasService $bukuKasService,
        public AuditLogService $auditLogService
    ) {}

    /**
     * Register a new bankruptcy case along with its debtor and dedicated UPK sub-account.
     *
     * @param array{
     *     nama_debitur: string,
     *     identitas_debitur?: string|null,
     *     alamat_debitur?: string|null,
     *     nomor_register_niaga: string,
     *     pengadilan_niaga: string,
     *     tanggal_putusan_pailit: string,
     *     kurator_id?: int|null,
     *     deskripsi?: string|null,
     *     agenda_sidang?: array<string, mixed>|null,
     *     aset_lelang?: array<int, array<string, mixed>>|null,
     *     pengumuman_resmi?: string|null
     * } $data
     */
    public function daftarkanPerkara(array $data): Perkara
    {
        return DB::transaction(function () use ($data): Perkara {
            $debitur = DebiturPailit::create([
                'nama' => $data['nama_debitur'],
                'identitas' => $data['identitas_debitur'] ?? null,
                'alamat' => $data['alamat_debitur'] ?? null,
            ]);

            $perkara = Perkara::create([
                'nomor_register_niaga' => $data['nomor_register_niaga'],
                'debitur_pailit_id' => $debitur->id,
                'pengadilan_niaga' => $data['pengadilan_niaga'],
                'tanggal_putusan_pailit' => $data['tanggal_putusan_pailit'],
                'status' => PerkaraStatus::Pengurusan,
                'kurator_id' => $data['kurator_id'] ?? null,
                'deskripsi' => $data['deskripsi'] ?? null,
                'agenda_sidang' => $data['agenda_sidang'] ?? null,
                'aset_lelang' => $data['aset_lelang'] ?? null,
                'pengumuman_resmi' => $data['pengumuman_resmi'] ?? null,
            ]);

            // Auto-generate virtual sub-account for UPK custody funds
            $virtualAcc = 'UPK-'.str_pad((string) $perkara->id, 6, '0', STR_PAD_LEFT);
            $this->bukuKasService->buatSubKas(
                perkara: $perkara,
                nomorRekeningVirtual: $virtualAcc,
                tanggalPembukuan: $data['tanggal_putusan_pailit']
            );

            $this->auditLogService->log(
                action: 'PERKARA_DIDAFTARKAN',
                auditable: $perkara,
                newValues: [
                    'nomor_register_niaga' => $perkara->nomor_register_niaga,
                    'pengadilan_niaga' => $perkara->pengadilan_niaga,
                    'sub_kas_va' => $virtualAcc,
                ]
            );

            return $perkara;
        });
    }

    /**
     * Register a creditor and their claim in the bankruptcy case.
     *
     * @param array{
     *     nama: string,
     *     nik_npwp: string,
     *     alamat?: string|null,
     *     telepon?: string|null,
     *     email?: string|null,
     *     jenis_kreditur: JenisKreditur,
     *     nominal_tagihan: float,
     *     nominal_diakui?: float,
     *     nominal_dibantah?: float,
     *     status?: TagihanStatus,
     *     catatan_kurator?: string|null,
     *     repo_dokumen?: string|null
     * } $data
     */
    public function daftarkanTagihanKreditur(Perkara $perkara, array $data): DaftarTagihan
    {
        return DB::transaction(function () use ($perkara, $data): DaftarTagihan {
            $kreditur = Kreditur::create([
                'perkara_id' => $perkara->id,
                'nama' => $data['nama'],
                'nik_npwp' => $data['nik_npwp'],
                'alamat' => $data['alamat'] ?? null,
                'telepon' => $data['telepon'] ?? null,
                'email' => $data['email'] ?? null,
            ]);

            $nominalDiakui = $data['nominal_diakui'] ?? $data['nominal_tagihan'];
            $nominalDibantah = $data['nominal_dibantah'] ?? 0.00;
            $status = $data['status'] ?? TagihanStatus::Diakui;

            $tagihan = DaftarTagihan::create([
                'kreditur_id' => $kreditur->id,
                'perkara_id' => $perkara->id,
                'jenis_kreditur' => $data['jenis_kreditur'],
                'nominal_tagihan' => $data['nominal_tagihan'],
                'nominal_diakui' => $nominalDiakui,
                'nominal_dibantah' => $nominalDibantah,
                'status' => $status,
                'catatan_kurator' => $data['catatan_kurator'] ?? null,
                'repo_dokumen' => $data['repo_dokumen'] ?? null,
            ]);

            $this->auditLogService->log(
                action: 'TAGIHAN_KREDITUR_DIDAFTARKAN',
                auditable: $tagihan,
                newValues: [
                    'kreditur' => $kreditur->nama,
                    'jenis_kreditur' => $tagihan->jenis_kreditur->value,
                    'nominal_tagihan' => $tagihan->nominal_tagihan,
                    'nominal_diakui' => $tagihan->nominal_diakui,
                ]
            );

            return $tagihan;
        });
    }

    /**
     * Establish dividend allocation for a recognized creditor claim.
     */
    public function tetapkanDividen(
        DaftarTagihan $tagihan,
        float $nominalDividen,
        int $tahapPembagian,
        string $tanggalPenetapan,
        ?string $keterangan = null
    ): DividenHak {
        return DB::transaction(function () use ($tagihan, $nominalDividen, $tahapPembagian, $tanggalPenetapan, $keterangan): DividenHak {
            $dividen = DividenHak::create([
                'daftar_tagihan_id' => $tagihan->id,
                'kreditur_id' => $tagihan->kreditur_id,
                'perkara_id' => $tagihan->perkara_id,
                'tahap_pembagian' => $tahapPembagian,
                'nominal_dividen' => $nominalDividen,
                'is_claimed' => false,
                'tanggal_penetapan' => $tanggalPenetapan,
                'keterangan' => $keterangan,
            ]);

            $this->auditLogService->log(
                action: 'DIVIDEN_DITETAPKAN',
                auditable: $dividen,
                newValues: [
                    'perkara_id' => $dividen->perkara_id,
                    'kreditur_id' => $dividen->kreditur_id,
                    'nominal_dividen' => $nominalDividen,
                    'tahap_pembagian' => $tahapPembagian,
                ]
            );

            return $dividen;
        });
    }

    /**
     * Deposit funds (e.g. auction proceeds or custody deposit) into UPK sub-account.
     */
    public function setorDanaUpk(
        Perkara $perkara,
        float $nominal,
        string $keterangan,
        ?string $referensiVoucher = null,
        ?int $userId = null
    ): void {
        $perkara->loadMissing('subBukuKasUpk');
        /** @var SubBukuKasUpk $subKas */
        $subKas = $perkara->subBukuKasUpk;

        $this->bukuKasService->catatMutasi(new MutasiKasData(
            subBukuKasId: $subKas->id,
            jenisMutasi: JenisMutasi::Kredit,
            nominal: $nominal,
            keterangan: $keterangan,
            referensiVoucher: $referensiVoucher,
            userId: $userId
        ));
    }
}
