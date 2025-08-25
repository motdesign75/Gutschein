<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Admin · Händlerliste</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Entfernen, falls du Tailwind via Vite baust -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <meta name="color-scheme" content="light dark">
  <style>
    /* Sanfte Einblendung */
    .fade-in { animation: fade .35s ease-out }
    @keyframes fade { from {opacity:0; transform: translateY(4px)} to {opacity:1; transform: translateY(0)} }
    /* Schöne Scrollbar (WebKit) */
    ::-webkit-scrollbar{height:10px;width:10px}::-webkit-scrollbar-thumb{background:#d4d4d8;border-radius:999px}
  </style>
</head>
<body class="bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">

  <!-- Topbar -->
  <header class="sticky top-0 z-30 backdrop-blur bg-white/75 border-b border-zinc-200 dark:bg-zinc-900/70 dark:border-zinc-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-3">
      <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <!-- Icon -->
          <svg class="h-6 w-6 text-sky-600 dark:text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M3 7h18M5 7v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
          </svg>
          <h1 class="text-lg sm:text-xl font-semibold tracking-tight">Admin · Händler</h1>
          <span class="ml-2 hidden sm:inline-flex items-center rounded-full bg-zinc-100 px-2.5 py-1 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
            {{ number_format($merchants->total()) }} gesamt
          </span>
        </div>

        <nav class="flex items-center gap-2">
          <a href="{{ route('admin.merchants.create') }}"
             class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2 text-white shadow-sm ring-1 ring-sky-500/30 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 transition">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
            Händler anlegen
          </a>
          <a href="{{ url('/') }}"
             class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 focus:outline-none focus:ring-2 focus:ring-zinc-400 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
            Start
          </a>
        </nav>
      </div>
    </div>
  </header>

  <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 fade-in">
    <!-- Flash / Fehler -->
    <div class="space-y-3">
      @if (session('ok') || session('status'))
        <div class="rounded-2xl border border-emerald-200/70 bg-emerald-50 px-4 py-3 text-emerald-900 shadow-sm dark:bg-emerald-900/20 dark:text-emerald-200 dark:border-emerald-900/40">
          <strong class="font-semibold">Erfolg:</strong>
          <span>{{ session('ok') ?? session('status') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="rounded-2xl border border-rose-200/70 bg-rose-50 px-4 py-3 text-rose-900 shadow-sm dark:bg-rose-900/20 dark:text-rose-200 dark:border-rose-900/40">
          <strong class="font-semibold">Fehler:</strong>
          <ul class="mt-1 list-disc pl-5">
            @foreach($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif
    </div>

    <!-- Tools: Suche + Filter -->
    <section class="mt-6">
      <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-5">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">Suche</label>
          <input type="text" name="q" value="{{ request('q') }}"
                 placeholder="Name, PLZ, Stadt …"
                 class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-900 dark:border-zinc-800" />
        </div>
        <div class="lg:col-span-3">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">Abrechnung</label>
          <select name="cycle" class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-900 dark:border-zinc-800">
            <option value="">Alle</option>
            <option value="weekly"  @selected(request('cycle')==='weekly')>Wöchentlich</option>
            <option value="biweekly"@selected(request('cycle')==='biweekly')>14‑tägig</option>
            <option value="monthly" @selected(request('cycle')==='monthly')>Monatlich</option>
          </select>
        </div>
        <div class="lg:col-span-2">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">Status</label>
          <select name="active" class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-900 dark:border-zinc-800">
            <option value="">Alle</option>
            <option value="1" @selected(request('active')==='1')>Aktiv</option>
            <option value="0" @selected(request('active')==='0')>Inaktiv</option>
          </select>
        </div>
        <div class="lg:col-span-2 flex gap-2">
          <button class="mt-6 inline-flex w-full justify-center items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-white shadow-sm ring-1 ring-sky-500/30 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 transition">
            Filtern
          </button>
          <a href="{{ route('admin.merchants.index') }}"
             class="mt-6 inline-flex w-full justify-center items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-900 dark:text-zinc-100 dark:ring-zinc-800 dark:hover:bg-zinc-800">
            Zurücksetzen
          </a>
        </div>
      </form>
    </section>

    <!-- Tabelle -->
    <section class="mt-6">
      <div class="overflow-hidden rounded-2xl border border-zinc-200 shadow-sm dark:border-zinc-800">
        <!-- Table header -->
        <div class="hidden md:grid grid-cols-12 gap-4 bg-zinc-100/60 px-4 py-3 text-xs font-medium uppercase tracking-wide text-zinc-600 dark:bg-zinc-900/50 dark:text-zinc-300">
          <div class="col-span-1">ID</div>
          <div class="col-span-3">Name</div>
          <div class="col-span-3">Adresse</div>
          <div class="col-span-2">Abrechnung</div>
          <div class="col-span-1">Aktiv</div>
          <div class="col-span-2">Nutzer zuordnen</div>
        </div>

        <!-- Rows -->
        <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
          @forelse ($merchants as $m)
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 px-4 py-4 hover:bg-white dark:hover:bg-zinc-900 transition">
              <!-- ID -->
              <div class="md:col-span-1">
                <div class="text-sm font-medium text-zinc-700 dark:text-zinc-300">#{{ $m->id }}</div>
              </div>

              <!-- Name + Actions -->
              <div class="md:col-span-3">
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <div class="text-base font-semibold tracking-tight">{{ $m->name }}</div>
                    <div class="mt-1 flex flex-wrap items-center gap-2">
                      <a href="{{ route('admin.merchants.edit', $m) }}"
                         class="inline-flex items-center gap-1 rounded-lg bg-white px-3 py-1.5 text-sm text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
                        Bearbeiten
                      </a>
                      <span class="inline-flex items-center gap-1 rounded-full bg-zinc-100 px-2.5 py-1 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                        ID {{ $m->id }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Adresse -->
              <div class="md:col-span-3 text-sm text-zinc-600 dark:text-zinc-300">
                {{ data_get($m->address, 'street', '') }}<br>
                {{ data_get($m->address, 'zip', '') }} {{ data_get($m->address, 'city', '') }}<br>
                {{ data_get($m->address, 'country', '') }}
              </div>

              <!-- Abrechnung -->
              <div class="md:col-span-2">
                @php
                  $label = $m->settlement_cycle ? ([
                    'monthly' => 'Monatlich',
                    'biweekly' => '14‑tägig',
                    'weekly' => 'Wöchentlich',
                  ][$m->settlement_cycle] ?? $m->settlement_cycle) : '—';
                  $map = ['monthly'=>'bg-indigo-50 text-indigo-700 ring-indigo-200',
                          'biweekly'=>'bg-amber-50 text-amber-700 ring-amber-200',
                          'weekly'=>'bg-emerald-50 text-emerald-700 ring-emerald-200'];
                  $klass = $map[$m->settlement_cycle] ?? 'bg-zinc-100 text-zinc-700 ring-zinc-200';
                @endphp
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium ring-1 {{ $klass }}">
                  {{ $label }}
                </span>
              </div>

              <!-- Aktiv -->
              <div class="md:col-span-1">
                @if ($m->active)
                  <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Aktiv
                  </span>
                @else
                  <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700 ring-1 ring-rose-200">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Inaktiv
                  </span>
                @endif
              </div>

              <!-- Nutzer zuordnen -->
              <div class="md:col-span-2">
                <div x-data="{open:false}" class="flex">
                  <button type="button"
                          @click="open=true"
                          class="inline-flex w-full justify-center items-center gap-2 rounded-xl bg-white px-3 py-2 text-sm text-zinc-900 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
                    Nutzer zuordnen
                  </button>

                  <!-- SlideOver -->
                  <div x-show="open" x-cloak class="fixed inset-0 z-50">
                    <div class="absolute inset-0 bg-black/40" @click="open=false"></div>
                    <div class="absolute right-0 top-0 h-full w-full max-w-lg bg-white shadow-xl p-6 overflow-y-auto dark:bg-zinc-900">
                      <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold">Nutzer zuordnen · {{ $m->name }}</h2>
                        <button @click="open=false" class="rounded-lg p-2 hover:bg-zinc-100 dark:hover:bg-zinc-800">
                          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                          </svg>
                        </button>
                      </div>

                      <form class="mt-6 space-y-4" action="{{ route('admin.merchants.attachUser', $m) }}" method="post">
                        @csrf
                        <div>
                          <label class="text-sm text-zinc-600 dark:text-zinc-300">E‑Mail</label>
                          <input type="email" name="email" required placeholder="E‑Mail"
                                 class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                          <div>
                            <label class="text-sm text-zinc-600 dark:text-zinc-300">Pivot‑Rolle</label>
                            <select name="pivot_role"
                                    class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800">
                              <option value="owner">owner</option>
                              <option value="manager">manager</option>
                              <option value="staff">staff</option>
                              <option value="">(leer)</option>
                            </select>
                          </div>
                          <div>
                            <label class="text-sm text-zinc-600 dark:text-zinc-300">Passwort (optional)</label>
                            <input type="password" name="password" minlength="8" placeholder="Neues Passwort"
                                   class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
                          </div>
                          <div class="sm:col-span-2">
                            <label class="text-sm text-zinc-600 dark:text-zinc-300">Bestätigung</label>
                            <input type="password" name="password_confirmation" minlength="8" placeholder="Wiederholen"
                                   class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
                          </div>
                        </div>

                        <div class="pt-2 flex gap-3">
                          <button class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-white shadow-sm ring-1 ring-sky-500/30 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 transition">
                            Zuordnen
                          </button>
                          <button type="button" @click="open=false"
                                  class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
                            Abbrechen
                          </button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @empty
            <div class="px-4 py-10 text-center text-zinc-600 dark:text-zinc-300">
              <div class="mx-auto mb-3 h-10 w-10 rounded-2xl bg-zinc-100 flex items-center justify-center dark:bg-zinc-800">
                <svg class="h-5 w-5 text-zinc-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 7h18M5 7v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7" />
                </svg>
              </div>
              <p class="text-sm">Noch keine Händler.</p>
            </div>
          @endforelse
        </div>
      </div>

      <!-- Pagination -->
      <div class="mt-6">
        {{ $merchants->onEachSide(1)->links() }}
      </div>
    </section>
  </main>
</body>
</html>
