<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Merchant · @yield('title','Dashboard')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{color-scheme:light dark}
    body{margin:0;font-family:ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#f8fafc;color:#0f172a}
    header{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:#0ea5e9;color:#fff}
    header .title{font-weight:800}
    .container{max-width:1100px;margin:20px auto;padding:0 16px}
    a.btn,button.btn{display:inline-block;padding:10px 14px;border-radius:10px;border:1px solid #e2e8f0;background:#fff;color:#0f172a;text-decoration:none;cursor:pointer}
    form{margin:0}
  </style>
</head>
<body>
<header>
  <div class="title">Merchant-Bereich</div>
  <nav style="display:flex;gap:8px;align-items:center">
    <a class="btn" href="{{ route('merchant.dashboard') }}">Dashboard</a>
    <a class="btn" href="{{ route('merchant.reports.index') }}">Reports</a>
    <a class="btn" href="{{ route('merchant.scan') }}">QR-Scan</a>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn" style="border-color:#dc2626">Logout</button>
    </form>
  </nav>
</header>

<div class="container">
  @yield('content')
</div>
</body>
</html>
