<?php

namespace App\Livewire;

use App\Models\Contract;
use App\Models\Installment;
use App\Services\FinanceService;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class CalculatorForm extends Component
{
    #[Validate('required|string|min:3|max:20')]
    public string $kontrak_no = 'AGR00001';

    #[Validate('required|string|min:3|max:100')]
    public string $client_name = 'SUGUS';

    #[Validate('required|integer|min:10000000|max:2000000000')]
    public $otr = 240000000;

    #[Validate('required|numeric|min:0|max:90')]
    public $dp_pct = 20;

    #[Validate('required|integer|min:1|max:84')]
    public $tenor_months = 18;

    #[Validate('required|date')]
    public $start_date = '2024-01-25';

    public ?array $result = null;

    public function updated($name): void
    {
        $this->result = null;
    }

    public function compute(FinanceService $svc): void
    {
        $this->validate();
        $this->result = $svc->computeMonthly((int)$this->otr, (float)$this->dp_pct, (int)$this->tenor_months);
    }

    public function save(FinanceService $svc)
    {
        $this->compute($svc);
        $calc = $this->result;
        $kontrak = strtoupper($this->kontrak_no);

        $contract = Contract::updateOrCreate(
            ['kontrak_no' => $kontrak],
            [
                'client_name'   => $this->client_name,
                'otr'           => (int)$this->otr,
                'dp_pct'        => (float)$this->dp_pct,
                'tenor_months'  => (int)$this->tenor_months,
                'rate_annual'   => $calc['rate'],
                'start_date'    => $this->start_date,
                'monthly_amount'=> $calc['monthly'],
            ]
        );

        // generate schedule
        Installment::where('kontrak_no', $kontrak)->delete();
        $rows = $svc->buildSchedule($kontrak, $calc['monthly'], (int)$this->tenor_months, $this->start_date);
        Installment::insert($rows->all());

        session()->flash('ok', 'Contract & schedule generated.');
        return redirect()->route('contracts.show', $kontrak);
    }

    public function render()
    {
        return view('livewire.calculator-form');
    }
}
