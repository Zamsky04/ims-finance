<div class="max-w-5xl mx-auto">
  <div class="rounded-2xl border border-slate-200 bg-white/80 shadow-sm p-6">
    <h2 class="text-xl font-bold">Schedule — {{ $contract->kontrak_no }} ({{ $contract->client_name }})</h2>
    <p class="text-slate-600 text-sm mt-1">
      OTR Rp {{ number_format($contract->otr,0,',','.') }},
      DP {{ $contract->dp_pct }}%,
      Tenor {{ $contract->tenor_months }} bln,
      Rate {{ number_format($contract->rate_annual,2) }}%,
      Angsuran Rp {{ number_format($contract->monthly_amount,0,',','.') }}
    </p>

    <div class="mt-6 overflow-x-auto">
      <table class="min-w-full border border-slate-200 rounded-xl overflow-hidden">
        <thead class="bg-slate-50 text-left text-sm">
          <tr>
            <th class="px-3 py-2">#</th>
            <th class="px-3 py-2">Jatuh Tempo</th>
            <th class="px-3 py-2">Amount</th>
            <th class="px-3 py-2">Status</th>
            <th class="px-3 py-2"></th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @foreach ($rows as $r)
            <tr>
              <td class="px-3 py-2">{{ $r->installment_no }}</td>
              <td class="px-3 py-2">{{ $r->due_date->format('Y-m-d') }}</td>
              <td class="px-3 py-2">Rp {{ number_format($r->amount,0,',','.') }}</td>
              <td class="px-3 py-2">
                @if ($r->paid_at)
                  <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-green-700 text-xs">Paid {{ $r->paid_at->format('Y-m-d') }}</span>
                @else
                  <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-amber-700 text-xs">Unpaid</span>
                @endif
              </td>
              <td class="px-3 py-2 text-right">
                @if (!$r->paid_at)
                  <button class="btn-primary" wire:click="markPaid({{ $r->id }})">Mark as Paid</button>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      <a href="{{ route('home') }}" class="text-primary-700 hover:underline">&larr; Back</a>
    </div>
  </div>
</div>
