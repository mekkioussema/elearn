<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>E-Learn</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Inter',sans-serif;background:#020408;color:#f1f5f9;overflow-x:hidden}

/* LIGHT MODE */
body.light{background:#f0f4ff;color:#0f172a}
body.light #grid-canvas{opacity:0.12}
body.light nav.sc{background:rgba(240,244,255,0.95);border-color:rgba(99,102,241,0.2)}
body.light .nl{color:#475569}
body.light .nl:hover{color:#4f46e5;background:rgba(99,102,241,0.08)}
body.light .nb1{border-color:rgba(99,102,241,0.4);color:#4f46e5}
body.light .sc-card{background:rgba(255,255,255,0.9);border-color:rgba(99,102,241,0.15)}
body.light .sc-num{background:linear-gradient(135deg,#4f46e5,#0891b2);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
body.light .sc-label{color:#64748b}
body.light .wc{background:rgba(255,255,255,0.9);border-color:rgba(99,102,241,0.12)}
body.light .wt{color:#1e293b}
body.light .wd{color:#64748b}
body.light .sh2{color:#0f172a}
body.light .stag{color:#4f46e5}
body.light .t-section{background:rgba(99,102,241,0.03);border-color:rgba(99,102,241,0.1)}
body.light .t-slider-wrap::before{background:linear-gradient(to right,#f0f4ff,transparent)}
body.light .t-slider-wrap::after{background:linear-gradient(to left,#f0f4ff,transparent)}
body.light .t-card-inner{background:rgba(255,255,255,0.95);border-color:rgba(99,102,241,0.12)}
body.light .t-txt{color:#475569}
body.light .t-name{color:#1e293b}
body.light .t-role{color:#94a3b8}
body.light .t-arrow{background:rgba(0,0,0,0.06);border-color:rgba(99,102,241,0.2);color:#4f46e5}
body.light .t-dot{background:rgba(0,0,0,0.15)}
body.light .why-section{background:transparent}
body.light .cta-inner{border-color:rgba(99,102,241,0.2)}
body.light footer{background:rgba(230,235,255,0.98);border-color:rgba(99,102,241,0.1)}
body.light .fc h4{color:#4f46e5}
body.light .fc ul li a{color:#475569}
body.light .fc ul li a:hover{color:#4f46e5}
body.light .fb p{color:#94a3b8}
body.light .logo-name{background:linear-gradient(135deg,#1e293b,#4f46e5);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
body.light .typed-wrap{color:#64748b}
body.light .typed-text{color:#4f46e5}
body.light .t-white{color:#0f172a}
body.light .t-dim{color:#94a3b8}
body.light .scroll-txt{color:#94a3b8}
body.light .badge-txt{color:#64748b}

/* CANVAS */
#grid-canvas{position:fixed;inset:0;z-index:0;pointer-events:none}

/* THEME BTN */
#theme-btn{position:fixed;bottom:32px;right:32px;z-index:999;width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#06b6d4);border:none;cursor:pointer;font-size:22px;box-shadow:0 8px 30px rgba(99,102,241,0.5);transition:all 0.3s;display:flex;align-items:center;justify-content:center}
#theme-btn:hover{transform:scale(1.15) rotate(20deg)}

/* NAV */
nav{position:fixed;top:0;left:0;right:0;z-index:100;padding:20px 50px;display:flex;justify-content:space-between;align-items:center;transition:all 0.4s}
nav.sc{background:rgba(2,4,8,0.88);backdrop-filter:blur(24px);border-bottom:1px solid rgba(99,102,241,0.15)}
.logo{display:flex;align-items:center;gap:12px;text-decoration:none}
.logo-box{width:40px;height:40px;background:linear-gradient(135deg,#6366f1,#06b6d4);border-radius:11px;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:19px;color:#fff;animation:logog 2s ease-in-out infinite}
@keyframes logog{0%,100%{box-shadow:0 0 20px rgba(99,102,241,0.5)}50%{box-shadow:0 0 40px rgba(99,102,241,0.9)}}
.logo-name{font-size:21px;font-weight:800;background:linear-gradient(135deg,#fff,#a5b4fc);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.nav-r{display:flex;align-items:center;gap:6px}
.nl{padding:8px 16px;color:#64748b;font-size:14px;font-weight:500;border-radius:8px;transition:all 0.2s;text-decoration:none}
.nl:hover{color:#fff;background:rgba(99,102,241,0.12)}
.nb1{padding:9px 20px;border:1px solid rgba(99,102,241,0.4);color:#a5b4fc;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none;transition:all 0.2s;margin-left:8px}
.nb1:hover{border-color:#6366f1;background:rgba(99,102,241,0.12);color:#fff}
.nb2{padding:9px 22px;background:linear-gradient(135deg,#6366f1,#5b21b6);color:#fff;border-radius:10px;font-size:14px;font-weight:700;text-decoration:none;transition:all 0.3s;box-shadow:0 4px 20px rgba(99,102,241,0.35)}
.nb2:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(99,102,241,0.55)}

/* HERO */
.hero{min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:120px 24px 80px;position:relative;z-index:2}

.badge-wrap{display:flex;justify-content:center;margin-bottom:44px;opacity:0;animation:badgeIn 0.8s ease 0.5s forwards}
@keyframes badgeIn{from{opacity:0;transform:translateY(-16px)}to{opacity:1;transform:none}}
.badge-inner{display:flex;align-items:center;background:rgba(10,10,20,0.8);border:1px solid rgba(99,102,241,0.25);border-radius:50px;overflow:hidden;backdrop-filter:blur(20px)}
.badge-tag{background:linear-gradient(135deg,#6366f1,#06b6d4);padding:10px 18px;font-size:12px;font-weight:800;color:#fff;letter-spacing:1px;text-transform:uppercase}
.badge-txt{padding:10px 20px;font-size:13px;color:#94a3b8;display:flex;align-items:center;gap:10px}
.badge-live{padding:10px 16px;border-left:1px solid rgba(255,255,255,0.08);font-size:12px;color:#22c55e;font-weight:700}
.bdot{width:7px;height:7px;background:#22c55e;border-radius:50%;flex-shrink:0;animation:bp 2s ease-in-out infinite}
@keyframes bp{0%,100%{opacity:1;box-shadow:0 0 6px #22c55e}50%{opacity:0.5;box-shadow:0 0 16px #22c55e}}

/* TITLE */
.hero-title{font-size:clamp(52px,9vw,110px);font-weight:900;line-height:0.95;letter-spacing:-4px;margin-bottom:28px}
.word{display:block;overflow:hidden}
.letter{display:inline-block;opacity:0;transform:translateY(100%) rotate(12deg);animation:letterIn 0.6s cubic-bezier(0.34,1.56,0.64,1) forwards}
@keyframes letterIn{to{opacity:1;transform:none}}
.t-white{color:#fff}
.t-grad{background:linear-gradient(135deg,#a78bfa,#38bdf8,#34d399);background-size:200%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:tg 4s linear infinite}
@keyframes tg{to{background-position:200% center}}
.t-dim{color:#94a3b8}

.typed-wrap{display:flex;align-items:center;justify-content:center;gap:6px;font-size:clamp(14px,2vw,20px);color:#475569;margin-bottom:52px;opacity:0;animation:fadeUp 0.8s ease 1.8s forwards}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:none}}
.typed-text{color:#a5b4fc;font-weight:600}
.tcursor{display:inline-block;width:2px;height:1.1em;background:#6366f1;border-radius:1px;animation:tc 0.8s step-end infinite;vertical-align:middle;margin-left:2px}
@keyframes tc{0%,100%{opacity:1}50%{opacity:0}}

/* BTNS */
.hero-btns{display:flex;justify-content:center;gap:16px;flex-wrap:wrap;margin-bottom:80px;opacity:0;animation:fadeUp 0.8s ease 2s forwards}
.bp1{padding:17px 40px;background:linear-gradient(135deg,#6366f1,#5b21b6);color:#fff;border-radius:16px;font-size:16px;font-weight:800;text-decoration:none;transition:all 0.3s;box-shadow:0 8px 32px rgba(99,102,241,0.45);display:inline-flex;align-items:center;gap:10px}
.bp1:hover{transform:translateY(-4px);box-shadow:0 16px 50px rgba(99,102,241,0.65)}
.bp2{padding:17px 36px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.12);color:#cbd5e1;border-radius:16px;font-size:16px;font-weight:600;text-decoration:none;transition:all 0.3s}
.bp2:hover{background:rgba(255,255,255,0.08);color:#fff;transform:translateY(-4px)}

/* STATS */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;max-width:720px;margin:0 auto;opacity:0;animation:fadeUp 0.8s ease 2.2s forwards}
.sc-card{background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:18px;padding:22px 16px;position:relative;overflow:hidden;transition:all 0.3s}
.sc-card::before{content:'';position:absolute;top:-100%;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,#6366f1,#06b6d4,transparent);animation:scan 3s ease-in-out infinite;animation-delay:var(--d,0s)}
@keyframes scan{0%{top:-100%;opacity:0}20%{opacity:1}80%{opacity:1}100%{top:110%;opacity:0}}
.sc-card:hover{border-color:rgba(99,102,241,0.35);transform:translateY(-6px)}
.sc-num{font-size:34px;font-weight:900;background:linear-gradient(135deg,#fff,#a5b4fc);-webkit-background-clip:text;-webkit-text-fill-color:transparent;line-height:1}
.sc-label{font-size:12px;color:#94a3b8;margin-top:6px;font-weight:500}

.scroll-hint{position:absolute;bottom:36px;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:8px;animation:scrollB 2s ease-in-out 2.5s infinite both}
@keyframes scrollB{0%,100%{opacity:0.4;transform:translateX(-50%) translateY(0)}50%{opacity:1;transform:translateX(-50%) translateY(8px)}}
.scroll-line{width:1px;height:50px;background:linear-gradient(to bottom,#6366f1,transparent)}
.scroll-txt{font-size:10px;color:#475569;letter-spacing:3px;text-transform:uppercase}

/* TESTIMONIALS */
.t-section{padding:100px 50px;border-top:1px solid rgba(255,255,255,0.08);border-bottom:1px solid rgba(255,255,255,0.08);position:relative;z-index:2;background:rgba(255,255,255,0.02)}
.stag{font-size:11px;font-weight:700;letter-spacing:4px;text-transform:uppercase;color:#6366f1;margin-bottom:14px}
.sh2{font-size:clamp(26px,3.5vw,42px);font-weight:900;letter-spacing:-1.5px;color:#f1f5f9}
.sh2 span{background:linear-gradient(135deg,#a78bfa,#38bdf8);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.t-head{text-align:center;margin-bottom:64px}

.t-slider-wrap{position:relative;overflow:hidden;max-width:1100px;margin:0 auto}
.t-slider-wrap::before,.t-slider-wrap::after{content:'';position:absolute;top:0;bottom:0;width:100px;z-index:2;pointer-events:none}
.t-slider-wrap::before{left:0;background:linear-gradient(to right,#020408,transparent)}
.t-slider-wrap::after{right:0;background:linear-gradient(to left,#020408,transparent)}

.t-track{display:flex;gap:24px;transition:transform 0.7s cubic-bezier(0.77,0,0.18,1)}

.t-card-inner{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:24px;padding:32px 28px;width:300px;min-width:300px;text-align:center;position:relative;overflow:hidden;flex-shrink:0;transition:all 0.5s cubic-bezier(0.16,1,0.3,1)}
.t-card-inner.active-card{border-color:rgba(99,102,241,0.5);box-shadow:0 0 0 1px rgba(99,102,241,0.3),0 30px 60px rgba(0,0,0,0.5);transform:scale(1.05)}
.t-card-inner.side-card{opacity:0.45;transform:scale(0.93)}
.t-card-inner::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--c1),var(--c2));opacity:0;transition:opacity 0.4s}
.t-card-inner.active-card::before{opacity:0.07}
.t-card-inner:hover{opacity:1 !important;transform:scale(1.03) translateY(-6px) !important}

.t-quote{font-size:42px;color:#6366f1;line-height:0.6;display:block;margin-bottom:14px}
.t-txt{font-size:13.5px;color:#cbd5e1;line-height:1.8;margin-bottom:28px;position:relative;z-index:1;font-style:italic}
.t-avatar-img{width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,var(--c1),var(--c2));display:flex;align-items:center;justify-content:center;font-size:30px;margin:0 auto 16px;border:3px solid rgba(255,255,255,0.12);box-shadow:0 8px 24px rgba(0,0,0,0.3);transition:transform 0.3s;position:relative;z-index:1}
.t-card-inner:hover .t-avatar-img{transform:scale(1.12) rotate(-3deg)}
.t-name{font-size:15px;font-weight:800;color:#f1f5f9;position:relative;z-index:1}
.t-role{font-size:12px;color:#64748b;margin-top:4px;position:relative;z-index:1}
.t-stars{font-size:13px;margin-top:10px;position:relative;z-index:1}

.t-arrows{display:flex;justify-content:center;gap:12px;margin-top:40px}
.t-arrow{width:46px;height:46px;border-radius:50%;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.15);color:#a5b4fc;font-size:18px;cursor:pointer;transition:all 0.3s;display:flex;align-items:center;justify-content:center}
.t-arrow:hover{background:rgba(99,102,241,0.2);border-color:rgba(99,102,241,0.5);transform:scale(1.1);color:#fff}

.t-dots{display:flex;justify-content:center;gap:8px;margin-top:20px}
.t-dot{width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,0.2);border:none;cursor:pointer;transition:all 0.4s;padding:0}
.t-dot.active{width:28px;border-radius:4px;background:linear-gradient(90deg,#6366f1,#06b6d4)}

/* WHY */
.why-section{padding:100px 50px;position:relative;z-index:2}
.why-inner{max-width:1200px;margin:0 auto}
.why-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:48px}
.wc{background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.06);border-radius:24px;padding:34px 28px;transition:all 0.4s;position:relative;overflow:hidden}
.wc::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--c1),var(--c2));transform:scaleX(0);transform-origin:left;transition:transform 0.4s}
.wc:hover{transform:translateY(-8px);border-color:rgba(99,102,241,0.18);background:rgba(255,255,255,0.04)}
.wc:hover::after{transform:scaleX(1)}
.wi{font-size:28px;margin-bottom:18px;display:block}
.wt{font-size:18px;font-weight:800;color:#f1f5f9;margin-bottom:10px}
.wd{font-size:14px;color:#94a3b8;line-height:1.7}

/* CTA */
.cta-section{padding:60px 50px 100px;position:relative;z-index:2}
.cta-inner{max-width:860px;margin:0 auto;background:linear-gradient(135deg,rgba(99,102,241,0.1),rgba(6,182,212,0.05));border:1px solid rgba(99,102,241,0.22);border-radius:32px;padding:76px 56px;text-align:center;position:relative;overflow:hidden}
.cta-inner::before{content:'';position:absolute;top:-40%;left:50%;transform:translateX(-50%);width:500px;height:300px;background:radial-gradient(ellipse,rgba(99,102,241,0.18),transparent 70%);pointer-events:none}
.cta-inner::after{content:'';position:absolute;top:0;left:-100%;width:60%;height:100%;background:linear-gradient(90deg,transparent,rgba(99,102,241,0.06),transparent);animation:ctascan 4s ease-in-out infinite}
@keyframes ctascan{0%{left:-100%}100%{left:150%}}

/* FOOTER */
footer{padding:76px 50px 40px;position:relative;z-index:2;background:rgba(8,8,20,0.98);border-top:1px solid rgba(255,255,255,0.1)}
.fg{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:56px;max-width:1200px;margin:0 auto 56px}
.fc h4{font-size:11px;font-weight:800;color:#a5b4fc;text-transform:uppercase;letter-spacing:3px;margin-bottom:20px}
.fc ul{list-style:none;display:flex;flex-direction:column;gap:11px}
.fc ul li a{font-size:14px;color:#e2e8f0;text-decoration:none;transition:all 0.2s;display:flex;align-items:center;gap:6px}
.fc ul li a:hover{color:#a5b4fc;padding-left:4px}
.fb{max-width:1200px;margin:0 auto;border-top:1px solid rgba(255,255,255,0.08);padding-top:28px;display:flex;justify-content:space-between;align-items:center}
.fb p{font-size:13px;color:#94a3b8}

/* REVEAL */
.rv{opacity:0;transform:translateY(60px) scale(0.97);transition:all 1s cubic-bezier(0.16,1,0.3,1)}
.rv.in{opacity:1;transform:none}
.d1{transition-delay:.1s}.d2{transition-delay:.2s}.d3{transition-delay:.3s}
.d4{transition-delay:.4s}.d5{transition-delay:.5s}.d6{transition-delay:.6s}

@media(max-width:900px){
  nav{padding:16px 24px}
  .hero-title{letter-spacing:-2px}
  .stats{grid-template-columns:repeat(2,1fr)}
  .why-grid{grid-template-columns:1fr}
  .fg{grid-template-columns:1fr 1fr}
  .t-section,.why-section,.cta-section{padding:80px 24px}
}
</style>
</head>
<body>

<button id="theme-btn" title="Changer le thème">☀️</button>
<canvas id="grid-canvas"></canvas>

<!-- NAV -->
<nav id="nav">
  <a href="/" class="logo">
    <div class="logo-box">E</div>
    <span class="logo-name">E-Learn</span>
  </a>
  <div class="nav-r">
    <a href="/formations" class="nl">Formations</a>
    <a href="/categories" class="nl">Catégories</a>
    <a href="#why" class="nl">À propos</a>
    @auth
      <a href="@if(auth()->user()->isAdmin()) {{ route('admin.dashboard') }} @elseif(auth()->user()->isFormateur()) {{ route('formateur.dashboard') }} @else {{ route('apprenant.dashboard') }} @endif"
         class="nl" style="color:#a5b4fc;display:flex;align-items:center;gap:8px;margin-left:8px">
        <div style="width:28px;height:28px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff">{{ substr(auth()->user()->name,0,1) }}</div>
        {{ auth()->user()->name }}
      </a>
      <form method="POST" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit" style="padding:9px 18px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#f87171;border-radius:10px;cursor:pointer;font-family:Inter,sans-serif;font-size:14px;font-weight:600">Déconnexion</button>
      </form>
    @else
      <a href="/login" class="nb1">Se connecter</a>
      <a href="/register" class="nb2">S'inscrire →</a>
    @endauth
  </div>
</nav>

<!-- HERO -->
<section class="hero" id="hero">
  <div style="max-width:960px;width:100%;position:relative;z-index:2">

    <div class="badge-wrap">
      <div class="badge-inner">
        <div class="badge-tag">N°1 Tunisie</div>
        <div class="badge-txt"><span class="bdot"></span>Plateforme de formation en ligne — 2025</div>
        <div class="badge-live">LIVE ●</div>
      </div>
    </div>

    <h1 class="hero-title">
      <span class="word" id="w1"></span>
      <span class="word" id="w2"></span>
      <span class="word" id="w3"></span>
    </h1>

    <div class="typed-wrap">
      <span>La meilleure façon de</span>
      <span class="typed-text" id="typed"></span><span class="tcursor"></span>
    </div>

    <div class="hero-btns">
      @auth
        <a href="@if(auth()->user()->isAdmin()) {{ route('admin.dashboard') }} @elseif(auth()->user()->isFormateur()) {{ route('formateur.dashboard') }} @else {{ route('apprenant.dashboard') }} @endif" class="bp1">🚀 Mon Dashboard</a>
      @else
        <a href="/register" class="bp1">🚀 Commencer gratuitement</a>
      @endauth
      <a href="/formations" class="bp2">Explorer les formations →</a>
    </div>

    <div class="stats">
      <div class="sc-card" style="--d:0s"><div class="sc-num" id="n1">{{ $stats['formations'] }}+</div><div class="sc-label">Formations</div></div>
      <div class="sc-card" style="--d:0.8s"><div class="sc-num" id="n2">{{ $stats['apprenants'] }}+</div><div class="sc-label">Apprenants</div></div>
      <div class="sc-card" style="--d:1.6s"><div class="sc-num" id="n3">{{ $stats['formateurs'] }}+</div><div class="sc-label">Formateurs</div></div>
      <div class="sc-card" style="--d:2.4s"><div class="sc-num">95%</div><div class="sc-label">Satisfaction</div></div>
    </div>
  </div>
  <div class="scroll-hint"><div class="scroll-line"></div><div class="scroll-txt">Scroll</div></div>
</section>

<!-- TESTIMONIALS -->
<div class="t-section" id="tSection">
  <div class="t-head rv">
    <div class="stag">Témoignages</div>
    <h2 class="sh2">Qu'en disent nos <span>utilisateurs ?</span></h2>
  </div>

  <div class="t-slider-wrap">
    <div class="t-track" id="tTrack">
      <div class="t-card-inner" style="--c1:#6366f1;--c2:#8b5cf6">
        <span class="t-quote">"</span>
        <div class="t-txt">La plateforme m'a permis de décrocher mon premier emploi en dev web en 3 mois. Formateurs toujours disponibles !</div>
        <div class="t-avatar-img">👨‍💻</div>
        <div class="t-name">Ahmed Mansouri</div>
        <div class="t-role">Développeur Web — Tunis</div>
        <div class="t-stars">⭐⭐⭐⭐⭐</div>
      </div>
      <div class="t-card-inner" style="--c1:#06b6d4;--c2:#0891b2">
        <span class="t-quote">"</span>
        <div class="t-txt">J'ai suivi la formation UI/UX et j'ai immédiatement trouvé des clients freelance. Contenu très concret et applicable.</div>
        <div class="t-avatar-img">👩‍🎨</div>
        <div class="t-name">Sarra Belhaj</div>
        <div class="t-role">Designer Freelance — Sfax</div>
        <div class="t-stars">⭐⭐⭐⭐⭐</div>
      </div>
      <div class="t-card-inner" style="--c1:#10b981;--c2:#059669">
        <span class="t-quote">"</span>
        <div class="t-txt">Appris Python depuis zéro. Aujourd'hui je travaille chez une startup à Tunis. Merci E-Learn pour tout !</div>
        <div class="t-avatar-img">👨‍🔬</div>
        <div class="t-name">Karim Trabelsi</div>
        <div class="t-role">Data Analyst — Tunis</div>
        <div class="t-stars">⭐⭐⭐⭐⭐</div>
      </div>
      <div class="t-card-inner" style="--c1:#f59e0b;--c2:#d97706">
        <span class="t-quote">"</span>
        <div class="t-txt">Le certificat est reconnu par mon employeur. Qualité qui dépasse les grandes plateformes internationales !</div>
        <div class="t-avatar-img">👩‍💼</div>
        <div class="t-name">Ines Chaabane</div>
        <div class="t-role">Chef de Projet — Sousse</div>
        <div class="t-stars">⭐⭐⭐⭐⭐</div>
      </div>
      <div class="t-card-inner" style="--c1:#ef4444;--c2:#dc2626">
        <span class="t-quote">"</span>
        <div class="t-txt">À 35 ans j'avais peur de me lancer. Grâce aux formateurs patients j'ai réussi ma reconversion professionnelle.</div>
        <div class="t-avatar-img">👨‍🏫</div>
        <div class="t-name">Mehdi Jouini</div>
        <div class="t-role">Dev Backend — Bizerte</div>
        <div class="t-stars">⭐⭐⭐⭐⭐</div>
      </div>
      <div class="t-card-inner" style="--c1:#8b5cf6;--c2:#7c3aed">
        <span class="t-quote">"</span>
        <div class="t-txt">Communauté très active. De zéro à développeuse React en 4 mois. Une expérience unique en Tunisie !</div>
        <div class="t-avatar-img">👩‍💻</div>
        <div class="t-name">Rania Hammami</div>
        <div class="t-role">Dev React — Nabeul</div>
        <div class="t-stars">⭐⭐⭐⭐⭐</div>
      </div>
    </div>
  </div>

  <div class="t-arrows">
    <button class="t-arrow" id="tPrev">←</button>
    <button class="t-arrow" id="tNext">→</button>
  </div>
  <div class="t-dots" id="tDots"></div>
</div>

<!-- WHY -->
<section id="why" class="why-section">
  <div class="why-inner">
    <div class="t-head rv">
      <div class="stag">Pourquoi E-Learn</div>
      <h2 class="sh2">La plateforme qui fait la <span>vraie différence</span></h2>
    </div>
    <div class="why-grid">
      <div class="wc rv d1" style="--c1:#6366f1;--c2:#8b5cf6"><span class="wi">🎯</span><div class="wt">Formations certifiées</div><div class="wd">Obtenez des certificats reconnus par les entreprises tunisiennes et internationales.</div></div>
      <div class="wc rv d2" style="--c1:#06b6d4;--c2:#0891b2"><span class="wi">👨‍🏫</span><div class="wt">Formateurs experts</div><div class="wd">Apprenez avec des professionnels ayant des années d'expérience terrain.</div></div>
      <div class="wc rv d3" style="--c1:#10b981;--c2:#059669"><span class="wi">📱</span><div class="wt">Apprenez partout</div><div class="wd">Accédez à vos cours depuis n'importe quel appareil, à tout moment.</div></div>
      <div class="wc rv d4" style="--c1:#f59e0b;--c2:#d97706"><span class="wi">🚀</span><div class="wt">Progression rapide</div><div class="wd">Suivez votre avancement en temps réel et atteignez vos objectifs.</div></div>
      <div class="wc rv d5" style="--c1:#ef4444;--c2:#dc2626"><span class="wi">🤝</span><div class="wt">Communauté active</div><div class="wd">Échangez et progressez avec des milliers d'apprenants passionnés.</div></div>
      <div class="wc rv d6" style="--c1:#8b5cf6;--c2:#7c3aed"><span class="wi">💰</span><div class="wt">Prix accessibles</div><div class="wd">Des formations de qualité premium à des prix adaptés à tous.</div></div>
    </div>
  </div>
</section>

<!-- CTA -->
<div class="cta-section">
  <div class="cta-inner rv">
    <div style="font-size:50px;margin-bottom:22px;position:relative;z-index:1">🎓</div>
    <h2 style="font-size:clamp(26px,4vw,44px);font-weight:900;letter-spacing:-2px;color:#f8fafc;margin-bottom:14px;position:relative;z-index:1">Prêt à transformer votre carrière ?</h2>
    <p style="font-size:16px;color:#94a3b8;margin-bottom:42px;position:relative;z-index:1">Rejoignez des milliers d'apprenants et démarrez dès aujourd'hui.</p>
    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;position:relative;z-index:1">
      @auth
        <a href="@if(auth()->user()->isAdmin()) {{ route('admin.dashboard') }} @elseif(auth()->user()->isFormateur()) {{ route('formateur.dashboard') }} @else {{ route('apprenant.dashboard') }} @endif" class="bp1">🚀 Mon Dashboard</a>
      @else
        <a href="/register" class="bp1">🚀 Commencer gratuitement</a>
        <a href="/login" class="bp2">Se connecter</a>
      @endauth
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="fg">
    <div>
      <a href="/" class="logo" style="display:inline-flex;margin-bottom:18px">
        <div class="logo-box">E</div>
        <span class="logo-name">E-Learn</span>
      </a>
      <p style="font-size:14px;color:#94a3b8;line-height:1.7;margin-top:16px;max-width:260px">La plateforme de formation en ligne de référence en Tunisie.</p>
      <div style="display:flex;gap:8px;margin-top:22px">
        <a href="#" style="width:36px;height:36px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;text-decoration:none;transition:background 0.2s" onmouseover="this.style.background='rgba(99,102,241,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.06)'">🐦</a>
        <a href="#" style="width:36px;height:36px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;text-decoration:none;transition:background 0.2s" onmouseover="this.style.background='rgba(99,102,241,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.06)'">📘</a>
        <a href="#" style="width:36px;height:36px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;text-decoration:none;transition:background 0.2s" onmouseover="this.style.background='rgba(99,102,241,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.06)'">💼</a>
      </div>
    </div>
    <div class="fc"><h4>Explorer</h4><ul><li><a href="/formations">→ Formations</a></li><li><a href="/categories">→ Catégories</a></li><li><a href="#">→ Blog</a></li></ul></div>
    <div class="fc"><h4>Entreprise</h4><ul><li><a href="#">→ À propos</a></li><li><a href="#">→ Carrières</a></li><li><a href="#">→ Partenaires</a></li></ul></div>
    <div class="fc"><h4>Contact</h4><ul><li><a href="mailto:contact@elearn.com">→ contact@elearn.com</a></li><li><a href="#">→ +216 12 345 678</a></li><li><a href="#">→ Tunis 🇹🇳</a></li></ul></div>
  </div>
  <div class="fb">
    <p>© {{ date('Y') }} E-Learn Platform. Tous droits réservés.</p>
    <div style="display:flex;gap:20px">
      <a href="#" style="font-size:13px;color:#94a3b8;text-decoration:none" onmouseover="this.style.color='#a5b4fc'" onmouseout="this.style.color='#94a3b8'">CGU</a>
      <a href="#" style="font-size:13px;color:#94a3b8;text-decoration:none" onmouseover="this.style.color='#a5b4fc'" onmouseout="this.style.color='#94a3b8'">Confidentialité</a>
    </div>
  </div>
</footer>

<script>
// THEME
document.getElementById('theme-btn').addEventListener('click',function(){
  document.body.classList.toggle('light');
  this.textContent=document.body.classList.contains('light')?'🌙':'☀️';
  localStorage.setItem('theme',document.body.classList.contains('light')?'light':'dark');
});
if(localStorage.getItem('theme')==='light'){
  document.body.classList.add('light');
  document.getElementById('theme-btn').textContent='🌙';
}

// GRID CANVAS
const cv=document.getElementById('grid-canvas'),c=cv.getContext('2d');
let W,H,cols=[];
function setup(){
  W=cv.width=innerWidth;H=cv.height=innerHeight;cols=[];
  for(let x=0;x<W;x+=60)cols.push({x,y:-Math.random()*H,speed:0.4+Math.random()*0.6,on:Math.random()>0.6});
}
setup();window.addEventListener('resize',setup);
setInterval(()=>cols.forEach(c=>{if(Math.random()<0.05)c.on=!c.on}),1000);
function drawGrid(){
  c.clearRect(0,0,W,H);
  c.strokeStyle='rgba(99,102,241,0.04)';c.lineWidth=1;
  for(let x=0;x<W;x+=60){c.beginPath();c.moveTo(x,0);c.lineTo(x,H);c.stroke()}
  for(let y=0;y<H;y+=60){c.beginPath();c.moveTo(0,y);c.lineTo(W,y);c.stroke()}
  cols.forEach(col=>{
    if(!col.on)return;
    col.y+=col.speed*2;if(col.y>H+30)col.y=-30;
    const a=Math.max(0,0.8-col.y/H);
    const g=c.createLinearGradient(0,col.y-30,0,col.y+10);
    g.addColorStop(0,'transparent');g.addColorStop(0.5,`rgba(99,102,241,${a})`);g.addColorStop(1,'transparent');
    c.strokeStyle=g;c.lineWidth=1;
    c.beginPath();c.moveTo(col.x,col.y-30);c.lineTo(col.x,col.y+10);c.stroke();
    c.beginPath();c.arc(col.x,col.y,2,0,Math.PI*2);
    c.fillStyle=`rgba(99,102,241,${a})`;c.fill();
  });
  requestAnimationFrame(drawGrid);
}
drawGrid();

// LETTERS
[{id:'w1',text:'Apprenez.',cls:'t-white'},{id:'w2',text:'Évoluez.',cls:'t-grad'},{id:'w3',text:'Réussissez.',cls:'t-dim'}].forEach((w,wi)=>{
  const el=document.getElementById(w.id);
  el.className='word '+w.cls;
  [...w.text].forEach((ch,i)=>{
    const s=document.createElement('span');
    s.className='letter';
    s.textContent=ch===' '?'\u00a0':ch;
    s.style.animationDelay=(0.8+wi*0.35+i*0.04)+'s';
    el.appendChild(s);
  });
});

// TYPEWRITER
const tw2=['apprendre.','progresser.','réussir.','se former.','exceller.'];
let wi2=0,ci=0,del=false;
const typed=document.getElementById('typed');
function tw(){
  const w=tw2[wi2];
  if(!del){typed.textContent=w.slice(0,++ci);if(ci===w.length){del=true;setTimeout(tw,1600);return}}
  else{typed.textContent=w.slice(0,--ci);if(ci===0){del=false;wi2=(wi2+1)%tw2.length;setTimeout(tw,300);return}}
  setTimeout(tw,del?55:80);
}
setTimeout(tw,2200);

// NAVBAR
window.addEventListener('scroll',()=>document.getElementById('nav').classList.toggle('sc',scrollY>60));

// SLIDER
const track=document.getElementById('tTrack');
const cards=[...document.querySelectorAll('.t-card-inner')];
const dotsWrap=document.getElementById('tDots');
const CW=300,GAP=24,TOTAL=cards.length;
let cur=0,autoTimer;

cards.forEach((_,i)=>{
  const d=document.createElement('button');
  d.className='t-dot'+(i===0?' active':'');
  d.addEventListener('click',()=>{clearInterval(autoTimer);goTo(i);startAuto()});
  dotsWrap.appendChild(d);
});

function getOffset(idx){
  const wW=document.querySelector('.t-slider-wrap').offsetWidth;
  return -(idx*(CW+GAP))+(wW/2-CW/2);
}

function goTo(idx){
  cur=((idx%TOTAL)+TOTAL)%TOTAL;
  track.style.transform=`translateX(${getOffset(cur)}px)`;
  cards.forEach((card,i)=>{
    card.classList.remove('active-card','side-card');
    card.classList.add(i===cur?'active-card':'side-card');
  });
  document.querySelectorAll('.t-dot').forEach((d,i)=>d.classList.toggle('active',i===cur));
}

function startAuto(){autoTimer=setInterval(()=>goTo(cur+1),3500)}

window.addEventListener('resize',()=>goTo(cur));
goTo(0);
startAuto();

document.getElementById('tPrev').addEventListener('click',()=>{clearInterval(autoTimer);goTo(cur-1);startAuto()});
document.getElementById('tNext').addEventListener('click',()=>{clearInterval(autoTimer);goTo(cur+1);startAuto()});

let tsx=0;
track.addEventListener('touchstart',e=>tsx=e.touches[0].clientX,{passive:true});
track.addEventListener('touchend',e=>{
  const dx=e.changedTouches[0].clientX-tsx;
  if(Math.abs(dx)>50){clearInterval(autoTimer);goTo(dx<0?cur+1:cur-1);startAuto()}
});

// REVEAL
const obs=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('in')}),{threshold:0.08,rootMargin:'0px 0px -60px 0px'});
document.querySelectorAll('.rv').forEach(el=>obs.observe(el));
</script>
</body>
</html>