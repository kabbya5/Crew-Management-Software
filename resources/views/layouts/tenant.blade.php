<!doctype html>
<html lang="en">
<head>
 <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>@yield('title', 'Maritime HRMS · Organization Workspace')</title>
 <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
 <link rel="stylesheet" href="{{ asset('asset/css/main.css') }}">
 <link rel="stylesheet" href="{{ asset('asset/css/header.css') }}">
 @stack('styles')
</head>
<body class="tenant-shell">
 <div class="tenant-app">
  <aside class="tenant-sidebar" id="tenant-sidebar">
   <a class="tenant-brand" href="{{ route($tenant->type.'.dashboard') }}"><img src="{{ asset('asset/images/maritime-partnership-logo.webp') }}" width="84" alt="Maritime HRMS logo"><span><strong>Maritime HRMS</strong><small>{{ ucfirst($tenant->type) }} Workspace</small></span></a>
   <p class="tenant-side-heading">WORKSPACE</p>
   <nav aria-label="Organization workspace">
    <a href="{{ route($tenant->type.'.dashboard') }}">◫ &nbsp; Overview</a>
    <a href="{{ route($tenant->type.'.profile') }}">▣ &nbsp; Company Profile</a>
    @if($tenant->isApproved())
     @if($tenant->type === 'shipowner')
      <a href="{{ route('shipowner.vessels.index') }}">⚓ &nbsp; My Vessels</a>
      <a href="{{ route('shipowner.crew-grants.index') }}">♙ &nbsp; Approved Crew Access</a>
     @elseif($tenant->permits('crew.view'))
      <a href="{{ route('agency.crews.index') }}">♙ &nbsp; My Agency Crew Pool</a>
     @endif
     @if($tenant->permits('vacancies.view'))<a href="{{ route($tenant->type.'.vacancies.index') }}">▤ &nbsp; Vacancies</a>@endif
     @if($tenant->permits('applications.view'))<a href="{{ route($tenant->type.'.applications.index') }}">☑ &nbsp; Applications &amp; Matching</a>@endif
     @if($tenant->permits('contracts.view'))<a href="{{ route($tenant->type.'.contracts.index') }}">◈ &nbsp; Onboard &amp; Rejoining</a>@endif
     @if($tenant->permits('payroll.view'))<a href="{{ route($tenant->type.'.payroll.index') }}">＄ &nbsp; Payroll &amp; Dispatch</a>@endif
     @if($tenant->permits('reports.view'))<a href="{{ route($tenant->type.'.reports.index') }}">▥ &nbsp; Reports &amp; Alerts</a>@endif
     @if($tenant->permits('users.view'))<a href="{{ route($tenant->type.'.team.index') }}">♧ &nbsp; Users &amp; Roles</a>@endif
    @endif
    <a href="{{ route('tenant.invitations') }}">✉ &nbsp; My Invitations</a>
   </nav>
   <div class="tenant-side-note">Data belongs to {{ $tenantName }}.<br>All queries and downloads are organization-scoped.</div>
  </aside>
  <div class="tenant-workspace">
   <header class="tenant-topbar">
    <div class="tenant-topbar-title"><button class="tenant-menu-btn" type="button" aria-controls="tenant-sidebar" aria-expanded="false" id="tenant-menu">☰</button><div><strong>@yield('workspace-title', 'Organization Dashboard')</strong><small>Global Maritime Crew &amp; Recruitment Platform</small></div></div>
    <div class="tenant-topbar-side"><span class="tenant-identity">{{ $tenantName }}</span><span class="tenant-avatar" aria-hidden="true">{{ strtoupper(substr($tenantName,0,1)) }}</span>
     <form method="post" action="{{ route('logout') }}">@csrf<button class="tenant-button" type="submit">Log out</button></form></div>
   </header>
   <main class="tenant-main" id="overview">
    @if(!$tenant->isApproved())<div class="tenant-preview-note"><strong>Company verification pending:</strong> Your profile and registration documents can be completed. Recruitment and financial features remain locked until Super Admin approval.</div>@endif
    @if(session('success'))<div class="tenant-alert" role="status">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="tenant-preview-note" role="alert">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="tenant-preview-note" role="alert"><strong>Check your entry:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
   </main>
  </div>
 </div>
 <script>
  (()=>{const btn=document.getElementById('tenant-menu');
    btn?.addEventListener('click',()=>{const open=document.body.classList.toggle('tenant-sidebar-open');btn.setAttribute('aria-expanded',String(open));});
    document.querySelectorAll('.tenant-sidebar a').forEach(a=>a.addEventListener('click',()=>document.body.classList.remove('tenant-sidebar-open')));
  })();
 </script>
 @stack('scripts')
</body></html>
