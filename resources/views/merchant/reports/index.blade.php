<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Händler · Monatsreport</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root { color-scheme: light dark; }
    * { box-sizing: border-box; }
    body { margin:0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background:#0f172a; color:#0f172a; }
    header { padding:22px; background:linear-gradient(135deg,#06b6d4,#6366f1); color:#fff; box-shadow:0 20px 60px rgba(0,0,0,.35); position:sticky; top:0; z-index:10; }
    header .wrap { max-width:1200px; margin:0 auto; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
    header h1 { margin:0; font-size:clamp(22px,4vw,34px); font-weight:800; letter-spacing:.2px; }
    .container { max-width:1200px; margin: 18px auto 28px; padding: 0 16px; }

    .card { background:#fff; border-radius:18px; box-shadow:0 20px 60px rgba(2,6,23,.10); padding:16px; }
    .grid { display:grid; gap:16px; grid-template-columns: repeat(12, 1fr); }

    .kpi { display:flex; flex-direction:column; gap:6px; padding:18px; color:#fff; border-radius:16px; }
    .kpi .lbl { font-size:12px; opacity:.95; }
    .kpi .num { font-size:28px; font-weight:900; line-height:1; }
    .kpi.blue   { background:linear-gradient(135deg,#38bdf8,#0ea5e9); }
    .kpi.green  { background:linear-gradient(135deg,#34d399,#10b981); }
    .kpi.purple { background:linear-gradient(135deg,#a78bfa,#6366f1); }
    .kpi.orange { background:linear-gradient(135deg,#fb923c,#f97316); }

    .form-row { display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap; }
    .form-row label { display:flex; flex-direction:column; font-size:12px; color:#334155; }
    input, select { padding:10px 12px; border:1px solid #e2e8f0; border-radius:12px; min-width:160px; background:#fff; color:#0f172a; }
    .pill { display:inline-block; padding:6px 10px; border-radius:999px; background:#f1f5f9; color:#334155; font-size:12px; }

    a.btn, button.btn { display:inline-block; padding:10px 14px; border-radius:12px; border:1px solid #e2e8f0; background:#fff; color:#0f172a; text-decoration:none; cursor:pointer; }
    a.btn:hover, button.btn:hover { background:#f8fafc; }
    .btn.primary { background:#0ea5e9; border-color:#0ea5e9; color:#fff; }
    .btn.ghost { background:transparent; color:#fff; border-color:rgba(255,255,255,.4); }

    table { width:100%; border-collapse:collapse; }
    th, td { padding:10px; text-align:left; border-bottom:1px solid #e5e7eb; font-size:14px; white-space:nowrap; }
    th { background:#f8fafc; position:sticky; top:0; z-index:1; }

    @media (max-width: 880px) {
      .hide-sm { display:none; }
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
@php
    use Illuminate\Support\Carbon;
    // Fallbacks, falls Controller Werte nicht liefert
    $from  = $from  ?? now()->subDays(30)->startOfDay()->toDateString();
    $to    = $to    ?? now()->endOfDay()->toDateString();
    $month = $month ?? Carbon::parse($from)->format('Y-m');
    $month_label = $month_label ?? Carbon::parse($from)->isoFormat('MMMM YYYY');

    // Kollektionen absichern
    $per_day = $per_day ?? collect();
    $rows    = $rows ?? collect();

    // KPIs absichern
    if (!isset($total_count)) {
        $total_count = ($rows instanceof \Illuminate\Support\Collection)
            ? $rows->count()
            : (is_iterable($rows) ? iterator_count((function($it){$c=0; foreach($it as $_){$c++;} return (function()use($c){ return $c;});})($rows)()) : 0);
        // Hinweis: iterator_count-Helfer oben vermeidet Fehler, falls kein Array/Collection.
        if (!is_numeric($total_count)) $total_count = 0;
    }
    if (!isset($total_amount_abs_minor)) {
        // Summe aus Tageswerten ableiten, falls vorhanden
        $total_amount_abs_minor = ($per_day instanceof \Illuminate\Support\Collection)
            ? (int) $per_day->sum('s_abs')
            : 0;
    }
@endphp

  <header>
    <div class="wrap">
      <div>
        <h1>Monatsreport (Händler)</h1>
        <div class="pill">Zeitraum: {{ $from }} bis {{ $to }}</div>
      </div>
      <div style="display:flex; gap:8px; align-items:center;">
        <a class="btn ghost" href="/merchant">« Zum Händler-Dashboard</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf
          <button class="btn ghost" type="submit">Logout</button>
        </form>
      </div>
    </div>
  </header>

  <div class="container">
    <div class="card" style="margin-bottom:16px;">
      <form action="/merchant/reports" method="get" class="form-row">
        <label>Monat (YYYY-MM)
          <input name="month" value="{{ $month }}" pattern="\d{4}-\d{2}" required>
        </label>
        <button type="submit" class="btn primary">Anzeigen</button>
        <a class="btn" href="/merchant/reports/csv?month={{ urlencode($month) }}">CSV exportieren</a>
        <button type="button" class="btn" onclick="window.print()">Drucken</button>
      </form>
    </div>

    <div class="grid">
      <div class="kpi blue"   style="grid-column: span 3;">
        <div class="lbl">Einlösungen (Anzahl)</div>
        <div class="num">{{ $total_count }}</div>
      </div>
      <div class="kpi green"  style="grid-column: span 3;">
        <div class="lbl">Einlösungen (Summe)</div>
        <div class="num">{{ number_format(($total_amount_abs_minor ?? 0)/100, 2, ',', '.') }} €</div>
      </div>
      <div class="kpi purple" style="grid-column: span 3;">
        <div class="lbl">Ø Bon</div>
        <div class="num">
          @php
            $avg = ($total_count ?? 0) ? number_format(($total_amount_abs_minor/100)/max(1,$total_count),2,',','.') : '0,00';
          @endphp
          {{ $avg }} €
        </div>
      </div>
      <div class="kpi orange" style="grid-column: span 3;">
        <div class="lbl">Monat</div>
        <div class="num">{{ $month }}</div>
      </div>
    </div>

    <div class="grid" style="margin-top:16px;">
      <div class="card" style="grid-column: span 7;">
        <h3 style="margin:6px 0 10px;">Einlösungen pro Tag</h3>
        <canvas id="perDayChart" height="140"></canvas>
      </div>
      <div class="card" style="grid-column: span 5;">
        <h3 style="margin:6px 0 10px;">Zusammenfassung</h3>
        <ul style="list-style:none; padding:0; margin:0;">
          <li style="margin:6px 0;"><span class="pill">Zeitraum</span> <strong>{{ $from }}</strong> – <strong>{{ $to }}</strong></li>
          <li style="margin:6px 0;"><span class="pill">Transaktionen</span> <strong>{{ $total_count }}</strong></li>
          <li style="margin:6px 0;"><span class="pill">Summe</span> <strong>{{ number_format(($total_amount_abs_minor ?? 0)/100, 2, ',', '.') }} €</strong></li>
          <li style="margin:6px 0;"><span class="pill">Ø Bon</span> <strong>{{ $avg }} €</strong></li>
        </ul>
      </div>
    </div>

    <div class="card" style="margin-top:16px;">
      <h3 style="margin:6px 0 10px;">Tagesübersicht</h3>
      <div style="overflow:auto; max-height:320px;">
        <table>
          <thead>
            <tr>
              <th>Tag</th>
              <th>Anzahl</th>
              <th>Summe (EUR)</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($per_day as $d)
              <tr>
                <td>{{ \Illuminate\Support\Carbon::parse($d->d)->locale('de')->isoFormat('DD.MM.YYYY') }}</td>
                <td>{{ $d->c }}</td>
                <td>{{ number_format(($d->s_abs ?? 0)/100, 2, ',', '.') }} €</td>
              </tr>
            @empty
              <tr><td colspan="3"><em>Keine Einlösungen in diesem Monat.</em></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="card" style="margin-top:16px;">
      <h3 style="margin:6px 0 10px;">Einzelbuchungen</h3>
      <div style="overflow:auto; max-height:420px;">
        <table>
          <thead>
            <tr>
              <th>Tx-ID</th>
              <th class="hide-sm">Konto</th>
              <th>Betrag</th>
              <th class="hide-sm">Saldo danach</th>
              <th>Datum</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rows as $r)
              @php
                $betrag = number_format(abs(($r->amount_minor ?? 0))/100, 2, ',', '.').' €';
                $saldo  = number_format(($r->balance_after_minor ?? 0)/100, 2, ',', '.').' €';
                $datum  = \Illuminate\Support\Carbon::parse($r->created_at)->timezone('Europe/Berlin')->locale('de')->isoFormat('DD.MM.YYYY HH:mm');
                $konto  = $r->account_name ?? $r->account_title ?? ('#'.$r->account_id);
              @endphp
              <tr>
                <td>#{{ $r->id }}</td>
                <td class="hide-sm">{{ $konto }}</td>
                <td style="color:#b30000; font-weight:700;">-{{ $betrag }}</td>
                <td class="hide-sm">{{ $saldo }}</td>
                <td>{{ $datum }}</td>
              </tr>
            @empty
              <tr><td colspan="5"><em>Keine Daten.</em></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div style="margin-top:12px; display:flex; gap:8px; flex-wrap:wrap;">
        <a class="btn" href="/merchant/reports/csv?month={{ urlencode($month) }}">CSV exportieren</a>
        <button class="btn" onclick="window.print()">Drucken</button>
      </div>
    </div>
  </div>

  <script>
    (() => {
      const perDay = @json($per_day ?? []);
      const labels = Array.isArray(perDay) ? perDay.map(r => (new Date(r.d)).toLocaleDateString('de-DE')) : [];
      const values = Array.isArray(perDay) ? perDay.map(r => Math.round((Math.abs(r.s_abs||0))/100 * 100) / 100) : [];

      const canvas = document.getElementById('perDayChart');
      if (!canvas) return;
      const ctx = canvas.getContext('2d');
      new Chart(ctx, {
        type: 'line',
        data: { labels, datasets: [{
          label: 'Summe/Tag (EUR)',
          data: values,
          borderColor: '#10b981',
          backgroundColor: 'rgba(16,185,129,0.15)',
          borderWidth: 3,
          tension: .35,
          fill: true,
          pointRadius: 3
        }]},
        options: {
          responsive: true,
          plugins: { legend: { display:false } },
          scales: { y: { beginAtZero:true, ticks:{ callback:v => v + ' €' } } }
        }
      });
    })();
  </script>
</body>
</html>
