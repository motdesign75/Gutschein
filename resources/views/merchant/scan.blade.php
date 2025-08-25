<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Händler · QR-Scan & Einlösen</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 16px; }
    h1 { margin: 8px 0 12px; }
    .wrap { max-width: 780px; margin: 0 auto; }
    #reader { width: 100%; max-width: 520px; margin: 12px 0; }
    .row { display:flex; gap:12px; flex-wrap:wrap; align-items:flex-start; }
    .msg { padding:10px; border-radius:6px; margin:12px 0; background:#e7f7ee; border:1px solid #bde5c8; }
    .err { padding:10px; border-radius:6px; margin:12px 0; background:#fdecea; border:1px solid #f5c6cb; }
    input, button, select { padding:10px; font-size:16px; }
    input[type="number"] { width: 140px; }
    .muted { color:#666; font-size:0.92em; }
    nav a { margin-right: 12px; }
    .inline { display:inline-block; }
    .toolbar { display:flex; gap:8px; align-items:center; margin:8px 0 4px; }
  </style>
  <!-- QR-Lib (CDN) -->
  <script src="https://unpkg.com/html5-qrcode" defer></script>
</head>
<body>
<div class="wrap">
  <h1>Händler · QR-Scan & Einlösen</h1>
  <nav>
    <a href="/merchant">← Zurück zum Dashboard</a>
    <a href="/merchant/reports">Monatsreport</a>
  </nav>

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

  <p class="muted">
    Hinweis: Kamera-Zugriff funktioniert nur über <strong>https</strong> oder <em>localhost</em>.
  </p>

  <div class="row">
    <div style="flex:1 1 320px;">
      <div class="toolbar">
        <button id="switchBtn" type="button">Kamera wechseln</button>
        <select id="cameraSelect" title="Kamera auswählen"></select>
      </div>
      <div id="reader"></div>
      <div id="camError" class="err" style="display:none;"></div>
    </div>

    <div style="flex:1 1 320px;">
      <form id="redeemForm" class="inline" action="/redeem" method="post">
        <input type="hidden" id="idem" name="idem" value="">
        @csrf
        <label>Token/Code</label><br>
        <input type="text" id="token_or_code" name="token_or_code" placeholder="Public Code oder QR-Token" required>
        <br><br>
        <label>Betrag (EUR)</label><br>
        <input type="number" id="amount_eur" name="amount_eur" step="0.01" min="0.01" placeholder="z. B. 5.00" required>
        <br><br>
        <button type="submit">Einlösen</button>
      </form>
      <p class="muted">Der QR enthält den Token; Betrag eingeben oder nach Scan abfragen lassen.</p>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async function(){
  if (!window.Html5Qrcode) return;

  const qrRegionId = "reader";
  const html5QrCode = new Html5Qrcode(qrRegionId);
  const tokenInput = document.getElementById('token_or_code');
  const amountInput = document.getElementById('amount_eur');
  const form = document.getElementById('redeemForm');
  const switchBtn = document.getElementById('switchBtn');
  const cameraSelect = document.getElementById('cameraSelect');
  const camError = document.getElementById('camError');

  let cameras = [];
  let currentCamIndex = 0;
  let scanning = false;

  function showError(msg) {
    camError.textContent = msg;
    camError.style.display = 'block';
  }

  function hideError() {
    camError.style.display = 'none';
    camError.textContent = '';
  }

  async function startWithConstraints() {
    // Versuche explizit die Rückkamera anzufordern
    const constraints = { facingMode: { exact: "environment" } };
    await html5QrCode.start(
      constraints,
      { fps: 12, qrbox: { width: 240, height: 240 } },
      onScanSuccess,
      onScanFailure
    );
  }

  async function startById(camId) {
    await html5QrCode.start(
      camId,
      { fps: 12, qrbox: { width: 240, height: 240 } },
      onScanSuccess,
      onScanFailure
    );
  }

  async function populateCameras() {
    cameras = await Html5Qrcode.getCameras();
    cameraSelect.innerHTML = '';
    cameras.forEach((c, i) => {
      const opt = document.createElement('option');
      opt.value = c.id;
      opt.textContent = c.label || ('Kamera ' + (i+1));
      cameraSelect.appendChild(opt);
    });

    // Bevorzugt Rückkamera suchen
    const backIndex = cameras.findIndex(c => /back|rear|umgebung|environment/i.test(c.label));
    if (backIndex >= 0) currentCamIndex = backIndex;
    cameraSelect.selectedIndex = currentCamIndex;
  }

  async function startPreferredCamera() {
    hideError();
    try {
      // 1) Erst mit facingMode versuchen (erzwingt Rückkamera auf iOS/Android)
      await startWithConstraints();
    } catch (e1) {
      try {
        // 2) Fallback: bekannte Kamera-ID (bevorzugt Rückkamera, sonst 1. Kamera)
        await populateCameras();
        if (!cameras || cameras.length === 0) {
          showError("Keine Kamera gefunden. Bitte Berechtigung prüfen.");
          return;
        }
        await startById(cameras[currentCamIndex].id);
      } catch (e2) {
        showError("Kamera konnte nicht gestartet werden: " + String(e2));
      }
    }
  }

  async function restart(cameraIndex) {
    try {
      if (html5QrCode._isScanning) {
        await html5QrCode.stop();
        await html5QrCode.clear();
      }
    } catch(e) {}
    currentCamIndex = cameraIndex;
    cameraSelect.selectedIndex = currentCamIndex;
    await startById(cameras[currentCamIndex].id);
  }

  function onScanSuccess(decodedText) {
    if (scanning) return;
    scanning = true;

    tokenInput.value = decodedText.trim();

    let amount = amountInput.value;
    if (!amount) {
      amount = prompt("Betrag (EUR) eingeben, z. B. 5.00");
      if (!amount) { scanning = false; return; }
      amountInput.value = amount;
    }

    try { navigator.vibrate && navigator.vibrate(80); } catch(e) {}
    document.getElementById("idem").value = (Date.now().toString(36)+Math.random().toString(36).slice(2,8));
    form.submit();
  }

  function onScanFailure(_error) {
    // Ignorieren – Fehlversuche beim Decoden sind normal
  }

  // Init
  await startPreferredCamera();

  // Kamera wechseln
  switchBtn.addEventListener('click', async () => {
    if (!cameras || cameras.length === 0) return;
    const next = (currentCamIndex + 1) % cameras.length;
    await restart(next);
  });

  cameraSelect.addEventListener('change', async (e) => {
    const idx = e.target.selectedIndex;
    await restart(idx);
  });

  // Aufräumen
  window.addEventListener('beforeunload', async () => {
    try { await html5QrCode.stop(); await html5QrCode.clear(); } catch(e) {}
  });
});
</script>
</body>
</html>
