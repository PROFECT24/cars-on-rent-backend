<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
@php
  $adminDocumentTitle = match (request()->segment(2)) {
    null => 'Dashboard',
    'settings' => 'Website Settings',
    'blog' => 'Blog Management',
    'media' => 'Media Library',
    'fleet' => 'Fleet Management',
    'packages' => 'Travel Packages',
    'destinations' => 'Destinations',
    'services' => 'Services',
    'gallery' => 'Gallery Management',
    'banners' => 'Homepage Banners',
    'testimonials' => 'Testimonials',
    'users' => 'User Management',
    default => 'Cars on Rent CMS',
  };
@endphp
<title>{{ $adminDocumentTitle }} | Cars on Rent CMS</title>
<link rel="icon" href="/storage/imports/previous/images/site/Logo.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ── Reset & Base ──────────────────────────────────────── */
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',ui-sans-serif,system-ui,sans-serif;font-size:14px;background:#f0f2ff;color:#1e293b;min-height:100vh}

/* ── CSS Variables ─────────────────────────────────────── */
:root{
  --sidebar-bg:#181c2e;
  --sidebar-hover:#252a40;
  --sidebar-active:#6366f1;
  --sidebar-active-bg:rgba(99,102,241,0.15);
  --sidebar-text:#8b92b4;
  --sidebar-text-active:#fff;
  --sidebar-group:#4b5280;
  --brand:#6366f1;
  --brand2:#8b5cf6;
  --accent:#f97316;
  --bg:#f0f2ff;
  --card:#fff;
  --line:#e8eaf6;
  --text:#1e293b;
  --muted:#64748b;
  --success:#22c55e;
  --warning:#f59e0b;
  --danger:#ef4444;
  --info:#3b82f6;
}

/* ── Shell Grid ────────────────────────────────────────── */
.shell{display:grid;grid-template-columns:240px 1fr;min-height:100vh}

/* ── Sidebar ───────────────────────────────────────────── */
.side{
  background:var(--sidebar-bg);
  display:flex;flex-direction:column;
  position:sticky;top:0;height:100vh;overflow-y:auto;
  scrollbar-width:none;
}
.side::-webkit-scrollbar{display:none}

