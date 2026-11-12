<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\DTOs\PengajuanKlaimData;
use App\Enums\HubunganPemohon;
use App\Exceptions\DividenSudahDiklaimException;
use App\Http\Controllers\Controller;
use App\Http\Requests\PengajuanKlaimRequest;
use App\Http\Resources\PublicKlaimStatusResource;
use App\Services\KlaimApprovalService;
use Illuminate\Http\JsonResponse;

class PublicKlaimController extends Controller
{
    public function __construct(public KlaimApprovalService $klaimApprovalService) {}

    /**
     * Submit an online claim for UPK / dividend funds.
     */
    public function store(PengajuanKlaimRequest $request): JsonResponse
    {
        try {
            $data = new PengajuanKlaimData(
                dividenHakId: (int) $request->input('dividen_hak_id'),
                namaPemohon: (string) $request->input('nama_pemohon'),
                nikPemohon: (string) $request->input('nik_pemohon'),
                hubunganPemohon: HubunganPemohon::from((string) $request->input('hubungan_pemohon')),
                namaBank: (string) $request->input('nama_bank'),
                nomorRekening: (string) $request->input('nomor_rekening'),
                atasNamaRekening: (string) $request->input('atas_nama_rekening'),
                fileKtp: $request->input('file_ktp'),
                fileKk: $request->input('file_kk'),
                fileSuratKuasa: $request->input('file_surat_kuasa'),
                filePutusan: $request->input('file_putusan'),
                fileBukuRekening: $request->input('file_buku_rekening'),
            );

            $klaim = $this->klaimApprovalService->ajukanKlaim($data);
            $klaim->load(['perkara']);

            return response()->json([
                'message' => 'Permohonan klaim hak UPK berhasil diajukan.',
                'nomor_tiket' => $klaim->nomor_tiket,
                'data' => new PublicKlaimStatusResource($klaim),
            ], 201);
        } catch (DividenSudahDiklaimException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
