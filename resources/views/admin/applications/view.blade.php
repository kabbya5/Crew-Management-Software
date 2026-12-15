
@extends('layouts.admin')

@section('link')
<style>
    @media print {

        /* Hide admin layout elements */
        header,
        aside,
        nav,
        .sidebar,
        .admin-sidebar,
        .admin-header,
        .navbar,
        .header,
        .overlay,
        .sidebar-overlay,
        .print-hide {
            display: none !important;
            visibility: hidden !important;
        }

        /* Reset the page */
        html,
        body {
            width: 100% !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            color: #000 !important;
            overflow: visible !important;
        }

        /* Remove admin content spacing */
        .body,
        main,
        .content,
        .content-wrapper,
        .main-content {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            background: #fff !important;
            box-shadow: none !important;
            overflow: visible !important;
        }

        /* Application document */
        .screen,
        .cvwrap,
        .cvDocument,
        .cvpage {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            box-shadow: none !important;
            overflow: visible !important;
        }

        /* Keep document text black */
        .cvpage,
        .cvpage * {
            color: #000 !important;
            box-shadow: none !important;
            text-shadow: none !important;
        }

        .cvpage {
            padding: 10mm !important;
        }

        /* Avoid splitting sections and rows */
        .cvSection {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        a {
            color: #000 !important;
            text-decoration: none !important;
        }

        @page {
            size: A4;
            margin: 10mm;
        }
    }
</style>
@endsection

@section('content')

@php
    $crew = $application->crew;

    $stages = [
        'shortlist' => 'CV Screening',
        'interview' => 'Interview',
        'principal_approval' => 'Principal Approval',
        'medical_documents' => 'Medical & Documents',
        'ready' => 'Ready to Join',
        'sign_on' => 'Actual Sign-on',
        'rejected' => 'Rejected',
        'withdrawn' => 'Withdrawn',
    ];

    $statusColors = [
        'shortlist' => 'info',
        'interview' => 'warn',
        'principal_approval' => 'primary',
        'medical_documents' => 'warn',
        'ready' => 'good',
        'sign_on' => 'good',
        'rejected' => 'danger',
        'withdrawn' => 'muted',
    ];

    $status = $application->status;
    $stageLabel = $stages[$status] ?? ucfirst(str_replace('_', ' ', $status));

    $date = fn($value) => $value
        ? \Carbon\Carbon::parse($value)->format('d/m/Y')
        : '-';
@endphp

<section class="screen" id="applicationScreen">

    <div class="cvwrap">
        <div class="cvDocument">
            <div class="cvpage">

                {{-- ACTION BAR --}}
                <div class="print-hide" style="display:flex;justify-content:end;gap:10px;flex-wrap:wrap;margin-bottom:15px">

                    <a href="{{ route('admin.application.joining.index') }}"
                       class="btn">
                        ← Back to Applications
                    </a>

                    <button type="button" class="btn" onclick="window.print()">
                        Print
                    </button>

                    <a href="{{ route('admin.crews.view', $crew->id) }}"
                       class="btn secondary">
                        View Crew Profile
                    </a>

                    @if($status !== 'sign_on')
                        <button type="button"
                                class="btn primary edit-application"
                                data-url="{{ route('admin.application.joining.show', $application->id) }}"
                                data-update="{{ route('admin.application.joining.update', $application->id) }}">
                            Edit Application
                        </button>
                    @endif

                </div>

                {{-- BRAND HEADER --}}
                <div class="cvbrand">
                    <div>
                        <h1>CENTRAL CREW DATABASE</h1>
                        <span>MARITIME RECRUITMENT & JOINING MANAGEMENT</span>
                    </div>
                </div>

                {{-- APPLICATION HEADER --}}
                <div class="cvtitle">

                    <div>
                        <h2 style="text-transform:uppercase">
                            {{ $crew->full_name }}
                        </h2>

                        <div class="subtitle">
                            {{ $crew->rank->name ?? 'N/A' }}
                        </div>

                        <div class="status">
                            Application #{{ $application->id }}
                            · Crew ID: {{ $crew->crew_id }}
                            · {{ $crew->nationality }}
                        </div>
                    </div>

                    <div class="photo">
                        @if($crew->photo)
                            <img src="{{ asset($crew->photo) }}" alt="Crew Photo">
                        @else
                            <div style="padding:25px;text-align:center">No Photo</div>
                        @endif
                    </div>

                </div>

                {{-- CURRENT APPLICATION STATUS --}}
                <section class="cvSection">

                    <h3>01 · Application Overview</h3>

                    <div class="cvfields">

                        <div class="item">
                            <b>Application Status</b>
                            <span>
                                <span class="badge {{ $statusColors[$status] ?? 'muted' }}">
                                    {{ $stageLabel }}
                                </span>
                            </span>
                        </div>

                        <div class="item">
                            <b>Vacancy</b>
                            <span>{{ $application->vacancy->title ?? 'N/A' }}</span>
                        </div>

                        <div class="item">
                            <b>Vessel</b>
                            <span>{{ $application->vacancy->vessel ?? 'N/A' }}</span>
                        </div>

                        <div class="item">
                            <b>Vessel Type</b>
                            <span>{{ $application->vacancy->type ?? 'N/A' }}</span>
                        </div>

                        <div class="item">
                            <b>Interview Result</b>
                            <span>{{ $application->interview_result }}</span>
                        </div>

                        <div class="item">
                            <b>Interview Date</b>
                            <span>{{ $date($application->interview_date) }}</span>
                        </div>

                        <div class="item">
                            <b>Principal Approval</b>
                            <span>{{ $application->principal_approval }}</span>
                        </div>

                        <div class="item">
                            <b>Application Created</b>
                            <span>{{ $date($application->created_at) }}</span>
                        </div>

                    </div>
                </section>

                {{-- CREW CONTACT --}}
                <section class="cvSection">

                    <h3>02 · Crew & Contact Information</h3>

                    <div class="cvfields">

                        <div class="item">
                            <b>Full Name</b>
                            <span>{{ $crew->full_name }}</span>
                        </div>

                        <div class="item">
                            <b>Crew ID</b>
                            <span>{{ $crew->crew_id }}</span>
                        </div>

                        <div class="item">
                            <b>Rank</b>
                            <span>{{ $crew->rank->name ?? 'N/A' }}</span>
                        </div>

                        <div class="item">
                            <b>Nationality</b>
                            <span>{{ $crew->nationality }}</span>
                        </div>

                        <div class="item">
                            <b>Mobile</b>
                            <span>{{ $crew->mobile }}</span>
                        </div>

                        <div class="item">
                            <b>Email</b>
                            <span>{{ $crew->email }}</span>
                        </div>

                        <div class="item">
                            <b>Current Location</b>
                            <span>{{ $crew->current_location }}</span>
                        </div>

                        <div class="item">
                            <b>Available From</b>
                            <span>{{ $date($crew->available_from) }}</span>
                        </div>

                    </div>

                </section>

                {{-- INTERVIEW & APPROVAL --}}
                <section class="cvSection">

                    <h3>03 · Interview & Principal Approval</h3>

                    <div class="cvfields">

                        <div class="item">
                            <b>Interview Result</b>
                            <span>{{ $application->interview_result }}</span>
                        </div>

                        <div class="item">
                            <b>Interview Schedule</b>
                            <span>{{ $date($application->interview_date) }}</span>
                        </div>

                        <div class="item">
                            <b>Principal Approval</b>
                            <span>{{ $application->principal_approval }}</span>
                        </div>

                        <div class="item">
                            <b>Interview Status</b>
                            <span>
                                {{ $application->interview_result === 'Passed'
                                    ? 'Interview Passed'
                                    : 'Interview Not Passed / Pending' }}
                            </span>
                        </div>

                    </div>

                </section>

                {{-- JOINING READINESS --}}
                <section class="cvSection">

                    <h3>04 · Visa, Travel & Joining Readiness</h3>

                    <div class="cvfields">

                        <div class="item">
                            <b>Visa / Entry Clearance</b>
                            <span>{{ $application->visa_status }}</span>
                        </div>

                        <div class="item">
                            <b>Travel Readiness</b>
                            <span>{{ $application->travel_status }}</span>
                        </div>

                        <div class="item">
                            <b>Employment Contract</b>
                            <span>
                                @if($application->contract_signed)
                                    <span class="badge good">Signed</span>
                                @else
                                    <span class="badge warn">Pending</span>
                                @endif
                            </span>
                        </div>

                        <div class="item">
                            <b>Expected Joining</b>
                            <span>{{ $date($application->expected_joining) }}</span>
                        </div>

                    </div>

                </section>

                {{-- FINANCIAL DETAILS --}}
                <section class="cvSection">

                    <h3>05 · Employment & Salary Details</h3>

                    <div class="cvfields">

                        <div class="item">
                            <b>Agreed Monthly Salary</b>
                            <span>
                                {{ $application->salary !== null
                                    ? '$'.number_format((float)$application->salary, 2)
                                    : 'Not agreed' }}
                            </span>
                        </div>

                        <div class="item">
                            <b>Contract Status</b>
                            <span>
                                {{ $application->contract_signed ? 'Signed' : 'Not Signed' }}
                            </span>
                        </div>

                        <div class="item">
                            <b>Expected Joining Date</b>
                            <span>{{ $date($application->expected_joining) }}</span>
                        </div>

                    </div>

                </section>

                {{-- FOLLOW UP --}}
                <section class="cvSection">

                    <h3>06 · Follow-up & Responsible Staff</h3>

                    <div class="cvfields">

                        <div class="item">
                            <b>Next Action</b>
                            <span>{{ $application->next_action ?: 'No action assigned' }}</span>
                        </div>

                        <div class="item">
                            <b>Follow-up Date</b>
                            <span>
                                {{ $date($application->follow_up_date) }}

                                @if($application->follow_up_date &&
                                    \Carbon\Carbon::parse($application->follow_up_date)->isPast())
                                    <span class="badge warn">Overdue</span>
                                @endif
                            </span>
                        </div>

                        <div class="item">
                            <b>Responsible Staff</b>
                            <span>{{ $application->responsible_staff ?: 'Not assigned' }}</span>
                        </div>

                    </div>

                    <div style="margin-top:15px">
                        <b>Principal / Interview Notes</b>

                        <div class="notice" style="margin-top:8px">
                            {!! nl2br(e($application->notes ?: 'No notes available.')) !!}
                        </div>
                    </div>

                </section>

                {{-- CREW DOCUMENTS --}}
                <section class="cvSection">

                    <h3>07 · Crew Documents</h3>

                    <table class="cvtable">
                        <thead>
                            <tr>
                                <th>Document</th>
                                <th>Document Number</th>
                                <th>Issue Date</th>
                                <th>Expiry Date</th>
                                <th>File</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($crew->documents as $document)
                                <tr>
                                    <td>
                                        {{ $document->custom_name ?: $document->document_type }}
                                    </td>

                                    <td>{{ $document->document_number ?: '-' }}</td>

                                    <td>{{ $date($document->issue_date) }}</td>

                                    <td>
                                        {{ $document->no_expiry
                                            ? 'No Expiry'
                                            : $date($document->expiry_date) }}
                                    </td>

                                    <td>
                                        @if($document->file_path)
                                            <a href="{{ asset($document->file_path) }}"
                                               target="_blank">View</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center">
                                        No documents available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </section>

                {{-- STCW --}}
                <section class="cvSection">

                    <h3>08 · STCW Certificates</h3>

                    <table class="cvtable">
                        <thead>
                            <tr>
                                <th>Course Name</th>
                                <th>Certificate Number</th>
                                <th>Issue Date</th>
                                <th>File</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($crew->stcws as $stcw)
                                <tr>
                                    <td>{{ $stcw->course_name }}</td>
                                    <td>{{ $stcw->certificate_number }}</td>
                                    <td>{{ $date($stcw->issue_date) }}</td>
                                    <td>
                                        @if($stcw->file_path ?? false)
                                            <a href="{{ asset($stcw->file_path) }}"
                                               target="_blank">View</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align:center">
                                        No STCW records available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </section>

                {{-- SEA SERVICE --}}
                <section class="cvSection">

                    <h3>09 · Sea Service Experience</h3>

                    <table class="cvtable">
                        <thead>
                            <tr>
                                <th>Vessel</th>
                                <th>Type</th>
                                <th>Sign On</th>
                                <th>Sign Off</th>
                                <th>Duration</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($crew->services as $service)

                                @php
                                    $signOn = \Carbon\Carbon::parse($service->sign_on);
                                    $signOff = $service->sign_off
                                        ? \Carbon\Carbon::parse($service->sign_off)
                                        : now();

                                    $days = $signOn->diffInDays($signOff) + 1;
                                @endphp

                                <tr>
                                    <td>{{ $service->vessel_name }}</td>
                                    <td>{{ $service->vessel_type }}</td>
                                    <td>{{ $date($service->sign_on) }}</td>
                                    <td>{{ $date($service->sign_off) }}</td>
                                    <td>{{ $days }} days</td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center">
                                        No sea service records.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </section>

                {{-- APPLICATION HISTORY --}}
                <section class="cvSection">

                    <h3>10 · Application Stage History / Audit Log</h3>

                    <table class="cvtable">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Previous Stage</th>
                                <th>New Stage</th>
                                <th>Updated By</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($application->logs as $log)
                                <tr>
                                    <td>{{ $date($log->created_at) }}</td>

                                    <td>
                                        {{ $stages[$log->previous_stage] ??
                                            ucfirst(str_replace('_', ' ', $log->previous_stage ?? 'New')) }}
                                    </td>

                                    <td>
                                        {{ $stages[$log->new_stage] ??
                                            ucfirst(str_replace('_', ' ', $log->new_stage)) }}
                                    </td>

                                    <td>
                                        {{ $log->user->name ?? 'System / Unknown' }}
                                    </td>

                                    <td>{{ $log->note ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center">
                                        No application history available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </section>

                {{-- FOOTER --}}
                <div class="cvfooter">
                    <span>Central Crew Database · Confidential Recruitment Document</span>
                    <span>
                        Application #{{ $application->id }}
                        · Generated {{ now()->format('d/m/Y H:i') }}
                    </span>
                </div>

            </div>
        </div>
    </div>

</section>

@endsection
