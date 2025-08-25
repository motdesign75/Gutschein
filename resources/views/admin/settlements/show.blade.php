<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Admin · Settlement #{{ $s->id }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Entfernen, falls Tailwind via Vite eingebunden ist -->
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="color-scheme" content="light dark">
  <style>
    .fade-in{animation:fade .35s ease-out}@keyframes fade{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:translateY(0)}}
    ::-webkit-scrollbar{height:10px;width:10px}::-webkit-scrollbar-thumb{background:#d4d4d8;border-radius:999px}
  </style>
</head>
<body class="bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">

  <!-- Header / Actions -->
  <header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-zinc-200 dark:bg-zinc-900/70 dark:border-zinc-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <svg class="h-6 w-6 text-indigo-600 dark:text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M3 7h18M5 7v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7" />
        </svg>
        <div>
          <h1 class="text-lg sm:text-xl font-semibold tracking-tight">Settlement #{{ $s->id }}</h1>
          <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400">Monat {{ $s->month }}</p>
        </div>
      </div>
      <nav class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2 7-7 7 7M12 5v14m-6-7h12"/></svg>
          Dashboard
        </a>
        <a href="{{ route('admin.settlements.index', ['month' => $s->month]) }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
          ← Zurück
        </a>
        <a href="{{ route('admin.settlements.csv', $s) }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
          CSV exportieren
        </a>
        <a href="{{ route('admin.settlements.sepa', $s) }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
          SEPA exportieren
        </a>
        @if($s->status !== 'paid')
          <form action="{{ route('admin.settlements.paid', $s) }}" method="post"
                onsubmit="return confirm('Als bezahlt markieren?');">
            @csrf
            <button class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-3 py-2 text-white shadow-sm ring-1 ring-emerald-500/30 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
              Als bezahlt markieren
            </button>
          </form>
        @endif
      </nav>
    </div>
  </header>

  <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 fade-in">
    {{-- Flash --}}
    @if (session('ok'))
      <div class="mb-4 rounded-2xl border border-emerald-200/70 bg-emerald-50 px-4 py-3 text-emerald-900 shadow-sm dark:bg-emerald-900/20 dark:text-emerald-200 dark:border-emerald-900/40">
        {{ session('ok') }}
      </div>
    @endif
    @if ($errors->any())
      <div class="mb-4 rounded-2xl border border-rose-200/70 bg-rose-50 px-4 py-3 text-rose-900 shadow-sm dark:bg-rose-900/20 dark:text-rose-200 dark:border-rose-900/40">
        <strong class="font-semibold">Bitte prüfen:</strong>
        <ul class="mt-1 list-disc pl-5">
          @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
      </div>
    @endif

    {{-- KPIs --}}
    @php
      $statusClass = [
        'open'     => 'bg-zinc-100 text-zinc-700 ring-zinc-200 dark:bg-zinc-800 dark:text-zinc-300 dark:ring-zinc-700',
        'exported' => 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-900/20 dark:text-amber-200 dark:ring-amber-900/40',
        'paid'     => 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-900/20 dark:text-emerald-200 dark:ring-emerald-900/40',
      ][$s->status] ?? 'bg-zinc-100 text-zinc-700 ring-zinc-200 dark:bg-zinc-800 dark:text-zinc-300 dark:ring-zinc-700';

      $m = $s->meta ?? [];
    @endphp

    <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="rounded-2xl bg-white p-5 ring-1 ring-zinc-200 shadow-sm dark:bg-zinc-900 dark:ring-zinc-800">
        <div class="text-sm text-zinc-600 dark:text-zinc-300">Händler</div>
        <div class="mt-1 text-xl font-semibold break-words">{{ optional($s->merchant)->name ?? ('#'.$s->merchant_id) }}</div>
        <div class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">
          Monat: <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $s->month }}</span><br>
          Status:
          <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium ring-1 {{ $statusClass }}">{{ $s->status }}</span>
        </div>
      </div>

      <div class="rounded-2xl bg-white p-5 ring-1 ring-zinc-200 shadow-sm dark:bg-zinc-900 dark:ring-zinc-800">
        <div class="text-sm text-zinc-600 dark:text-zinc-300">Summe</div>
        <div class="mt-1 text-3xl font-semibold">{{ number_format($sum_minor/100, 2, ',', '.') }} €</div>
        <div class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">aus {{ $s->lines->count() }} Buchungen</div>
      </div>

      <div class="rounded-2xl bg-white p-5 ring-1 ring-zinc-200 shadow-sm dark:bg-zinc-900 dark:ring-zinc-800">
        <div class="text-sm text-zinc-600 dark:text-zinc-300">Meta</div>
        <div class="mt-2 text-sm text-zinc-600 dark:text-zinc-300 space-y-1">
          @if(!empty($m['exported_filename'])) <div>Export: <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $m['exported_filename'] }}</span></div> @endif
          @if(!empty($m['exported_at']))      <div>Exportiert am: <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $m['exported_at'] }}</span></div> @endif
          @if(!empty($m['paid_at']))          <div>Bezahlt am: <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $m['paid_at'] }}</span></div> @endif
          @if(empty($m)) <div class="text-zinc-400">—</div> @endif
        </div>
      </div>
    </section>

    {{-- Buchungen --}}
    <section class="mt-8">
      <h2 class="text-lg font-semibold tracking-tight mb-3">Buchungen</h2>
      <div class="overflow-hidden rounded-2xl ring-1 ring-zinc-200 shadow-sm dark:ring-zinc-800">
        <div class="overflow-x-auto">
          <table class="min-w-full table-fixed divide-y divide-zinc-200 dark:divide-zinc-800">
            <colgroup>
              <col class="w-28"><col class="w-32"><col class="w-32"><col class="w-40"><col class="w-40"><col class="w-44">
            </colgroup>
            <thead class="bg-zinc-100/60 dark:bg-zinc-900/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Line‑ID</th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Tx‑ID</th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Account</th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Tx‑Betrag</th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Line‑Betrag</th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Tx‑Datum</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
              @forelse($s->lines as $line)
                @php $tx = $txMap->get($line->transaction_id); @endphp
                <tr class="hover:bg-white dark:hover:bg-zinc-900 transition">
                  <td class="px-4 py-3 text-sm">#{{ $line->id }}</td>
                  <td class="px-4 py-3 text-sm">{{ $line->transaction_id }}</td>
                  <td class="px-4 py-3 text-sm">#{{ $tx?->account_id }}</td>
                  <td class="px-4 py-3 text-sm font-medium text-rose-700 dark:text-rose-300">
                    {{ $tx ? number_format($tx->amount_minor/100, 2, ',', '.') : '—' }} €
                  </td>
                  <td class="px-4 py-3 text-sm font-medium">
                    {{ number_format($line->amount_minor/100, 2, ',', '.') }} €
                  </td>
                  <td class="px-4 py-3 text-sm">{{ $tx?->created_at }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="px-4 py-6 text-center text-sm text-zinc-600 dark:text-zinc-300">Keine Zeilen.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
