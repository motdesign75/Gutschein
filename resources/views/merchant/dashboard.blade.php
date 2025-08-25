<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Merchant · Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    :root { color-scheme: light dark; }
    /* Basics */
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,sans-serif;
      background: #0f172a;
      color: #0f172a; /* Textfarbe auf weißen Cards */
    }

    /* Header */
    header{
      padding:24px;
      background:linear-gradient(135deg,#10b981,#06b6d4);
      color:#fff;
      box-shadow:0 18px 60px rgba(0,0,0,.35);
      position:sticky;top:0;z-index:10;
    }
    header h1{
      margin:0;
      font-size:clamp(22px,4vw,34px);
      font-weight:800;
      letter-spacing:.2px;
    }

    /* Layout helpers */
    .container{ max-width:1200px; margin:0 auto; padding:24px; }
    .grid{ display:grid; gap:16px; grid-template-columns:repeat(12,1fr); }

    /* Responsive grid columns */
    .col-12 { grid-column: span 12; }
    .col-8  { grid-column: span 8; }
    .col-4  { grid-column: span 4; }
    .col-3  { grid-column: span 3; }

    /* Tablet (<= 1024px) */
    @media (max-width: 1024px) {
      .grid { grid-template-columns: repeat(12, 1fr); }
      .md-col-12 { grid-column: span 12; }
      .md-col-8  { grid-column: span 8; }
      .md-col-6  { grid-column: span 6; }
      .md-col-4  { grid-column: span 4; }
    }

    /* Phone (<= 640px) */
    @media (max-width: 640px) {
      .container { padding:16px; }
      .grid { gap:12px; }
      .sm-col-12 { grid-column: span 12; }
      /* Header actions untereinander */
      .header-flex { flex-direction: column; align-items: flex-start; gap:10px; }
      .actions { width:100%; }
      .actions .btn { width:100%; justify-content:center; }
      /* Tabelle etwas kompakter */
      th, td { padding:8px; font-size:13px; }
    }

    /* Cards & UI */
    .card{ background:#fff; border-radius:18px; box-shadow:0 20px 60px rgba(2,6,23,.10); padding:16px; overflow:hidden; }
    .kpi{ display:flex; align-items:center; gap:12px; padding:18px; border-radius:16px; color:#fff; }
    .kpi .num{ font-size:clamp(22px,4vw,30px); font-weight:900; line-height:1; }
    .kpi .lbl{ opacity:.92 }
    .kpi.green{ background:linear-gradient(135deg,#34d399,#10b981) }
    .kpi.blue{  background:linear-gradient(135deg,#38bdf8,#0ea5e9) }
    .kpi.purple{background:linear-gradient(135deg,#a78bfa,#6366f1) }
    .kpi.orange{background:linear-gradient(135deg,#fb923c,#f97316) }

    .pill{ display:inline-block; padding:6px 10px; border-radius:999px; background:#f1f5f9; color:#334155; font-size:12px }

    a.btn,button.btn{
      display:inline-flex; align-items:center; gap:8px;
      padding:10px 14px; border-radius:10px; border:1px solid #e2e8f0;
      text-decoration:none; color:#0f172a; background:#fff; cursor:pointer;
      transition: background .15s ease, transform .06s ease;
    }
    a.btn:hover,button.btn:hover{ background:#f8fafc }
    a.btn:active,button.btn:active{ transform: translateY(1px); }
    .actions{ margin-top:10px; display:flex; gap:8px; flex-wrap:wrap }

    /* Table */
    table{ width:100%; border-collapse:collapse; }
    th,td{ padding:10px; text-align:left; border-bottom:1px solid #e5e7eb; font-size:14px; white-space:nowrap; }
    th{ background:#f8fafc; position:sticky; top:0; z-index:1; }
    .table-wrap{ overflow:auto; max-height:360px; }

    /* Chart sizing */
    #redeemChart{ width:100%; height:280px; }
    @media (max-width:640px){ #redeemChart{ height:220px; } }
  </style>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <header>
    <div class="container header-flex" style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap">
      <div>
        <h1>Merchant · Dashboard</h1>
        <div class="pill">Angemeldet: {{ auth()->user()->email }}</div>
      </div>
      <div class="actions">
        <a class="btn" href="{{ route('merchant.scan') }}">QR-Scan</a>
        <a class="btn" href="{{ route('merchant.reports.index') }}">Reports</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf
          <button class="btn" style="border-color:#dc2626">Logout</button>
        </form>
      </div>
    </div>
  </header>

  <main class="container">
    <!-- KPIs -->
    <div class="grid">
      <div class="card kpi green  col-3 md-col-6 sm-col-12">
        <div class="num">{{ $kpis['redeemToday'] }} €</div>
        <div class="lbl">Einlösungen heute</div>
      </div>
      <div class="card kpi blue   col-3 md-col-6 sm-col-12">
        <div class="num">{{ $kpis['redeemSum30'] }} €</div>
        <div class="lbl">Einlösungen · 30 Tage</div>
      </div>
      <div class="card kpi purple col-3 md-col-6 sm-col-12">
        <div class="num">{{ $kpis['redeemCount30'] }}</div>
        <div class="lbl">Transaktionen · 30 Tage</div>
      </div>
      <div class="card kpi orange col-3 md-col-6 sm-col-12">
        <div class="num">{{ $kpis['avgTicket'] }} €</div>
        <div class="lbl">Ø Bon (30 Tage)</div>
      </div>
    </div>

    <!-- Chart + Actions -->
    <div class="grid" style="margin-top:16px">
      <div class="card col-8 md-col-12 sm-col-12">
        <h3 style="margin:6px 0 10px;">Einlösungen letzte 14 Tage</h3>
        <canvas id="redeemChart"></canvas>
      </div>
      <div class="card col-4 md-col-12 sm-col-12">
        <h3 style="margin:6px 0 10px;">Schnellaktionen</h3>
        <div class="actions">
          <a class="btn" href="{{ route('merchant.scan') }}">Jetzt einlösen (QR)</a>
          <a class="btn" href="{{ route('merchant.reports.index') }}">CSV-Report</a>
          <a class="btn" href="{{ route('merchant.redeem.receipt', ['transaction'=> $latest[0]->id ?? 0]) }}">Letzte Quittung</a>
        </div>
        <div style="margin-top:14px">
          <span class="pill">Händler</span>
          <div style="font-size:18px;font-weight:800;margin-top:6px">{{ $merchant->name }}</div>
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="card" style="margin-top:16px;">
      <h3 style="margin:6px 0 10px;">Letzte Transaktionen</h3>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Vorgang</th>
              <th>Betrag</th>
              <th>Saldo danach</th>
              <th>Datum</th>
            </tr>
          </thead>
          <tbody>
            @forelse($latest as $t)
              @php
                $typMap = ['REDEEM'=>'Einlösung','ISSUE'=>'Ausgabe','TOPUP'=>'Aufladung'];
                $typ = $typMap[$t->type] ?? $t->type;
                $betrag = number_format(abs(($t->amount_minor ?? 0))/100, 2, ',', '.').' €';
                $saldo  = number_format(($t->balance_after_minor ?? 0)/100, 2, ',', '.').' €';
                $datum  = \Illuminate\Support\Carbon::parse($t->created_at)->timezone('Europe/Berlin')->locale('de')->isoFormat('DD.MM.YYYY HH:mm');
              @endphp
              <tr>
                <td>#{{ $t->id }}</td>
                <td>{{ $typ }}</td>
                <td>{{ $betrag }}</td>
                <td>{{ $saldo }}</td>
                <td>{{ $datum }}</td>
              </tr>
            @empty
              <tr><td colspan="5"><em>Noch keine Transaktionen.</em></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <script>
    const labels = @json($labels);
    const values = @json($values);
    const ctx = document.getElementById('redeemChart').getContext('2d');

    new Chart(ctx, {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label: 'Einlösungen (EUR)',
          data: values,
          borderColor: '#10b981',
          backgroundColor: 'rgba(16,185,129,0.15)',
          borderWidth: 3,
          tension: .35,
          fill: true,
          pointRadius: 3
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { callback: v => v + ' €' }
          }
        }
      }
    });
  </script>
</body>
</html>
