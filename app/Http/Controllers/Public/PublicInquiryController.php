<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\InquiryNikRequest;
use App\Http\Resources\PublicDividenResource;
use App\Http\Resources\PublicKlaimStatusResource;
use App\Models\DividenHak;
use App\Models\Kreditur;
use App\Models\PermohonanKlaim;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PublicInquiryController extends Controller
{
    /**
     * Search for unclaimed UPK / dividend funds using NIK or NPWP.
     * Complies with PDP regulations through SHA-256 hash lookup and data masking.
     */
    public function searchHakUpk(InquiryNikRequest $request): AnonymousResourceCollection|JsonResponse
    {
        $nikNpwp = (string) $request->input('nik_npwp');
        $hash = Kreditur::hashNikNpwp($nikNpwp);

        $krediturIds = Kreditur::where('nik_npwp_hash', $hash)->pluck('id');

        if ($krediturIds->isEmpty()) {
            return response()->json([
                'message' => 'Tidak ditemukan alokasi dana UPK / dividen kepailitan untuk identitas yang dimasukkan.',
                'data' => [],
            ], 404);
        }

        $dividens = DividenHak::whereIn('kreditur_id', $krediturIds)
            ->with(['kreditur', 'perkara.debiturPailit'])
            ->get();

        return PublicDividenResource::collection($dividens);
    }

    /**
     * Track progress of a claim ticket.
     */
    public function trackKlaim(string $nomorTiket): PublicKlaimStatusResource|JsonResponse
    {
        $klaim = PermohonanKlaim::where('nomor_tiket', strtoupper(trim($nomorTiket)))
            ->with(['perkara'])
            ->first();

        if (! $klaim) {
            return response()->json([
                'message' => 'Nomor tiket permohonan klaim tidak ditemukan.',
            ], 404);
        }

        return new PublicKlaimStatusResource($klaim);
    }
}
