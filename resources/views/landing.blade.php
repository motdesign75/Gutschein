<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Sarstedter Stadtgutschein</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    :root{
      --bg:#0b1220;
      --fg:#0f172a;
      --muted:#475569;
      --panel:#ffffff;
      --ring:#a78bfa;
      --grad1:#6366f1;
      --grad2:#0ea5e9;
      --grad3:#10b981;
      --stroke:rgba(255,255,255,.18);
    }

    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      color: var(--fg);
      background:
        radial-gradient(1200px 800px at 10% -10%, rgba(99,102,241,.25), transparent 60%),
        radial-gradient(900px 600px at 110% 120%, rgba(14,165,233,.25), transparent 60%),
        linear-gradient(120deg, #0b1220, #0b1022 40%, #0b1220 100%);
      overflow-x:hidden;
    }

    /* Layout */
    .container{ max-width:1200px; margin:0 auto; padding:0 20px }

    /* Header */
    header{
      position:sticky; top:0; z-index:40;
      backdrop-filter: blur(10px);
      background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.02));
      border-bottom: 1px solid var(--stroke);
    }
    .nav{ display:flex; align-items:center; justify-content:space-between; padding:14px 0 }
    .brand{ display:flex; align-items:center; gap:12px; color:#fff; text-decoration:none }
    .logo{
      width:38px; height:38px; border-radius:12px;
      background: conic-gradient(from 180deg at 50% 50%, var(--grad2), var(--grad1), var(--grad2));
      box-shadow: 0 8px 24px rgba(99,102,241,.45), inset 0 0 18px rgba(255,255,255,.4);
    }
    .brand h1{ margin:0; font-size:18px; letter-spacing:.2px }

    .menu{ display:flex; align-items:center; gap:14px; flex-wrap:wrap }
    .menu a{ color:#cbd5e1; text-decoration:none; font-size:14px }
    .menu a:hover{ color:#fff }

    .btn{
      display:inline-grid; place-items:center;
      padding:10px 14px; border-radius:12px; border:1px solid rgba(255,255,255,.2);
      color:#fff; text-decoration:none; font-weight:700; letter-spacing:.2px; cursor:pointer;
      background: linear-gradient(135deg, var(--grad1), var(--grad2));
      box-shadow: 0 12px 28px rgba(99,102,241,.35), inset 0 0 0 1px rgba(255,255,255,.15);
      transition: transform .06s ease, box-shadow .2s ease;
    }
    .btn:hover{ box-shadow:0 16px 40px rgba(99,102,241,.45) }
    .btn.ghost{
      background: transparent;
      border-color: rgba(255,255,255,.35);
      box-shadow:none;
    }
    .btn.ghost:hover{ background: rgba(255,255,255,.06) }

    /* Hero */
    .hero{
      position:relative; isolation:isolate;
      padding:70px 0 40px; color:#fff; text-align:center;
    }
    .hero h2{
      margin:0 auto 10px;
      font-size: clamp(28px, 4vw, 44px); font-weight:900; letter-spacing:.2px;
      line-height:1.1;
    }
    .hero p{
      margin:0 auto; max-width:760px; color:#cbd5e1; font-size: clamp(15px, 2vw, 18px)
    }
    .hero .cta{ margin-top:20px; display:flex; justify-content:center; gap:10px; flex-wrap:wrap }

    /* Sections */
    section{ padding:36px 0 }
    .panel{
      background:
        linear-gradient(180deg, rgba(255,255,255,.90), rgba(255,255,255,.82)) padding-box,
        linear-gradient(135deg, rgba(99,102,241,.8), rgba(14,165,233,.7), rgba(16,185,129,.7)) border-box;
      border: 1px solid transparent;
      border-radius:20px; padding:20px;
      box-shadow: 0 24px 60px rgba(2,6,23,.25), inset 0 0 0 1px rgba(255,255,255,.35);
    }

    .grid{ display:grid; gap:16px; grid-template-columns: repeat(12, 1fr) }
    .col-4{ grid-column: span 4 }
    .col-6{ grid-column: span 6 }
    .col-12{ grid-column: span 12 }
    @media (max-width: 900px){
      .col-4,.col-6{ grid-column: span 12 }
    }

    .feature{
      display:flex; gap:12px; align-items:flex-start; padding:12px; border-radius:14px;
      background:#fff; border:1px solid #e2e8f0;
    }
    .ic{
      min-width:40px; height:40px; border-radius:12px; display:grid; place-items:center;
      background: linear-gradient(135deg, var(--grad2), var(--grad1)); color:#fff;
      box-shadow: 0 10px 22px rgba(14,165,233,.25);
    }
    .muted{ color: var(--muted) }

    /* FAQ */
    details{
      border:1px solid #e2e8f0; border-radius:12px; padding:12px 14px; background:#fff
    }
    details + details{ margin-top:10px }
    summary{ cursor:pointer; font-weight:700; color:#0f172a }
    summary::-webkit-details-marker{ display:none }

    /* Footer */
    footer{
      padding:26px 0; color:#cbd5e1; border-top:1px solid var(--stroke); text-align:center
    }

    /* Small helpers */
    .list{ margin:0; padding-left:18px }
    .pill{ display:inline-block; padding:6px 10px; border-radius:999px; font-size:12px; background:#f1f5f9; color:#334155 }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <div class="container nav">
      <a class="brand" href="{{ route('root') }}">
        <div class="logo" aria-hidden="true"></div>
        <h1>Sarstedter Stadtgutschein</h1>
      </a>

      <nav class="menu">
        <a href="#vorteile">Vorteile</a>
        <a href="#so-funktionierts">So funktioniert’s</a>
        <a href="#faq">FAQ</a>
        <a href="#kontakt">Kontakt</a>

        @auth
          <span class="pill">Eingeloggt als {{ auth()->user()->name }}</span>

          @php($role = auth()->user()->role ?? null)
          @if($role === 'merchant')
            <a class="btn ghost" href="{{ route('merchant.dashboard') }}">Händlerbereich</a>
          @elseif($role === 'admin')
            <a class="btn ghost" href="{{ route('admin.dashboard') }}">Adminbereich</a>
          @elseif($role === 'customer' && Route::has('customer.home'))
            <a class="btn ghost" href="{{ route('customer.home') }}">Kundenbereich</a>
          @endif

          <form action="{{ route('logout') }}" method="post" style="display:inline;">
            @csrf
            <button class="btn" type="submit">Logout</button>
          </form>
        @else
          <a class="btn" href="{{ route('login') }}">Login</a>
        @endauth
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section class="hero">
    <div class="container">
      <h2>Lokale Freude schenken. <br>Einlösen bei vielen teilnehmenden Stellen in Sarstedt.</h2>
      <p>Der Sarstedter Stadtgutschein ist ein gemeinsames Geschenk- und Bezahlsystem für unsere Stadt. Unterstütze
         den lokalen Handel, die Gastronomie und die Kultur – einfach, digital und sicher.</p>
      <div class="cta">
        <a class="btn" href="{{ route('login') }}">Zum Login</a>
        @if (Route::has('outlet.login'))
          <a class="btn ghost" href="{{ route('outlet.login') }}">Anmeldung für Ausgabestellen</a>
        @endif
      </div>
    </div>
  </section>

  <!-- Vorteile -->
  <section id="vorteile">
    <div class="container panel">
      <div class="grid">
        <div class="col-4 feature">
          <div class="ic" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 3v18M3 12h18"/></svg>
          </div>
          <div>
            <h3 style="margin:4px 0 6px">Lokal handeln</h3>
            <p class="muted">Jeder eingelöste Euro bleibt in Sarstedt – für ein lebendiges Stadtzentrum.</p>
          </div>
        </div>

        <div class="col-4 feature">
          <div class="ic" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M20 7l-8 10-5-5"/></svg>
          </div>
          <div>
            <h3 style="margin:4px 0 6px">Einfach einlösen</h3>
            <p class="muted">QR-Code zeigen, scannen lassen – fertig. Gutschrift erfolgt sofort digital.</p>
          </div>
        </div>

        <div class="col-4 feature">
          <div class="ic" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 3"/></svg>
          </div>
          <div>
            <h3 style="margin:4px 0 6px">Digital & sicher</h3>
            <p class="muted">Transparente Buchungen, DSGVO-konform und mit sicherer Server-Infrastruktur.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- So funktioniert's -->
  <section id="so-funktionierts">
    <div class="container">
      <div class="grid">
        <div class="col-6 panel">
          <h3 style="margin:6px 0 10px;">So funktioniert’s</h3>
          <ol class="list">
            <li><strong>Gutschein kaufen</strong> – Erhältlich bei teilnehmenden <em>Ausgabestellen</em> in Sarstedt.</li>
            <li><strong>Verschenken oder selbst nutzen</strong> – Der Gutschein hat einen QR-Code und eine Kennung.</li>
            <li><strong>Einlösen</strong> – Beim Bezahlen QR-Code zeigen. Der Betrag wird digital abgebucht.</li>
          </ol>
          <p class="muted" style="margin-top:8px">
            Hinweis: Der Online-Kauf und das Online-Aufladen sind derzeit deaktiviert. Informationen findest du weiterhin hier auf der Seite.
          </p>
        </div>
        <div class="col-6 panel">
          <h3 style="margin:6px 0 10px;">Für Händler & Ausgabestellen</h3>
          <p class="muted">Schon dabei oder Interesse, teilzunehmen? Melde dich mit deinen Zugangsdaten an. Neue Ausgabestellen
            erhalten die Zugangsdaten von der Verwaltung.</p>
          <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:8px;">
            <a class="btn" href="{{ route('login') }}">Login Händler/Admin</a>
            @if (Route::has('outlet.login'))
              <a class="btn ghost" href="{{ route('outlet.login') }}">Login Ausgabestellen</a>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq">
    <div class="container">
      <div class="grid">
        <div class="col-12 panel">
          <h3 style="margin:6px 0 12px;">Häufige Fragen</h3>

          <details>
            <summary>Wo bekomme ich den Stadtgutschein?</summary>
            <div class="muted" style="margin-top:8px">
              Bei teilnehmenden Ausgabestellen in Sarstedt. Eine Übersicht erhältst du bei der Stadtverwaltung oder den teilnehmenden Geschäften.
            </div>
          </details>

          <details>
            <summary>Wie lange ist der Gutschein gültig?</summary>
            <div class="muted" style="margin-top:8px">
              Die Gültigkeitsdauer ist auf dem Gutschein vermerkt. Restguthaben bleibt erhalten und kann später eingelöst werden.
            </div>
          </details>

          <details>
            <summary>Ich bin Händler – wie löse ich Gutscheine ein?</summary>
            <div class="muted" style="margin-top:8px">
              Nach dem Login im Händlerbereich scannst du den QR-Code des Gutscheins und gibst den Betrag ein. Die Abrechnung erfolgt automatisch.
            </div>
          </details>

          <details>
            <summary>Wie werde ich Ausgabestelle?</summary>
            <div class="muted" style="margin-top:8px">
              Wende dich an die Verwaltung des Stadtgutscheins. Nach Prüfung erhältst du Zugangsdaten und Unterlagen.
            </div>
          </details>
        </div>
      </div>
    </div>
  </section>

  <!-- Kontakt -->
  <section id="kontakt">
    <div class="container panel">
      <div class="grid">
        <div class="col-6">
          <h3 style="margin:6px 0 10px;">Kontakt</h3>
          <p class="muted">Fragen zum Stadtgutschein? Wir helfen gern weiter.</p>
          <p class="muted">
            <strong>MOTdesign-Maik-Oliver Towet</strong><br>
            Voss-Straße 35b, 31157 Sarstedt<br>
            E-Mail: <a href="mailto:kontakt@motdesign.de">kontakt@motdesign.de</a><br>
            Tel.: 05066 / 000-0
          </p>
        </div>
        <div class="col-6">
          <h3 style="margin:6px 0 10px;">Für Unternehmen</h3>
          <p class="muted">Mitarbeiter-Benefits, Prämien & lokale Bindung: Der Stadtgutschein ist ideal für Firmen.
            Gern informieren wir dich unverbindlich.</p>
          <div style="margin-top:8px">
            <a class="btn ghost" href="mailto:kontakt@motdesign.de">Unverbindlich anfragen</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <div class="container">
      &copy; {{ date('Y') }} MOTdesign, Maik-Oliver Towet · Stadtgutschein · Alle Rechte vorbehalten
    </div>
  </footer>
</body>
</html>
