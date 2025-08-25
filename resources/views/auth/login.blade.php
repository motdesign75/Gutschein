<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Login · Sarstedt Gutschein</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    :root{
      --bg1:#0ea5e9; /* cyan-500 */
      --bg2:#6366f1; /* indigo-500 */
      --glass: rgba(255,255,255,.10);
      --stroke: rgba(255,255,255,.35);
      --text: #0f172a;       /* slate-900 */
      --text-muted:#475569;  /* slate-600 */
      --danger:#ef4444;
      --ok:#10b981;
    }

    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: ui-sans-serif, system-ui,-apple-system,"Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji";
      color: var(--text);
      background: radial-gradient(1200px 800px at 20% -10%, rgba(99,102,241,.35), transparent 60%),
                  radial-gradient(1000px 700px at 120% 120%, rgba(14,165,233,.35), transparent 60%),
                  linear-gradient(120deg, #0b1220, #0b1022 40%, #0b1220 100%);
      overflow-x:hidden;
    }

    /* Animated blobs (wow-effect) */
    .blob{
      position:absolute; width:540px; height:540px; border-radius:50%;
      filter: blur(60px); opacity:.55; pointer-events:none; mix-blend-mode: screen;
      animation: float 16s ease-in-out infinite;
      transform: translateZ(0);
    }
    .blob.a{ background: radial-gradient(circle at 30% 30%, #60a5fa, #6366f1 60%); top:-120px; left:-120px; }
    .blob.b{ background: radial-gradient(circle at 70% 40%, #22d3ee, #06b6d4 60%); bottom:-160px; right:-120px; animation-delay: -6s;}
    .blob.c{ background: radial-gradient(circle at 40% 60%, #34d399, #10b981 60%); top:40%; left:60%; animation-delay: -3s;}

    @keyframes float{
      0%,100%{ transform: translate3d(0,0,0) scale(1); }
      50%    { transform: translate3d(0,-12px,0) scale(1.04); }
    }

    /* Center layout */
    .wrap{
      min-height:100%;
      display:grid;
      place-items:center;
      padding:32px 16px;
      position:relative;
      isolation:isolate; /* puts blobs behind */
    }

    /* Card with glassmorphism + gradient border */
    .card{
      position:relative;
      width: min(440px, 92vw);
      border-radius:22px;
      padding:28px;
      color:#0b1220;
      background:
        linear-gradient(180deg, rgba(255,255,255,.80), rgba(255,255,255,.70)) padding-box,
        linear-gradient(135deg, rgba(99,102,241,.8), rgba(14,165,233,.7), rgba(16,185,129,.7)) border-box;
      border: 1px solid transparent;
      box-shadow:
        0 25px 70px rgba(2,6,23,.45),
        inset 0 0 0 1px rgba(255,255,255,.25);
      backdrop-filter: blur(10px);
      transform: translateZ(0);
      animation: pop 520ms cubic-bezier(.2,.8,.2,1);
    }
    @keyframes pop{
      from{ transform: translateY(6px) scale(.98); opacity:0 }
      to  { transform: translateY(0)  scale(1);   opacity:1 }
    }

    .brand{
      display:flex; align-items:center; gap:12px; margin-bottom:8px;
    }
    .logo{
      width:42px; height:42px; border-radius:12px;
      background: conic-gradient(from 180deg at 50% 50%, var(--bg1), var(--bg2), var(--bg1));
      box-shadow: 0 8px 26px rgba(99,102,241,.5), inset 0 0 18px rgba(255,255,255,.4);
    }
    .brand h1{ font-size:clamp(20px, 4vw, 26px); margin:0; font-weight:900; letter-spacing:.2px; color:#0b1220;}
    .brand p{ margin:0; color:var(--text-muted); font-size:13px }

    .fields{ display:flex; flex-direction:column; gap:12px; margin-top:14px }

    label{ font-size:12px; color:#334155; display:block; margin:0 0 6px 4px }
    .control{
      appearance:none; width:100%;
      padding:12px 14px 12px 14px;
      border-radius:14px; border:1px solid #e2e8f0;
      outline:none; background:#fff;
      font-size:15px; color:#0f172a;
      box-shadow: 0 1px 0 rgba(2,6,23,.04);
      transition: border-color .18s ease, box-shadow .18s ease, transform .05s ease;
    }
    .control:focus{
      border-color:#7c3aed;
      box-shadow: 0 0 0 4px rgba(124,58,237,.12), 0 6px 18px rgba(124,58,237,.15);
    }

    .with-icon{ position:relative }
    .with-icon .toggle{
      position:absolute; right:10px; top:50%; transform:translateY(-50%);
      border:none; background:transparent; cursor:pointer; padding:6px; border-radius:8px;
    }
    .with-icon .toggle:hover{ background:#f1f5f9 }

    .row{
      display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:6px;
      flex-wrap:wrap;
    }

    /* Fancy checkbox */
    .chk{
      display:flex; align-items:center; gap:8px; cursor:pointer; user-select:none; font-size:13px; color:#334155;
    }
    .chk input{ display:none }
    .box{
      width:20px; height:20px; border-radius:6px; border:1px solid #cbd5e1; display:grid; place-items:center; background:#fff;
      transition: all .2s ease;
    }
    .chk input:checked + .box{
      background: linear-gradient(135deg, #22d3ee, #6366f1);
      border-color: transparent;
      box-shadow: 0 8px 16px rgba(99,102,241,.35);
    }
    .box svg{ width:14px; height:14px; opacity:0; transform:scale(.8); transition: all .18s ease }
    .chk input:checked + .box svg{ opacity:1; transform:scale(1) }

    .btn{
      display:inline-grid; place-items:center;
      width:100%;
      padding:12px 14px; margin-top:10px;
      border-radius:14px; border:1px solid #312e81;
      color:#fff; font-weight:700; letter-spacing:.2px; cursor:pointer;
      background: linear-gradient(135deg, #6366f1, #0ea5e9);
      box-shadow: 0 12px 28px rgba(99,102,241,.35), inset 0 0 0 1px rgba(255,255,255,.15);
      transition: transform .06s ease, box-shadow .2s ease, filter .2s ease;
    }
    .btn:hover{ box-shadow:0 16px 40px rgba(99,102,241,.45) }
    .btn:active{ transform: translateY(1px) scale(.998) }

    .links{
      display:flex; justify-content:center; gap:14px; margin-top:12px; flex-wrap:wrap;
      font-size:13px;
    }
    .links a{ color:#4338ca; text-decoration:none }
    .links a:hover{ text-decoration:underline }

    .err{
      margin-bottom:12px; border-radius:14px; padding:12px 14px;
      border:1px solid rgba(239,68,68,.35);
      background:linear-gradient(180deg, rgba(254,242,242,.90), rgba(254,242,242,.8));
      color:#7f1d1d; font-size:14px;
      box-shadow: inset 0 0 0 1px rgba(255,255,255,.6);
    }
    .err ul{ margin:8px 0 0 18px; padding:0 }

    /* Footer note */
    .foot{
      margin-top:14px; text-align:center; color:#94a3b8; font-size:12px
    }

    /* Small screen tweaks */
    @media (max-width:420px){
      .card{ padding:22px }
    }
  </style>
</head>
<body>
  <!-- animated background blobs -->
  <div class="blob a"></div>
  <div class="blob b"></div>
  <div class="blob c"></div>

  <div class="wrap">
    <form class="card" action="/login" method="post" autocomplete="on">
      @csrf

      <div class="brand">
        <div class="logo" aria-hidden="true"></div>
        <div>
          <h1>Sarstedt Gutschein</h1>
          <p>Bitte melde dich an, um fortzufahren.</p>
        </div>
      </div>

      @if ($errors->any())
        <div class="err" role="alert">
          <strong>Hm, das hat nicht geklappt:</strong>
          <ul>
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="fields">
        <div>
          <label for="email">E-Mail</label>
          <input id="email" name="email" type="email" class="control" value="{{ old('email') }}" required autofocus inputmode="email" autocomplete="username">
        </div>

        <div class="with-icon">
          <label for="password">Passwort</label>
          <input id="password" name="password" type="password" class="control" required autocomplete="current-password">
          <button class="toggle" type="button" aria-label="Passwort anzeigen/ausblenden" onclick="togglePw()">
            <!-- eye icon -->
            <svg id="eye" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>

        <div class="row">
          <label class="chk">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
            <span class="box">
              <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6 9 17l-5-5"/>
              </svg>
            </span>
            Eingeloggt bleiben
          </label>

          <div class="links">
            @if (Route::has('outlet.login'))
              <a href="{{ route('outlet.login') }}">Zur Ausgabestellen-Anmeldung</a>
            @endif
            @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}">Passwort vergessen?</a>
            @endif
          </div>
        </div>
      </div>

      <button class="btn" type="submit">Anmelden</button>

      <div class="foot">
        &copy; {{ date('Y') }} Stadt Sarstedt · Stadtgutschein
      </div>
    </form>
  </div>

  <script>
    function togglePw(){
      const input = document.getElementById('password');
      const eye   = document.getElementById('eye');
      const isPw  = input.type === 'password';
      input.type  = isPw ? 'text' : 'password';
      // Simple eye morph: swap to crossed eye when visible
      if(isPw){
        eye.innerHTML = '<path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.77 21.77 0 0 1 5.1-6.12"/><path d="M1 1l22 22"/><path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.77 21.77 0 0 1-4.87 5.94"/><path d="M14.12 14.12A3 3 0 0 1 9.88 9.88"/>';
      }else{
        eye.innerHTML = '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"/><circle cx="12" cy="12" r="3"/>';
      }
    }
  </script>
</body>
</html>
