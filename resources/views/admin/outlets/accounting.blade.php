<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8"><title>Abrechnung · Ausgabestelle</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { margin:0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background:#f8fafc; color:#0f172a; }
    .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
    .card { background:#fff; border-radius:16px; box-shadow:0 10px 30px rgba(2,6,23,.08); padding:16px; margin-bottom:16px; }
    table { width:100%; border-collapse:collapse; }
    th,td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; white-space:nowrap; }
    a.btn, button.btn { display:inline-block; padding:10px 14px; border-radius:10px; border:1px solid #e2e8f0; background:#fff; text-decoration:none; color:#0f172a; cursor:pointer; }
    input, select { padding:8px 10px; border:1px solid #e2e8f0; border-radius:10px; }
  </style>
</head>
<body>
<div class="container">
  <h1>Abrechnung · @if(isset($currentOutlet)) {{ $currentOutlet->name }} @else Ausgabestelle @endif</h1>

  @if (session('status')) <div class="card">{{ session('status') }}</div> @endif
  @if ($errors->any())
    <div class="card"><ul style="margin:0 0 0 18px;">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <div class="card">
    <form method="GET" action="{{ route('admin.outlet.accounting') }}" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
      <label>Von <input type="date" name="from" value="{{ $from }}"></label>
      <label>Bis <input type="date" name="to" value="{{ $to }}"></label>
      <button class="btn" type="submit">Anzeigen</button>
      <a class="btn" href="{{ route('admin.outlet.accounting.csv', ['from'=>$from,'to'=>$to]) }}">CSV exportieren</a>
      <a class="btn" href="{{ route('admin.dashboard') }}">« Dashboard</a>
    </form>
  </div>

  <div class="card">
    <h3>Umsätze je Tag & Methode</h3>
    <table>
      <thead>
        <tr><th>Datum</th><th>Bar</th><th>Karte</th><th>SEPA</th><th>Online</th><th>Gesamt</th></tr>
      </thead>
      <tbody>
      @forelse($byDay as $d => $m)
        @php
          $bar = ($m['cash'] ?? 0)/100;
          $card= ($m['card'] ?? 0)/100;
          $sepa= ($m['sepa'] ?? 0)/100;
          $onl = ($m['online'] ?? 0)/100;
          $sum = $bar + $card + $sepa + $onl;
        @endphp
        <tr>
          <td>{{ \Illuminate\Support\Carbon::parse($d)->format('d.m.Y') }}</td>
          <td>{{ number_format($bar,2,',','.') }} €</td>
          <td>{{ number_format($card,2,',','.') }} €</td>
          <td>{{ number_format($sepa,2,',','.') }} €</td>
          <td>{{ number_format($onl,2,',','.') }} €</td>
          <td><strong>{{ number_format($sum,2,',','.') }} €</strong></td>
        </tr>
      @empty
        <tr><td colspan="6"><em>Keine Daten im Zeitraum.</em></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="card">
    <h3>Kassenabschluss (Bar)</h3>
    <form method="POST" action="{{ route('admin.outlet.closure') }}" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">
      @csrf
      <label>Geschäftsdatum
        <input type="date" name="business_date" value="{{ $from }}">
      </label>
      <label>Gezählter Barbestand (EUR)
        <input type="number" step="0.01" name="cash_counted_minor" placeholder="0,00"
               oninput="this.value=this.value.replace(',','.') * 100">
      </label>
      <label>Notiz
        <input type="text" name="notes" style="min-width:300px;">
      </label>
      <button class="btn" type="submit">Abschluss speichern</button>
    </form>

    <h4 style="margin-top:16px;">Letzte Abschlüsse</h4>
    <table>
      <thead><tr><th>Datum</th><th>Soll Bar</th><th>Ist Bar</th><th>Diff</th><th>Karte ges.</th><th>Abgeschlossen von</th></tr></thead>
      <tbody>
      @forelse($closures as $cl)
        <tr>
          <td>{{ $cl->business_date->format('d.m.Y') }}</td>
          <td>{{ number_format($cl->cash_expected_minor/100,2,',','.') }} €</td>
          <td>{{ number_format($cl->cash_counted_minor/100,2,',','.') }} €</td>
          <td style="color:{{ $cl->cash_diff_minor==0 ? '#065f46' : ($cl->cash_diff_minor>0 ? '#1d4ed8' : '#b91c1c') }};">
            {{ number_format($cl->cash_diff_minor/100,2,',','.') }} €
          </td>
          <td>{{ number_format($cl->card_total_minor/100,2,',','.') }} €</td>
          <td>{{ optional($cl->user)->email }}</td>
        </tr>
      @empty
        <tr><td colspan="6"><em>Noch keine Abschlüsse.</em></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
