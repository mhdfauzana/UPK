<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\PublicPerkaraResource;
use App\Models\Perkara;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PublicPerkaraController extends Controller
{
    /**
     * List public active and inkracht bankruptcy cases.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Perkara::query()->with(['debiturPailit', 'kurator']);

        if ($request->filled('search')) {
            $search = (string) $request->input('search');
            $query->where(function ($q) use ($search): void {
                $q->where('nomor_register_niaga', 'like', "%{$search}%")
                    ->orWhere('pengadilan_niaga', 'like', "%{$search}%")
                    ->orWhereHas('debiturPailit', function ($dq) use ($search): void {
                        $dq->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $perkaras = $query->latest('tanggal_putusan_pailit')->paginate(15);

        return PublicPerkaraResource::collection($perkaras);
    }

    /**
     * Show case details including hearing calendar, auctions, and announcements.
     */
    public function show(Perkara $perkara): PublicPerkaraResource
    {
        $perkara->loadMissing(['debiturPailit', 'kurator']);

        return new PublicPerkaraResource($perkara);
    }
}
