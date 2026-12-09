<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDanaTitipanRequest;
use App\Models\DanaTitipanUpk;
use App\Models\Perkara;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DanaTitipanController extends Controller
{
    public function __construct(public AuditLogService $auditLogService) {}

    /**
     * List all Dana Titipan UPK with optional filtering.
     */
    public function index(Request $request): JsonResponse
    {
        $query = DanaTitipanUpk::with(['perkara.debiturPailit'])
            ->latest('tanggal_perolehan');

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_subjek_hukum', 'like', "%{$search}%")
                    ->orWhere('nomor_register', 'like', "%{$search}%")
                    ->orWhere('asal_perolehan', 'like', "%{$search}%")
                    ->orWhere('dasar_hukum', 'like', "%{$search}%");
            });
        }

        if ($jenisUpk = $request->input('jenis_upk')) {
            $query->where('jenis_upk', $jenisUpk);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $items = $query->paginate(15);

        return response()->json($items);
    }

    /**
     * Store newly recorded Dana Titipan UPK.
     */
    public function store(StoreDanaTitipanRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $tanggalPerolehan = Carbon::parse($validated['tanggal_perolehan']);
        // Default batas daluwarsa: 30 tahun dari tanggal perolehan (Pasal 1967 KUHPerdata)
        $batasDaluwarsa = ! empty($validated['batas_daluwarsa'])
            ? Carbon::parse($validated['batas_daluwarsa'])
            : $tanggalPerolehan->copy()->addYears(30);

        $subBukuKasId = null;
        if (! empty($validated['perkara_id'])) {
            $perkara = Perkara::with('subBukuKasUpk')->find($validated['perkara_id']);
            $subBukuKasId = $perkara?->subBukuKasUpk?->id;
        }

        $danaTitipan = DanaTitipanUpk::create([
            'nomor_register' => DanaTitipanUpk::generateNomorRegister(),
            'jenis_upk' => $validated['jenis_upk'],
            'nama_subjek_hukum' => $validated['nama_subjek_hukum'],
            'asal_perolehan' => $validated['asal_perolehan'],
            'nominal' => (float) $validated['nominal'],
            'tanggal_perolehan' => $tanggalPerolehan->toDateString(),
            'dasar_hukum' => $validated['dasar_hukum'],
            'batas_daluwarsa' => $batasDaluwarsa->toDateString(),
            'status' => 'tersimpan',
            'perkara_id' => $validated['perkara_id'] ?? null,
            'sub_buku_kas_upk_id' => $subBukuKasId,
            'keterangan' => $validated['keterangan'] ?? null,
            'created_by_user_id' => Auth::id(),
        ]);

        $this->auditLogService->log(
            action: 'RECORD_DANA_TITIPAN_UPK',
            auditable: $danaTitipan,
            newValues: [
                'nomor_register' => $danaTitipan->nomor_register,
                'jenis_upk' => $danaTitipan->jenis_upk->value,
                'nama_subjek_hukum' => $danaTitipan->nama_subjek_hukum,
                'nominal' => $danaTitipan->nominal,
                'tanggal_perolehan' => $danaTitipan->tanggal_perolehan->toDateString(),
                'batas_daluwarsa' => $danaTitipan->batas_daluwarsa->toDateString(),
            ]
        );

        return response()->json([
            'message' => 'Pencatatan data dana titipan UPK berhasil disimpan.',
            'data' => $danaTitipan,
        ], 201);
    }

    /**
     * Public transparency list of Dana Titipan UPK.
     */
    public function publicList(Request $request): JsonResponse
    {
        $query = DanaTitipanUpk::latest('tanggal_perolehan');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_subjek_hukum', 'like', "%{$search}%")
                    ->orWhere('nomor_register', 'like', "%{$search}%")
                    ->orWhere('asal_perolehan', 'like', "%{$search}%")
                    ->orWhere('dasar_hukum', 'like', "%{$search}%");
            });
        }

        $items = $query->take(20)->get()->map(function (DanaTitipanUpk $item) {
            return [
                'id' => $item->id,
                'nomor_register' => $item->nomor_register,
                'jenis_upk' => $item->jenis_upk->value,
                'jenis_upk_label' => $item->jenis_upk->label(),
                'nama_subjek_hukum' => $item->nama_subjek_hukum_masked,
                'asal_perolehan' => $item->asal_perolehan,
                'nominal' => (float) $item->nominal,
                'nominal_format' => 'Rp '.number_format((float) $item->nominal, 2, ',', '.'),
                'tanggal_perolehan' => $item->tanggal_perolehan->format('d/m/Y'),
                'dasar_hukum' => $item->dasar_hukum,
                'batas_daluwarsa' => $item->batas_daluwarsa->format('d/m/Y'),
                'aging_hari' => $item->aging_hari,
                'aging_teks' => $item->aging_teks,
                'aging_kategori' => $item->aging_kategori,
                'aging_badge_class' => $item->aging_badge_class,
                'sisa_waktu_daluwarsa' => $item->sisa_waktu_daluwarsa,
                'status' => $item->status,
            ];
        });

        return response()->json([
            'data' => $items,
        ]);
    }
}
