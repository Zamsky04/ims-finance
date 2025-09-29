<?php

namespace App\Livewire;

use App\Models\Contract;
use App\Models\Installment;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class ScheduleTable extends Component
{
    public string $kontrak_no;
    public Contract $contract;
    public $rows = [];

    public function mount(string $kontrak_no)
    {
        $this->kontrak_no = $kontrak_no;
        $this->loadData();
    }

    #[On('refresh-schedule')]
    public function loadData()
    {
        $this->contract = Contract::with('installments')->findOrFail($this->kontrak_no);
        $this->rows = $this->contract->installments;
    }

    public function markPaid(int $id)
    {
        $row = Installment::findOrFail($id);
        $row->update(['paid_at' => now(), 'paid_amount' => $row->amount]);
        $this->dispatch('refresh-schedule');
    }

    public function render()
    {
        return view('livewire.schedule-table');
    }
}
