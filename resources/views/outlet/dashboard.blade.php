<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Outlet · Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Entfernen, falls Tailwind via Vite -->
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="color-scheme" content="light dark">
</head>
<body class="bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
  <header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-zinc-200 dark:bg-zinc-900/70 dark:border-zinc-800">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
      <div>
        <h1 class="text-lg font-semibold tracking-tight">Hallo, {{ $outletUser->name ?? $outletUser->email }}</h1>
        <p class="text-xs text-zinc-500 dark:text-zinc-400">
          Ausgabestelle: <span class="font-medium">{{ $outlet?->name ?? '—' }}</span>
        </p>
      </div>
      <form method="POST" action="{{ route('outlet.logout') }}">
        @csrf
        <button class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-zinc-800 ring-1 ring-zinc-200 shadow-sm hover:bg-zinc-50 transition dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-700">
          Abmelden
        </button>
      </form>
    </div>
  </header>

  <main class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-8">
    @if (session('ok'))
      <div class="mb-4 rounded-xl border border-emerald-200/70 bg-emerald-50 px-4 py-3 text-emerald-900 dark:bg-emerald-900/20 dark:text-emerald-200 dark:border-emerald-900/40">
        {{ session('ok') }}
      </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <a href="#" class="group pointer-events-none opacity-60 rounded-2xl bg-white p-6 ring-1 ring-zinc-200 shadow-sm dark:bg-zinc-900 dark:ring-zinc-800">
        <div class="flex items-center justify-between">
          <h2 class="text-base font-semibold">Gutschein erstellen</h2>
          <span class="rounded-full bg-sky-100 px-2.5 py-1 text-xs text-sky-700 ring-1 ring-sky-200 dark:bg-sky-900/20 dark:text-sky-200 dark:ring-sky-900/40">bald</span>
        </div>
        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Kommt im nächsten Schritt.</p>
      </a>

      <a href="#" class="group pointer-events-none opacity-60 rounded-2xl bg-white p-6 ring-1 ring-zinc-200 shadow-sm dark:bg-zinc-900 dark:ring-zinc-800">
        <div class="flex items-center justify-between">
          <h2 class="text-base font-semibold">Gutschein aufladen</h2>
          <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs text-emerald-700 ring-1 ring-emerald-200 dark:bg-emerald-900/20 dark:text-emerald-200 dark:ring-emerald-900/40">bald</span>
        </div>
        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Kommt im nächsten Schritt.</p>
      </a>
    </div>
  </main>
</body>
</html>
