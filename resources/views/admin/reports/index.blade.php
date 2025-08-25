<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Admin · Monatsreport (alle Händler)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin:24px; }
    table { border-collapse: collapse; width:100%; margin-top:16px; }
    th, td { border:1px solid #e7e7e7; padding:8px; text-align:left; }
    th { background:#f8f8f8; }
    .cards { display: grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap:12px; margin: 16px 0; }
    .card { border:1px solid #ddd; border-radius:10px; padding:12px; background:#fff; }
    .muted { color:#666; font-size:0.92em; }
    nav a { margin-right:12px; }
  </style>
</head>
<body>
  <h1>Admin · Monatsreport (alle Händler)</h1>
  <nav>
    <a href="/admin/merchants">Händlerverwaltung</a>
    <a href="/">Start</a>
  </nav>

  <form action="/admin/reports" method="get">
    <label>Monat (YYYY-MM):
      <input name="month" value="{{ $month }}" pattern="\\d{4}-\\d{2}" required>
    </label>
    <button type="submit">Anzeigen</button>
    <a href="/admin/reports/csv?month={{ urlencode($month) }}">CSV exportieren</a>
    <div class="muted">Zeitraum: {{ $from }} bis {{ $to }}</div>
  </form>

  <div class="cards">
    <div class="card">
      <div class="muted">Einlösungen (Anzahl)</div>
      <div style="font-size:1.6em;font-weight:700;">{{ $total_cnt }}</div>
    </div>
    <div class="card">
      <div class="muted">Einlösungen (Summe, alle Händler)</div>
      <div style="font-size:1.6em;font-weight:700;">
        {{ number_format($total_abs_minor/100, 2, ',', '.') }} €
      </div>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>Händler</th>
        <th>Anzahl REDEEM</th>
        <th>Summe REDEEM (EUR)</th>
      </tr>
    </thead>
    <tbody>
      @forelse($rows as $r)
        <tr>
          <td>{{ $r->merchant_name }}</td>
          <td>{{ $r->cnt }}</td>
          <td>{{ number_format($r->sum_abs_minor/100, 2, ',', '.') }} €</td>
        </tr>
      @empty
        <tr><td colspan="3"><em>Keine Daten.</em></td></tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
