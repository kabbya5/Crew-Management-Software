@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Operations / </div>
                <h1>Recruitment to rejoining</h1>
                <div class="muted"> crew, ID — CV contract ।</div>
            </div>
            <div class="actions">
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('crews.create'))
                <a href="{{ route('crews.create', ['admin_create' => 1]) }}" class="btn primary" onclick="editCrew()">+
                    Register crew</a>
                @endif
            </div>
        </div>
        <div class="notice warn"><b>Developer prototype / :</b> software visual workflow reference। Changes stay in
            this browser via localStorage; use JSON backup before moving files or clearing browser data.</div>
        <div class="grid four">
            <a href="{{ route('admin.crews.index') }}" class="kpi card">
                Registered crew
                <b>{{ $crews->count() }}</b>
                <small>Open
                    records →</small>
            </a>
            <a class="kpi card" href="{{ route('admin.application.joining.index') }}">
                Open applications
                <b>{{ $vacancy?->applications?->count() ?? 0 }}</b>
                <small>Open records →</small>
            </a>
            <a class="kpi card" href="{{ route('admin.crews.onboarded') }}">
                Onboard crew
                <b>{{ $onboard_counts }}</b>
                <small>Open records →</small>
            </a>
            <a href="{{ route('admin.crews.document.corrections') }}" class="kpi card" onclick="go('alerts')">Action
                required<b>{{ $document_corrections }}</b>
                <small>Openrecords→</small>
            </a>
        </div>

        <div class="grid">
            @php
                $enrolled = $cadet->enrollments()->where('status', 'enrolled')->count();

                $capacity = $cadet->capacity ?? 0;

                $remaining = max(0, $capacity - $enrolled);

                $percentage = $capacity > 0 ? min(100, ($enrolled / $capacity) * 100) : 0;
            @endphp
            <div class="card">

                <div class="eyebrow">
                    {{ $cadet->name }}
                </div>

                <h2>
                    {{ $cadet->capacity }} seats •
                    {{ $cadet->deck_seats }} Deck +
                    {{ $cadet->engine_seats }} Engine
                </h2>

                <p>
                    {{ $cadet->start_date ? \Carbon\Carbon::parse($cadet->start_date)->format('d M Y') : 'TBA' }}
                    -
                    {{ $cadet->end_date ? \Carbon\Carbon::parse($cadet->end_date)->format('d M Y') : 'TBA' }}
                    ·
                    BDT {{ number_format($cadet->package_amount) }} per cadet
                </p>

                <div class="progress">
                    <span style="width: {{ $percentage }}%"></span>
                </div>

                <p>
                    {{ $enrolled }} enrolled;
                    {{ $remaining }} seats remaining.
                </p>

                <a class="btn" href="{{ route('admin.cadet.program.active') }}">
                    Open cadet workspace
                </a>

            </div>
            <div class="card">
                <div class="eyebrow">Experienced seafarers</div>
                <h2>Officers · Engineers · Crew</h2><span class="badge good">No Service Charge</span>
                <p>Rank experience, vacancy matching, screening, approval and joining.</p>
                <a href="{{ route('admin.crews.experience.list') }}" class="btn">Open recruitment workspace</a>
            </div>
        </div>
        <div class="card">
            <h2>Next actions</h2>
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Next action / Crew</th>
                            <th>Owner / Office</th>
                            <th>Due / Priority</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Collect missing certificates<br>Demo Rahim</td>
                            <td>Demo recruiter<br>Bangladesh</td>
                            <td>2026-11-20 <br><span class="badge ">High</span></td>
                            <td><span class="badge ">Open</span></td>
                            <td><button onclick="editEntity('tasks','TASK-001')">Edit</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <h2>Connected lifecycle</h2>
            <div class="steps">
                <div class="step">1 · CV &amp; documents</div>
                <div class="step">2 · Vacancy / cadet batch</div>
                <div class="step">3 · Interview &amp; approval</div>
                <div class="step">4 · Sign-on &amp; contract</div>
                <div class="step">5 · Payroll &amp; sign-off</div>
                <div class="step">6 · Rejoining</div>
            </div>
        </div>
        <footer>MARITIME UNIFIED HRMS • Developer reference v2.0 • Local browser data only. No real login, cloud
            sharing, banking or file storage.</footer>
    </div>
@endsection
