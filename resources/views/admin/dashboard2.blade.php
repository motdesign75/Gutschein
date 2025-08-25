<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Sarstedter Stadtgutschein · Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root { color-scheme: light dark; }
    body { margin:0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background: #0f172a; color:#0f172a; }
    header { padding:24px; background: linear-gradient(135deg, #0ea5e9, #6366f1); color:white; box-shadow: 0 10px 30px rgba(0,0,0,.2); position:sticky; top:0; z-index:10; }
    header h1 { margin:0; font-size: clamp(22px, 4vw, 34px); font-weight: 800; letter-spacing: .2px; }
    .container { max-width: 1200px; margin: 0 auto; padding: 24px; }
    .grid { display:grid; gap:16px; grid-template-columns: repeat(12, 1fr); }
    .row { display:grid; grid-template-columns: repeat(12, 1fr); gap:16px; }
    .card { background: white; border-radius: 16px; box-shadow: 0 10px 30px rgba(2,6,23,.08); padding:16px; overflow:hidden; }
    .kpi { display:flex; align-items:center; gap:12px; padding: 18px; border-radius: 14px; color:white; }
    .kpi .num { font-size: 28px; font-weight: 900; line-height: 1; }
    .kpi .lbl { opacity: .9; }
    .kpi.blue { background: linear-gradient(135deg,#38bdf8,#0ea5e9); }
    .kpi.green{ background: linear-gradient(135deg,#34d399,#10b981); }
    .kpi.purple{ background: linear-gradient(135deg,#a78bfa,#6366f1); }
    .kpi.orange{ background: linear-gradient(135deg,#fb923c,#f97316); }
    .pill { display:inline-block; padding:6px 10px; border-radius:999px; background:#f1f5f9; color:#334155; font-size:12px; }
    table { width:100%; border-collapse: collapse; }
    th, td { padding:10px; text-align:left; border-bottom:1px solid #e5e7eb; font-size:14px; white-space:nowrap; }
    th { background:#f8fafc; position: sticky; top:0; }
    a.btn, button.btn { display:inline-block; padding:10px 14px; border-radius:10px; border:1px solid #e2e8f0; text-decoration:none; color:#0f172a; margin-right:8px; background:#fff; cursor:pointer; }
    a.btn:hover, button.btn:hover { background:#f8fafc; }
    .actions { margin-top: 10px; display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
    .small { font-size:12px; color:#e2e8f0; }
    .status { margin:8px 0; padding:10px 12px; border-radius:10px; font-size:14px; }
    .status.ok { background:#ecfdf5; color:#065f46; }
    .status.err { background:#fef2f2; color:#991b1b; }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <header>
    <div class="container">
      <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
        <div>
          <h1>Sarstedter Stadtgutschein · Dashboard</h1>
          <div class="actions" style="margin-top:6px;">
            <a class="btn" href="/admin/vouchers">Gutscheine</a>
            <a class="btn" href="/admin/merchants">Händler</a>
            <a class="btn" href="/admin/outlets">Ausgabestellen</a>
            <a class="btn" href="/admin/reports">Reports</a>
            <a class="btn" href="/admin/settlements">Abrechnungen</a>
            <a class="btn" href="/admin/outlets/accounting">Kasse & Zahlungen</a>
            <a class="btn" href="/">Start</a>
          </div>
        </div>
        <div>
          @php
  $myOutlets = collect();
  $currentOutlet = null;
  if(auth()->check() && (auth()->user()->role ?? null) === 'admin'){
    // aktive Outlets des Admins laden
    try { $myOutlets = auth()->user()->outlets()->where('active',true)->orderBy('name')->get(); } catch (\Throwable $e) { $myOutlets = collect(); }
    // aktuelles Outlet aus Session oder via shared Var
    $currentOutlet = $currentOutlet ?? (session('current_outlet_id') ? \App\Models\Outlet::find(session('current_outlet_id')) : null);
  }
@endphp
@if($myOutlets->count())
  <form method="POST" action="{{ route('admin.outlet.switch') }}" style="display:inline-block; margin-right:8px;">
    @csrf
    <select name="outlet_id" onchange="this.form.submit()" style="padding:8px 10px; border-radius:10px; border:1px solid #e2e8f0;">
      @foreach($myOutlets as $o)
        <option value="{{ $o->id }}" {{ ($currentOutlet && $currentOutlet->id === $o->id) ? 'selected' : '' }}>
          {{ $o->name }}
        </option>
      @endforeach
    </select>
  </form>
@endif
<form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn">Logout</button>
          </form>
          <div class="small" style="text-align:right; margin-top:6px;">
            @auth Angemeldet als: <strong>{{ auth()->user()->name ?? auth()->user()->email }}</strong> @endauth
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="container">

    {{-- Status-/Fehlermeldungen --}}
    @if (session('status'))
      <div class="status ok">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
      <div class="status err">
        <ul style="margin:0; padding-left:18px;">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Schnell-Passwort setzen --}}
    <div class="row" style="margin-bottom:16px;">
      <div class="card" style="grid-column: span 6 / span 6;">
        <h3 style="margin: 6px 0 10px;">Passwort per E-Mail setzen</h3>
        <p class="small" style="color:#64748b;">Für Händler-Benutzer (Rolle <code>merchant</code>).</p>
        <form method="POST" action="{{ route('admin.users.setPasswordByEmail') }}" class="grid" style="grid-template-columns: repeat(12, 1fr); gap:12px;">
          @csrf
          <div style="grid-column: span 6;">
            <label class="small">E-Mail</label>
            <input type="email" name="email" required placeholder="merchant@example.test" style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
          </div>
          <div style="grid-column: span 3;">
            <label class="small">Neues Passwort</label>
            <input type="password" name="password" required style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
          </div>
          <div style="grid-column: span 3;">
            <label class="small">Bestätigung</label>
            <input type="password" name="password_confirmation" required style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
          </div>
          <div style="grid-column: span 12;">
            <button class="btn" type="submit">Setzen</button>
          </div>
        </form>
      </div>

      <div class="card" style="grid-column: span 6 / span 6;">
        <h3 style="margin: 6px 0 10px;">Passwort per User-ID setzen</h3>
        <p class="small" style="color:#64748b;">Nutze die User-ID, wenn du sie griffbereit hast.</p>
        <form method="POST" action="{{ route('admin.users.setPassword', ['user' => 0]) }}"
              onsubmit="event.preventDefault(); this.action=this.action.replace('/0/', '/'+document.getElementById('pwUserId').value+'/'); this.submit();"
              class="grid" style="grid-template-columns: repeat(12, 1fr); gap:12px;">
          @csrf
          <div style="grid-column: span 2;">
            <label class="small">User-ID</label>
            <input id="pwUserId" type="number" min="1" required placeholder="z. B. 5" style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
          </div>
          <div style="grid-column: span 5;">
            <label class="small">Neues Passwort</label>
            <input type="password" name="password" required style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
          </div>
          <div style="grid-column: span 5;">
            <label class="small">Bestätigung</label>
            <input type="password" name="password_confirmation" required style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:10px;">
          </div>
          <div style="grid-column: span 12;">
            <button class="btn" type="submit">Setzen</button>
          </div>
        </form>
      </div>
    </div>

    <div class="grid" style="grid-template-columns: repeat(12, 1fr);">
      <div class="card kpi blue"   style="grid-column: span 3 / span 3;">
        <div class="num">{{ $merchantCount }}</div>
        <div class="lbl">Händler</div>
      </div>
      <div class="card kpi green"  style="grid-column: span 3 / span 3;">
        <div class="num">{{ $voucherCount }}</div>
        <div class="lbl">Gutscheine</div>
      </div>
      <div class="card kpi purple" style="grid-column: span 3 / span 3;">
        <div class="num">+{{ number_format($sumIssueTopup/100, 2, ',', '.') }} €</div>
        <div class="lbl">Ausgaben & Aufladungen (30 T)</div>
      </div>
      <div class="card kpi orange" style="grid-column: span 3 / span 3;">
        <div class="num">-{{ number_format($sumRedeem/100, 2, ',', '.') }} €</div>
        <div class="lbl">Einlösungen (30 T)</div>
      </div>
    </div>

    <div class="grid" style="margin-top:16px; grid-template-columns: repeat(12, 1fr);">
      <div class="card" style="grid-column: span 8 / span 8;">
        <h3 style="margin: 6px 0 10px;">Einlösungen der letzten 14 Tage</h3>
        <canvas id="redeemChart" height="120"></canvas>
      </div>
      <div class="card" style="grid-column: span 4 / span 4;">
        <h3 style="margin: 6px 0 10px;">Saldo & Abrechnungen</h3>
        <p><span class="pill">Aktueller Saldo (Transaktionen)</span></p>
        <div style="font-size:26px; font-weight:900; margin:8px 0;">
          {{ number_format($totalBalance/100, 2, ',', '.') }} €
        </div>
        <p><span class="pill">Offene Abrechnungen</span></p>
        <div style="font-size:26px; font-weight:900; margin:8px 0;">
          {{ $openSettlements }}
        </div>
        <div class="actions">
          <a class="btn" href="/admin/settlements">Zu den Abrechnungen</a>
        </div>
      </div>
    </div>

    <div class="card" style="margin-top:16px;">
      <h3 style="margin: 6px 0 10px;">Letzte Transaktionen</h3>
      @php
        $typeLabels = ['REDEEM' => 'Einlösung', 'ISSUE' => 'Ausgabe', 'TOPUP' => 'Aufladung', 'REFUND' => 'Erstattung'];
      @endphp
      <div style="overflow:auto; max-height: 360px;">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Vorgang</th>
              <th>Konto</th>
              <th>Händler</th>
              <th>Betrag</th>
              <th>Saldo danach</th>
              <th>Datum</th>
            </tr>
          </thead>
          <tbody>
            @forelse($latest as $t)
              @php
                // Nur aus den Feldern der Query (stdClass), ohne Beziehungen:
                $kontoName   = $t->account_name  ?? $t->account_title ?? $t->account_label ?? $t->account_id;
                $haendlerName= $t->merchant_name ?? $t->merchant_title ?? ($t->merchant_id ?? '-');

                $betrag = number_format(($t->amount_minor ?? 0)/100, 2, ',', '.').' €';
                $saldo  = number_format(($t->balance_after_minor ?? 0)/100, 2, ',', '.').' €';
                $datum  = \Illuminate\Support\Carbon::parse($t->created_at)->timezone('Europe/Berlin')->locale('de')->isoFormat('DD.MM.YYYY HH:mm');
              @endphp
              <tr>
                <td>#{{ $t->id }}</td>
                <td>{{ $typeLabels[$t->type] ?? $t->type }}</td>
                <td>{{ $kontoName }}</td>
                <td>{{ $haendlerName }}</td>
                <td>{{ $betrag }}</td>
                <td>{{ $saldo }}</td>
                <td>{{ $datum }}</td>
              </tr>
            @empty
              <tr><td colspan="7"><em>Noch keine Transaktionen.</em></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <p class="small" style="margin-top:8px;">Zeit in Europa/Berlin. Beträge in Euro.</p>
    </div>
  </div>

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
          borderColor: '#6366f1',
          backgroundColor: 'rgba(99,102,241,0.15)',
          borderWidth: 3,
          tension: .35,
          fill: true,
          pointRadius: 3
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, ticks: { callback: v => v + ' €' } }
        }
      }
    });
  </script>
</body>
</html>
