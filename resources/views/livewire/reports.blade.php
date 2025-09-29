<div class="max-w-5xl mx-auto">
  <div class="rounded-2xl border border-slate-200 bg-white/80 shadow-sm p-6">
    <h2 class="text-xl font-bold">Reports</h2>
    <div class="mt-4 flex items-center gap-3">
      <label class="text-sm text-slate-600">Report Date</label>
      <input type="date" class="input" wire:model.live="report_date">
      <button class="btn-secondary" wire:click="reload">Reload</button>
    </div>

    <h3 class="text-lg font-semibold mt-6">Total Angsuran Jatuh Tempo</h3>
    <div class="mt-2 overflow-x-auto">
      <table class="min-w-full border border-slate-200 rounded-xl overflow-hidden">
        <thead class="bg-slate-50 text-left text-sm">
          <tr>
            <th class="px-3 py-2">Kontrak</th>
            <th class="px-3 py-2">Client</th>
            <th class="px-3 py-2">Total Jatuh Tempo</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @forelse ($dueSummary as $r)
            <tr>
              <td class="px-3 py-2">{{ $r->kontrak_no }}</td>
              <td class="px-3 py-2">{{ $r->client_name }}</td>
              <td class="px-3 py-2">Rp {{ number_format($r->total_jatuh_tempo,0,',','.') }}</td>
            </tr>
          @empty
            <tr><td class="px-3 py-4" colspan="3">No data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <h3 class="text-lg font-semibold mt-8">Denda 0,1% / Hari</h3>
    <div class="mt-2 overflow-x-auto">
      <table class="min-w-full border border-slate-200 rounded-xl overflow-hidden">
        <thead class="bg-slate-50 text-left text-sm">
          <tr>
            <th class="px-3 py-2">Kontrak</th>
            <th class="px-3 py-2">Client</th>
            <th class="px-3 py-2">Installment #</th>
            <th class="px-3 py-2">Hari Telat</th>
            <th class="px-3 py-2">Total Denda</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @forelse ($penalties as $p)
            <tr>
              <td class="px-3 py-2">{{ $p->kontrak_no }}</td>
              <td class="px-3 py-2">{{ $p->client_name }}</td>
              <td class="px-3 py-2">{{ $p->installment_no }}</td>
              <td class="px-3 py-2">{{ $p->hari_keterlambatan }}</td>
              <td class="px-3 py-2">Rp {{ number_format($p->total_denda,0,',','.') }}</td>
            </tr>
          @empty
            <tr><td class="px-3 py-4" colspan="5">No late installment.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      <a href="{{ route('home') }}" class="text-primary-700 hover:underline">&larr; Back</a>
    </div>
  </div>

  <style>
    .input{ @apply mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 outline-none focus:ring-2 focus:ring-primary-500; }
    .btn-secondary{ @apply inline-flex items-center gap-2 rounded-xl border border-primary-200 bg-primary-50 px-4 py-2 text-primary-700 hover:bg-primary-100; }
  </style>
</div>
