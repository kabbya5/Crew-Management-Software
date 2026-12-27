@extends('layouts.app')
@section('content')
    <section class="mock-hero">
        <img class="mock-hero-art" src="{{ asset('hero.webp') }}" alt="">
    </section>

    <div class="mock-home">
        <section class="mock-roles" aria-label="Choose your registration type">
            <article class="mock-role rcrew">
                <div class="mock-role-inner">
                    <div class="mock-role-identity" style="color:#00775f"><svg class="mock-role-icon" viewBox="0 0 64 64"
                            fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="32" cy="24" r="11" fill="currentColor" stroke="none" opacity=".85">
                            </circle>
                            <path d="M18 18l5-8h18l5 8M19 18h26M16 54c0-12 8-18 16-18s16 6 16 18H16z" fill="currentColor"
                                stroke="none" opacity=".86"></path>
                            <path d="M28 38l4 8 4-8" stroke="#fff"></path>
                        </svg>
                        <h2>Seafarers &amp; Crew</h2>
                    </div>
                    <ul>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Create &amp; manage your maritime CV</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Apply for verified vacancies</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Track your application &amp; joining</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Manage certificates &amp; expiry alerts</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Access Seafarer Personal Dashboard</span></li>
                    </ul>
                </div>
                <a href="{{ route('register') }}" class="btn mock-cta">Register as a Seafarer
                    ›
                </a>
            </article>
            <article class="mock-role rowner">
                <div class="mock-role-inner">
                    <div class="mock-role-identity" style="color:#075394"><svg class="mock-role-icon" viewBox="0 0 64 64"
                            fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="32" cy="19" r="10" fill="currentColor" stroke="none"></circle>
                            <path d="M14 54c0-14 7-24 18-24s18 10 18 24" fill="currentColor" stroke="none"></path>
                            <path d="M23 34l9 11 9-11M30 43l2 11 2-11" stroke="#fff"></path>
                        </svg>
                        <h2>Ship Owners &amp; Principals</h2>
                    </div>
                    <ul>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Post crew vacancies</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Review authorized applicants</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Manage applications &amp; joining</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Track crew deployment &amp; status</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Access Shipowner Dashboard</span></li>
                    </ul>
                </div>
                <a href="{{ route('shipowner') }}" class="btn mock-cta blue">Register as a
                    Shipowner / Principal ›
                </a>
            </article>
            <article class="mock-role ragency">
                <div class="mock-role-inner">
                    <div class="mock-role-identity" style="color:#a47c00"><svg class="mock-role-icon" viewBox="0 0 64 64"
                            fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="20" cy="22" r="9" fill="currentColor" stroke="none"></circle>
                            <circle cx="44" cy="22" r="9" fill="currentColor" stroke="none"></circle>
                            <circle cx="32" cy="17" r="10" fill="currentColor" stroke="none"></circle>
                            <path d="M4 50c0-10 7-17 16-17s16 7 16 17H4zm24 0c0-10 7-17 16-17s16 7 16 17H28z"
                                fill="currentColor" stroke="none"></path>
                            <path d="M14 54c0-15 7-24 18-24s18 9 18 24z" fill="currentColor" stroke="none"></path>
                        </svg>
                        <h2>Manning &amp; Agency </h2>
                    </div>
                    <ul>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Post &amp; manage multiple vacancies</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Maintain own agency crew pool</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Submit crew to shipowners</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Track recruitment &amp; contract cycle</span></li>
                        <li><svg viewBox="0 0 18 18" aria-hidden="true">
                                <path d="M2 9l5 5L16 4"></path>
                            </svg><span>Access Crew Management Dashboard</span></li>
                    </ul>
                </div>
                <a href="{{route('agency.create')}}" class="btn mock-cta gold">Register as a
                    Manning Agency ›
                </a>
            </article>
        </section>
        <div class="mock-feature"><span class="mock-feature-item"><svg class="" viewBox="0 0 64 64"
                    fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M32 4l23 9v18c0 14-10 24-23 29C19 55 9 45 9 31V13z"></path>
                    <path d="M20 32l8 8 17-19"></path>
                </svg><span>Verified Employers</span></span><span class="mock-feature-item"><svg class=""
                    viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 4h23l11 12v43H16zM39 4v13h11M23 28h19M23 37h19M23 46h13"></path>
                </svg><span>Maritime CV Builder</span></span><span class="mock-feature-item"><svg class=""
                    viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 45h36c-5-6-6-12-6-20a12 12 0 0 0-24 0c0 8-1 14-6 20zM26 51a6 6 0 0 0 12 0"></path>
                </svg><span>Certificate Alerts</span></span><span class="mock-feature-item"><svg class=""
                    viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M51 22A21 21 0 0 0 13 17M13 17V6M13 17h12M13 42a21 21 0 0 0 38 5M51 47v11M51 47H39"></path>
                </svg><span>Career Lifecycle</span></span><span class="mock-feature-item"><svg class=""
                    viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <rect x="7" y="9" width="50" height="36" rx="3"></rect>
                    <path d="M26 45v10M38 45v10M17 55h30"></path>
                </svg><span>Seafarer Personal Dashboard</span></span></div>
        <section class="mock-why">
            <h2>Why Use Maritime HRMS?</h2>
            <div class="mock-benefits">
                <div class="mock-benefit"><svg class="" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                        stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="32" cy="32" r="25"></circle>
                        <path d="M18 32l10 10 19-22"></path>
                    </svg><span>Single platform for all maritime stakeholders</span></div>
                <div class="mock-benefit"><svg class="" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                        stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="32" cy="32" r="25"></circle>
                        <path d="M18 32l10 10 19-22"></path>
                    </svg><span>Verified employers and genuine vacancies</span></div>
                <div class="mock-benefit"><svg class="" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                        stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="32" cy="32" r="25"></circle>
                        <path d="M18 32l10 10 19-22"></path>
                    </svg><span>Professional CV &amp; profile management</span></div>
                <div class="mock-benefit"><svg class="" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                        stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="32" cy="32" r="25"></circle>
                        <path d="M18 32l10 10 19-22"></path>
                    </svg><span>Certificate expiry alerts &amp; reminders</span></div>
                <div class="mock-benefit"><svg class="" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                        stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="32" cy="32" r="25"></circle>
                        <path d="M18 32l10 10 19-22"></path>
                    </svg><span>End-to-end career lifecycle tracking</span></div>
                <div class="mock-benefit"><svg class="" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                        stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="32" cy="32" r="25"></circle>
                        <path d="M18 32l10 10 19-22"></path>
                    </svg><span>Faster, transparent and reliable recruitment</span></div>
            </div>
        </section>
        <section class="mock-vacancies">
            <div class="mock-vac-head">
                <h2><svg class="mock-title-anchor" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                        stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M32 18v39M24 19h16M13 37H4c1 16 12 24 28 24s27-8 28-24h-9M32 5a6 6 0 1 0 0 12 6 6 0 0 0 0-12">
                        </path>
                    </svg> Open Vacancies
                </h2>
                <a href="{{ route('vacancies') }}" class="btn">⌕ Browse
                    Vacancies
                </a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Rank / Position</th>
                            <th>Vessel Name</th>
                            <th>IMO Number</th>
                            <th>Vessel Type</th>
                            <th>Company</th>
                            <th>Contract</th>
                            <th>Deadline</th>
                            <th>Apply</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($vacancies as $vacancy)
                            @php
                                $crewId = auth()->check() ? auth()->user()->crew?->id : null;

                                $alreadyApplied = $crewId
                                    ? $vacancy->applications->contains('crew_id', $crewId)
                                    : false;
                            @endphp
                            <tr>
                                <td><b>{{ $vacancy->rank->name }}</b></td>
                                <td>{{ $vacancy->vessel->name }}</td>
                                <td>{{ $vacancy->vessel->imo_number }}</td>
                                <td>{{ $vacancy->vessel->vessel_type }}</td>
                                <td>{{ $vacancy->client }}</td>
                                <td>{{ $vacancy->contract_months }}</td>
                                <td>{{ $vacancy->deadline?->format('Y-m-d') ?? 'Not specified' }}</td>
                                <td>
                                    @if ($alreadyApplied)
                                        <button class="btn ghost small" disabled
                                            style="opacity: .5; cursor: not-allowed;">
                                            Already Applied
                                        </button>
                                    @else
                                        <a class="btn ghost small"
                                            href="{{ route('vacancy.apply', $vacancy->id) }}">Apply Now </a>
                                    @endif

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
