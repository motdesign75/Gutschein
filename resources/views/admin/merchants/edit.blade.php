<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Admin · Händler bearbeiten</title>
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
  <header class="bg-gradient-to-r from-sky-500 to-indigo-500 text-white">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-6 flex items-center justify-between">
      <div>
        <h1 class="text-xl sm:text-2xl font-semibold tracking-tight">Händler bearbeiten</h1>
        <p class="text-white/80 text-sm">Stammdaten, Zahlungsinfos & Benutzerverknüpfungen</p>
      </div>
      <div class="flex gap-2">
        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-3 py-2 text-white ring-1 ring-white/20 shadow-sm hover:bg-white/20 transition">
          <!-- Icon: Home -->
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M3 12l2-2m0 0l7-7 7 7m-9 2v7m-4-7h8" />
          </svg>
          Dashboard
        </a>
        <a href="{{ route('admin.merchants.index') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-3 py-2 text-white ring-1 ring-white/20 shadow-sm hover:bg-white/20 transition">
          Übersicht
        </a>
      </div>
    </div>
  </header>


  <main class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-8 fade-in">
    {{-- Flash / Fehler --}}
    @if(session('status'))
      <div class="mb-4 rounded-2xl border border-emerald-200/70 bg-emerald-50 px-4 py-3 text-emerald-900 shadow-sm dark:bg-emerald-900/20 dark:text-emerald-200 dark:border-emerald-900/40">
        {{ session('status') }}
      </div>
    @endif
    @if($errors->any())
      <div class="mb-4 rounded-2xl border border-rose-200/70 bg-rose-50 px-4 py-3 text-rose-900 shadow-sm dark:bg-rose-900/20 dark:text-rose-200 dark:border-rose-900/40">
        <strong class="font-semibold">Fehler:</strong>
        <ul class="mt-1 list-disc pl-5">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @php
      $addr = (array) ($merchant->address ?? []);
      $sc = old('settlement_cycle', $merchant->settlement_cycle ?? 'monthly');
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      {{-- Stammdaten (links) --}}
      <section class="lg:col-span-8">
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 dark:ring-zinc-800">
          <div class="mb-5 flex items-center justify-between">
            <h2 class="text-lg font-semibold tracking-tight">Stammdaten</h2>
            <a href="{{ route('admin.merchants.index') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
              Zur Übersicht
            </a>
          </div>

          <form method="POST" action="{{ route('admin.merchants.update', $merchant) }}" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            @csrf @method('PUT')

            <div class="md:col-span-12">
              <label class="text-sm text-zinc-600 dark:text-zinc-300">Name</label>
              <input name="name" value="{{ old('name',$merchant->name) }}" required
                     class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
            </div>

            <div class="md:col-span-6">
              <label class="text-sm text-zinc-600 dark:text-zinc-300">IBAN</label>
              <input name="iban" value="{{ old('iban',$merchant->iban) }}"
                     class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
            </div>
            <div class="md:col-span-6">
              <label class="text-sm text-zinc-600 dark:text-zinc-300">BIC</label>
              <input name="bic" value="{{ old('bic',$merchant->bic) }}"
                     class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
            </div>

            <div class="md:col-span-6">
              <label class="text-sm text-zinc-600 dark:text-zinc-300">Abrechnungszyklus</label>
              <select name="settlement_cycle"
                      class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800">
                <option value="monthly"  {{ $sc==='monthly'?'selected':'' }}>Monatlich</option>
                <option value="biweekly" {{ $sc==='biweekly'?'selected':'' }}>14‑tägig</option>
                <option value="weekly"   {{ $sc==='weekly'?'selected':'' }}>Wöchentlich</option>
              </select>
            </div>

            <div class="md:col-span-6">
              <label class="text-sm text-zinc-600 dark:text-zinc-300">Straße</label>
              <input name="address[street]" value="{{ old('address.street', data_get($addr,'street','')) }}"
                     class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
            </div>
            <div class="md:col-span-3">
              <label class="text-sm text-zinc-600 dark:text-zinc-300">PLZ</label>
              <input name="address[zip]" value="{{ old('address.zip', data_get($addr,'zip','')) }}"
                     class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
            </div>
            <div class="md:col-span-5">
              <label class="text-sm text-zinc-600 dark:text-zinc-300">Stadt</label>
              <input name="address[city]" value="{{ old('address.city', data_get($addr,'city','')) }}"
                     class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
            </div>
            <div class="md:col-span-4">
              <label class="text-sm text-zinc-600 dark:text-zinc-300">Land (ISO‑2)</label>
              <input name="address[country]" value="{{ old('address.country', data_get($addr,'country','DE')) }}"
                     class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
            </div>

            <div class="md:col-span-12">
              <label class="inline-flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300">
                <input type="checkbox" name="active" value="1" {{ old('active', $merchant->active) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-zinc-300 text-sky-600 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-950" />
                Aktiv
              </label>
            </div>

            <div class="md:col-span-12 pt-2 flex gap-3">
              <button class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-white shadow-sm ring-1 ring-sky-500/30 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 transition">
                Speichern
              </button>
              <a class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700"
                 href="{{ route('admin.merchants.index') }}">Zurück zur Übersicht</a>
            </div>
          </form>
        </div>
      </section>

      {{-- Benutzer (rechts) --}}
      <aside class="lg:col-span-4">
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 dark:ring-zinc-800">
          <h3 class="text-lg font-semibold tracking-tight">Benutzer verknüpfen</h3>
          <p class="mt-1 inline-flex items-center rounded-full bg-zinc-100 px-2.5 py-1 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
            E‑Mail → anlegen/verknüpfen, Passwort optional
          </p>

          <form method="POST" action="{{ route('admin.merchants.attachUser', $merchant) }}" class="mt-4 grid grid-cols-1 gap-4">
            @csrf
            <div>
              <label class="text-sm text-zinc-600 dark:text-zinc-300">E‑Mail</label>
              <input type="email" name="email" placeholder="merchant@beispiel.de" required
                     class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
            </div>
            <div>
              <label class="text-sm text-zinc-600 dark:text-zinc-300">Pivot‑Rolle (optional)</label>
              <input name="pivot_role" placeholder="owner / manager / staff"
                     class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
            </div>
            <div>
              <label class="text-sm text-zinc-600 dark:text-zinc-300">Neues Passwort (optional)</label>
              <input type="password" name="password" minlength="8" placeholder="Neues Passwort"
                     class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
            </div>
            <div>
              <label class="text-sm text-zinc-600 dark:text-zinc-300">Bestätigung</label>
              <input type="password" name="password_confirmation" minlength="8" placeholder="Passwort bestätigen"
                     class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
            </div>
            <div class="pt-1">
              <button class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-white shadow-sm ring-1 ring-sky-500/30 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 transition">
                Verknüpfen
              </button>
            </div>
          </form>

          <hr class="my-5 border-zinc-200 dark:border-zinc-800">

          <h4 class="text-base font-semibold tracking-tight">Verknüpfte Benutzer</h4>

          <!-- WICHTIG: Overflow-Schutz + table-fixed + word-break -->
          <div class="mt-3 overflow-hidden rounded-xl ring-1 ring-zinc-200 dark:ring-zinc-800">
            <div class="overflow-x-auto">
              <table class="min-w-full table-fixed divide-y divide-zinc-200 dark:divide-zinc-800">
                <colgroup>
                  <col class="w-32">
                  <col class="w-64">
                  <col class="w-28">
                </colgroup>
                <thead class="bg-zinc-100/60 dark:bg-zinc-900/50">
                  <tr>
                    <th class="px-3 py-2 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Name</th>
                    <th class="px-3 py-2 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">E‑Mail</th>
                    <th class="px-3 py-2 text-left text-xs font-medium uppercase tracking-wide text-zinc-600 dark:text-zinc-300">Piv.-Rolle</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                  @forelse($merchant->users as $u)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-900">
                      <td class="px-3 py-2 text-sm font-medium text-zinc-800 dark:text-zinc-100 break-words">{{ $u->name }}</td>
                      <td class="px-3 py-2 text-sm text-zinc-700 dark:text-zinc-300 break-words">{{ $u->email }}</td>
                      <td class="px-3 py-2">
                        <span class="inline-flex rounded-full bg-zinc-100 px-2.5 py-1 text-xs font-medium text-zinc-700 ring-1 ring-zinc-200 dark:bg-zinc-800 dark:text-zinc-300 dark:ring-zinc-700">
                          {{ $u->pivot->role ?? '-' }}
                        </span>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="3" class="px-3 py-3 text-sm text-zinc-600 dark:text-zinc-300">Noch keine Benutzer verknüpft.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

        </div>
      </aside>
    </div>
  </main>
</body>
</html>
