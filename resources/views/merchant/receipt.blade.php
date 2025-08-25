<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Quittung · Einlösung #{{ $tx->id }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin:24px; }
    .card { border:1px solid #e7e7e7; border-radius:10px; padding:16px; max-width:720px; }
    .row { display:flex; gap:12px; flex-wrap:wrap; }
    .muted { color:#666; font-size:0.92em; }
    .big { font-size:20px; font-weight:700; }
    .ok { color:#0a7f2e; font-weight:700; }
    .actions a, .actions button { margin-right:10px; }
    @media print {.actions{display:none}}
  </style>
</head>
<body>
  <h1>Einlösung erfolgreich</h1>
  <div class="card">
    <div class="big ok">✔ {{ $amount_eur }} € eingelöst</div>
    <p class="muted">Transaktion #{{ $tx->id }} · {{ $tx->created_at }}</p>

    <div class="row">
      <div style="flex:1 1 320px">
        <h3>Gutschein</h3>
        <p>
          Public Code: <strong>{{ $voucher->public_code }}</strong><br>
          Status: {{ $voucher->status }}<br>
          Restguthaben: <strong>{{ $balance_eur }} €</strong>
        </p>
      </div>
      <div style="flex:1 1 320px">
        <h3>Händler</h3>
        <p>
          {{ $merchant?->name ?? ('#'.$tx->merchant_id) }}<br>
          <span class="muted">Tx erstellt von User #{{ $tx->created_by ?? '-' }}</span>
        </p>
      </div>
    </div>

    <div class="actions">
      <a href="/merchant/scan">Weiteren Gutschein scannen</a>
      <a href="/merchant">Zurück zum Dashboard</a>
      <button onclick="window.print()">Drucken</button>
    </div>
  </div>
</body>
</html>
