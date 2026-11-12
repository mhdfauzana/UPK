<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\JenisKreditur;
use App\Enums\TagihanStatus;
use App\Http\Controllers\Controller;
use App\Models\DaftarTagihan;
use App\Models\Perkara;
use App\Services\PerkaraService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class PerkaraController extends Controller
{
    public function __construct(public PerkaraService $perkaraService) {}

    /**
     * List all bankruptcy cases with statistics.
     */
    public function index(Request $request): JsonResponse
    {
        $perkaras = Perkara::with(['debiturPailit', 'kurator', 'subBukuKasUpk'])
            ->withCount(['krediturs', 'daftarTagihans', 'dividenHaks', 'permohonanKlaims'])
            ->latest('id')
            ->paginate(15);

        return response()->json($perkaras);
    }

    /**
     * Register a new bankruptcy case.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_debitur' => ['required', 'string', 'max:255'],
            'identitas_debitur' => ['nullable', 'string', 'max:100'],
            'alamat_debitur' => ['nullable', 'string'],
            'nomor_register_niaga' => ['required', 'string', 'max:100', 'unique:perkaras,nomor_register_niaga'],
            'pengadilan_niaga' => ['required', 'string', 'max:255'],
            'tanggal_putusan_pailit' => ['required', 'date'],
            'kurator_id' => ['nullable', 'integer', 'exists:users,id'],
            'deskripsi' => ['nullable', 'string'],
            'agenda_sidang' => ['nullable', 'array'],
            'pengumuman_resmi' => ['nullable', 'string'],
        ]);

        $perkara = $this->perkaraService->daftarkanPerkara($validated);

        return response()->json([
            'message' => 'Perkara kepailitan berhasil didaftarkan dan sub-buku kas UPK telah terbentuk.',
            'data' => $perkara->load(['debiturPailit', 'subBukuKasUpk']),
        ], 201);
    }

    /**
     * Show case detail with creditors, sub-kas balance, and claims.
     */
    public function show(Perkara $perkara): JsonResponse
    {
        $perkara->load([
            'debiturPailit',
            'kurator',
            'subBukuKasUpk',
            'krediturs.daftarTagihans.dividenHaks',
        ]);

        return response()->json(['data' => $perkara]);
    }

    /**
     * Register creditor and debt claim.
     */
    public function storeTagihan(Request $request, Perkara $perkara): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik_npwp' => ['required', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string'],
            'email' => ['nullable', 'email'],
            'jenis_kreditur' => ['required', new Enum(JenisKreditur::class)],
            'nominal_tagihan' => ['required', 'numeric', 'gt:0'],
            'nominal_diakui' => ['nullable', 'numeric', 'gte:0'],
            'nominal_dibantah' => ['nullable', 'numeric', 'gte:0'],
            'status' => ['nullable', new Enum(TagihanStatus::class)],
            'catatan_kurator' => ['nullable', 'string'],
        ]);

        $validated['jenis_kreditur'] = JenisKreditur::from((string) $validated['jenis_kreditur']);
        if (isset($validated['status'])) {
            $validated['status'] = TagihanStatus::from((string) $validated['status']);
        }

        $tagihan = $this->perkaraService->daftarkanTagihanKreditur($perkara, $validated);

        return response()->json([
            'message' => 'Tagihan kreditur berhasil didaftarkan.',
            'data' => $tagihan->load('kreditur'),
        ], 201);
    }

    /**
     * Set dividend allocation for a recognized claim.
     */
    public function tetapkanDividen(Request $request, DaftarTagihan $tagihan): JsonResponse
    {
        $validated = $request->validate([
            'nominal_dividen' => ['required', 'numeric', 'gt:0'],
            'tahap_pembagian' => ['required', 'integer', 'min:1'],
            'tanggal_penetapan' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $dividen = $this->perkaraService->tetapkanDividen(
            tagihan: $tagihan,
            nominalDividen: (float) $validated['nominal_dividen'],
            tahapPembagian: (int) $validated['tahap_pembagian'],
            tanggalPenetapan: (string) $validated['tanggal_penetapan'],
            keterangan: $validated['keterangan'] ?? null
        );

        return response()->json([
            'message' => 'Hak dividen kreditur berhasil ditetapkan.',
            'data' => $dividen,
        ], 201);
    }
}
