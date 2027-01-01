@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Selection workflow</div>
                <h1>Applications &amp; joining</h1>
                <div class="muted status-filters">
                    <button type="button" class="btn status-btn primary" data-status="">
                        All
                    </button>
                    <button type="button" class="btn status-btn" data-status="cv_screening">
                        Screen
                    </button>
                    <button type="button" class="btn status-btn" data-status="shortlist">
                        Shortlist
                    </button>

                    <button type="button" class="btn status-btn" data-status="interview">
                        Interview
                    </button>

                    <button type="button" class="btn status-btn" data-status="principal_approval">
                        Principal Approval
                    </button>

                    <button type="button" class="btn status-btn" data-status="medical_documents">
                        Medical Documents
                    </button>

                    <button type="button" class="btn status-btn" data-status="ready">
                        Ready to Join
                    </button>

                    <button type="button" class="btn status-btn" data-status="sign_on">
                        Actual Sign-on
                    </button>

                    <button type="button" class="btn status-btn" data-status="rejected">
                        Rejected
                    </button>

                    <button type="button" class="btn status-btn" data-status="withdrawn">
                        Withdrawn
                    </button>

                    <button type="button" class="btn status-btn" data-status="onboarded">
                        Onboarded
                    </button>

                    <button type="button" class="btn status-btn" data-status="onboarded">
                        Onboarded
                    </button>

                    <button type="button" class="btn status-btn" data-status="completed">
                        Completed
                    </button>
                </div>
            </div>
            <div class="actions"></div>
        </div>
        <div class="card">
            <div class="filters">
                <input type="text" id="search" placeholder="Search name, Phone or Crew ID">

                <select id="rank">
                    <option value="">Select Rank</option>
                    @foreach ($ranks as $rank)
                        <option value="{{ $rank->id }}">{{ $rank->name }}</option>
                    @endforeach
                </select>

                <select id="status">
                    <option value="">Select Status </option>
                    <option> All </option>
                    <option value="cv_screening">CV Screening</option>
                    <option value="shortlist">Shortlist</option>
                    <option value="interview">Interview</option>
                    <option value="principal_approval">Principal Approval</option>
                    <option value="medical_documents">Medical</option>
                    <option value="ready">Ready</option>
                    <option value="sign_on">Actual Sign-on</option>
                    <option value="onboarded">Onboarded</option>
                    <option value="completed">Completed</option>
                    <option value="rejected">Rejected</option>
                    <option value="withdrawn">Withdrawn</option>
                </select>
            </div>
            <div id="crewtable">
                @include('admin.applications._applications_table')
            </div>
        </div>
    </div>

    <dialog id="modal" class="application-modal">
        <form id="editor" method="POST">
            @csrf
            @method('PUT')

            <div class="modalhead">
                <div>
                    <h2 id="modal-title">Application • Crew Name</h2>
                    <small id="modal-subtitle">Application details and joining readiness</small>
                </div>

                <button type="button" class="btn" onclick="closeModal()" aria-label="Close">
                    ✕
                </button>
            </div>

            <div class="modalbody">

                <div class="error" id="formerror" role="alert" style="display:none"></div>

                {{-- Crew information --}}
                <div class="notice" id="application-notice">
                    Crew information will appear here.
                </div>

                <div class="formgrid">

                    {{-- Interview --}}
                    <div>
                        <label for="f-interview">Interview result</label>
                        <select id="f-interview" name="interview">
                            <option value="Pending">Pending</option>
                            <option value="Scheduled">Scheduled</option>
                            <option value="Passed">Passed</option>
                            <option value="Failed">Failed</option>
                        </select>
                    </div>

                    <div>
                        <label for="f-interviewDate">Interview date</label>
                        <input id="f-interviewDate" name="interviewDate" type="date">
                    </div>

                    {{-- Principal approval --}}
                    <div>
                        <label for="f-approval">Principal approval</label>
                        <select id="f-approval" name="approval">
                            <option value="Pending">Pending</option>
                            <option value="Approved">Approved</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>

                    {{-- Visa --}}
                    <div>
                        <label for="f-visa">Visa / entry clearance</label>
                        <select id="f-visa" name="visa">
                            <option value="Pending">Pending</option>
                            <option value="Approved">Approved</option>
                            <option value="Not required">Not required</option>
                        </select>
                    </div>

                    {{-- Travel --}}
                    <div>
                        <label for="f-travel">Travel readiness</label>
                        <select id="f-travel" name="travel">
                            <option value="Pending">Pending</option>
                            <option value="Confirmed">Confirmed</option>
                            <option value="Not required">Not required</option>
                        </select>
                    </div>

                    {{-- Contract --}}
                    <div>
                        <label for="f-contractSigned">Employment contract</label>

                        <label class="checkbox-label">
                            <input id="f-contractSigned" name="contractSigned" type="checkbox" value="1">
                            Contract signed
                        </label>
                    </div>

                    <div>
                        <label>Basic Salary</label>
                        <input type="number" step="0.01" id="f-basic-salary" name="basic_salary">
                    </div>

                    <div>
                        <label>Allowance</label>
                        <input type="number" step="0.01" id="f-allowance" name="allowance">
                    </div>

                    <div>
                        <label>Leave Pay</label>
                        <input type="number" step="0.01" id="f-leave-pay" name="leave_pay">
                    </div>

                    <div>
                        <label>Overtime</label>
                        <input type="number" step="0.01" id="f-overtime" name="overtime">
                    </div>

                    {{-- Salary --}}
                    <div>
                        <label for="f-salary">Agreed monthly salary (USD)</label>
                        <input id="f-salary" name="salary" type="number" min="0" step="any"
                            placeholder="e.g. 2500">
                    </div>

                    {{-- Expected joining --}}
                    <div>
                        <label for="f-expected">Expected joining</label>
                        <input id="f-expected" name="expected" type="date">
                    </div>

                    {{-- Next action --}}
                    <div>
                        <label for="f-action">Next action</label>
                        <input id="f-action" name="action" type="text"
                            placeholder="e.g. Verify COC and arrange interview">
                    </div>

                    {{-- Follow up --}}
                    <div>
                        <label for="f-due">Follow-up date</label>
                        <input id="f-due" name="due" type="date">
                    </div>

                    {{-- Responsible staff --}}
                    <div>
                        <label for="f-owner">Responsible staff</label>
                        <input id="f-owner" name="owner" type="text" placeholder="Staff name">
                    </div>

                    {{-- Notes --}}
                    <div class="full">
                        <label for="f-notes">Principal / interview notes</label>
                        <textarea id="f-notes" name="notes" rows="4"
                            placeholder="Write interview feedback, principal comments or other notes..."></textarea>
                    </div>

                    {{-- Application stage --}}
                    <div class="full">
                        <label for="f-stage">Application stage</label>
                        <select id="f-stage" name="stage">

                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.view'))
                                <option value="cv_screening">CV Screening</option>
                            @endif

                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.shortlist'))
                                <option value="shortlist">Shortlist</option>
                            @endif

                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.interview'))
                                <option value="interview">Interview</option>
                            @endif

                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.withdraw'))
                                <option value="withdrawn">Withdrawn</option>
                            @endif

                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.princpal_appval'))
                                <option value="principal_approval">Principal Approval</option>
                            @endif

                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.medical_document'))
                                <option value="medical_documents">Medical & Documents</option>
                            @endif

                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.sign_on'))
                                <option value="ready">Ready to Join</option>
                                <option value="sign_on">Actual Sign-on</option>
                            @endif

                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.onboard'))
                                <option value="onboarded">Onboarded</option>
                            @endif

                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.reject'))
                                <option value="rejected">Rejected</option>
                            @endif

                        </select>
                    </div>

                </div>
            </div>

            <div class="modalfoot">
                <button type="button" onclick="closeModal()" class="btn">
                    Cancel
                </button>

                <button type="submit" class="btn primary">
                    Save Changes
                </button>
            </div>

        </form>
    </dialog>
