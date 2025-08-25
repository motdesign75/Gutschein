@if (session('status'))
  <div class="mb-3 rounded bg-green-50 p-3 text-green-800">{{ session('status') }}</div>
@endif
@if ($errors->any())
  <div class="mb-3 rounded bg-red-50 p-3 text-red-700">
    <ul class="list-disc ms-5">
      @foreach ($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('admin.merchants.setPassword', $merchant) }}" class="space-y-2">
  @csrf
  <input type="password" name="password" placeholder="Neues Passwort" required class="rounded border-gray-300 w-full">
  <input type="password" name="password_confirmation" placeholder="Passwort bestätigen" required class="rounded border-gray-300 w-full">
  <button type="submit" class="px-3 py-1.5 rounded bg-indigo-600 text-white">Passwort setzen</button>
</form>
