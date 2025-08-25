<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8"><title>Ausgabestelle bearbeiten · Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { margin:0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background:#f8fafc; color:#0f172a; }
    .container { max-width: 900px; margin: 24px auto; padding: 0 16px; }
    .card { background: white; border-radius: 16px; box-shadow: 0 10px 30px rgba(2,6,23,.08); padding:16px; }
    a.btn, button.btn { display:inline-block; padding:10px 14px; border-radius:10px; border:1px solid #e2e8f0; text-decoration:none; color:#0f172a; background:#fff; cursor:pointer; }
    .small { font-size:12px; color:#64748b; }
  </style>
</head>
<body>
  <div class="container">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
      <h1>Ausgabestelle bearbeiten</h1>
      <div>
        <a class="btn" href="{{ route('admin.outlets.index') }}">« Zur Liste</a>
      </div>
    </div>

    @if (session('status')) <div class="card" style="margin-bottom:12px;">{{ session('status') }}</div> @endif
    @if ($errors->any())
      <div class="card" style="margin-bottom:12px;">
        <ul style="margin:0 0 0 18px;">
          @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('admin.outlets.update', $outlet) }}" class="card">
      @csrf @method('PUT')
      @include('admin.outlets._form')
      <div style="margin-top:14px; display:flex; gap:8px;">
        <button class="btn" type="submit">Speichern</button>
        <a class="btn" href="{{ route('admin.outlets.index') }}">Abbrechen</a>
      </div>
    </form>

    <form method="POST" action="{{ route('admin.outlets.destroy', $outlet) }}" style="margin-top:12px;" onsubmit="return confirm('Wirklich löschen?');">
      @csrf @method('DELETE')
      <button class="btn" type="submit">Löschen</button>
    </form>
  </div>
</body>
</html>