@endsection
@section('js')
    <script>
        $(document).ready(function() {

            let timer;

            function filterCrews(url = "{{ route('admin.application.joining.index') }}") {

                $.ajax({
                    url: url,
                    type: "GET",

                    data: {
                        search: $('#search').val(),
                        rank: $('#rank').val(),
                        nation: $('#nation').val(),
                        status: $('#status').val()
                    },

                    beforeSend: function() {
                        $('#crewtable').css('opacity', '0.5');
                    },

                    success: function(response) {
                        $('#crewtable').html(response);
                    },

                    error: function(xhr) {
                        alert('Something went wrong!');
                    },

                    complete: function() {
                        $('#crewtable').css('opacity', '1');
                    }
                });
            }

            // Search debounce
            $('#search').on('input', function() {
                clearTimeout(timer);

                timer = setTimeout(function() {
                    filterCrews();
                }, 400);
            });

            // Dropdown filters
            $('#rank, #nation, #status').on('change', function() {
                filterCrews();
            });

            $(document).on('click', '.status-btn', function() {

                let status = $(this).data('status');

                // Update dropdown
                $('#status').val(status);

                // Update active button
                $('.status-btn').removeClass('primary');
                $(this).addClass('primary');

                // Apply filter
                filterCrews();
            });

            // Custom AJAX pagination
            $(document).on('click', '#crewtable .pagination-buttons a', function(e) {
                e.preventDefault();

                let url = $(this).attr('href');

                filterCrews(url);
            });

            $(document).on('input', '#f-basic-salary, #f-allowance, #f-leave-pay, #f-overtime', function() {

                let basicSalary = parseFloat($('#f-basic-salary').val()) || 0;
                let allowance = parseFloat($('#f-allowance').val()) || 0;
                let leavePay = parseFloat($('#f-leave-pay').val()) || 0;
                let overtime = parseFloat($('#f-overtime').val()) || 0;

                let grossSalary = basicSalary + allowance + leavePay + overtime;

                $('#f-salary').val(grossSalary.toFixed(2));
            });

            $(document).on('click', '.edit-application', function() {

                let application = $(this).data('application');
                let updateUrl = $(this).data('url');

                // Set form action
                $('#editor').attr('action', updateUrl);

                // Modal title
                $('#editor .modalhead h2').text(
                    'Application • ' + (application.crew?.full_name ?? 'Unknown Crew')
                );

                // Notice information
                let rank = application.crew?.rank?.name ?? 'N/A';
                let vessel = application.vacancy?.vessel.name ?? 'N/A';

                $('.notice').html(`
        ${rank} — ${vessel}
        <br>
        <b>Readiness gaps:</b> Check crew documents and joining requirements.
    `);

                // Interview
                $('#f-interview').val(application.interview_result ?? 'Pending');
                $('#f-interviewDate').val(application.interview_date?.substring(0, 10) ?? '');

                // Principal approval
                $('#f-approval').val(application.principal_approval ?? 'Pending');

                // Visa and travel
                $('#f-visa').val(application.visa_status ?? 'Pending');
                $('#f-travel').val(application.travel_status ?? 'Pending');

                // Contract
                $('#f-contractSigned').prop(
                    'checked',
                    Boolean(application.contract_signed)
                );

                // Salary
                $('#f-basic-salary').val(application.basic_salary ?? '');
                $('#f-allowance').val(application.allowance ?? '');
                $('#f-leave-pay').val(application.leave_pay ?? '');
                $('#f-overtime').val(application.overtime ?? '');
                $('#f-salary').val(application.salary ?? '');

                // Expected joining
                $('#f-expected').val(
                    application.expected_joining?.substring(0, 10) ?? ''
                );

                // Next action
                $('#f-action').val(application.next_action ?? '');

                // Follow-up
                $('#f-due').val(
                    application.follow_up_date?.substring(0, 10) ?? ''
                );

                // Responsible staff
                $('#f-owner').val(application.responsible_staff ?? '');

                // Notes
                $('#f-notes').val(application.notes ?? '');

                // Application stage

                $('#f-stage').val(application.status);

                // Clear previous errors
                $('#formerror').empty().hide();

                // Show modal
                $('#modal').show();
            });
        });
    </script>
@endsection
