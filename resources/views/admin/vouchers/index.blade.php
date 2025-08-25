<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Admin · Gutscheine</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    :root{
      --bg: #0b1020;
      --card: rgba(255,255,255,0.08);
      --card-border: rgba(255,255,255,0.16);
      --text: #e9eefb;
      --muted: #b8c0d9;
      --brand: #6aa6ff;
      --brand-2: #8a7dff;
      --ok-bg:#123c2a; --ok-bd:#1c6c4a; --ok-t:#baf7da;
      --err-bg:#3f1515; --err-bd:#7b2b2b; --err-t:#ffd6d6;
      --chip:#22293f; --chip-bd:#2e3756;
      --btn:#101a31; --btn-bd:#2a3b63; --btn-t:#eaf0ff;
      --btn-h:#1a2544; --btn-h-bd:#3b4f86;
      --shadow: 0 10px 30px rgba(0,0,0,0.35), inset 0 1px 0 rgba(255,255,255,0.04);
      --radius: 16px;
    }
    @media (prefers-color-scheme: light){
      :root{
        --bg:#f5f7ff; --card:#ffffffea; --card-border:#e9ecf7;
        --text:#0e1326; --muted:#5a6282;
        --ok-bg:#e7f7ef; --ok-bd:#bde5c8; --ok-t:#104c2e;
        --err-bg:#fdecec; --err-bd:#f5c6cb; --err-t:#6b1515;
        --chip:#f3f5ff; --chip-bd:#e6eaff;
        --btn:#ffffff; --btn-bd:#dfe6ff; --btn-t:#0e1326; --btn-h:#eef2ff; --btn-h-bd:#cfd9ff;
        --shadow: 0 10px 30px rgba(23,33,79,0.12), inset 0 1px 0 rgba(255,255,255,0.9);
      }
    }

    * { box-sizing: border-box; }
    html,body { margin:0; padding:0; background: radial-gradient(1200px 600px at 10% -10%, rgba(106,166,255,0.22), transparent),
                                   radial-gradient(1200px 600px at 90% 110%, rgba(138,125,255,0.18), transparent),
                                   var(--bg);
                 color:var(--text); font: 16px/1.5 system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }

    .wrap { padding: 28px 20px 40px; max-width: 1200px; margin: 0 auto; }

    /* Header */
    .hero {
      position: relative;
      border: 1px solid var(--card-border);
      background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.02));
      backdrop-filter: blur(8px);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 20px;
      overflow: hidden;
    }
    .hero::after{
      content:"";
      position:absolute; inset:-2px;
      background:
        radial-gradient(600px 120px at -10% 0%, rgba(106,166,255,0.25), transparent 60%),
        radial-gradient(600px 120px at 110% 100%, rgba(138,125,255,0.25), transparent 60%);
      pointer-events:none; z-index:0;
    }
    .hero-top { display:flex; gap:16px; align-items:center; justify-content:space-between; position:relative; z-index:1; }
    .title { display:flex; align-items:center; gap:14px; }
    .title h1 { margin:0; font-size: clamp(20px, 2.4vw, 28px); letter-spacing: 0.2px; }
    .title small { color:var(--muted); }

    .actions { display:flex; flex-wrap:wrap; gap:10px; }
    .btn {
      display:inline-flex; align-items:center; gap:8px; padding:10px 14px;
      background: var(--btn); color: var(--btn-t);
      border:1px solid var(--btn-bd); border-radius: 12px;
      text-decoration:none; cursor:pointer; transition: all .18s ease; box-shadow: var(--shadow);
      font-weight:600;
    }
    .btn svg { width:18px; height:18px; }
    .btn.primary { background: linear-gradient(135deg, var(--brand), var(--brand-2)); border-color: transparent; color:#fff; }
    .btn:hover { background: var(--btn-h); border-color: var(--btn-h-bd); transform: translateY(-1px); }
    .btn.primary:hover { filter: brightness(1.03); transform: translateY(-1px) scale(1.01); }

    /* Flash */
    .msg, .err {
      border-radius: 14px; padding: 12px 14px; margin: 16px 0 8px;
      border:1px solid; box-shadow: var(--shadow);
    }
    .msg { background: var(--ok-bg); border-color: var(--ok-bd); color: var(--ok-t); }
    .err { background: var(--err-bg); border-color: var(--err-bd); color: var(--err-t); }
    .err ul { margin:6px 0 0 18px; }

    /* Card container */
    .card {
      margin-top: 18px; background: var(--card); border:1px solid var(--card-border);
      border-radius: var(--radius); overflow:hidden; box-shadow: var(--shadow);
    }

    /* Toolbar */
    .toolbar {
      display:flex; gap:12px; align-items:center; justify-content:space-between;
      padding: 12px 14px; border-bottom:1px solid var(--card-border);
      background: linear-gradient(180deg, rgba(255,255,255,0.06), transparent);
      flex-wrap: wrap;
    }
    .muted { color: var(--muted); font-size: .92rem; }
    .search { display:flex; gap:8px; align-items:center; }
    .search input, .search select {
      background: var(--chip); border:1px solid var(--chip-bd); color:var(--text);
      padding:10px 12px; border-radius: 12px; outline:none; min-width: 160px;
    }
    .search input::placeholder { color: var(--muted); }

    /* Table */
    table { border-collapse: collapse; width: 100%; }
    th, td { text-align:left; vertical-align: top; padding: 12px 14px; }
    thead th {
      font-size:.88rem; letter-spacing:.02em; color:var(--muted);
      border-bottom:1px solid var(--card-border); background:linear-gradient(180deg, rgba(255,255,255,0.03), transparent);
      position:sticky; top:0; z-index:1;
    }
    tbody tr { border-bottom:1px solid var(--card-border); }
    tbody tr:hover { background: rgba(255,255,255,0.04); }

    code { background: rgba(255,255,255,0.06); padding: 3px 6px; border-radius: 8px; }

    .qr { text-align:center; }
    .qr small { display:block; color:var(--muted); margin-top:6px; }

    .badge {
      display:inline-flex; align-items:center; gap:8px; padding:6px 10px; border-radius:999px;
      border:1px solid var(--chip-bd); background: var(--chip); font-size:.85rem;
    }
    .badge::before{ content:""; width:10px; height:10px; border-radius:50%; display:inline-block; }
    .badge.active{ border-color:#2f7c57; background:rgba(20,150,100,.12); }
    .badge.active::before{ background:#2dde98; box-shadow:0 0 10px rgba(45,222,152,.6); }
    .badge.blocked{ border-color:#9c7a26; background:rgba(255,184,53,.12); }
    .badge.blocked::before{ background:#ffb835; box-shadow:0 0 10px rgba(255,184,53,.6); }
    .badge.void{ border-color:#8a2b2b; background:rgba(255,94,94,.12); }
    .badge.void::before{ background:#ff5e5e; box-shadow:0 0 10px rgba(255,94,94,.6); }

    .btn-row { display:flex; flex-wrap:wrap; gap:8px; }
    .btn-ghost {
      display:inline-flex; align-items:center; gap:8px; padding:8px 10px;
      border:1px dashed var(--chip-bd); border-radius:10px; color:var(--text); text-decoration:none;
      background: transparent; cursor:pointer; transition: all .16s ease;
    }
    .btn-ghost:hover { border-style:solid; background: rgba(255,255,255,0.04); transform: translateY(-1px); }

    .inline{ display:inline-flex; gap:8px; align-items:center; flex-wrap:wrap; }
    input[type="number"]{
      width: 120px; background: var(--chip); border:1px solid var(--chip-bd);
      color:var(--text); padding:8px 10px; border-radius:10px; outline:none;
    }
    button { all:unset; }
    .btn-small{
      display:inline-flex; align-items:center; gap:8px; padding:8px 12px; border-radius:10px;
      background: var(--btn); border:1px solid var(--btn-bd); color:var(--btn-t); cursor:pointer; transition:.16s;
    }
    .btn-small:hover{ background: var(--btn-h); border-color: var(--btn-h-bd); transform: translateY(-1px); }

    /* Pagination */
    .pagination { display:flex; gap:8px; justify-content:center; padding: 14px; }
    .pagination > * {
      padding:8px 12px; border-radius:10px; border:1px solid var(--chip-bd);
      background: var(--chip); text-decoration:none; color:var(--text);
    }
    .pagination .active{ border-color: var(--brand); box-shadow:0 0 0 2px rgba(106,166,255,.25) inset; }

    /* Responsive: table -> cards */
    @media (max-width: 980px){
      .search { width:100%; }
      .search input{ flex:1; width:100%; min-width:0; }
      thead { display:none; }
      table, tbody, tr, td { display:block; width:100%; }
      tbody tr { margin: 14px; border:1px solid var(--card-border); border-radius: 14px; padding: 10px; background: rgba(255,255,255,0.03); }
      td { border:none; padding:8px 4px; }
      td[data-label]::before {
        content: attr(data-label);
        display:block; font-size:.8rem; color:var(--muted); margin-bottom:4px;
      }
      .qr svg{ max-width: 160px; height:auto; }
      .qr small{ margin-top:4px; }
      .btn-row{ margin-top:8px; }
    }

    /* Subtle float-in animation */
    @keyframes floatIn { from { opacity:0; transform: translateY(6px); } to { opacity:1; transform: translateY(0); } }
    .card, .hero, .msg, .err, tbody tr { animation: floatIn .24s ease both; }
  </style>
</head>
<body>
  <div class="wrap">

    <div class="hero">
      <div class="hero-top">
        <div class="title">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:28px;height:28px;opacity:.9">
            <path d="M12 3l7 4v6c0 4-3 7-7 8-4-1-7-4-7-8V7l7-4Z" stroke-width="1.5"></path>
            <path d="M9 13l2 2 4-5" stroke-width="1.5"></path>
          </svg>
          <div>
            <h1>Gutscheine</h1>
            <small class="muted">Verwalte Codes, Status, Salden &amp; QR-Tokens</small>
          </div>
        </div>
        <div class="actions">
          <a class="btn primary" href="/admin/vouchers/create">
            <svg viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            Neuer Gutschein
          </a>
          <a class="btn" href="/admin/merchants">
            <svg viewBox="0 0 24 24" fill="none"><path d="M4 6h16v12H4zM9 6v12M15 6v12" stroke="currentColor" stroke-width="1.4"/></svg>
            Händlerverwaltung
          </a>
          <a class="btn" href="/admin/settlements">
            <svg viewBox="0 0 24 24" fill="none"><path d="M4 18h16M4 6h16M8 6v12M16 6v12" stroke="currentColor" stroke-width="1.4"/></svg>
            Settlements
          </a>
          <a class="btn" href="/">
            <svg viewBox="0 0 24 24" fill="none"><path d="M3 12l9-8 9 8v8H3z" stroke="currentColor" stroke-width="1.4"/></svg>
            Start
          </a>
        </div>
      </div>
    </div>

    @if (session('ok'))
      <div class="msg">{{ session('ok') }}</div>
    @endif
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

    <div class="card">
      <div class="toolbar">
        <div class="muted">Gesamt: {{ number_format($vouchers->total(), 0, ',', '.') }} Gutscheine</div>
        <form class="search" method="get" action="">
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Code oder Token suchen…">
          <select name="status">
            <option value="">Status: alle</option>
            <option value="active"   @selected(request('status')==='active')>Aktiv</option>
            <option value="blocked"  @selected(request('status')==='blocked')>Gesperrt</option>
            <option value="void"     @selected(request('status')==='void')>Ungültig</option>
          </select>
          <button class="btn" type="submit">
            <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.5"/><path d="M21 21l-4.3-4.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            Filtern
          </button>
        </form>
      </div>

      <div style="overflow:auto">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Code</th>
              <th>Status</th>
              <th>Saldo</th>
              <th class="qr">QR</th>
              <th>QR-Token</th>
              <th>Hinweis</th>
              <th>Erstellt</th>
              <th>Aktionen</th>
            </tr>
          </thead>
          <tbody>
            @forelse($vouchers as $v)
              <tr>
                <td data-label="ID">#{{ $v->id }}</td>
                <td data-label="Code"><code>{{ $v->public_code }}</code></td>
                <td data-label="Status"><span class="badge {{ $v->status }}">{{ $v->status }}</span></td>
                <td data-label="Saldo">{{ number_format($v->balance_minor/100, 2, ',', '.') }}&nbsp;€</td>

                <td class="qr" data-label="QR">
                  {!! QrCode::size(100)->generate($v->qr_token) !!}
                  <small>{{ \Illuminate\Support\Str::limit($v->public_code, 20) }}</small>
                </td>

                <td data-label="QR-Token" class="muted">{{ \Illuminate\Support\Str::limit($v->qr_token, 24) }}</td>
                <td data-label="Hinweis" class="muted">{{ $v->meta['note'] ?? '' }}</td>
                <td data-label="Erstellt" class="muted">{{ $v->created_at }}</td>
                <td data-label="Aktionen">
                  <div class="btn-row">
                    <a class="btn-ghost" href="{{ route('voucher.pdf', $v->public_code) }}" target="_blank" rel="noopener">
                      <svg viewBox="0 0 24 24" fill="none"><path d="M7 3h7l5 5v13H7zM14 3v5h5" stroke="currentColor" stroke-width="1.4"/></svg>
                      PDF
                    </a>

                    @if($v->status === 'active')
                      <form class="inline" action="{{ route('admin.vouchers.block', $v) }}" method="post" onsubmit="return confirm('Gutschein sperren?');">
                        @csrf
                        <button class="btn-small" type="submit">
                          <svg viewBox="0 0 24 24" fill="none"><path d="M6 10V7a6 6 0 0112 0v3" stroke="currentColor" stroke-width="1.4"/><rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.4"/></svg>
                          Sperren
                        </button>
                      </form>
                    @elseif($v->status === 'blocked')
                      <form class="inline" action="{{ route('admin.vouchers.unblock', $v) }}" method="post" onsubmit="return confirm('Gutschein entsperren?');">
                        @csrf
                        <button class="btn-small" type="submit">
                          <svg viewBox="0 0 24 24" fill="none"><path d="M6 10V8a6 6 0 0112 0" stroke="currentColor" stroke-width="1.4"/><rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.4"/></svg>
                          Entsperren
                        </button>
                      </form>
                    @endif

                    <form class="inline" action="{{ route('admin.vouchers.topup', $v) }}" method="post" onsubmit="return confirm('Betrag aufladen?');">
                      @csrf
                      <input type="number" name="amount_eur" step="0.01" min="0.01" placeholder="EUR" required>
                      <button class="btn-small" type="submit">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        Aufladen
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td data-label="Info" colspan="9"><em class="muted">Noch keine Gutscheine.</em></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="pagination">
        {{-- Optional: Wenn du Laravel-Links schön rendern willst, kannst du hier deine eigene Pagination einfügen --}}
        {!! str_replace(['class="pagination"'], ['class="pagination"'], $vouchers->onEachSide(1)->links()) !!}
      </div>
    </div>

  </div>
</body>
</html>
