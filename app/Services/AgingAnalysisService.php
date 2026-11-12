<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\DividenHak;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AgingAnalysisService
{
    /**
     * Group unclaimed dividends into aging buckets.
     *
     * @return array{
     *     ringkasan: array{
     *         total_belum_diklaim: int,
     *         total_nominal_belum_diklaim: float
     *     },
     *     kategori: array{
     *         dibawah_6_bulan: array{count: int, nominal: float, label: string, status: string},
     *         bulan_6_sampai_12: array{count: int, nominal: float, label: string, status: string},
     *         tahun_1_sampai_3: array{count: int, nominal: float, label: string, status: string},
     *         diatas_3_tahun: array{count: int, nominal: float, label: string, status: string}
     *     }
     * }
     */
    public function analyzeUnclaimedFunds(): array
    {
        $unclaimed = DividenHak::unclaimed()
            ->with(['kreditur', 'perkara'])
            ->get();

        $now = Carbon::now();

        $buckets = [
            'dibawah_6_bulan' => ['count' => 0, 'nominal' => 0.0, 'label' => '< 6 Bulan', 'status' => 'NORMAL'],
            'bulan_6_sampai_12' => ['count' => 0, 'nominal' => 0.0, 'label' => '6 - 12 Bulan', 'status' => 'PERHATIAN'],
            'tahun_1_sampai_3' => ['count' => 0, 'nominal' => 0.0, 'label' => '1 - 3 Tahun', 'status' => 'PERINGATAN'],
            'diatas_3_tahun' => ['count' => 0, 'nominal' => 0.0, 'label' => '> 3 Tahun (Mendekati Kedaluwarsa)', 'status' => 'KRITIS'],
        ];

        $totalNominal = 0.0;

        foreach ($unclaimed as $item) {
            $nominal = (float) $item->nominal_dividen;
            $totalNominal += $nominal;

            $diffMonths = $item->tanggal_penetapan->diffInMonths($now);

            if ($diffMonths < 6) {
                $buckets['dibawah_6_bulan']['count']++;
                $buckets['dibawah_6_bulan']['nominal'] += $nominal;
            } elseif ($diffMonths < 12) {
                $buckets['bulan_6_sampai_12']['count']++;
                $buckets['bulan_6_sampai_12']['nominal'] += $nominal;
            } elseif ($diffMonths < 36) {
                $buckets['tahun_1_sampai_3']['count']++;
                $buckets['tahun_1_sampai_3']['nominal'] += $nominal;
            } else {
                $buckets['diatas_3_tahun']['count']++;
                $buckets['diatas_3_tahun']['nominal'] += $nominal;
            }
        }

        return [
            'ringkasan' => [
                'total_belum_diklaim' => $unclaimed->count(),
                'total_nominal_belum_diklaim' => $totalNominal,
            ],
            'kategori' => $buckets,
        ];
    }

    /**
     * Get list of dividends older than specified months.
     *
     * @return Collection<int, DividenHak>
     */
    public function getAgingDividends(int $months = 12): Collection
    {
        $cutoffDate = Carbon::now()->subMonths($months)->toDateString();

        return DividenHak::unclaimed()
            ->where('tanggal_penetapan', '<=', $cutoffDate)
            ->with(['kreditur', 'perkara.subBukuKasUpk'])
            ->orderBy('tanggal_penetapan', 'asc')
            ->get();
    }
}
