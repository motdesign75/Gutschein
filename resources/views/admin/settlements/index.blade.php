<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Admin · Settlements (Monatsabschlüsse)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Entfernen, falls Tailwind via Vite eingebunden ist -->
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="color-scheme" content="light dark">
  <style>
    .fade-in { animation: fade .35s ease-out }
    @keyframes fade { from {opacity:0; transform: translateY(4px)} to {opacity:1; transform: translateY(0)} }
    ::-webkit-scrollbar{height:10px;width:10px}::-webkit-scrollbar-thumb{background:#d4d4d8;border-radius:999px}
  </style>
</head>
<body class="bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">

  <!-- Header -->
  <header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-zinc-200 dark:bg-zinc-900/70 dark:border-zinc-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <svg class="h-6 w-6 text-indigo-600 dark:text-indigo-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M3 7h18M5 7v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
        </svg>
        <h1 class="text-lg sm:text-xl font-semibold tracking-tight">Monatsabschlüsse (Settlements)</h1>
        <span class="ml-2 hidden sm:inline-flex items-center rounded-full bg-zinc-100 px-2.5 py-1 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
          {{ count($settlements) }} im Filter
        </span>
      </div>
      <nav class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
          <!-- Home -->
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2 7-7 7 7M12 5v14m-6-7h12"/>
          </svg> Dashboard
        </a>
        <a href="{{ route('admin.merchants.index') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
          Händler
        </a>
        <a href="{{ route('admin.reports.index') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
          Reports (alle Händler)
        </a>
      </nav>
    </div>
  </header>

  <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 fade-in">
    {{-- Flash / Errors --}}
    @if (session('ok'))
      <div class="mb-4 rounded-2xl border border-emerald-200/70 bg-emerald-50 px-4 py-3 text-emerald-900 shadow-sm dark:bg-emerald-900/20 dark:text-emerald-200 dark:border-emerald-900/40">
        {{ session('ok') }}
      </div>
    @endif
    @if ($errors->any())
      <div class="mb-4 rounded-2xl border border-rose-200/70 bg-rose-50 px-4 py-3 text-rose-900 shadow-sm dark:bg-rose-900/20 dark:text-rose-200 dark:border-rose-900/40">
        <strong class="font-semibold">Bitte prüfen:</strong>
        <ul class="mt-1 list-disc pl-5">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Filterzeile --}}
    <section class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 dark:ring-zinc-800">
      <form action="{{ route('admin.settlements.index') }}" method="get" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
        <div class="md:col-span-3">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">Monat</label>
          <input type="month" name="month" value="{{ $month }}"
                 class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/30 dark:bg-zinc-950 dark:border-zinc-800">
        </div>
        <div class="md:col-span-3">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">Status</label>
          <select name="status"
                  class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/30 dark:bg-zinc-950 dark:border-zinc-800">
            <option value="all"      @selected($status==='all')>Alle ({{ $counts['all'] }})</option>
            <option value="open"     @selected($status==='open')>Open ({{ $counts['open'] }})</option>
            <option value="exported" @selected($status==='exported')>Exported ({{ $counts['exported'] }})</option>
            <option value="paid"     @selected($status==='paid')>Paid ({{ $counts['paid'] }})</option>
          </select>
        </div>
        <div class="md:col-span-4 text-sm text-zinc-600 dark:text-zinc-300">
          Zeitraum:
          <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $from }}</span>
          –
          <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $to }}</span>
        </div>
        <div class="md:col-span-2 flex gap-2">
          <button class="mt-6 inline-flex w-full justify-center items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-white shadow-sm ring-1 ring-indigo-500/30 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
            Filtern
          </button>
          <a href="{{ route('admin.settlements.index') }}"
             class="mt-6 inline-flex w-full justify-center items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-900 dark:text-zinc-100 dark:ring-zinc-800 dark:hover:bg-zinc-800">
            Zurücksetzen
          </a>
        </div>
      </form>

      <div class="mt-4 flex flex-wrap items-center gap-2">
        <form class="inline" action="{{ route('admin.settlements.generate') }}" method="post"
              onsubmit="return confirm('Abschlüsse für {{ $month }} erzeugen/aktualisieren?');">
          @csrf
          <input type="hidden" name="month" value="{{ $month }}">
          <button class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-white shadow-sm ring-1 ring-emerald-500/30 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
            <!-- Sparkle -->
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 6l2-2 2 2m0 12l-2 2-2-2M4 10l-2 2 2 2m16-4l2 2-2 2"/>
            </svg>
            Erzeugen / Aktualisieren ({{ $month }})
          </button>
        </form>
        <a href="{{ route('admin.reports.index') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-900 dark:text-zinc-100 dark:ring-zinc-800 dark:hover:bg-zinc-800">
          Monatsreport öffnen
        </a>
      </div>
    </section>

    {{-- KPIs --}}
    <section class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="rounded-2xl bg-white p-5 ring-1 ring-zinc-200 shadow-sm dark:bg-zinc-900 dark:ring-zinc-800">
        <div class="text-sm text-zinc-600 dark:text-zinc-300">Anzahl (Filter)</div>
        <div class="mt-1 text-2xl font-semibold">{{ count($settlements) }}</div>
      </div>
      <div class="rounded-2xl bg-white p-5 ring-1 ring-zinc-200 shadow-sm dark:bg-zinc-900 dark:ring-zinc-800">
        <div class="text-sm text-zinc-600 dark:text-zinc-300">Summe (Filter)</div>
        <div class="mt-1 text-2xl font-semibold">{{ number_format($sum_minor/100, 2, ',', '.') }} €</div>
      </div>
      <div class="rounded-2xl bg-white p-5 ring-1 ring-zinc-200 shadow-sm dark:bg-zinc-900 dark:ring-zinc-800">
        <div class="text-sm text-zinc-600 dark:text-zinc-300">Status · Exported</div>
        <div class="mt-1 text-2xl font-semibold">{{ $counts['exported'] }}</div>
      </div>
      <div class="rounded-2xl bg-white p-5 ring-1 ring-zinc-200 shadow-sm dark:bg-zinc-900 dark:ring-zinc-800">
        <div class="text-sm text-zinc-600 dark:text-zinc-300">Status · Paid</div>
        <div class="mt-1 text-2xl font-semibold">{{ $counts['paid'] }}</div>
      </div>
    </section>

    {{-- Tabelle --}}
    <section class="mt-6">
      <div class="overflow-hidden rounded-2xl ring-1 ring-zinc-200 shadow-sm dark:ring-zinc-800">
        <div class="overflow-x-auto">
          <table class="min-w-full table-fixed divide-y divide-zinc-200 dark:divide-zinc-800">
            <colgroup>
              <col class="w-24">
              <col>
              <col class="w-32">
              <col class="w-40">
              <col class="w-32">
              <col class="w-64">
              <col class="w-64">
            </colgroup>
            <thead class="bg-zinc-100/60 dark:bg-zinc-900/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">ID</th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Händler</th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Monat</th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Summe (EUR)</th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Status</th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Meta</th>
                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Aktionen</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
              @forelse($settlements as $s)
                @php
                  $statusClass = [
                    'open'     => 'bg-zinc-100 text-zinc-700 ring-zinc-200 dark:bg-zinc-800 dark:text-zinc-300 dark:ring-zinc-700',
                    'exported' => 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-900/20 dark:text-amber-200 dark:ring-amber-900/40',
                    'paid'     => 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-900/20 dark:text-emerald-200 dark:ring-emerald-900/40',
                  ][$s->status] ?? 'bg-zinc-100 text-zinc-700 ring-zinc-200 dark:bg-zinc-800 dark:text-zinc-300 dark:ring-zinc-700';
                  $meta = $s->meta ?? [];
                @endphp
                <tr class="hover:bg-white dark:hover:bg-zinc-900 transition">
                  <td class="px-4 py-3 text-sm">
                    <a href="{{ route('admin.settlements.show', $s) }}"
                       class="inline-flex items-center gap-1 rounded-lg bg-white px-2.5 py-1.5 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
                      #{{ $s->id }}
                    </a>
                  </td>
                  <td class="px-4 py-3 text-sm break-words">
                    {{ optional($s->merchant)->name ?? ('#'.$s->merchant_id) }}
                  </td>
                  <td class="px-4 py-3 text-sm">{{ $s->month }}</td>
                  <td class="px-4 py-3 text-sm font-medium">{{ number_format($s->total_minor/100, 2, ',', '.') }} €</td>
                  <td class="px-4 py-3 text-sm">
                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium ring-1 {{ $statusClass }}">
                      {{ $s->status }}
                    </span>
                  </td>
                  <td class="px-4 py-3 text-sm text-zinc-600 dark:text-zinc-300 break-words">
                    @if(!empty($meta['exported_filename'])) <div>Export: <span class="font-medium">{{ $meta['exported_filename'] }}</span></div> @endif
                    @if(!empty($meta['exported_at']))      <div>Exportiert am: <span class="font-medium">{{ $meta['exported_at'] }}</span></div> @endif
                    @if(!empty($meta['paid_at']))          <div>Bezahlt am: <span class="font-medium">{{ $meta['paid_at'] }}</span></div> @endif
                    @if(empty($meta)) <span class="text-zinc-400">—</span> @endif
                  </td>
                  <td class="px-4 py-3">
                    <div class="flex flex-wrap gap-2">
                      <a href="{{ route('admin.settlements.sepa', $s) }}"
                         class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
                        SEPA exportieren
                      </a>
                      <a href="{{ route('admin.settlements.show', $s) }}"
                         class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
                        Details
                      </a>
                      @if($s->status !== 'paid')
                        <form class="inline" action="{{ route('admin.settlements.paid', $s) }}" method="post"
                              onsubmit="return confirm('Als bezahlt markieren?');">
                          @csrf
                          <button class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-3 py-2 text-white shadow-sm ring-1 ring-emerald-500/30 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                            Als bezahlt markieren
                          </button>
                        </form>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="px-4 py-6 text-center text-sm text-zinc-600 dark:text-zinc-300">
                    Keine Settlements zum ausgewählten Filter.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      {{-- Pagination (falls Paginator übergeben wird) --}}
      @if(method_exists($settlements, 'links'))
        <div class="mt-6">
          {{ $settlements->onEachSide(1)->links() }}
        </div>
      @endif
    </section>
  </main>
</body>
</html>
