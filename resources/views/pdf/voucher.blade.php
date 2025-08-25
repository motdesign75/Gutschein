<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Gutschein {{ $voucher->public_code }}</title>
  <style>
    /* === dompdf-freundliche Basics === */
    @page { margin: 14mm; }
    body {
      margin: 0;
      font-family: DejaVu Sans, Arial, sans-serif;
      color: #0f172a;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    /* Container / Ticket */
    .ticket {
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      overflow: hidden;
    }

    /* Hero (nur einfache Farben/Gradient als Fallback) */
    .hero {
      background: #0ea5e9; /* Fallback */
      background-image: linear-gradient(135deg, #0ea5e9, #10b981);
      color: #ffffff;
      padding: 14mm 12mm 10mm 12mm;
    }
    .hero h1 {
      margin: 0 0 4mm 0;
      font-size: 22px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .3px;
    }
    .subtitle { margin: 0; font-size: 12px; opacity: .95; }
    .amount {
      display: inline-block;
      margin-top: 5mm;
      padding: 3mm 5mm;
      border: 1px solid rgba(255,255,255,.5);
      border-radius: 999px;
      font-size: 18px;
      font-weight: 800;
    }
    .band {
      height: 4mm;
      border-radius: 3mm;
      background: #10b981;
      margin-top: 5mm;
    }

    /* 2-Spalten-Layout per Tabelle (dompdf-sicher) */
    .layout { width: 100%; border-collapse: collapse; }
    .main { width: 68%; padding: 12mm; vertical-align: top; }
    .stub { width: 32%; padding: 10mm 8mm; vertical-align: top; background: #f8fafc; border-left: 1px dashed #cbd5e1; }

    /* Karten/Boxen */
    .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 8mm; margin-bottom: 6mm; }
    .card h2 { margin: 0 0 4mm; font-size: 16px; }
    .muted { color: #475569; font-size: 12px; }
    .mono { font-family: "DejaVu Sans Mono", monospace; letter-spacing: .6px; }
    .big { font-size: 20px; font-weight: 800; }
    .kv { margin-top: 4mm; }
    .kv-row { margin: 1.5mm 0; }
    .kv-key { display: inline-block; min-width: 38mm; color: #64748b; }
    .note { margin-top: 4mm; padding: 3mm 4mm; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 11px; color: #334155; }

    /* Stub (QR + Codes) */
    .stub-title { font-weight: 700; font-size: 13px; margin: 0 0 4mm; }
    .qr { margin: 4mm 0; }
    .code {
      display: inline-block; padding: 2mm 3mm; border: 1px solid #cbd5e1;
      border-radius: 6px; font-weight: 800; font-size: 13px; letter-spacing: 1px; background: #fff;
    }
    .barcode { margin-top: 6mm; }
    .scissors { color: #94a3b8; font-size: 12px; margin-bottom: 3mm; }
    .footer { padding: 0 12mm 12mm; font-size: 11px; color: #475569; }
    .terms { border-top: 1px dashed #cbd5e1; margin-top: 6mm; padding-top: 4mm; }
  </style>
</head>
<body>
  <div class="ticket">
    <!-- HERO -->
    <div class="hero">
      <h1>Sarstedter Stadtgutschein</h1>
      <p class="subtitle">Gutschein · Public Code: <span class="mono">{{ $voucher->public_code }}</span></p>
      <div class="amount">{{ $balanceEur }} · aktueller Saldo</div>
      <div class="band"></div>
    </div>

    <!-- BODY -->
    <table class="layout">
      <tr>
        <!-- left/main -->
        <td class="main">
          <div class="card">
            <h2>Gutschein-Details</h2>
            <div class="kv">
              <div class="kv-row"><span class="kv-key">Status</span> {{ $voucher->status }}</div>
              @if(!empty($voucher->meta['note']))
                <div class="kv-row"><span class="kv-key">Hinweis</span> {{ $voucher->meta['note'] }}</div>
              @endif
              @if(!empty($voucher->created_at))
                <div class="kv-row"><span class="kv-key">Ausgestellt</span> {{ \Illuminate\Support\Carbon::parse($voucher->created_at)->timezone('Europe/Berlin')->isoFormat('DD.MM.YYYY') }}</div>
              @endif
              @if(!empty($voucher->expires_at))
                <div class="kv-row"><span class="kv-key">Gültig bis</span> {{ \Illuminate\Support\Carbon::parse($voucher->expires_at)->timezone('Europe/Berlin')->isoFormat('DD.MM.YYYY') }}</div>
              @endif
              <div class="kv-row"><span class="kv-key">Gutschein-Code</span> <span class="mono">{{ $voucher->public_code }}</span></div>
            </div>
            <div class="note">
              Teilbeträge sind einlösbar. Bitte den Code vertraulich behandeln. Bei Verlust oder Verdacht auf Missbrauch umgehend sperren lassen (Support).
            </div>
          </div>

          <div class="card">
            <h2>Karte · zum Scannen</h2>
            <div style="margin: 2mm 0 4mm;">
              <div class="mono" style="font-size:14px; margin:1mm 0 3mm;">{{ $voucher->public_code }}</div>
              <img src="data:image/png;base64,{{ $barcodePng }}" alt="Code128 Barcode" style="max-width:100%; height:auto;">
            </div>
            <div class="note">Alternativ Code eintippen. Der QR führt direkt zur Einlösung oder Saldenabfrage.</div>
          </div>
        </td>

        <!-- right/stub -->
        <td class="stub">
          <div class="scissors">✂︎ Abtrennbarer Abschnitt</div>
          <div class="stub-title">Schnell-Einlösung</div>
          <div class="qr">
            <img src="data:image/png;base64,{{ $qrPng }}" alt="QR" width="180">
          </div>
          <div class="muted" style="margin-bottom:3mm">QR-Token (verkürzt)</div>
          <div class="code">{{ \Illuminate\Support\Str::limit($voucher->qr_token ?? '', 14) }}</div>
          <div class="barcode">
            <img src="data:image/png;base64,{{ $barcodePng }}" alt="Barcode" width="220">
          </div>
        </td>
      </tr>
    </table>

    <!-- FOOTER -->
    <div class="footer">
      <div>© {{ date('Y') }} Sarstedt City · Gültig in allen teilnehmenden Geschäften.</div>
      <div class="terms">
        Mit Nutzung akzeptierst du die Einlösebedingungen. Keine Barauszahlung. Bei technischen Fragen wende dich an den Support.
      </div>
    </div>
  </div>
</body>
</html>
