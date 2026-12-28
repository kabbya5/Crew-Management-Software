@extends('layouts.app')

@section('content')
    <main id="app">
        <div class="wrap">

            <div class="dash-head">
                <a class="btn ghost small" href="/">
                    ← Home
                </a>

                <h1 style="color:var(--navy);margin:10px 0 3px">
                    Open Vacancies
                </h1>
            </div>

            <div class="card form-panel">

                {{-- Search --}}
                <form method="GET" action="{{ url()->current() }}">
                    <div class="formgrid">
                        <div>
                            <label>
                                Search Vessel, Company, IMO

                                <input type="text" name="search" value="{{ $search }}"
                                    placeholder="e.g. Oiler, Bulk Carrier, 9000015">
                            </label>
                        </div>

                        <div>
                            <label>
                                Select Rank

                                <select name="rank_id" id="rank_id">
                                    @if (auth()->check() && auth()->user()->crew)
                                        <option value="{{ auth()->user()->crew->rank_id }}" selected>
                                            {{ auth()->user()->crew->rank?->name ?? 'N/A' }}
                                        </option>
                                    @else
                                        <option value="">Select Rank</option>

                                        @foreach ($ranks as $rank)
                                            <option value="{{ $rank->id }}"
                                                {{ old('rank_id', request('rank_id')) == $rank->id ? 'selected' : '' }}>
                                                {{ $rank->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </label>
                        </div>


                        <div class="actions">
                            <button type="submit" class="btn">
                                Search
                            </button>

                            <a href="{{ url()->current() }}" class="btn ghost">
                                Clear
                            </a>
                        </div>
                    </div>
                </form>

                {{-- Vacancy Table --}}
                <div class="table-wrap" style="margin-top:15px">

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

                            @forelse($vacancies as $vacancy)
                                @php
                                    $crewId = auth()->check() ? auth()->user()->crew?->id : null;

                                    $alreadyApplied = $crewId
                                        ? $vacancy->applications->contains('crew_id', $crewId)
                                        : false;
                                @endphp
                                <tr>
                                    <td>
                                        <b>{{ $vacancy->rank?->name ?? 'N/A' }}</b>

                                        @if ($vacancy->is_pinned)
                                            <br>
                                            <small style="color:#d97706">
                                                ★ Featured
                                            </small>
                                        @endif

                                        <br>
                                        <small>{{ $vacancy->vacancy_code }}</small>
                                    </td>

                                    <td>
                                        {{ $vacancy->vessel?->name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $vacancy->vessel?->imo_number ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $vacancy->vessel?->vessel_type ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $vacancy->client ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $vacancy->contract_months ?? 'N/A' }}
                                        Months
                                    </td>

                                    <td>
                                        @if ($vacancy->deadline)
                                            {{ \Carbon\Carbon::parse($vacancy->deadline)->format('Y-m-d') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>

                                    <td>
                                        @if ($alreadyApplied)
                                            <button class="btn ghost small" disabled
                                                style="opacity: .5; cursor: not-allowed;">
                                                Already Applied
                                            </button>
                                        @elseif (auth()->check() && auth()->user()->crew?->profile_completion >= 95)
                                            <a class="btn ghost small" href="{{ route('vacancy.apply', $vacancy->id) }}">
                                                Apply Now
                                            </a>
                                        @else
                                            <a href="{{ route('crews.create') }}" class="btn ghost small"
                                                title="Complete your profile to at least 95%">
                                                Complete Profile (95%)
                                            </a>
                                        @endif
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8" style="text-align:center;padding:25px">
                                        No vacancies found.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($vacancies->hasPages())
                    <div style="margin-top:20px">
                        {{ $vacancies->links() }}
                    </div>
                @endif

                <div style="margin-top:10px">
                    <small class="muted">
                        Showing {{ $vacancies->firstItem() ?? 0 }}
                        - {{ $vacancies->lastItem() ?? 0 }}
                        of {{ $vacancies->total() }} vacancies
                    </small>
                </div>

            </div>
        </div>
    </main>
@endsection