.side-brand{
  display:flex;align-items:center;gap:10px;
  padding:15px 20px 14px;
  border-bottom:1px solid rgba(255,255,255,0.06);
}
.side-brand-icon{
  width:36px;height:36px;border-radius:10px;
  background:linear-gradient(135deg,var(--brand),var(--brand2));
  display:grid;place-items:center;
  font-weight:900;font-size:13px;color:#fff;letter-spacing:-.5px;flex:0 0 36px;
}
.side-brand-logo{object-fit:contain;background:#fff;padding:3px}
.side-brand-text{font-size:13px;font-weight:700;color:#fff;line-height:1.2}
.side-brand-text span{color:var(--sidebar-text);font-weight:400;font-size:12px;display:block}

.nav-group{
  color:var(--sidebar-group);font-size:10px;font-weight:700;
  letter-spacing:.12em;text-transform:uppercase;
  padding:20px 20px 6px;
}
.side nav{padding:0 10px;flex:1}

.side-link,.side-btn{
  display:flex;align-items:center;gap:10px;
  width:100%;padding:9px 10px;border:0;border-radius:9px;
  color:var(--sidebar-text);background:transparent;
  text-align:left;text-decoration:none;font:inherit;font-size:13.5px;font-weight:500;
  cursor:pointer;transition:all .18s;margin-bottom:1px;
}
.side-link:hover,.side-btn:hover{background:var(--sidebar-hover);color:#c8ccdf}
.side-link.active{
  background:var(--sidebar-active-bg);color:var(--sidebar-text-active);
  font-weight:600;
}
.side-link.active .side-icon{color:var(--brand)}
.side-icon{width:18px;height:18px;flex:0 0 18px;opacity:.85}
.side-link.active .side-icon{opacity:1}

.side-bottom{
  padding:16px 10px 20px;
  border-top:1px solid rgba(255,255,255,0.06);
  margin-top:auto;
}
.side-promo{
  background:linear-gradient(135deg,rgba(99,102,241,.18),rgba(139,92,246,.14));
  border:1px solid rgba(99,102,241,.25);
  border-radius:14px;padding:18px 16px;text-align:center;
  color:#c8ccdf;
}
.side-promo svg{width:40px;height:40px;margin-bottom:10px;color:var(--brand)}
.side-promo strong{display:block;color:#fff;font-size:13px;margin-bottom:4px}
.side-promo p{font-size:11.5px;line-height:1.5;color:var(--sidebar-text)}

/* ── Main Area ─────────────────────────────────────────── */
.main{display:flex;flex-direction:column;min-height:100vh;overflow:hidden}

/* ── Top Header Bar ────────────────────────────────────── */
.topbar{
  background:#fff;border-bottom:1px solid var(--line);
  padding:0 28px;height:67px;
  display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:50;
}
.topbar-left{display:flex;align-items:center;gap:12px}
.topbar-avatar{
  width:38px;height:38px;border-radius:50%;
  background:linear-gradient(135deg,var(--brand),var(--brand2));
  display:block;object-fit:cover;flex:0 0 38px;
}
.topbar-name{font-weight:700;font-size:14px;color:var(--text);line-height:1.2}
.topbar-role{font-size:11.5px;color:var(--muted)}
.topbar-right{display:flex;align-items:center;gap:14px}
.topbar-date{display:flex;align-items:center;gap:7px;color:var(--muted);font-size:12.5px}
.topbar-date svg{width:15px;height:15px;color:var(--brand)}
.topbar-date strong{color:var(--text);font-size:13px}

/* ── Page Body ─────────────────────────────────────────── */
.page-body{padding:28px;flex:1}

/* ── Cards ─────────────────────────────────────────────── */
.card{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:22px;box-shadow:0 2px 16px rgba(99,102,241,.06)}

/* ── Stat Cards ────────────────────────────────────────── */
.stats-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-bottom:24px}
.stat-card{display:block;color:inherit;text-decoration:none;cursor:pointer;background:#fff;border:1px solid var(--line);border-radius:16px;padding:20px 20px 16px;box-shadow:0 2px 16px rgba(99,102,241,.06);transition:transform .2s,box-shadow .2s;overflow:hidden;position:relative}
.stat-card:hover{transform:translateY(-2px);box-shadow:0 6px 24px rgba(99,102,241,.12)}
.stat-card:focus-visible{outline:2px solid var(--brand);outline-offset:3px}
.stat-icon{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;margin-bottom:14px}
.stat-icon svg{width:22px;height:22px}
.stat-num{font-size:32px;font-weight:800;color:var(--text);line-height:1;margin-bottom:4px}
.stat-label{font-size:12.5px;color:var(--muted);font-weight:500;margin-bottom:14px}
.stat-link{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:600;text-decoration:none;transition:gap .15s}
.stat-link:hover{gap:8px}
.stat-link svg{width:13px;height:13px}
.stat-wave{position:absolute;bottom:0;left:0;right:0;height:36px;opacity:.35}

/* ── Bottom Grid ───────────────────────────────────────── */
.bottom-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:0}

/* ── Quick Actions ─────────────────────────────────────── */
.section-title{display:flex;align-items:center;gap:8px;font-size:16px;font-weight:700;color:var(--text);margin-bottom:4px}
.section-title svg{width:20px;height:20px;color:var(--brand)}
.section-sub{font-size:12.5px;color:var(--muted);margin-bottom:18px}
.qa-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.qa-item{
  display:flex;align-items:center;gap:12px;
  padding:13px 14px;border-radius:12px;border:1px solid var(--line);
  background:#fafbff;text-decoration:none;color:var(--text);
  transition:all .18s;
}
.qa-item:hover{border-color:var(--brand);background:#f3f4ff;box-shadow:0 2px 10px rgba(99,102,241,.1)}
.qa-icon{width:36px;height:36px;border-radius:10px;display:grid;place-items:center;flex:0 0 36px}
.qa-icon svg{width:17px;height:17px}
.qa-text strong{display:block;font-size:12.5px;font-weight:600;margin-bottom:1px}
.qa-text span{font-size:11px;color:var(--muted)}
.qa-arrow{margin-left:auto;color:var(--muted);flex:0 0 auto}
.qa-arrow svg{width:14px;height:14px}

/* ── Activity ──────────────────────────────────────────── */
.activity-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.activity-viewall{font-size:12px;font-weight:600;color:var(--brand);text-decoration:none;display:flex;align-items:center;gap:4px}
.activity-viewall svg{width:12px;height:12px}
.activity-list{display:flex;flex-direction:column;gap:14px}
.activity-item{display:flex;align-items:flex-start;gap:12px}
.activity-dot{width:36px;height:36px;border-radius:10px;display:grid;place-items:center;flex:0 0 36px}
.activity-dot svg{width:17px;height:17px}
.activity-body strong{display:block;font-size:12.5px;font-weight:600;color:var(--text)}
.activity-body span{font-size:11.5px;color:var(--muted)}
.activity-time{font-size:11px;color:#94a3b8;margin-top:2px}

/* ── Shared Utilities ──────────────────────────────────── */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;background:linear-gradient(135deg,var(--brand),var(--brand2));color:#fff;border:0;border-radius:10px;padding:10px 18px;font-weight:600;font-size:13.5px;cursor:pointer;text-decoration:none;transition:all .2s;box-shadow:0 4px 12px rgba(99,102,241,.3)}
.btn:hover{box-shadow:0 6px 18px rgba(99,102,241,.4);transform:translateY(-1px)}
.btn--soft{background:#eff0ff;color:var(--brand);box-shadow:none}
.btn--soft:hover{background:#e3e4ff;box-shadow:none;transform:none}
.btn--danger{background:linear-gradient(135deg,#ef4444,#dc2626);box-shadow:0 4px 12px rgba(239,68,68,.25)}
.notice{background:#eff;color:#0a7c6e;padding:13px 16px;border-radius:10px;margin-bottom:20px;border:1px solid #c3f0ea;font-weight:500}

/* ── Tables ────────────────────────────────────────────── */
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:12px 14px;border-bottom:1px solid var(--line);vertical-align:middle}
th{color:var(--muted);font-size:10.5px;text-transform:uppercase;letter-spacing:.08em;font-weight:600;background:#fafbff}
.thumb{width:54px;height:42px;object-fit:cover;border-radius:8px;border:1px solid var(--line)}
.actions{display:flex;gap:7px}

/* ── Pagination ────────────────────────────────────────── */
.pager{display:flex;gap:8px;margin-top:18px}
.pager a,.pager span{padding:7px 11px;border:1px solid var(--line);border-radius:8px;background:#fff;text-decoration:none;color:var(--text);font-size:13px}
.pager a:hover{border-color:var(--brand);color:var(--brand)}

/* ── Form Elements ─────────────────────────────────────── */
.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
label{display:block;font-weight:600;font-size:13px;margin:0 0 7px;color:#374151}
input,textarea,select{width:100%;padding:10px 12px;border:1.5px solid #e2e8f0;border-radius:9px;box-sizing:border-box;background:#fff;font:inherit;font-size:13.5px;color:var(--text);transition:border-color .18s,box-shadow .18s;outline:none}
input:focus,textarea:focus,select:focus{border-color:var(--brand);box-shadow:0 0 0 3px rgba(99,102,241,.12)}
textarea{min-height:105px;resize:vertical}
.upload-progress{display:flex;align-items:center;gap:10px;margin:8px 0 12px;max-width:420px}
.upload-progress[hidden]{display:none}
.upload-progress__track{height:8px;flex:1;overflow:hidden;border-radius:999px;background:#e2e8f0}
.upload-progress__bar{width:0;height:100%;border-radius:inherit;background:linear-gradient(90deg,var(--brand),var(--brand2));transition:width .12s}
.upload-progress__percent{min-width:38px;color:#64748b;font-size:12px;text-align:right}

/* ── Toggle ────────────────────────────────────────────── */
.toggle-wrap{display:inline-flex;align-items:center;gap:12px;cursor:pointer;user-select:none;font-weight:400;padding:10px 0;margin:0}
.toggle-input{position:absolute;opacity:0;width:0;height:0;pointer-events:none}
.toggle-track{position:relative;width:48px;height:26px;border-radius:999px;background:#cbd5e1;transition:background .25s;flex:0 0 48px;border:1px solid #c0cad8}
.toggle-thumb{position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 4px #0002;transition:transform .25s}
.toggle-input:checked+.toggle-track{background:var(--brand);border-color:var(--brand)}
.toggle-input:checked+.toggle-track .toggle-thumb{transform:translateX(22px)}
.toggle-label-text{color:var(--muted);font-size:13px;font-weight:500}

/* ── Responsive ────────────────────────────────────────── */
@media(max-width:900px){
  .shell{grid-template-columns:1fr}
  .side{position:fixed;width:240px;z-index:200;transform:translateX(-100%)}
  .stats-grid{grid-template-columns:repeat(2,1fr)}
  .bottom-grid{grid-template-columns:1fr}
  .qa-grid{grid-template-columns:1fr}
  .page-body{padding:16px}
}
.admin-image-preview-trigger{cursor:zoom-in}
.admin-image-preview{position:fixed;inset:0;z-index:1000;display:grid;place-items:center;padding:24px;background:rgba(15,23,42,.88)}
.admin-image-preview[hidden]{display:none}
.admin-image-preview__panel{position:relative;display:grid;place-items:center;max-width:min(1100px,100%);max-height:100%;padding:12px;border-radius:14px;background:#fff;box-shadow:0 24px 80px #0006}
.admin-image-preview__image{display:block;max-width:min(1060px,calc(100vw - 72px));max-height:calc(100vh - 72px);object-fit:contain}
.admin-image-preview__close{position:absolute;top:18px;right:18px;z-index:1;width:42px;height:42px;border:1px solid #ffffff80;border-radius:50%;background:#0f172acc;color:#fff;font-size:26px;line-height:1;cursor:pointer}
@media(max-width:600px){.admin-image-preview{padding:12px}.admin-image-preview__panel{padding:8px}.admin-image-preview__image{max-width:calc(100vw - 40px);max-height:calc(100vh - 40px)}}
</style>
</head>
<body>
<div class="shell">

  <!-- ════════════ SIDEBAR ════════════ -->
  <aside class="side">
    <div class="side-brand">
      @if($adminLogoUrl)
        <img class="side-brand-icon side-brand-logo" src="{{ $adminLogoUrl }}" alt="Cars on Rent logo">
      @else
        <div class="side-brand-icon">CR</div>
      @endif
      <div class="side-brand-text">
        Cars on Rent CMS
        <span>Content Management</span>
      </div>
    </div>

    <nav>
      <div class="nav-group">Overview</div>

      <a href="{{ route('admin.dashboard') }}" class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        Dashboard
      </a>

      <div class="nav-group">Content</div>

      <a href="{{ route('admin.module.index','blog') }}" class="side-link {{ request()->routeIs('admin.module.index') && request()->route('module')==='blog' ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        Blog
      </a>

      <a href="{{ route('admin.module.index','media') }}" class="side-link {{ request()->routeIs('admin.module.index') && request()->route('module')==='media' ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        Media Library
      </a>

      <a href="{{ route('admin.module.index','fleet') }}" class="side-link {{ request()->routeIs('admin.module.index') && request()->route('module')==='fleet' ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13" rx="2"/><path d="M16 8h4l3 5v3h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        Fleet
      </a>

      <a href="{{ route('admin.module.index','packages') }}" class="side-link {{ request()->routeIs('admin.module.index') && request()->route('module')==='packages' ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16l-1.5 13h-13L4 7Z"/><path d="M9 7a3 3 0 0 1 6 0M8 11v.01M16 11v.01"/></svg>
        Packages
      </a>

      <a href="{{ route('admin.module.index','destinations') }}" class="side-link {{ request()->routeIs('admin.module.index') && request()->route('module')==='destinations' ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
        Destinations
      </a>

      <a href="{{ route('admin.module.index','services') }}" class="side-link {{ request()->routeIs('admin.module.index') && request()->route('module')==='services' ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
        Services
      </a>

      <a href="{{ route('admin.module.index','gallery') }}" class="side-link {{ request()->routeIs('admin.module.index') && request()->route('module')==='gallery' ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        Gallery
      </a>

      <a href="{{ route('admin.module.index','banners') }}" class="side-link {{ request()->routeIs('admin.module.index') && request()->route('module')==='banners' ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><line x1="12" y1="6" x2="12" y2="18"/></svg>
        Homepage Banners
      </a>

      <a href="{{ route('admin.module.index','testimonials') }}" class="side-link {{ request()->routeIs('admin.module.index') && request()->route('module')==='testimonials' ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
        Testimonials
      </a>

      <div class="nav-group">System</div>

      <a href="{{ route('admin.settings.edit') }}" class="side-link {{ request()->routeIs('admin.settings.edit') ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
        Website Settings
      </a>

      @if(auth()->user()->isAdmin())
      <a href="{{ route('admin.module.index','users') }}" class="side-link {{ request()->routeIs('admin.module.index') && request()->route('module')==='users' ? 'active' : '' }}">
        <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
        Users
      </a>
      @endif

      <form method="post" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="side-btn">
          <svg class="side-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          Logout
        </button>
      </form>
    </nav>

    <div class="side-bottom">
      <div class="side-promo">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <strong>Secure. Fast. Reliable.</strong>
        <p>Your CMS is protected and always up to date.</p>
      </div>
    </div>
  </aside>

  <!-- ════════════ MAIN ════════════ -->
  <main class="main">

    <!-- Top Header Bar -->
    <div class="topbar">
      <div class="topbar-left">
        <img class="topbar-avatar" src="{{ asset('user.png') }}" alt="User profile">
        <div>
          <div class="topbar-name">{{ auth()->user()->name }}</div>
          <div class="topbar-role">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
      </div>
      <div class="topbar-right">
        <div class="topbar-date">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          <div>
            <strong>{{ now()->format('d M Y') }}</strong>
            <div>{{ now()->format('l, g:i A') }}</div>
          </div>
        </div>
        <a class="btn" href="/" target="_blank">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          View Website
        </a>
      </div>
    </div>

    <!-- Page Content -->
    <div class="page-body">
      @if(session('status'))
        <div class="notice">{{ session('status') }}</div>
      @endif
      {{ $slot }}
    </div>

  </main>
</div>
<div class="admin-image-preview" id="adminImagePreview" role="dialog" aria-modal="true" aria-label="Image preview" hidden>
  <div class="admin-image-preview__panel">
    <button class="admin-image-preview__close" id="adminImagePreviewClose" type="button" aria-label="Close image preview">&times;</button>
    <img class="admin-image-preview__image" id="adminImagePreviewImage" alt="">
  </div>
</div>
<script>
(() => {
  const viewer = document.getElementById('adminImagePreview');
  const preview = document.getElementById('adminImagePreviewImage');
  const closeButton = document.getElementById('adminImagePreviewClose');
  let lastFocus = null;
  let previousOverflow = '';

  const open = (trigger) => {
    const src = trigger.getAttribute('src');
    if (!src) return;
    lastFocus = trigger;
    previousOverflow = document.body.style.overflow;
    preview.src = src;
    preview.alt = trigger.alt || trigger.getAttribute('aria-label') || 'Image preview';
    viewer.hidden = false;
    document.body.style.overflow = 'hidden';
    closeButton.focus();
  };

  const close = () => {
    viewer.hidden = true;
    preview.src = '';
    document.body.style.overflow = previousOverflow;
    lastFocus?.focus?.();
  };

  document.addEventListener('click', (event) => {
    const trigger = event.target instanceof Element ? event.target.closest('[data-admin-image-preview]') : null;
    if (trigger) {
      event.preventDefault();
      event.stopPropagation();
      open(trigger);
    } else if (event.target === viewer) {
      close();
    }
  });

  document.addEventListener('keydown', (event) => {
    if (!viewer.hidden && event.key === 'Escape') {
      close();
      return;
    }
    const trigger = event.target instanceof Element ? event.target.closest('[data-admin-image-preview]') : null;
    if (trigger && (event.key === 'Enter' || event.key === ' ')) {
      event.preventDefault();
      open(trigger);
    }
  });
  closeButton.addEventListener('click', close);
})();
</script>
<script>
async function uploadMediaForPicker(field, input) {
  const file = input.files[0];
  if (!file) return;

  const status = document.getElementById('upload-status-' + field);
  const button = document.getElementById('upload-button-' + field);
  const progress = document.getElementById('upload-progress-' + field);
  const progressBar = document.getElementById('upload-progress-bar-' + field);
  const progressPercent = document.getElementById('upload-progress-percent-' + field);
  const progressTrack = progress?.querySelector('[role="progressbar"]');
  const formData = new FormData();
  formData.append('upload', file);
  status.textContent = 'Uploading image...';
  button.disabled = true;
  if (progress) progress.hidden = false;
  if (progressBar) progressBar.style.width = '0%';
  if (progressPercent) progressPercent.textContent = '0%';
  if (progressTrack) progressTrack.setAttribute('aria-valuenow', '0');

  try {
    const result = await new Promise((resolve, reject) => {
      const request = new XMLHttpRequest();
      request.open('POST', input.dataset.uploadUrl);
      request.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
      request.setRequestHeader('Accept', 'application/json');
      request.upload.addEventListener('progress', event => {
        if (!event.lengthComputable) return;
        const percent = Math.round((event.loaded / event.total) * 100);
        if (progressBar) progressBar.style.width = percent + '%';
        if (progressPercent) progressPercent.textContent = percent + '%';
        if (progressTrack) progressTrack.setAttribute('aria-valuenow', String(percent));
      });
      request.addEventListener('load', () => {
        let response;
        try { response = JSON.parse(request.responseText); }
        catch (_) { reject(new Error('The server returned an invalid response.')); return; }
        if (request.status >= 200 && request.status < 300) resolve(response);
        else {
          const validationMessage = response.errors && response.errors.upload && response.errors.upload[0];
          reject(new Error(validationMessage || response.message || 'Image upload failed.'));
        }
      });
      request.addEventListener('error', () => reject(new Error('Image upload failed.')));
      request.send(formData);
    });

    const grid = document.getElementById('pgrid-' + field);
    const multipleGrid = grid.querySelector('.package-gallery-grid');
    if (multipleGrid) {
      const option = document.createElement('button');
      option.type = 'button';
      option.className = 'package-gallery-option';
      option.id = 'popt-' + field + '-' + result.id;
      option.dataset.mediaId = result.id;
      option.dataset.mediaUrl = result.url;
      option.dataset.mediaName = result.original_name;
      option.setAttribute('aria-pressed', 'false');
      option.setAttribute('aria-label', 'Toggle ' + result.original_name);

      const image = document.createElement('img');
      image.src = result.url;
      image.alt = '';
      const name = document.createElement('span');
      name.className = 'package-gallery-option__name';
      name.textContent = result.original_name;
      const check = document.createElement('span');
      check.className = 'package-gallery-option__check';
      check.hidden = true;
      check.textContent = '✓';
      option.append(image, name, check);
      option.addEventListener('click', () => toggleMultipleMedia(field, result.id));
      multipleGrid.appendChild(option);
      toggleMultipleMedia(field, result.id);
    } else {
      const option = document.createElement('div');
      option.id = 'popt-' + field + '-' + result.id;
      option.style.cssText = 'border:2px solid #e2e8f0;border-radius:10px;overflow:hidden;cursor:pointer;transition:border-color .15s;position:relative';
      const image = document.createElement('img');
      image.src = result.url;
      image.alt = result.original_name;
      image.style.cssText = 'width:100%;height:80px;object-fit:cover;display:block';
      const name = document.createElement('div');
      name.style.cssText = 'padding:3px 6px;font-size:10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#374151';
      name.textContent = result.original_name;
      option.append(image, name);
      option.addEventListener('click', () => pickMedia(field, result.id, result.url, result.original_name, result.mime_type));
      grid.firstElementChild.appendChild(option);
      pickMedia(field, result.id, result.url, result.original_name, result.mime_type);
    }

    status.textContent = 'Image uploaded and selected.';
    if (progressBar) progressBar.style.width = '100%';
    if (progressPercent) progressPercent.textContent = '100%';
    if (progressTrack) progressTrack.setAttribute('aria-valuenow', '100');
  } catch (error) {
    status.textContent = error.message;
  } finally {
    button.disabled = false;
    input.value = '';
  }
}
</script>
</body>
</html>
