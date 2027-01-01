@extends('layouts.tenant')
@section('title', ucfirst(auth()->user()->role) . ' Dashboard | Maritime HRMS')
@section('workspace-title', ucfirst(auth()->user()->role) . ' Dashboard')
@section('content')
    <div class="tenant-page-heading">
        <div>
            <div class="tenant-eyebrow">{{ strtoupper(auth()->user()->role) }} WORKSPACE</div>
            <h1>{{ $tenantName }}</h1>
            <p>Verified account status:
                {{ ucfirst($tenant->type === 'agency' ? $tenant->organization->status : $tenant->organization->approval_status) }}
            </p>
        </div><a class="tenant-button" href="{{ route('agency.profile') }}">Edit Company Profile</a>
    </div>
    @if ($tenant->isApproved())
        <div class="tenant-metrics">
            <x-frontend.metric-card label="My Vacancies" :value="$stats['vacancies']" icon="▤" />
            <x-frontend.metric-card label="Open Vacancies" :value="$stats['openVacancies']" icon="⚓" tone="blue" />
            <x-frontend.metric-card label="Applications" :value="$stats['applications']" icon="☑" tone="gold" />
            @if ($tenant->type === 'agency')
                <x-frontend.metric-card label="My Agency Crew" :value="$stats['ownCrew']" icon="♙" tone="blue" />
            @else
                <x-frontend.metric-card label="My Vessels" :value="$stats['vessels']" icon="◈" tone="blue" />
            @endif
        </div>
        <div class="tenant-grid tenant-chart-grid">
            <x-frontend.panel title="Recruitment Pipeline" subtitle="Live application counts by current status">
                @php($maxStatus = max(1, (int) $statusChart->max('total')))
                @forelse($statusChart as $item)
                    <div class="tenant-chart-row"><span>{{ ucwords(str_replace('_', ' ', $item->status)) }}</span>
                        <div class="tenant-chart-track">
                            <div style="width:{{ round((100 * $item->total) / $maxStatus) }}%"></div>
                        </div>
                        <strong>{{ $item->total }}</strong>
                    </div>
                @empty<p>No applications recorded.</p>
                @endforelse
            </x-frontend.panel>
            <x-frontend.panel title="Six-Month Activity"
                subtitle="{{ $tenantRole === 'agency' ? 'New agency crew registrations' : 'New company vacancies' }}">
                @php($maxTrend = max(1, (int) $registrationTrend->max('total')))
                <div class="tenant-chart-columns">
                    @foreach ($registrationTrend as $item)
                        <div class="tenant-chart-column"><strong>{{ $item->total }}</strong>
                            <div class="tenant-chart-columnbar"
                                style="height:{{ max(3, round((100 * $item->total) / $maxTrend)) }}%"></div>
                            <small>{{ $item->label }}</small>
                        </div>
                    @endforeach
                </div>
            </x-frontend.panel>
        </div>
        <div class="tenant-grid">
            <x-frontend.panel title="My Latest Vacancies" subtitle="Only vacancies owned by your company">
                <div class="tenant-table-scroll">
                    <table class="tenant-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Rank</th>
                                <th>Vessel</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vacancies as $v)
                                <tr>
                                    <td>{{ $v->vacancy_code }}</td>
                                    <td>{{ $v->rank?->name }}</td>
                                    <td>{{ $v->vessel?->name ?? $v->vessel }}</td>
                                    <td><x-frontend.status-pill :status="$v->status" /></td>
                                </tr>
                            @empty<tr>
                                    <td colspan="4">No vacancies have been created yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <a class="tenant-button" href="{{ route('agency.vacancies.index') }}">Manage Vacancies</a>
            </x-frontend.panel>
            <x-frontend.panel title="Recent Applications" subtitle="Authorized applications only">
                <div class="tenant-table-scroll">
                    <table class="tenant-table">
                        <thead>
                            <tr>
                                <th>Application</th>
                                <th>Rank</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($applications as $a)
                                <tr>
                                    <td>#{{ $a->id }}</td>
                                    <td>{{ $a->vacancy?->rank?->name }}</td>
                                    <td>{{ $a->status }}</td>
                                </tr>
                            @empty<tr>
                                    <td colspan="3">No applications at present.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <a class="tenant-button" href="{{ route('agency.applications.index') }}">View Applications</a>
            </x-frontend.panel>
        </div>
        @if ($tenant->type === 'agency')
            <x-frontend.panel title="Private Agency Crew Pool"
                subtitle="Other agencies' crew and direct platform crew are excluded">
                <div class="tenant-table-scroll">
                    <table class="tenant-table">
                        <thead>
                            <tr>
                                <th>Crew ID</th>
                                <th>Name</th>
                                <th>Rank</th>
                                <th>Nationality</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($crews as $c)
                                <tr>
                                    <td>{{ $c->crew_id }}</td>
                                    <td>{{ $c->full_name }}</td>
                                    <td>{{ $c->rank?->name }}</td>
                                    <td>{{ $c->nationality }}</td>
                                </tr>
                            @empty<tr>
                                    <td colspan="4">No crew registered under your agency.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div><a class="tenant-button" href="{{ route('agency.crews.index') }}">Open My Crew Pool</a>
            </x-frontend.panel>
        @endif
    @else
        <x-frontend.panel title="Registration Review"
            subtitle="Your account is not yet authorized for recruitment or payroll">
            <p>Complete the company profile and upload licence or registration documents. Super Admin will review your
                submission. You can return to this dashboard to check the current status.</p>
            <a class="tenant-button tenant-button--primary" href="{{ route('agency.profile') }}">Complete
                Verification</a>
        </x-frontend.panel>
    @endif
@endsection
