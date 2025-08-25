<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Outlet · Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Entfernen, falls Tailwind via Vite eingebunden -->
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="color-scheme" content="light dark">
</head>
<body class="min-h-screen bg-gradient-to-br from-sky-50 to-indigo-50 dark:from-zinc-950 dark:to-zinc-900 flex items-center justify-center p-6">
  <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl ring-1 ring-zinc-200 dark:bg-zinc-900 dark:ring-zinc-800">
    <div class="mb-6 text-center">
      <div class="mx-auto mb-3 h-12 w-12 rounded-2xl bg-sky-100 flex items-center justify-center dark:bg-sky-900/30">
        <svg class="h-6 w-6 text-sky-600 dark:text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7h18M5 7v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7" />
        </svg>
      </div>
      <h1 class="text-xl font-semibold">Ausgabestelle · Login</h1>
      <p class="text-sm text-zinc-500 dark:text-zinc-400">Melde dich mit deiner Outlet‑E‑Mail an.</p>
    </div>

    @if ($errors->any())
      <div class="mb-4 rounded-xl border border-rose-200/70 bg-rose-50 px-3 py-2 text-rose-900 dark:bg-rose-900/20 dark:text-rose-200 dark:border-rose-900/40">
        {{ $errors->first() }}
      </div>
    @endif
    @if (session('status'))
      <div class="mb-4 rounded-xl border border-emerald-200/70 bg-emerald-50 px-3 py-2 text-emerald-900 dark:bg-emerald-900/20 dark:text-emerald-200 dark:border-emerald-900/40">
        {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('outlet.login') }}" class="space-y-4">
      @csrf
      <div>
        <label class="text-sm text-zinc-600 dark:text-zinc-300">E‑Mail</label>
        <input type="email" name="email" required autofocus
               class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm placeholder:text-zinc-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
      </div>
      <div>
        <label class="text-sm text-zinc-600 dark:text-zinc-300">Passwort</label>
        <input type="password" name="password" required
               class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 shadow-sm focus:border-sky-400 focus:ring-2 focus:ring-sky-400/30 dark:bg-zinc-950 dark:border-zinc-800" />
      </div>
      <label class="inline-flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300">
        <input type="checkbox" name="remember"
               class="h-4 w-4 rounded border-zinc-300 text-sky-600 focus:ring-sky-500 dark:border-zinc-700 dark:bg-zinc-950" />
        Angemeldet bleiben
      </label>
      <button class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-white shadow-sm ring-1 ring-sky-500/30 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 transition">
        Anmelden
      </button>
    </form>
    <div class="mt-6 text-center">
      <a href="{{ route('admin.dashboard') }}" class="text-sm text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300">← zurück zum Admin‑Dashboard</a>
    </div>
  </div>
</body>
</html>
