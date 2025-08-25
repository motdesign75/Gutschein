<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Guthaben</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 24px; }
  </style>
</head>
<body>
  <h1>Gutschein {{ $account->public_code }}</h1>
  <p>Saldo: {{ number_format($balance_minor/100,2,',','.') }} €</p>
</body>
</html>
