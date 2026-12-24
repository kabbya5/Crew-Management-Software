@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">China-ready maritime cadet program</div>
                <h1>Cadet batches &amp; training</h1>
                <div class="muted">Fresh Deck / Engine cadets; experienced recruitment follows a separate policy.</div>
            </div>
            <div class="actions">

                {{-- Cadet List --}}
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('cadets.view'))
                    <a href="{{ route('admin.cadet.program.index') }}" class="btn">
                        Cadet List
                    </a>
                @endif

                {{-- Edit Batch / Policy --}}
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('cadets.edit'))
                    <button type="button" class="btn modal-btn" data-target=".cadet-edit">
                        Edit batch / policy
                    </button>
                @endif

                {{-- Enrol Cadet --}}
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('cadets.enroll'))
                    <button type="button" class="btn primary" data-target=".cadet-enrol" onclick="openModal()">
                        + Enrol cadet
                    </button>
                @endif

            </div>
        </div>
        <div class="grid four">
            <div class="card"><small>Capacity</small>
                <h1>{{ $cadet->capacity }}</h1>
            </div>
            <div class="card"><small>Deck seats</small>
                <h1>{{ $cadet->enrollments()->where('status', 'enrolled')->where('cadet_type', 'deck')->count() ?? 0 }} /
                    {{ $cadet->deck_seats }}</h1>
            </div>
            <div class="card"><small>Engine seats</small>
                <h1>{{ $cadet->enrollments()->where('status', 'enrolled')->where('cadet_type', 'engine')->count() ?? 0 }} /
                    {{ $cadet->engine_seats }}
                </h1>
            </div>
            <div class="card"><small>Package BDT</small>
                <h1>{{ number_format($cadet->package_amount) }}</h1>
            </div>
        </div>
        <div class="card">
            <h2>{{ $cadet->name }} </h2>
            <p>
                City: {{ $cadet->city ?? 'Not specified' }}
                ·
                {{ $cadet->start_date?->format('d M Y') ?? 'Start date not set' }}
                —
                {{ $cadet->end_date?->format('d M Y') ?? 'End date not set' }}

                <span class="badge warn">
                    Institute: {{ $cadet->institute ?? 'Not specified' }}
                </span>
            </p>
            <div class="steps">
                <div class="step"><b>Month 1</b>Basic Chinese, maritime language &amp; culture</div>
                <div class="step"><b>Month 2</b>Training, attendance, readiness &amp; selection coordination</div>
                <div class="step"><b>Month 3</b>Shipowner interview, selection &amp; individual joining; no regular
                    classes</div>
            </div>
            <p class="notice warn" style="margin-top:15px">Joining depends on shipowner selection, vacancy, documents,
                medical and travel readiness. A course completion date does not automatically become a vessel joining date.
            </p>
            <p><b>Package:</b> Visa &amp; documentation, Bangladesh→China air ticket, training, 3 months accommodation &amp;
                food, joining coordination. Medical charges, insurance and exact inclusions: <b>Confirm Required.</b></p>
            <details>
                <summary>Refund / extension policy — Confirm Required</summary>
                <div>
                    {{ $cadet->description }}
                </div>
            </details>
        </div>
        @foreach ($cadet->enrollments as $enrollment)
            <div class="card">
                <div class="row">
                    <div>
                        <h2>{{ $enrollment->crew->full_name }} <small>{{ ucfirst($enrollment->cadet_type) }} Cadet
                                <small
                                    class="good">{{ $enrollment->status == 'enrolled' ? '(Enrolled)' : '' }}</small></small>
                        </h2><span class="badge ">{{ ucfirst($enrollment->status) }}</span><span
                            class="badge ">{{ $enrollment->crew->rank->name ?? 'None' }}</span>
                    </div>
                    <div class="actions">

                        {{-- Crew Profile --}}
                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('crews.view'))
                            <a href="{{ route('admin.crews.view', $enrollment->crew_id) }}" class="btn">
                                Profile
                            </a>
                        @endif

                        {{-- Program Details --}}
                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('cadets.edit'))
                            <button type="button" class="btn update-form modal-btn" data-target=".program-edit"
                                data-enrolment='@json($enrollment)'
                                data-url="{{ route('admin.cadet.enrollments.update', $enrollment->id) }}">
                                Program details
                            </button>
                        @endif

                        {{-- Attendance --}}
                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('cadets.attendance'))
                            <a href="{{ route('admin.cadet.enrollments.attendance', $enrollment->id) }}" class="btn">
                                Attendance
                            </a>
                        @endif

                        @if ($enrollment->status == 'pending')
                            {{-- Cancel --}}
                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('cadets.cancle'))
                                <form action="{{ route('admin.cadet.enrollments.cancel', $enrollment->id) }}"
                                    method="POST">
                                    @csrf
                                    <button type="submit" class="btn danger">
                                        Cancel
                                    </button>
                                </form>
                            @endif

                            {{-- Enroll --}}
                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('cadets.enroll'))
                                <form action="{{ route('admin.cadet.enrollments.enroll', $enrollment->id) }}"
                                    method="POST">
                                    @csrf
                                    <button type="submit" class="btn good">
                                        Enroll
                                    </button>
                                </form>
                            @endif
                        @endif

                    </div>
                </div>
                <div class="grid three" style="margin-top:15px">
                    <div><small>Package paid / balance</small><br><b>BDT {{ number_format($enrollment->paid_amount) }} /
                            BDT {{ number_format($cadet->package_amount - $enrollment->paid_amount) }}</b></div>
                    <div><small>Attendance (present / scheduled
                            hours)</small><br><b>{{ $enrollment->attendance_present_hours ?? 0 }} /
                            {{ $enrollment->attendance_scheduled_hours ?? 0 }} hours ·
                            {{ $enrollment->attendance_percentage ?? 0 }}%</b></div>
                    <div><small>90-day review
                            date</small><br><b>{{ $enrollment->arrival_date?->format('d M Y') ?? 'Arrival not recorded' }}</b>
                    </div>
                </div>
                <p class="muted">Visa: {{ ucfirst($enrollment->visa_status) }} · Medical:
                    {{ ucfirst($enrollment->medical_status) }} · Accommodation:
                    {{ ucfirst($enrollment->accommodation_status) }} · Food: {{ ucfirst($enrollment->food_status) }} ·
                    Interview: {{ ucfirst($enrollment->interview_status) }}</p>
            </div>
        @endforeach


        <footer>MARITIME UNIFIED HRMS • Developer reference v1.0 • Local browser data only. No real login, cloud sharing,
            banking or file storage.</footer>
    </div>

    <dialog id="modal" class="cadet-edit">

        <form id="editor" method="POST" action="{{ route('admin.cadet.program.update', $cadet->id) }}">
            @csrf
            @method('put')

            <div class="modalhead">
                <h2 style="margin:0">Batch configuration</h2>
                <button type="button" class="btn" onclick="closeModal()" aria-label="Close">✕</button>
            </div>

            <div class="modalbody">

                {{-- Laravel Validation Errors --}}
                @if ($errors->any())
                    <div class="error" id="formerror" role="alert">
                        <strong>Please fix the following errors:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="error" id="formerror" role="alert" style="display:none"></div>
                @endif

                <div class="notice">
                    Configure batch capacity, Deck and Engine seats, training location, institute, and package amount.
                </div>

                <div class="formgrid">

                    {{-- Batch Name --}}
                    <div>
                        <label for="f-name">Batch name *</label>
                        <input id="f-name" name="name" type="text" value="{{ old('name', $cadet->name) }}"
                            required placeholder="'China-Ready • Demonstration Batch'">
                    </div>

                    {{-- China City --}}
                    <div>
                        <label for="f-city">China city *</label>
                        <input id="f-city" name="city" type="text" value="{{ old('city', $cadet->city) }}"
                            placeholder="Enter China city" required>
                    </div>

                    {{-- Training Institute --}}
                    <div>
                        <label for="f-institute">Training institute *</label>
                        <input id="f-institute" name="institute" type="text"
                            value="{{ old('institute', $cadet->institute) }}" placeholder="Enter training institute"
                            required>
                    </div>

                    {{-- Deck Seats --}}
                    <div>
                        <label for="f-deck-seats">Deck seats *</label>
                        <input id="f-deck-seats" name="deck_seats" type="number" min="0"
                            value="{{ old('deck_seats', $cadet->deck_seats) }}" required placeholder="14">
                    </div>

                    {{-- Engine Seats --}}
                    <div>
                        <label for="f-engine-seats">Engine seats *</label>
                        <input id="f-engine-seats" name="engine_seats" type="number" min="0"
                            value="{{ old('engine_seats', $cadet->engine_seats) }}" required placeholder="10">
                    </div>

                    {{-- Package Amount --}}
                    <div>
                        <label for="f-package-amount">Package amount (BDT) *</label>
                        <input id="f-package-amount" name="package_amount" type="number" min="0" step="0.01"
                            value="{{ old('package_amount', $cadet->package_amount) }}" required placeholder="200000">
                    </div>

                    <div>
                        <label for="f-status">Status *</label>
                        <select id="f-status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="new" {{ $cadet->status == 'new' ? 'selected' : '' }}>New</option>
                            <option value="active" {{ $cadet->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="finished" {{ $cadet->status == 'finished' ? 'selected' : '' }}>Finished
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="f-start-date">Start Date</label>
                        <input type="date" id="f-start-date" name="start_date"
                            value="{{ old('start_date', $cadet->start_date) }}">
                    </div>

                    <div class="form-group">
                        <label for="f-end-date">End Date</label>
                        <input type="date" id="f-end-date" name="end_date"
                            value="{{ old('end_date', $cadet->end_date) }}">
                    </div>



                    {{-- Description --}}
                    <div class="full">
                        <label for="f-description">Written refund / extension policy</label>
                        <textarea id="f-description" name="description" rows="6" placeholder="Enter batch description...">{{ old('description', 'China-Ready maritime cadet program for fresh Deck and Engine cadets. Demonstration batch with 24 total seats: 14 Deck and 10 Engine. Package amount BDT 350,000.') }}</textarea>
                    </div>

                </div>
            </div>

            <div class="modalfoot">
                <button type="button" class="btn" onclick="closeModal()">Cancel</button>
                <button class="btn primary" type="submit">Save changes</button>
            </div>
        </form>

    </dialog>

    <dialog class="cadet-enrol">

        <form id="editor" method="POST" action="{{ route('admin.cadet.enrollments.store', $cadet->id) }}">
            @csrf

            <div class="modalhead">
                <h2 style="margin:0">
                    Enrol in {{ $cadet->name }}
                </h2>

                <button class="btn" type="button" onclick="closeModal('.cadet-enrol')">
                    ✕
                </button>
            </div>

            <div class="modalbody">

                <div class="error" id="formerror" role="alert"></div>
                <div class="form-group">
                    <label> Select Candidates </label>

                    <select name="crew_id[]" id="crew" multiple required style="width:100%; height: 100px;">
                    </select>
                </div>

                <div class="form-group" style="margin-top:15px">
                    <label> Apply For </label>

                    <select name="cadet_type" id="cadet_type">
                        <option value="deck">Deck Cadet</option>
                        <option value="engine">Engine Cadet</option>
                    </select>
                </div>


                <p>
                    Ratings trainee intake is outside this {{ $cadet->deck_seats }} + {{ $cadet->engine_seats }} batch.
                    Configure a separate program for ratings trainees.
                </p>

            </div>

            <div class="modalfoot">

                <button type="button" class="btn" onclick="closeModal('.cadet-enrol')">
                    Cancel
                </button>

                <button class="btn primary" type="submit">
                    Enrol Cadet
                </button>

            </div>

        </form>

    </dialog>

    <dialog id="modal" class="program-edit">
        <form id="editor-enrolment" method="POST">

            @csrf
            @method('PATCH')

            <div class="modalhead">
                <h2 style="margin:0">
                    Cadet enrollment #{{ $enrollment->id }}
                </h2>

                <button type="button" onclick="closeModal('.program-edit')" class="btn"
                    aria-label="Close">✕</button>
            </div>

            <div class="modalbody">

                <div class="error" id="formerror" role="alert"></div>

                <div class="notice warn">
                    Medical and core documents are shared with the crew profile.
                    Package payment here is a demo record, not an accounting receipt.
                </div>

                <div class="formgrid">

                    <div>
                        <label for="f-arrival">China arrival date</label>
                        <input id="f-arrival" name="arrival" type="date"
                            value="{{ old('arrival', $enrollment->arrival_date?->format('Y-m-d')) }}">
                    </div>

                    <div>
                        <label for="f-visa">Visa / documentation</label>
                        <select id="f-visa" name="visa">
                            @foreach (['Pending', 'Processing', 'Completed'] as $status)
                                <option value="{{ $status }}" @selected(old('visa', $enrollment->visa_status) == $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="f-medical"> Medical Status </label>
                        <select id="f-medical" name="medical_status">
                            @foreach (['Pending', 'Processing', 'Completed'] as $status)
                                <option value="{{ $status }}" @selected(old('medical_status', $enrollment->medical_status) == $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="f-admission">Admission / DQ documents</label>
                        <select id="f-admission" name="admission">
                            @foreach (['Pending', 'Requested', 'Received'] as $status)
                                <option value="{{ $status }}" @selected(old('admission', $enrollment->admission_status) == $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="f-accommodation">Accommodation</label>
                        <select id="f-accommodation" name="accommodation">
                            @foreach (['Pending', 'Reserved', 'Checked in'] as $status)
                                <option value="{{ $status }}" @selected(old('accommodation', $enrollment->accommodation_status) == $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="f-food">Food arrangement</label>
                        <select id="f-food" name="food">
                            @foreach (['Pending', 'Confirmed'] as $status)
                                <option value="{{ $status }}" @selected(old('food', $enrollment->food_status) == $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="f-training">Training status</label>
                        <select id="f-training" name="training">
                            @foreach (['Not started', 'In progress', 'Completed'] as $status)
                                <option value="{{ $status }}" @selected(old('training', $enrollment->training_status) == $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="f-interview">Shipowner interview</label>
                        <select id="f-interview" name="interview">
                            @foreach (['Pending', 'Scheduled', 'Passed', 'Not selected'] as $status)
                                <option value="{{ $status }}" @selected(old('interview', $enrollment->interview_status) == $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="f-joining">Joining note</label>
                        <input id="f-joining" name="joining" type="text"
                            value="{{ old('joining', $enrollment->joining_note) }}">
                    </div>

                    <div>
                        <label for="f-paid">Package payment recorded BDT</label>
                        <input id="f-paid" name="paid" type="number"
                            value="{{ old('paid', $enrollment->paid_amount) }}" min="0" step="any">
                    </div>

                    <div>
                        <label for="f-policyAccepted">Written package policy acknowledged</label>
                        <input id="f-policyAccepted" name="policyAccepted" type="checkbox" value="1"
                            @checked(old('policyAccepted', $enrollment->policy_accepted))>
                    </div>

                    <div>
                        <label for="f-exception">Refund / extension status</label>
                        <select id="f-exception" name="exception">
                            @foreach (['None', 'Refund requested', 'Under review', 'Refund approved', 'Refund paid', 'Extension requested', 'Extension agreed', 'Withdrawn'] as $status)
                                <option value="{{ $status }}" @selected(old('exception', $enrollment->exception_status) == $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="f-extension">Agreed extended deadline</label>
                        <input id="f-extension" name="extension" type="date"
                            value="{{ old('extension', $enrollment->extension_date?->format('Y-m-d')) }}">
                    </div>

                    <div>
                        <label for="f-refund">Approved refund amount BDT</label>
                        <input id="f-refund" name="refund" type="number"
                            value="{{ old('refund', $enrollment->refund_amount) }}" min="0" step="any">
                    </div>

                    <div class="full">
                        <label for="f-exceptionNote">
                            Refund / extension reason & written agreement reference
                        </label>

                        <textarea id="f-exceptionNote" name="exceptionNote">{{ old('exceptionNote', $enrollment->exception_note) }}</textarea>
                    </div>

                </div>
            </div>

            <div class="modalfoot">
                <button type="button" class="btn" onclick="closeModal('.program-edit')">Cancel</button>

                <button class="primary btn" type="submit">
                    Save changes
                </button>
            </div>

        </form>
    </dialog>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            @if ($errors->any())
                const modal = $('#modal')[0];

                if (modal && !modal.open) {
                    modal.showModal();
                }
            @endif
        });

        $(document).on('click', '.update-form', function() {

            const url = $(this).data('url');
            const enrollment = $(this).data('enrolment');

            // Set form action URL
            $('#editor-enrolment').attr('action', url);

            // Populate form fields
            $('#f-arrival').val(enrollment.arrival_date?.substring(0, 10) ?? '');
            $('#f-visa').val(enrollment.visa_status ?? 'Pending');
            $('#f-medical').val(enrollment.medical_status ?? 'Pending');
            $('#f-admission').val(enrollment.admission_status ?? 'Pending');
            $('#f-accommodation').val(enrollment.accommodation_status ?? 'Pending');
            $('#f-food').val(enrollment.food_status ?? 'Pending');
            $('#f-training').val(enrollment.training_status ?? 'Not started');
            $('#f-interview').val(enrollment.interview_status ?? 'Pending');

            $('#f-joining').val(enrollment.joining_note ?? '');
            $('#f-paid').val(enrollment.paid_amount ?? '');

            // Checkbox
            $('#f-policyAccepted').prop('checked', Boolean(enrollment.policy_accepted));

            // Refund / Extension
            $('#f-exception').val(enrollment.exception_status ?? 'None');
            $('#f-extension').val(enrollment.extension_date?.substring(0, 10) ?? '');
            $('#f-refund').val(enrollment.refund_amount ?? '');
            $('#f-exceptionNote').val(enrollment.exception_note ?? '');

        });

        function openModal() {

            let modal = $('.cadet-enrol');

            modal[0].showModal();

            if ($('#crew').hasClass('select2-hidden-accessible')) {
                $('#crew').select2('destroy');
            }

            $('#crew').select2({
                width: '100%',
                placeholder: 'Search candidate by name, phone number or Crew ID',
                allowClear: true,
                minimumInputLength: 2,
                closeOnSelect: false,
                dropdownParent: modal,

                ajax: {
                    url: "{{ route('admin.cadet.enrollments.candidates', $cadet->id) }}",
                    type: 'GET',
                    dataType: 'json',
                    delay: 300,

                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },

                    processResults: function(response) {
                        return {
                            results: response.results.map(function(candidate) {
                                return {
                                    id: candidate.id,
                                    text: candidate.full_name,
                                    full_name: candidate.full_name,
                                    crew_id: candidate.crew_id,
                                    mobile: candidate.mobile,
                                    rank_applied_for: candidate.rank_applied_for
                                };
                            })
                        };
                    },

                    cache: true
                },

                templateResult: function(candidate) {

                    if (candidate.loading) {
                        return candidate.text;
                    }

                    return $(`
                <div class="candidate-option">
                    <strong>${candidate.full_name || ''}</strong>
                    <div>
                        ${candidate.crew_id || ''} · ${candidate.rank_applied_for || ''}
                    </div>
                    <small>${candidate.mobile || ''}</small>
                </div>
            `);
                },

                templateSelection: function(candidate) {

                    if (!candidate.id) {
                        return candidate.text;
                    }

                    return candidate.full_name + ' · ' +
                        candidate.crew_id + ' · ' +
                        candidate.mobile;
                }
            });
        }
    </script>
@endsection
