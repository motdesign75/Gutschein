<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Admin · Händler anlegen</title>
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
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <svg class="h-6 w-6 text-sky-600 dark:text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M3 7h18M5 7v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
        </svg>
        <h1 class="text-lg sm:text-xl font-semibold tracking-tight">Händler anlegen</h1>
      </div>
      <nav class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
          <!-- Home -->
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2 7-7 7 7M12 5v14m-6-7h12"/></svg>
          Dashboard
        </a>
        <a href="{{ route('admin.merchants.index') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
          Zurück zur Liste
        </a>
      </nav>
    </div>
  </header>

  <main class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-8 fade-in">
    {{-- Fehler --}}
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

    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 dark:ring-zinc-800">
      <form action="{{ route('admin.merchants.store') }}" method="post" class="grid grid-cols-1 md:grid-cols-12 gap-4">
        @csrf

        <div class="md:col-span-12">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">Name<span class="text-rose-500">*</span></label>
          <input name="name" required value="{{ old('name') }}"
                 placeholder="Bäckerei Beispiel GmbH"
                 class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
        </div>

        <div class="md:col-span-6">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">IBAN</label>
          <input name="iban" value="{{ old('iban') }}" placeholder="DE00 0000 0000 0000 0000 00"
                 class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
        </div>
        <div class="md:col-span-6">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">BIC</label>
          <input name="bic" value="{{ old('bic') }}" placeholder="BELADEBEXXX"
                 class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
        </div>

        <div class="md:col-span-6">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">Straße</label>
          <input name="address[street]" value="{{ old('address.street') }}" placeholder="Musterstraße 1"
                 class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
        </div>
        <div class="md:col-span-3">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">PLZ</label>
          <input name="address[zip]" value="{{ old('address.zip') }}" placeholder="31157"
                 class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
        </div>
        <div class="md:col-span-3">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">Ort</label>
          <input name="address[city]" value="{{ old('address.city') }}" placeholder="Sarstedt"
                 class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
        </div>

        <div class="md:col-span-6">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">Land (ISO‑2)</label>
          <input name="address[country]" value="{{ old('address.country', 'DE') }}" placeholder="DE"
                 class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
        </div>

        <div class="md:col-span-6">
          <label class="text-sm text-zinc-600 dark:text-zinc-300">Abrechnungszyklus</label>
          @php $sc = old('settlement_cycle','monthly'); @endphp
          <select name="settlement_cycle"
                  class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800">
            <option value="monthly"  @selected($sc==='monthly')>Monatlich</option>
            <option value="biweekly" @selected($sc==='biweekly')>14‑tägig</option>
            <option value="weekly"   @selected($sc==='weekly')>Wöchentlich</option>
          </select>
        </div>

        <div class="md:col-span-12">
          <label class="inline-flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300">
            <input type="checkbox" name="active" value="1" {{ old('active', 1) ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-zinc-300 text-sky-600 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-950" />
            Aktiv
          </label>
        </div>

        <div class="md:col-span-12 pt-2 flex flex-wrap gap-3">
          <button type="submit"
                  class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-white shadow-sm ring-1 ring-sky-500/30 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 transition">
            Speichern
          </button>
          <a href="{{ route('admin.merchants.index') }}"
             class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
            Abbrechen
          </a>
        </div>
      </form>
    </section>

    {{-- Optional: Direktverknüpfung eines Benutzer*in nach dem Anlegen (Hinweis) --}}
    <p class="mt-6 text-sm text-zinc-600 dark:text-zinc-300">
      Tipp: Nach dem Speichern kannst du auf der Detailseite Benutzer verknüpfen und QR‑Login aktivieren.
    </p>
  </main>
</body>
</html>
