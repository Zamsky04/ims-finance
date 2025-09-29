<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Reports extends Component
{
    public string $report_date = '2024-08-14'; // default sesuai soal

    public $dueSummary = [];
    public $penalties = [];

    public function mount() { $this->reload(); }
    public function updatedReportDate() { $this->reload(); }

    public function reload()
    {
        $d = $this->report_date;

        // Soal #2: total angsuran yang sudah jatuh tempo s/d $d
        $this->dueSummary = DB::table('installments as i')
            ->join('contracts as c', 'c.kontrak_no', '=', 'i.kontrak_no')
            ->select('i.kontrak_no', 'c.client_name', DB::raw('SUM(i.amount) AS total_jatuh_tempo'))
            ->whereDate('i.due_date', '<=', $d)
            ->groupBy('i.kontrak_no', 'c.client_name')
            ->orderBy('i.kontrak_no')
            ->get();

        // Soal #3: denda 0.1%/hari utk yang telat s/d $d
        $this->penalties = DB::select(<<<SQL
            SELECT
              i.kontrak_no,
              c.client_name,
              i.installment_no,
              GREATEST(0,
                DATEDIFF(LEAST(COALESCE(DATE(i.paid_at), DATE(?)), DATE(?)), i.due_date)
              ) AS hari_keterlambatan,
              ROUND(i.amount * 0.001 *
                GREATEST(0, DATEDIFF(LEAST(COALESCE(DATE(i.paid_at), DATE(?)), DATE(?)), i.due_date))
              ) AS total_denda
            FROM installments i
            JOIN contracts c ON c.kontrak_no = i.kontrak_no
            WHERE i.due_date <= DATE(?)
            HAVING hari_keterlambatan > 0
            ORDER BY i.kontrak_no, i.installment_no
        SQL, [$d, $d, $d, $d, $d]);
    }

    public function render() { return view('livewire.reports'); }
}
