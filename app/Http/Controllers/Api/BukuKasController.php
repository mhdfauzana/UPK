<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\DTOs\MutasiKasData;
use App\Enums\JenisMutasi;
use App\Exceptions\SaldoTidakMencukupiException;
use App\Exceptions\SubKasNotActiveException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMutasiRequest;
use App\Http\Resources\MutasiKasResource;
use App\Http\Resources\SubBukuKasResource;
use App\Models\SubBukuKasUpk;
use App\Services\BukuKasService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class BukuKasController extends Controller
{
    public function __construct(public BukuKasService $bukuKasService) {}

    /**
     * List all UPK sub-accounts.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $subKas = SubBukuKasUpk::with(['perkara.debiturPailit'])
            ->latest('id')
            ->paginate(15);

        return SubBukuKasResource::collection($subKas);
    }

    /**
     * Show sub-account detail and its cash mutations.
     */
    public function show(SubBukuKasUpk $subKas): JsonResponse
    {
        $subKas->load('perkara.debiturPailit');
        $mutasis = $this->bukuKasService->getMutasiHistory($subKas->id, 20);

        return response()->json([
            'sub_kas' => new SubBukuKasResource($subKas),
            'mutasi' => MutasiKasResource::collection($mutasis)->response()->getData(true),
        ]);
    }

    /**
     * Record a manual cash mutation (e.g. deposit from auction proceeds, interest, bank correction).
     */
    public function catatMutasi(StoreMutasiRequest $request): JsonResponse
    {
        try {
            $data = new MutasiKasData(
                subBukuKasId: (int) $request->input('sub_buku_kas_upk_id'),
                jenisMutasi: JenisMutasi::from((string) $request->input('jenis_mutasi')),
                nominal: (float) $request->input('nominal'),
                keterangan: (string) $request->input('keterangan'),
                referensiVoucher: $request->input('referensi_voucher'),
                userId: Auth::id()
            );

            $mutasi = $this->bukuKasService->catatMutasi($data);

            return response()->json([
                'message' => 'Mutasi buku kas UPK berhasil dibukukan.',
                'data' => new MutasiKasResource($mutasi),
            ], 201);
        } catch (SaldoTidakMencukupiException|SubKasNotActiveException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
