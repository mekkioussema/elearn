<!DOCTYPE html>
<html lang="fr" id="htmlRoot">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Dashboard') — E-Learn</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Inter', sans-serif; transition: background 0.4s, color 0.4s; }

/* ── DARK MODE (défaut) ── */
body { background: #0a0f1e; color: #f1f5f9; }
.sidebar { background: rgba(15,20,40,0.98); border-right-color: rgba(99,102,241,0.15); }
.sidebar-logo { border-bottom-color: rgba(99,102,241,0.12); }
.nav-section { color: #475569; }
.nav-link { color: #94a3b8; }
.nav-link:hover { background: rgba(99,102,241,0.1); color: #e2e8f0; }
.nav-link.active { background: linear-gradient(135deg,rgba(99,102,241,0.2),rgba(6,182,212,0.1)); color: #fff; border-color: rgba(99,102,241,0.25); }
.sidebar-profile { border-top-color: rgba(99,102,241,0.12); }
.profile-btn { background: rgba(99,102,241,0.06); border-color: rgba(99,102,241,0.12); }
.profile-btn:hover { background: rgba(99,102,241,0.15); border-color: rgba(99,102,241,0.3); }
.profile-name { color: #f1f5f9; }
.profile-role { color: #6366f1; }
.profile-dropdown { background: rgba(15,20,40,0.99); border-color: rgba(99,102,241,0.2); }
.profile-big-name { color: #f8fafc; }
.profile-big-email { color: #64748b; }
.pstat { background: rgba(255,255,255,0.03); border-color: rgba(255,255,255,0.07); }
.pstat-num { color: #f1f5f9; }
.pstat-label { color: #475569; }
.profile-action { color: #94a3b8; }
.profile-action:hover { background: rgba(99,102,241,0.1); color: #e2e8f0; }
.profile-action.danger:hover { background: rgba(239,68,68,0.1); color: #f87171; }
.topbar { background: rgba(10,15,30,0.95); border-bottom-color: rgba(99,102,241,0.1); }
.topbar-title { color: #f1f5f9; }
.notif-btn { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); }
.notif-btn:hover { background: rgba(99,102,241,0.15); border-color: rgba(99,102,241,0.3); }
.notif-count { border-color: #0a0f1e; }

/* ── LIGHT MODE ── */
body.light { background: #f1f5f9; color: #0f172a; }
body.light .sidebar { background: #ffffff; border-right-color: rgba(99,102,241,0.2); }
body.light .sidebar-logo { border-bottom-color: rgba(99,102,241,0.15); }
body.light .nav-section { color: #94a3b8; }
body.light .nav-link { color: #475569; }
body.light .nav-link:hover { background: rgba(99,102,241,0.08); color: #1e293b; }
body.light .nav-link.active { background: linear-gradient(135deg,rgba(99,102,241,0.15),rgba(6,182,212,0.08)); color: #1e293b; border-color: rgba(99,102,241,0.3); }
body.light .sidebar-profile { border-top-color: rgba(99,102,241,0.15); }
body.light .profile-btn { background: rgba(99,102,241,0.06); border-color: rgba(99,102,241,0.2); }
body.light .profile-btn:hover { background: rgba(99,102,241,0.12); }
body.light .profile-name { color: #1e293b; }
body.light .profile-role { color: #4f46e5; }
body.light .profile-dropdown { background: #ffffff; border-color: rgba(99,102,241,0.2); box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
body.light .profile-big-name { color: #0f172a; }
body.light .profile-big-email { color: #94a3b8; }
body.light .pstat { background: rgba(99,102,241,0.04); border-color: rgba(99,102,241,0.12); }
body.light .pstat-num { color: #1e293b; }
body.light .pstat-label { color: #94a3b8; }
body.light .profile-action { color: #475569; }
body.light .profile-action:hover { background: rgba(99,102,241,0.08); color: #1e293b; }
body.light .topbar { background: rgba(255,255,255,0.95); border-bottom-color: rgba(99,102,241,0.15); }
body.light .topbar-title { color: #0f172a; }
body.light .notif-btn { background: rgba(99,102,241,0.06); border-color: rgba(99,102,241,0.2); color: #4f46e5; }
body.light .notif-btn:hover { background: rgba(99,102,241,0.12); }
body.light .notif-count { border-color: #ffffff; }
body.light .main-content { background: #f1f5f9; }
body.light .logo-text span { background: linear-gradient(135deg,#1e293b,#4f46e5); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

/* SIDEBAR */
.sidebar { width: 260px; height: 100vh; position: fixed; left: 0; top: 0; display: flex; flex-direction: column; z-index: 50; transition: transform 0.3s, background 0.4s; }
.sidebar-logo { padding: 24px 20px; display: flex; align-items: center; gap: 12px; text-decoration: none; }
.logo-icon { width: 38px; height: 38px; background: linear-gradient(135deg,#6366f1,#06b6d4); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 18px; color: #fff; box-shadow: 0 0 20px rgba(99,102,241,0.4); flex-shrink: 0; }
.logo-text { font-size: 18px; font-weight: 800; }
.logo-text span { background: linear-gradient(135deg,#fff,#a5b4fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.logo-sub { font-size: 11px; color: #6366f1; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; }

.sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; display: flex; flex-direction: column; gap: 2px; }
.nav-section { font-size: 10px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; padding: 16px 12px 6px; }
.nav-link { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 12px; font-size: 14px; font-weight: 500; text-decoration: none; transition: all 0.2s; position: relative; border: 1px solid transparent; }
.nav-link.active::before { content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 3px; height: 60%; background: linear-gradient(to bottom,#6366f1,#06b6d4); border-radius: 0 3px 3px 0; }
.nav-icon { font-size: 18px; flex-shrink: 0; }
.nav-badge { margin-left: auto; background: #ef4444; color: #fff; font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 20px; }

.sidebar-profile { padding: 16px; position: relative; }
.profile-btn { display: flex; align-items: center; gap: 12px; padding: 12px; border-radius: 14px; cursor: pointer; transition: all 0.2s; width: 100%; border: 1px solid; }
.profile-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg,#6366f1,#8b5cf6); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 15px; color: #fff; flex-shrink: 0; box-shadow: 0 4px 12px rgba(99,102,241,0.4); }
.profile-info { flex: 1; text-align: left; overflow: hidden; }
.profile-name { font-size: 14px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.profile-arrow { color: #475569; font-size: 12px; transition: transform 0.3s; flex-shrink: 0; }
.profile-btn.open .profile-arrow { transform: rotate(180deg); }

.profile-dropdown { position: absolute; bottom: 90px; left: 16px; right: 16px; border: 1px solid; border-radius: 16px; padding: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.6); opacity: 0; visibility: hidden; transform: translateY(10px); transition: all 0.3s cubic-bezier(0.16,1,0.3,1); z-index: 100; }
.profile-dropdown.show { opacity: 1; visibility: visible; transform: translateY(0); }
.profile-header { display: flex; align-items: center; gap: 12px; padding-bottom: 14px; border-bottom: 1px solid rgba(255,255,255,0.06); margin-bottom: 12px; }
.profile-big-avatar { width: 52px; height: 52px; border-radius: 50%; background: linear-gradient(135deg,#6366f1,#8b5cf6); display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 22px; color: #fff; box-shadow: 0 6px 20px rgba(99,102,241,0.5); flex-shrink: 0; }
.profile-big-badge { display: inline-flex; align-items: center; gap: 4px; background: rgba(99,102,241,0.15); border: 1px solid rgba(99,102,241,0.3); color: #a5b4fc; font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 20px; margin-top: 4px; }
.profile-stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 8px; margin-bottom: 12px; }
.pstat { border-radius: 10px; padding: 10px 8px; text-align: center; border: 1px solid; }
.pstat-num { font-size: 18px; font-weight: 800; }
.pstat-label { font-size: 10px; margin-top: 2px; }
.profile-actions { display: flex; flex-direction: column; gap: 4px; }
.profile-action { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 10px; font-size: 13px; font-weight: 500; text-decoration: none; transition: all 0.2s; cursor: pointer; background: none; border: none; width: 100%; text-align: left; font-family: 'Inter', sans-serif; }

.topbar { position: fixed; top: 0; left: 260px; right: 0; height: 68px; backdrop-filter: blur(20px); border-bottom: 1px solid; display: flex; align-items: center; justify-content: space-between; padding: 0 32px; z-index: 40; transition: background 0.4s, border-color 0.4s; }
.topbar-title { font-size: 20px; font-weight: 800; }
.topbar-right { display: flex; align-items: center; gap: 12px; }
.notif-btn { width: 40px; height: 40px; border-radius: 12px; border: 1px solid; display: flex; align-items: center; justify-content: center; font-size: 18px; cursor: pointer; transition: all 0.2s; text-decoration: none; position: relative; }
.notif-count { position: absolute; top: -4px; right: -4px; background: #ef4444; color: #fff; font-size: 10px; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid; }

/* THEME BUTTON */
#themeToggle { width: 40px; height: 40px; border-radius: 12px; border: 1px solid rgba(99,102,241,0.3); background: rgba(99,102,241,0.1); display: flex; align-items: center; justify-content: center; font-size: 18px; cursor: pointer; transition: all 0.3s; }
#themeToggle:hover { transform: scale(1.1) rotate(15deg); background: rgba(99,102,241,0.2); }

.main-content { margin-left: 260px; padding-top: 68px; min-height: 100vh; transition: background 0.4s; }
.page-content { padding: 32px; }

.alert-success { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3); color: #86efac; padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-size: 14px; }
.alert-error { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5; padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-size: 14px; }

::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: rgba(99,102,241,0.3); border-radius: 4px; }

@media(max-width:768px){
  .sidebar{transform:translateX(-100%)}
  .sidebar.open{transform:translateX(0)}
  .main-content{margin-left:0}
  .topbar{left:0}
}
</style>
</head>
<body id="bodyRoot">

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <a href="{{ route('home') }}" class="sidebar-logo">
    <div class="logo-icon">E</div>
    <div>
      <div class="logo-text"><span>E-Learn</span></div>
      <div class="logo-sub">Apprenant</div>
    </div>
  </a>

  <nav class="sidebar-nav">
    <a href="{{ route('apprenant.dashboard') }}" class="nav-link {{ request()->routeIs('apprenant.dashboard') ? 'active' : '' }}">
      <span class="nav-icon">🏠</span> Dashboard
    </a>
    <div class="nav-section">Formations</div>
    <a href="{{ route('apprenant.formations.index') }}" class="nav-link {{ request()->routeIs('apprenant.formations.index') ? 'active' : '' }}">
      <span class="nav-icon">🔍</span> Catalogue
    </a>
    <a href="{{ route('apprenant.inscriptions.index') }}" class="nav-link {{ request()->routeIs('apprenant.inscriptions.*') ? 'active' : '' }}">
      <span class="nav-icon">📋</span> Mes Inscriptions
    </a>
    <div class="nav-section">Résultats</div>
    <a href="{{ route('apprenant.certificats.index') }}" class="nav-link {{ request()->routeIs('apprenant.certificats.*') ? 'active' : '' }}">
      <span class="nav-icon">🏆</span> Mes Certificats
    </a>
    <a href="{{ route('apprenant.notifications.index') }}" class="nav-link {{ request()->routeIs('apprenant.notifications.*') ? 'active' : '' }}">
      <span class="nav-icon">🔔</span> Notifications
      @php $nbNotifs = \App\Models\Notification::where('user_id', auth()->id())->where('lu', false)->count(); @endphp
      @if($nbNotifs > 0)<span class="nav-badge">{{ $nbNotifs }}</span>@endif
    </a>
  </nav>

  <!-- PROFILE -->
  <div class="sidebar-profile">
    <div class="profile-dropdown" id="profileDropdown">
      <div class="profile-header">
        <div class="profile-big-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div>
          <div class="profile-big-name">{{ auth()->user()->name }}</div>
          <div class="profile-big-email" style="font-size:12px;margin-top:2px">{{ auth()->user()->email }}</div>
          <div class="profile-big-badge">✅ Apprenant actif</div>
        </div>
      </div>
      @php
        $totalFormations = \App\Models\Inscription::where('apprenant_id', auth()->id())->count();
        $totalCertificats = \App\Models\Certificat::where('apprenant_id', auth()->id())->count();
        $enAttente = \App\Models\Inscription::where('apprenant_id', auth()->id())->where('statut','en_attente')->count();
      @endphp
      <div class="profile-stats">
        <div class="pstat"><div class="pstat-num">{{ $totalFormations }}</div><div class="pstat-label">Formations</div></div>
        <div class="pstat"><div class="pstat-num">{{ $totalCertificats }}</div><div class="pstat-label">Certificats</div></div>
        <div class="pstat"><div class="pstat-num">{{ $enAttente }}</div><div class="pstat-label">En attente</div></div>
      </div>
      <div class="profile-actions">
        <a href="{{ route('apprenant.dashboard') }}" class="profile-action">👤 Mon profil</a>
        <a href="{{ route('apprenant.certificats.index') }}" class="profile-action">🏆 Mes certificats</a>
        <a href="{{ route('apprenant.notifications.index') }}" class="profile-action">
          🔔 Notifications
          @if($nbNotifs > 0)<span style="margin-left:auto;background:#ef4444;color:#fff;font-size:10px;padding:2px 6px;border-radius:10px">{{ $nbNotifs }}</span>@endif
        </a>
        <a href="{{ route('home') }}" class="profile-action">🌐 Accueil du site</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="profile-action danger">🚪 Déconnexion</button>
        </form>
      </div>
    </div>

    <button class="profile-btn" id="profileBtn" onclick="toggleProfile()">
      <div class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      <div class="profile-info">
        <div class="profile-name">{{ auth()->user()->name }}</div>
        <div class="profile-role">Apprenant</div>
      </div>
      <span class="profile-arrow">▼</span>
    </button>
  </div>
</aside>

<!-- TOPBAR -->
<header class="topbar">
  <div class="topbar-title">@yield('title', 'Dashboard')</div>
  <div class="topbar-right">
    @php $nbNotifs = \App\Models\Notification::where('user_id', auth()->id())->where('lu', false)->count(); @endphp
    <a href="{{ route('apprenant.notifications.index') }}" class="notif-btn">
      🔔
      @if($nbNotifs > 0)<span class="notif-count">{{ $nbNotifs }}</span>@endif
    </a>

    <!-- THEME TOGGLE -->
    <button id="themeToggle" onclick="toggleTheme()" title="Changer le thème">🌙</button>

    <button class="notif-btn" onclick="toggleProfile()" style="font-size:15px;font-weight:700;background:linear-gradient(135deg,rgba(99,102,241,0.2),rgba(6,182,212,0.1));border-color:rgba(99,102,241,0.3);color:#a5b4fc">
      {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
    </button>
  </div>
</header>

<!-- MAIN -->
<main class="main-content">
  <div class="page-content">
    @if(session('success'))
      <div class="alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert-error">❌ {{ session('error') }}</div>
    @endif
    @yield('content')
  </div>
</main>

<script>
// ── THEME ──
function toggleTheme(){
  const body=document.getElementById('bodyRoot');
  const btn=document.getElementById('themeToggle');
  body.classList.toggle('light');
  const isLight=body.classList.contains('light');
  btn.textContent=isLight?'🌙':'☀️';
  localStorage.setItem('elearn_theme',isLight?'light':'dark');
}
// Load saved theme
(function(){
  const saved=localStorage.getItem('elearn_theme');
  if(saved==='light'){
    document.getElementById('bodyRoot').classList.add('light');
    document.getElementById('themeToggle').textContent='🌙';
  } else {
    document.getElementById('themeToggle').textContent='☀️';
  }
})();

// ── PROFILE ──
function toggleProfile(){
  const dropdown=document.getElementById('profileDropdown');
  const btn=document.getElementById('profileBtn');
  dropdown.classList.toggle('show');
  btn.classList.toggle('open');
}
document.addEventListener('click',function(e){
  const sp=document.querySelector('.sidebar-profile');
  const tr=document.querySelector('.topbar-right');
  if(!sp.contains(e.target)&&!tr.contains(e.target)){
    document.getElementById('profileDropdown').classList.remove('show');
    document.getElementById('profileBtn').classList.remove('open');
  }
});
</script>
</body>
</html>