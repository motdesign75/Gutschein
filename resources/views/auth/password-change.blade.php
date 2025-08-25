{{-- resources/views/auth/password-change.blade.php --}}
@extends('layouts.app')

@section('title', 'Zugangsdaten ändern')

@section('content')
<div class="min-h-[70vh] bg-gradient-to-br from-indigo-600 via-sky-500 to-emerald-400/70 -mx-4 sm:-mx-6 lg:-mx-8 py-10 px-4 sm:px-6 lg:px-8">
  <div class="mx-auto max-w-2xl">

    {{-- Hero Card --}}
    <div class="relative mb-6 overflow-hidden rounded-3xl bg-white/10 ring-1 ring-white/20 backdrop-blur-xl">
      <div class="absolute inset-0 -z-10 opacity-40">
        <div class="absolute -left-20 -top-20 h-56 w-56 rounded-full bg-white/20 blur-3xl"></div>
        <div class="absolute -right-16 -bottom-16 h-56 w-56 rounded-full bg-white/20 blur-3xl"></div>
      </div>
      <div class="px-6 py-6 sm:px-8">
        <div class="flex items-start gap-4">
          <div class="flex h-12 w-12 flex-none items-center justify-center rounded-2xl bg-white/20 ring-1 ring-white/30">
            {{-- lock icon --}}
            <svg viewBox="0 0 24 24" class="h-6 w-6 text-white">
              <path fill="currentColor" d="M12 1a5 5 0 0 1 5 5v3h1a2 2 0 0 1 2 2v8a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4v-8a2 2 0 0 1 2-2h1V6a5 5 0 0 1 5-5m3 8V6a3 3 0 0 0-6 0v3z"/>
            </svg>
          </div>
          <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Zugangsdaten ändern</h1>
            <p class="mt-1 text-white/90">Passe deine E-Mail an und aktualisiere dein Passwort an einem Ort.</p>
          </div>
        </div>
      </div>
    </div>

    {{-- Flash / Errors --}}
    @if (session('status'))
      <div class="mb-4 rounded-2xl border border-emerald-300/60 bg-emerald-50/80 px-4 py-3 text-emerald-900 shadow-md">
        {{ session('status') }}
      </div>
    @endif

    @if (session('warning'))
      <div class="mb-4 rounded-2xl border border-yellow-300/60 bg-yellow-50/80 px-4 py-3 text-yellow-900 shadow-md">
        {{ session('warning') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="mb-4 rounded-2xl border border-red-300/60 bg-red-50/80 px-4 py-3 text-red-800 shadow-md">
        <strong class="font-semibold">Bitte prüfen:</strong>
        <ul class="mt-1 list-disc ps-5">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Form Card --}}
    <div class="overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-gray-100">
      <form method="POST" action="{{ route('password.change.update') }}" class="p-6 sm:p-8">
        @csrf

        {{-- E-Mail --}}
        <div class="mb-6">
          <label for="email" class="block text-sm font-semibold text-gray-800">E-Mail-Adresse</label>
          <div class="mt-2 relative">
            <input
              id="email"
              name="email"
              type="email"
              value="{{ old('email', auth()->user()->email) }}"
              required
              class="block w-full rounded-2xl border border-gray-300/80 bg-white px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200"
              placeholder="z.b. ich@beispiel.de">
            <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-400">
              {{-- mail icon --}}
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                <path d="M4 6h16v12H4z" stroke="currentColor" stroke-width="1.6" />
                <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.6" />
              </svg>
            </div>
          </div>
          <p class="mt-2 text-xs text-gray-500">Diese Adresse wird für Benachrichtigungen und den Login verwendet.</p>
        </div>

        {{-- Divider --}}
        <div class="my-6 flex items-center gap-3">
          <div class="h-px flex-1 bg-gradient-to-r from-transparent via-gray-200 to-transparent"></div>
          <span class="text-xs font-medium text-gray-500">Passwort aktualisieren</span>
          <div class="h-px flex-1 bg-gradient-to-r from-transparent via-gray-200 to-transparent"></div>
        </div>

        {{-- Current password --}}
        <div class="mb-4">
          <label for="current_password" class="block text-sm font-semibold text-gray-800">Aktuelles Passwort</label>
          <input
            id="current_password"
            name="current_password"
            type="password"
            required
            autocomplete="current-password"
            class="mt-2 block w-full rounded-2xl border border-gray-300/80 bg-white px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200">
        </div>

        {{-- New password + toggle + strength --}}
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="password" class="block text-sm font-semibold text-gray-800">Neues Passwort <span class="text-gray-400 font-normal">(optional)</span></label>
            <div class="mt-2 relative">
              <input
                id="password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="block w-full rounded-2xl border border-gray-300/80 bg-white px-4 py-3 pr-12 text-gray-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200">
              <button type="button" aria-label="Passwort anzeigen" class="absolute inset-y-0 right-2 grid place-items-center px-2 text-gray-500 hover:text-gray-700"
                      onclick="togglePw('password', this)">
                {{-- eye icon --}}
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                  <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" stroke="currentColor" stroke-width="1.6"/>
                  <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/>
                </svg>
              </button>
            </div>

            {{-- strength bar --}}
            <div class="mt-3">
              <div class="h-2 w-full rounded-full bg-gray-100">
                <div id="pw-bar" class="h-2 w-0 rounded-full transition-all"></div>
              </div>
              <p id="pw-hint" class="mt-1 text-xs text-gray-500">Tipp: mindestens 12 Zeichen, gemischt aus Buchstaben, Zahlen &amp; Sonderzeichen.</p>
            </div>
          </div>

          <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-gray-800">Neues Passwort (Bestätigung)</label>
            <input
              id="password_confirmation"
              name="password_confirmation"
              type="password"
              autocomplete="new-password"
              class="mt-2 block w-full rounded-2xl border border-gray-300/80 bg-white px-4 py-3 text-gray-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200">
          </div>
        </div>

        {{-- Actions --}}
        <div class="mt-8 flex flex-col-reverse items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
          <a href="{{ url()->previous() }}" class="inline-flex items-center justify-center rounded-2xl border border-gray-300/80 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
            Zurück
          </a>
          <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/30 transition hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300">
            Änderungen speichern
          </button>
        </div>
      </form>

      {{-- Footer tips --}}
      <div class="border-t border-gray-100/80 bg-gray-50/60 px-6 py-5 sm:px-8">
        <ul class="grid gap-2 text-sm text-gray-600 sm:grid-cols-2">
          <li class="flex items-start gap-2">
            <span class="mt-1 inline-block h-2 w-2 flex-none rounded-full bg-emerald-500"></span>
            <span>Nur E-Mail ändern? Lass die Passwortfelder leer.</span>
          </li>
          <li class="flex items-start gap-2">
            <span class="mt-1 inline-block h-2 w-2 flex-none rounded-full bg-violet-500"></span>
            <span>Nach dem Speichern wirst du ggf. neu angemeldet.</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>

{{-- Tiny helpers --}}
<script>
  function togglePw(id, btn){
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
    btn.classList.toggle('text-gray-700');
  }

  // naive strength meter (client-side convenience)
  const pw = document.getElementById('password');
  const bar = document.getElementById('pw-bar');
  const hint = document.getElementById('pw-hint');

  function scorePassword(v){
    let s = 0;
    if (!v) return 0;
    const sets = [/[a-z]/, /[A-Z]/, /\d/, /[^A-Za-z0-9]/];
    sets.forEach(rx => { if (rx.test(v)) s += 1; });
    s += Math.min(4, Math.floor(v.length / 4)); // length bonus up to +4
    return Math.min(8, s); // max 8
  }

  function updateMeter(){
    const v = pw.value || '';
    const s = scorePassword(v);
    const pct = (s / 8) * 100;
    bar.style.width = pct + '%';
    let c = '#e11d48'; // red
    if (s >= 3) c = '#f59e0b'; // amber
    if (s >= 6) c = '#10b981'; // green
    bar.style.backgroundColor = c;
    hint.style.color = s >= 6 ? '#065f46' : '#6b7280';
  }

  pw?.addEventListener('input', updateMeter);
</script>
@endsection
