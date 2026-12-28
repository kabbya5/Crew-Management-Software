@extends('layouts.app')
@section('content')
<main class="public-home">
  <section class="hero" aria-labelledby="hero-title">
    <div class="hero-inner">
      <div class="hero-copy">
        <h1 id="hero-title">One Platform Connecting Crew, Shipowners &amp; Manning Agencies</h1>
        <p>Recruit &bull; Deploy &bull; Manage &bull; Track<br>The Complete Crew Lifecycle — in One Place.</p>
      </div>
      <div class="hero-visual" role="group" aria-label="One platform connecting crew, shipowners and manning agencies">
        <svg class="hero-connections" viewBox="0 0 820 290" preserveAspectRatio="none" aria-hidden="true"><path d="M155 153 Q405 80 630 159"/><path d="M398 70 Q410 130 405 194"/><path d="M154 153 Q290 210 405 199"/><path d="M638 153 Q514 211 405 199"/></svg>
        <div class="hero-person hero-person--crew"><img src="{{ asset('asset/images/portrait-seafarer.webp') }}" width="132" height="126" alt="Seafarer"><span>Seafarers &amp; Crew</span></div>
        <div class="hero-person hero-person--owner"><img src="{{ asset('asset/images/portrait-shipowner.webp') }}" width="122" height="118" alt="Shipowner representative"><span>Shipowners &amp; Principals</span></div>
        <div class="hero-person hero-person--agency"><img src="{{ asset('asset/images/portrait-agency.webp') }}" width="132" height="126" alt="Crew management professionals"><span>Manning Agencies</span></div>
        <div class="hero-hub"><img src="{{ asset('asset/images/maritime-partnership-logo.webp') }}" width="100" height="52" alt=""><strong>Maritime <em>HRMS</em></strong></div>
      </div>
    </div>
  </section>
  <div class="home-container">
    <section class="roles" aria-label="Registration options">
      <article class="role role--crew">
        <div class="role-upper">
          <div class="role-name">
            <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><circle cx="32" cy="21" r="10" fill="currentColor" stroke="none" opacity=".9"/><path d="M15 55q0-21 17-21t17 21H15z" fill="currentColor" stroke="none"/><path d="M19 15l5-7h16l5 7H19" stroke="currentColor"/></svg>
            <h2>Seafarers &amp; Crew</h2>
          </div>
          <ul><li>Create &amp; manage your maritime CV</li><li>Apply for verified vacancies</li><li>Track your application &amp; joining</li><li>Manage certificates &amp; expiry alerts</li><li>Access Seafarer Personal Dashboard</li></ul>
        </div>
        <a class="role-action" href="{{ route('register') }}">Register as a Seafarer &nbsp;›</a>
      </article>
      <article class="role role--owner">
        <div class="role-upper">
          <div class="role-name"><svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><circle cx="32" cy="18" r="10" fill="currentColor" stroke="none"/><path d="M12 54q0-25 20-25t20 25H12z" fill="currentColor" stroke="none"/><path d="M25 35l7 12 7-12" stroke="#fff"/></svg><h2>Shipowners &amp; Principals</h2></div>
          <ul><li>Post crew vacancies</li><li>Review authorized applicants</li><li>Manage applications &amp; joining</li><li>Track crew deployment &amp; status</li><li>Access Shipowner Personal Dashboard</li></ul>
        </div>
        <a class="role-action" href="{{ route('shipowner') }}">Register as a Shipowner / Principal &nbsp;›</a>
      </article>
      <article class="role role--agency">
        <div class="role-upper">
          <div class="role-name"><svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><circle cx="20" cy="23" r="9" fill="currentColor" stroke="none"/><circle cx="44" cy="23" r="9" fill="currentColor" stroke="none"/><circle cx="32" cy="16" r="10" fill="currentColor" stroke="none"/><path d="M3 53c0-12 7-19 17-19s17 7 17 19H3zm25 0c0-12 6-19 16-19s17 7 17 19H28z" fill="currentColor" stroke="none"/></svg><h2>Manning &amp; Crew Management Agencies</h2></div>
          <ul><li>Post &amp; manage multiple vacancies</li><li>Maintain your own private crew pool</li><li>Submit crew to shipowners</li><li>Track recruitment &amp; contract cycle</li><li>Access Agency Personal Dashboard</li></ul>
        </div>
        <a class="role-action" href="{{ route('agency.create') }}">Register as a Manning Agency &nbsp;›</a>
      </article>
    </section>
    <div class="features" aria-label="Platform features">
      @foreach([['Verified Employers','check-circle'],['Maritime CV Builder','document'],['Certificate Alerts','bell'],['Career Lifecycle','cycle'],['Seafarer Personal Dashboard','screen']] as [$label,$symbol])
        <div class="feature">
          @if($symbol==='check-circle')<svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><path d="M16 2 29 8v9c0 7-5 11-13 14C8 28 3 24 3 17V8L16 2z"/><path d="m9 16 5 5 9-11"/></svg>
          @elseif($symbol==='document')<svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M7 2h13l6 7v21H7zM19 2v8h7M11 16h11M11 21h11"/></svg>
          @elseif($symbol==='bell')<svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M7 23h18c-4-5-4-8-4-13a6 6 0 0 0-12 0c0 5 0 8-4 13h2M12 27q4 6 8 0"/></svg>
          @elseif($symbol==='cycle')<svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M27 13a11 11 0 0 0-19-6L5 10M5 3v7h7M5 19a11 11 0 0 0 19 6l3-3M27 29v-7h-7"/></svg>
          @else<svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><rect x="3" y="3" width="26" height="20" rx="2"/><path d="M11 29h10M16 23v6"/></svg>@endif
          <span>{{ $label }}</span>
        </div>
      @endforeach
    </div>
    <section class="why" aria-labelledby="why-title"><h2 id="why-title">Why Use Maritime HRMS?</h2>
      <div class="benefits">
        @foreach(['Single platform for all maritime stakeholders','Verified employers and genuine vacancies','Professional CV & profile management','Certificate expiry alerts & reminders','End-to-end career lifecycle tracking','Faster, transparent and reliable recruitment'] as $benefit)
          <div class="benefit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m6 12 4 4 8-8"/></svg><span>{{ $benefit }}</span></div>
        @endforeach
      </div>
    </section>
    <section id="vacancies" class="open-vacancies" aria-labelledby="vacancy-title">
      <div class="section-heading"><h2 id="vacancy-title"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M16 9v20M10 14h12M3 19a13 13 0 0 0 26 0M16 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/></svg> Open Vacancies</h2><a href="{{ route('vacancies') }}" class="browse-btn">⌕ &nbsp; Browse Vacancies</a></div>
      @php
        // Backend supplies only approved, unexpired, available vacancies.
        $visibleVacancies = collect($vacancies->items())->filter(fn($v) => $v->status === 'Open' && $v->remaining_slots > 0 && (!$v->deadline || $v->deadline->isToday() || $v->deadline->isFuture()));
      @endphp
      <div class="vacancy-table-wrap"><table><thead><tr><th>Rank / Position</th><th>Vessel Name</th><th>IMO Number</th><th>Vessel Type</th><th>Company</th><th>Contract</th><th>Deadline</th><th>Apply</th></tr></thead><tbody>
        @forelse($visibleVacancies as $vacancy)
          <tr><td class="rank">{{ $vacancy->rank?->name ?? 'Not specified' }}</td><td>{{ $vacancy->vessel?->name ?? 'Pending' }}</td><td>{{ $vacancy->vessel?->imo_number ?? '—' }}</td><td>{{ $vacancy->vessel?->vessel_type ?? '—' }}</td><td>{{ $vacancy->client ?? 'Verified principal' }}</td><td>{{ $vacancy->contract_months ? $vacancy->contract_months.' months' : 'TBC' }}</td><td>{{ $vacancy->deadline?->format('d M Y') ?? 'Open' }}</td><td><a class="apply-link" href="{{ route('public.vacancy.show', $vacancy->id) }}">Apply Now</a></td></tr>
        @empty<tr><td colspan="8" class="empty-state">No verified open vacancies are available on this page. Use Browse Vacancies for more opportunities.</td></tr>@endforelse
      </tbody></table></div>
      <div class="vacancy-cards">
      @forelse($visibleVacancies as $vacancy)
        <article class="vacancy-card"><h3>{{ $vacancy->rank?->name ?? 'Maritime position' }}</h3><dl>
          <dt>Vessel</dt><dd>{{ $vacancy->vessel?->name ?? 'Pending' }}</dd><dt>IMO</dt><dd>{{ $vacancy->vessel?->imo_number ?? '—' }}</dd><dt>Vessel Type</dt><dd>{{ $vacancy->vessel?->vessel_type ?? '—' }}</dd><dt>Company</dt><dd>{{ $vacancy->client ?? 'Principal' }}</dd><dt>Contract</dt><dd>{{ $vacancy->contract_months ? $vacancy->contract_months.' months' : 'TBC' }}</dd><dt>Deadline</dt><dd>{{ $vacancy->deadline?->format('d M Y') ?? 'Open' }}</dd></dl><a class="apply-link" href="{{ route('public.vacancy.show', $vacancy->id) }}">Apply Now</a></article>
      @empty<div class="empty-state">No open vacancies shown. Browse all opportunities.</div>@endforelse
      </div>
    </section>
    <div class="info-sections">
      <article id="about"><h2>About Maritime HRMS</h2><p>Maritime HRMS is a unified digital workspace designed to connect maritime professionals, shipowners and licensed recruitment agencies. The platform focuses on CV management, verified vacancies, application coordination, seafarer documents and the full crew lifecycle from recruitment to rejoining.</p><p>Access to private crew records is controlled by organization and permission. Agency records are not visible to other agencies; shipowners have no general crew-database access by default.</p></article>
      <article id="contact"><h2>Contact &amp; Global Support</h2><p>Support coverage: UAE • China • Bangladesh • Worldwide</p><p>Send a message to our support team. Official email and telephone will be published after verification.</p><form class="contact-form" action="{{ route('contact.send') }}" method="POST">@csrf<input type="text" name="name" autocomplete="name" placeholder="Your name" aria-label="Name" required><input type="email" name="email" autocomplete="email" placeholder="Email address" aria-label="Email" required><textarea name="message" placeholder="Your message" aria-label="Message" required></textarea><button type="submit">Send Message</button>@if(session('success'))<p class="contact-feedback" role="status">{{ session('success') }}</p>@endif @if($errors->any())<p class="contact-feedback" role="alert">Please correct the form fields and try again.</p>@endif</form></article>
    </div>
  </div>
</main>
@endsection
