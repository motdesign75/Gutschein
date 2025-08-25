<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Kunde · Sarstedt Gutschein</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 24px; }
    .msg { padding:10px; border-radius:6px; margin:12px 0; background:#e7f7ee; border:1px solid #bde5c8; }
  </style>
</head>
<body>
  <h1>Kundenbereich</h1>
  @if (session('ok'))
    <div class="msg">{{ session('ok') }}</div>
  @endif
  <p>Hier könnte dein persönlicher Bereich stehen (Bestellungen, Gutscheine, etc.).</p>
  <p><a href="/">Zur Startseite</a></p>
</body>
</html>
