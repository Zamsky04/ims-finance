<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\Installment;
use App\Services\FinanceService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $svc = app(FinanceService::class);

        // ===== KONDISI SOAL =====
        $kontrak = 'AGR00001';
        $client  = 'SUGUS';
        $otr     = 240_000_000;
        $dpPct   = 20.0;
        $tenor   = 18;
        $start   = '2024-01-25'; // tanggal jatuh tempo tiap bulan mengikuti tanggal ini

        $calc = $svc->computeMonthly($otr, $dpPct, $tenor); // rate otomatis: 14% (tenor 13–24)

        DB::transaction(function () use ($svc, $kontrak, $client, $otr, $dpPct, $tenor, $start, $calc) {
            // 1) Upsert kontrak
            Contract::updateOrCreate(
                ['kontrak_no' => $kontrak],
                [
                    'client_name'    => $client,
                    'otr'            => $otr,
                    'dp_pct'         => $dpPct,
                    'tenor_months'   => $tenor,
                    'rate_annual'    => $calc['rate'],     // 14.00
                    'start_date'     => $start,
                    'monthly_amount' => $calc['monthly'],  // 12.907.000
                ]
            );

            // 2) Reset & generate jadwal 18 bulan
            Installment::where('kontrak_no', $kontrak)->delete();
            $rows = $svc->buildSchedule($kontrak, $calc['monthly'], $tenor, $start);
            Installment::insert($rows->all());

            DB::table('installments')
                ->where('kontrak_no', $kontrak)
                ->whereBetween('installment_no', [1, 5])
                ->update([
                    'paid_at'     => DB::raw('due_date'),
                    'paid_amount' => DB::raw('amount'),
                ]);

            DB::table('installments')
                ->where('kontrak_no', $kontrak)
                ->whereIn('installment_no', [6, 7])
                ->update([
                    'paid_at'     => null,
                    'paid_amount' => null,
                ]);
        });
    }
}
