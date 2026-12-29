@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Active crew</div>
                <h1>Onboard &amp; contracts</h1>
                <div class="muted">Created through approved applications and actual sign-on; no duplicate crew records.
                </div>
            </div>
            <div class="actions"></div>
        </div>
        <div class="card">
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Crew / Contract</th>
                            <th>Vessel / Rank</th>
                            <th>Sign-on / End</th>
                            <th>Salary / Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $application)
                            <tr>
                                {{-- Crew --}}
                                <td>
                                    <b>{{ $application->crew->full_name }}</b>
                                    <br>
                                    <small>
                                        {{ $application->crew->crew_id }}
                                    </small>
                                    <br>
                                    <small>
                                        {{ $application->crew->mobile }}
                                    </small>
                                </td>

                                {{-- Vacancy --}}
                                <td>
                                    @if ($application->vacancy)
                                 
                                        <small>
                                            {{ $application->vacancy->rank->name ?? 'N/A' }}
                                        </small>
                                        <br>
                                        <small>
                                            {{ $application->vacancy->vessel->name }}
                                        </small>
                                    @else
                                        <span class="muted">No vacancy assigned</span>
                                    @endif
                                </td>

                                <td>
                                    <strong>
                                        {{ $application->expected_joining
                                            ? \Carbon\Carbon::parse($application->expected_joining)->format('d M Y')
                                            : 'N/A' }}
                                    </strong>
                                </td>

                                <td>
                                    <strong>
                                        {{ number_format($application->salary ?? 0, 2) }}
                                        {{ $application->currency ?? 'USD' }}
                                    </strong>

                                    <br>

                                    <small class="status {{ strtolower($application->status) }}">
                                        {{ ucfirst($application->status) }}
                                    </small>
                                </td>
                                <td>
                                    <a href="{{route('admin.crews.status.update',[$application->crew->id, 'status' => 'available', 'application_id' => $application->id])}}" class="btn primary"> Sign-off </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty">
                                    No records / কোনো তথ্য নেই
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <footer>MARITIME UNIFIED HRMS • Developer reference v1.0 • Local browser data only. No real login, cloud sharing,
            banking or file storage.</footer>
    </div>
@endsection
