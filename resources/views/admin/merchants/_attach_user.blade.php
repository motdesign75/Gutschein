<div class="p-4 rounded border bg-white">
  <h2 class="font-semibold mb-3">Benutzer verknüpfen</h2>
  <p class="text-sm text-gray-600 mb-3">
    Bestehenden Benutzer per E-Mail verknüpfen oder (falls nicht vorhanden) neu anlegen.
  </p>

  <form method="POST" action="{{ route('admin.merchants.attachUser', $merchant) }}" class="space-y-3">
    @csrf
    <div>
      <label class="block text-sm font-medium">E-Mail</label>
      <input type="email" name="email" required class="mt-1 w-full rounded border-gray-300" placeholder="benutzer@example.com" value="{{ old('email') }}">
    </div>

    <div class="grid md:grid-cols-2 gap-3">
      <div>
        <label class="block text-sm font-medium">Neues Passwort (optional)</label>
        <input type="password" name="password" class="mt-1 w-full rounded border-gray-300" placeholder="(leer lassen zum Überspringen)">
      </div>
      <div>
        <label class="block text-sm font-medium">Passwort bestätigen</label>
        <input type="password" name="password_confirmation" class="mt-1 w-full rounded border-gray-300">
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium">Rolle im Merchant (Pivot)</label>
      <input type="text" name="pivot_role" class="mt-1 w-full rounded border-gray-300" value="{{ old('pivot_role', 'owner') }}">
      <p class="text-xs text-gray-500 mt-1">Wird in <code>merchant_user.role</code> gespeichert (z. B. owner, editor).</p>
    </div>

    <button class="px-4 py-2 rounded bg-indigo-600 text-white">Verknüpfen</button>
  </form>
</div>
