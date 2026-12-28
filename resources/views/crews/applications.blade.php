@extends('layouts.app')

@section('content')
    <div id="page">
        @include('_dashboard_header', ['active_class' => 'application'])

        <div class="card">
            <div class="head">
                <div>
                    <h2>My Applications</h2>
                    <p>Track your interview, approval, visa and joining progress.</p>
                </div>
            </div>

            <div class="tablewrap">
                <table>
                    <colgroup>
                        <col style="width:4%">
                        <col style="width:16%">
                        <col style="width:11%">
                        <col style="width:11%">
                        <col style="width:12%">
                        <col style="width:11%">
                        <col style="width:11%">
                        <col style="width:9%">
                        <col style="width:14%">
                    </colgroup>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Vacancy</th>
                            <th> Vessel </th>
                            <th>Interview</th>
                            <th>Principal Approval</th>
                            <th>Visa</th>
                            <th>Travel</th>
                            <th>Contract</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($applications as $application)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>
                                        {{ $application->vacancy->rank->name ?? 'N/A' }}
                                    </strong>
                                    <br>
                                    <small>
                                        Salary:
                                        {{ $application->salary !== null
                                            ? number_format($application->salary, 2)
                                            : 'Not specified' }}
                                    </small>
                                </td>

                                <td>
                                    <strong>
                                        {{ $application->vacancy->vessel->name ?? 'N/A' }}
                                    </strong>
                                    <br>
                                    <small>
                                        {{ $application->vacancy->vessel->vessel_type ?? 'N/A' }}
                                    </small>
                                </td>

                                <td>
                                    <span class="{{ strtolower($application->interview_result) == 'passed' ? 'good' : 'muted' }}">
                                        {{ $application->interview_result }}
                                    </span>
                                    <br>
                                    @if($application->interview_date)
                                        <small>
                                            {{ \Carbon\Carbon::parse($application->interview_date)->format('d-m-Y') }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    <span class="{{ strtolower($application->principal_approval) == 'approved' ? 'good' : 'muted' }}">
                                        {{ $application->principal_approval }}
                                    </span>
                                </td>

                                <td>
                                    <span class="{{ strtolower($application->visa_status) == 'approved' ? 'good' : 'muted' }}">
                                        {{ $application->visa_status }}
                                    </span>
                                </td>

                                <td>
                                    <span class="{{ strtolower($application->travel_status) == 'completed' ? 'good' : 'muted' }}">
                                        {{ $application->travel_status }}
                                    </span>
                                </td>

                                <td>
                                    @if($application->contract_signed)
                                        <span class="good">Signed</span>
                                    @else
                                        <span class="muted">Pending</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="{{ strtolower($application->status) == 'approved' ? 'good' : 'muted' }}">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="empty">
                                    No application records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection