<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\DTOs\ApprovalDecisionData;
use App\Exceptions\InvalidKlaimStatusTransitionException;
use App\Exceptions\SaldoTidakMencukupiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApprovalDecisionRequest;
use App\Http\Requests\PencairanSp2dRequest;
use App\Http\Resources\PermohonanKlaimResource;
use App\Models\PermohonanKlaim;
use App\Services\KlaimApprovalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class KlaimApprovalController extends Controller
{
    public function __construct(public KlaimApprovalService $klaimApprovalService) {}

    /**
     * List all claim applications with status and search filters.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = PermohonanKlaim::with([
            'kreditur',
            'perkara',
            'dividenHak',
            'verifikatorUser',
            'kuratorUser',
            'pimpinanUser',
            'bendaharaUser',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = (string) $request->input('search');
            $query->where(function ($q) use ($search): void {
                $q->where('nomor_tiket', 'like', "%{$search}%")
                    ->orWhere('nama_pemohon', 'like', "%{$search}%")
                    ->orWhereHas('kreditur', function ($kq) use ($search): void {
                        $kq->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        $klaims = $query->latest('id')->paginate(15);

        return PermohonanKlaimResource::collection($klaims);
    }

    /**
     * Show claim application detail.
     */
    public function show(PermohonanKlaim $klaim): PermohonanKlaimResource
    {
        $klaim->load([
            'kreditur',
            'perkara',
            'dividenHak',
            'verifikatorUser',
            'kuratorUser',
            'pimpinanUser',
            'bendaharaUser',
            'rejectedByUser',
        ]);

        return new PermohonanKlaimResource($klaim);
    }

    /**
     * Tier 1 Approval: Document verification by Verifikator staff.
     */
    public function verifikasiBerkas(ApprovalDecisionRequest $request, PermohonanKlaim $klaim): JsonResponse
    {
        try {
            $decision = new ApprovalDecisionData(
                approved: (bool) $request->input('approved'),
                userId: (int) (Auth::id() ?? 1),
                catatan: $request->input('catatan'),
                alasanPenolakan: $request->input('alasan_penolakan')
            );

            $updated = $this->klaimApprovalService->verifikasiBerkas($klaim, $decision);

            return response()->json([
                'message' => $decision->approved ? 'Verifikasi berkas disetujui.' : 'Permohonan klaim ditolak pada tahap verifikasi berkas.',
                'data' => new PermohonanKlaimResource($updated),
            ]);
        } catch (InvalidKlaimStatusTransitionException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Tier 2 Approval: Legal validation by Kurator.
     */
    public function validasiKurator(ApprovalDecisionRequest $request, PermohonanKlaim $klaim): JsonResponse
    {
        try {
            $decision = new ApprovalDecisionData(
                approved: (bool) $request->input('approved'),
                userId: (int) (Auth::id() ?? 1),
                catatan: $request->input('catatan'),
                alasanPenolakan: $request->input('alasan_penolakan')
            );

            $updated = $this->klaimApprovalService->validasiKurator($klaim, $decision);

            return response()->json([
                'message' => $decision->approved ? 'Validasi kurator berhasil.' : 'Permohonan klaim ditolak oleh kurator.',
                'data' => new PermohonanKlaimResource($updated),
            ]);
        } catch (InvalidKlaimStatusTransitionException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Tier 3 Approval: Authorisation by Pimpinan / Pengawas.
     */
    public function setujuiPimpinan(ApprovalDecisionRequest $request, PermohonanKlaim $klaim): JsonResponse
    {
        try {
            $decision = new ApprovalDecisionData(
                approved: (bool) $request->input('approved'),
                userId: (int) (Auth::id() ?? 1),
                catatan: $request->input('catatan'),
                alasanPenolakan: $request->input('alasan_penolakan')
            );

            $updated = $this->klaimApprovalService->setujuiPimpinan($klaim, $decision);

            return response()->json([
                'message' => $decision->approved ? 'Persetujuan pimpinan berhasil diterbitkan.' : 'Permohonan klaim ditolak oleh pimpinan.',
                'data' => new PermohonanKlaimResource($updated),
            ]);
        } catch (InvalidKlaimStatusTransitionException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Tier 4 Execution: SP2D issuance and fund disbursement by Bendahara.
     */
    public function cairkanDana(PencairanSp2dRequest $request, PermohonanKlaim $klaim): JsonResponse
    {
        try {
            $decision = new ApprovalDecisionData(
                approved: true,
                userId: (int) (Auth::id() ?? 1),
                catatan: $request->input('catatan'),
                sp2dNomor: (string) $request->input('sp2d_nomor'),
                sp2dTanggal: (string) $request->input('sp2d_tanggal')
            );

            $updated = $this->klaimApprovalService->cairkanDana($klaim, $decision);

            return response()->json([
                'message' => 'Pencairan dana hak UPK berhasil dibukukan dan SP2D resmi diterbitkan.',
                'data' => new PermohonanKlaimResource($updated),
            ]);
        } catch (InvalidKlaimStatusTransitionException|SaldoTidakMencukupiException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
