<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Admin · Gutschein erstellen</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin:24px; }
    form { max-width: 520px; border:1px solid #ddd; border-radius:10px; padding:16px; background:#fff; }
    label { display:block; margin:8px 0; }
    input, select { padding:8px; width:100%; max-width: 280px; }
    button { padding:8px 12px; cursor:pointer; }
    nav a { margin-right: 12px; }
    .err { background:#fdecea; border:1px solid #f5c6cb; padding:10px; border-radius:8px; margin:12px 0; }
  </style>
</head>
<body>
  <h1>Gutschein erstellen</h1>
  <nav>
    <a href="/admin/vouchers">Zurück zur Liste</a>
  </nav>

  @if ($errors->any())
    <div class="err">
      <strong>Bitte prüfen:</strong>
      <ul>
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="/admin/vouchers" method="post">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    <label>Startbetrag (EUR)
      <input type="number" step="0.01" min="0.01" max="10000" name="amount_eur" value="25.00" required>
    </label>
    <label>Status
      <select name="status">
        <option value="active" selected>active</option>
        <option value="blocked">blocked</option>
      </select>
    </label>
    <label>Notiz (optional)
      <input name="note" placeholder="z. B. Anlass, Empfänger, …">
    </label>
    <button type="submit">Anlegen</button>
  </form>
</body>
</html>
