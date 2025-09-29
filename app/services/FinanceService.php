<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class FinanceService
{
    public function pickRate(int $tenorMonths): float
    {
        if ($tenorMonths <= 12) return 12.0;
        if ($tenorMonths <= 24) return 14.0;
        return 16.5;
    }

    public function computeMonthly(int $otr, float $dpPct, int $tenorMonths, ?float $rateAnnual = null): array
    {
        $rate = $rateAnnual ?? $this->pickRate($tenorMonths);
        $principal = (int) round($otr - ($otr * ($dpPct / 100)));
        $total = $principal + (int) round($principal * ($rate / 100) * ($tenorMonths / 12));
        // pembulatan ke ribuan terdekat
        $monthly = (int) (round($total / $tenorMonths / 1000) * 1000);

        return [
            'rate'       => $rate,
            'principal'  => $principal,
            'total'      => $total,
            'monthly'    => $monthly,
        ];
    }

    public function buildSchedule(string $kontrakNo, int $monthly, int $tenorMonths, string|\DateTimeInterface $startDate): Collection
    {
        $start = Carbon::parse($startDate);
        $day   = (int) $start->day; // ikuti tanggal mulai (contoh: 25)
        $rows  = collect();

        for ($i = 1; $i <= $tenorMonths; $i++) {
            $due = (clone $start)->addMonths($i - 1)->day($day);
            // Jika overflow (Feb tidak punya 30/31), day() akan set akhir bulan → aman.
            $rows->push([
                'kontrak_no'     => $kontrakNo,
                'installment_no' => $i,
                'due_date'       => $due->toDateString(),
                'amount'         => $monthly,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
        return $rows;
    }
}
