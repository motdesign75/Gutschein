<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8"><title>Ausgabestellen · Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { margin:0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background:#f8fafc; color:#0f172a; }
    .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
    .card { background: white; border-radius: 16px; box-shadow: 0 10px 30px rgba(2,6,23,.08); padding:16px; }
    a.btn, button.btn { display:inline-block; padding:10px 14px; border-radius:10px; border:1px solid #e2e8f0; text-decoration:none; color:#0f172a; background:#fff; cursor:pointer; }
    table { width:100%; border-collapse: collapse; margin-top:12px; }
    th, td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; }
    .pill { display:inline-block; padding:4px 8px; border-radius:999px; font-size:12px; }
    .ok { background:#ecfdf5; color:#065f46; }
    .no { background:#fee2e2; color:#991b1b; }
  </style>
</head>
<body>
  <div class="container">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
      <h1>Ausgabestellen</h1>
      <div>
        <a class="btn" href="{{ route('admin.dashboard') }}">« Zurück zum Dashboard</a>
        <a class="btn" href="{{ route('admin.outlets.create') }}">+ Neu</a>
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

    <div class="card">
      <table>
        <thead>
          <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Adresse</th>
            <th>Status</th>
            <th style="width:180px;">Aktionen</th>
          </tr>
        </thead>
        <tbody>
          @forelse($outlets as $o)
            @php $a = $o->address ?? []; @endphp
            <tr>
              <td><code>{{ $o->code }}</code></td>
              <td>{{ $o->name }}</td>
              <td>{{ trim(($a['street'] ?? '').', '.($a['zip'] ?? '').' '.($a['city'] ?? ''), ', ') }}</td>
              <td><span class="pill {{ $o->active ? 'ok' : 'no' }}">{{ $o->active ? 'aktiv' : 'inaktiv' }}</span></td>
              <td>
                <a class="btn" href="{{ route('admin.outlets.edit', $o) }}">Bearbeiten</a>
                <form method="POST" action="{{ route('admin.outlets.destroy', $o) }}" style="display:inline" onsubmit="return confirm('Wirklich löschen?');">
                  @csrf @method('DELETE')
                  <button class="btn" type="submit">Löschen</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5"><em>Noch keine Ausgabestellen.</em></td></tr>
          @endforelse
        </tbody>
      </table>

      <div style="margin-top:12px;">{{ $outlets->links() }}</div>
    </div>
  </div>
</body>
</html>
