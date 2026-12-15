@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Principal demand</div>
                <h1>Vacancies &amp; Applications </h1>
                <div class="muted">Match results are advisory; screening and principal approval remain mandatory.</div>
            </div>
            <div class="actions">
                <button class="primary btn modal-btn" data-vacancy="{}" data-target=".vacancy-modal">+ New vacancy</button>
            </div>
        </div>
        <div class="card">
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Crew / Application</th>
                            <th>Vacancy</th>
                            <th>Stage</th>
                            <th>Interview </th>
                            <th>Next Action</th>
                            <th>Follow-up</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($applications as $application)
                            @php
                                $statusColors = [
                                    'shortlist' => 'info',
                                    'interview' => 'warn',
                                    'principal_approval' => 'primary',
                                    'medical_documents' => 'warn',
                                    'ready' => 'good',
                                    'sign_on' => 'good',
                                    'rejected' => 'warn',
                                    'withdrawn' => 'warn',
                                    'onboarded' => 'good',
                                ];

                                $statusLabels = [
                                    'cv_screening' => 'CV Screening',
                                    'shortlist' => 'Shortlist',
                                    'interview' => 'Interview',
                                    'principal_approval' => 'Principal Approval',
                                    'medical_documents' => 'Medical & Documents',
                                    'ready' => 'Ready to Join',
                                    'sign_on' => 'Actual Sign-on',
                                    'rejected' => 'Rejected',
                                    'withdrawn' => 'Withdrawn',
                                ];

                                $status = $application->status;
                            @endphp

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
                                        <b>{{ $application->vacancy->title }}</b>
                                        <br>
                                        <small>
                                            {{ $application->crew->rank->name ?? 'N/A' }}
                                        </small>
                                        <br>
                                        <small>
                                            {{ $application->vacancy->vessel->name ?? '' }}
                                        </small>
                                    @else
                                        <span class="muted">No vacancy assigned</span>
                                    @endif
                                </td>

                                {{-- Stage --}}
                                <td>
                                    <span class="badge {{ $statusColors[$status] ?? 'muted' }}">
                                        {{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
                                    </span>

                                    @if ($application->interview_result === 'Passed')
                                        <br>
                                        <small class="good">Interview Passed</small>
                                    @endif

                                    @if ($application->principal_approval === 'Approved')
                                        <br>
                                        <small class="good">Principal Approved</small>
                                    @endif
                                </td>

                                <td>
                                    <span
                                        class="muted {{ $application->interview_result == 'passed' ? 'good' : 'danger' }}">{{ $application->interview_result }}</span>
                                    @if ($application->interview_date)
                                        <span class="{{ $application->interview_date->isPast() ? 'danger' : '' }}">
                                            {{ $application->interview_date->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="muted">Not scheduled</span>
                                    @endif
                                </td>

                                {{-- Next Action --}}
                                <td>
                                    {{ $application->next_action ?: 'No action assigned' }}

                                    @if ($application->responsible_staff)
                                        <br>
                                        <small>
                                            Staff: {{ $application->responsible_staff }}
                                        </small>
                                    @endif
                                </td>

                                {{-- Follow-up --}}
                                <td>
                                    @if ($application->follow_up_date)
                                        <span class="{{ $application->follow_up_date->isPast() ? 'danger' : '' }}">
                                            {{ $application->follow_up_date->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="muted">Not scheduled</span>
                                    @endif
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    No applications found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-custom-pagination :data="$applications" />
        </div>
        <footer>MARITIME UNIFIED HRMS • Developer reference v1.0 • Local browser data only. No real login, cloud sharing,
            banking or file storage.</footer>
    </div>



    <dialog id="modal" class="vacancy-modal">
        <form id="editor" method="POST">

            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="modalhead">
                <h2 id="modal-title" style="margin:0">New vacancy</h2>
                <button class="btn" type="button" onclick="closeModal()">✕</button>
            </div>

            <div class="modalbody">
                <div class="error" id="formerror" role="alert"></div>

                <div class="formgrid">

                    <div>
                        <label>Vacancy title *</label>
                        <input id="f-title" name="title" required>
                    </div>

                    <div>
                        <label>Principal / client *</label>
                        <input id="f-client" name="client" required>
                    </div>

                    <div>
                        <label>Vessel name *</label>
                        <input id="f-vessel" name="vessel" required>
                    </div>

                    <div>
                        <label>IMO (7 digits)</label>
                        <input id="f-imo" name="imo" maxlength="7">
                    </div>

                    <div>
                        <label>Required rank *</label>
                        <select id="f-rank_id" name="rank_id" required>
                            @foreach ($ranks as $rank)
                                <option value="{{ $rank->id }}">{{ $rank->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Vessel type</label>
                        <select id="f-type" name="type">
                            @foreach (['Bulk Carrier', 'General Cargo', 'Container Ship', 'Oil Tanker', 'Chemical Tanker', 'LNG Carrier', 'LPG Carrier', 'Tug', 'Barge', 'Offshore Vessel', 'Other'] as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Nationality requirement</label>
                        <select id="f-nationality" name="nationality">
                            @foreach (['Any', 'Bangladesh', 'India', 'Myanmar', 'Philippines', 'Indonesia', 'Vietnam', 'China', 'Sri Lanka', 'Other'] as $nationality)
                                <option value="{{ $nationality }}">{{ $nationality }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Minimum rank months</label>
                        <input id="f-min_months" name="min_months" type="number" min="0" step="any">
                    </div>

                    <div>
                        <label>Monthly salary USD</label>
                        <input id="f-salary" name="salary" type="number" min="0" step="any">
                    </div>

                    <div>
                        <label>Number of positions *</label>
                        <input id="f-slots" name="slots" type="number" min="1" required>
                    </div>

                    <div>
                        <label>Expected joining date</label>
                        <input id="f-joining" name="joining" type="date">
                    </div>

                    <div>
                        <label>Contract duration months</label>
                        <input id="f-contract_months" name="contract_months" type="number" min="0">
                    </div>

                    <div>
                        <label>Joining port</label>
                        <input id="f-port" name="port">
                    </div>

                    <div>
                        <label>Vacancy status</label>
                        <select id="f-status" name="status">
                            <option value="Open">Open</option>
                            <option value="On hold">On hold</option>
                            <option value="Closed">Closed</option>
                        </select>
                    </div>

                    <div class="full">
                        <label>Principal / client notes</label>
                        <textarea id="f-notes" name="notes"></textarea>
                    </div>

                </div>
            </div>

            <div class="modalfoot">
                <button class="btn" type="button" onclick="closeModal()">Cancel</button>
                <button class="btn primary" type="submit" id="submit-btn">
                    Save vacancy
                </button>
            </div>

        </form>
    </dialog>
@endsection
@section('js')
    <script>
        $(document).on('click', '.modal-btn', function() {

            let vacancy = $(this).data('vacancy') || {};

            let isEdit = !!vacancy.id;

            let $modal = $('.vacancy-modal');
            let $form = $modal.find('#editor');

            // Reset form
            $form[0].reset();

            $('#formerror').html('');

            // Set form action
            $form.attr(
                'action',
                isEdit ?
                $(this).data('url') :
                "{{ route('admin.vacancies.store') }}"
            );

            // Set HTTP method
            $('#form-method').val(isEdit ? 'PUT' : 'POST');

            // Modal title
            $('#modal-title').text(
                isEdit ? 'Edit vacancy' : 'New vacancy'
            );

            // Submit button
            $('#submit-btn').text(
                isEdit ? 'Update vacancy' : 'Save vacancy'
            );

            // Field mapping
            let fields = {
                title: 'title',
                client: 'client',
                vessel: 'vessel',
                imo: 'imo',
                rank_id: 'rank_id',
                type: 'type',
                nationality: 'nationality',
                min_months: 'min_months',
                salary: 'salary',
                slots: 'slots',
                joining: 'joining',
                contract_months: 'contract_months',
                port: 'port',
                status: 'status',
                notes: 'notes',
            };

            // Populate form
            $.each(fields, function(inputName, dbField) {

                let value = vacancy[dbField] ?? '';

                if (inputName === 'joining' && value) {
                    value = value.substring(0, 10);
                }

                $form.find('[name="' + inputName + '"]').val(value);
            });

            // Open modal
            $modal[0].showModal();
        });
    </script>
@endsection
