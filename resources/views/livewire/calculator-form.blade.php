<div class="max-w-3xl mx-auto">
  <div class="rounded-2xl border border-slate-200 bg-white/80 shadow-sm p-6">
    <h2 class="text-xl font-bold">Finance Calculator</h2>
    <p class="text-slate-600 text-sm mt-1">OTR, DP, tenor → hasil & jadwal</p>

    <form wire:submit.prevent="compute" class="grid sm:grid-cols-2 gap-4 mt-6">
      <div>
        <label class="block text-sm font-medium">Contract No</label>
        <input type="text" wire:model.live="kontrak_no" class="input" />
        @error('kontrak_no') <p class="err">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="block text-sm font-medium">Client Name</label>
        <input type="text" wire:model.live="client_name" class="input" />
        @error('client_name') <p class="err">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="block text-sm font-medium">OTR (Rp)</label>
        <input type="number" wire:model.live="otr" class="input" />
        @error('otr') <p class="err">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="block text-sm font-medium">DP (%)</label>
        <input type="number" step="0.01" wire:model.live="dp_pct" class="input" />
        @error('dp_pct') <p class="err">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="block text-sm font-medium">Tenor (bulan)</label>
        <input type="number" wire:model.live="tenor_months" class="input" />
        @error('tenor_months') <p class="err">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="block text-sm font-medium">Start Date</label>
        <input type="date" wire:model.live="start_date" class="input" />
        @error('start_date') <p class="err">{{ $message }}</p> @enderror
      </div>

      <div class="sm:col-span-2 flex gap-3 mt-2">
        <button class="btn-primary" type="submit">Compute</button>
        @if ($result)
          <button class="btn-secondary" type="button" wire:click="save">Save & Generate Schedule</button>
        @endif
      </div>
    </form>

    @if ($result)
      <div class="mt-6 grid sm:grid-cols-2 gap-4">
        <div class="card">
          <div class="tit">Rate Tahunan</div>
          <div class="val">{{ number_format($result['rate'],2) }}%</div>
        </div>
        <div class="card">
          <div class="tit">Pokok Utang</div>
          <div class="val">Rp {{ number_format($result['principal'],0,',','.') }}</div>
        </div>
        <div class="card">
          <div class="tit">Total Dibayar</div>
          <div class="val">Rp {{ number_format($result['total'],0,',','.') }}</div>
        </div>
        <div class="card">
          <div class="tit">Angsuran/Bulan</div>
          <div class="val">Rp {{ number_format($result['monthly'],0,',','.') }}</div>
        </div>
      </div>
    @endif
  </div>

  <style>
    .input{ @apply mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 outline-none focus:ring-2 focus:ring-primary-500; }
    .btn-primary{ @apply inline-flex items-center gap-2 rounded-xl bg-primary-600 px-4 py-2 text-white hover:bg-primary-700; }
    .btn-secondary{ @apply inline-flex items-center gap-2 rounded-xl border border-primary-200 bg-primary-50 px-4 py-2 text-primary-700 hover:bg-primary-100; }
    .card{ @apply rounded-xl border border-slate-200 bg-white p-4; }
    .tit{ @apply text-xs uppercase text-slate-500; }
    .val{ @apply text-lg font-semibold mt-1; }
    .err{ @apply text-xs text-red-600 mt-1; }
  </style>
</div>
