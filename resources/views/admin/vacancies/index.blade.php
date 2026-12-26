@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Principal demand</div>
                <h1>Vacancies &amp; matching</h1>
                <div class="muted">Match results are advisory; screening and principal approval remain mandatory.</div>
            </div>
            <div class="actions">
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vacancies.create'))
                    <button type="button" class="primary btn modal-btn" data-vacancy="{}" data-target=".vacancy-modal">
                        + New vacancy
                    </button>
                @endif
            </div>
        </div>
        <div class="card">
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Vacancy / Principal</th>
                            <th>Rank / Vessel / Imo </th>
                            <th>Salary / Joining</th>
                            <th>Positions / Status</th>
                            <th style="width: fit-content;text-align: center;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($vacancies as $vacancy)
                            <tr>
                                <td>
                                    <strong>{{ $vacancy->title }}</strong><br>
                                    {{ $vacancy->client }}
                                    <br>
                                    <small>{{ $vacancy->vacancy_code }}</small>
                                </td>

                                <td>
                                    {{ $vacancy->rank->name }}<br>
                                    {{ $vacancy->vessel->name ?? '' }}
                                    · {{ $vacancy->vessel->vessel_type ?? '' }}
                                    ({{ $vacancy->vessel->imo_number }})
                                </td>

                                <td>
                                    USD {{ number_format($vacancy->salary ?? 0, 2) }}
                                    <br>
                                    {{ $vacancy->joining?->format('Y-m-d') ?? 'Not specified' }}
                                </td>

                                <td>
                                    {{ $vacancy->joined }} / {{ $vacancy->slots }} joined
                                    <br>

                                    <span
                                        class="badge
                            {{ $vacancy->status === 'Open' ? 'success' : ($vacancy->status === 'Closed' ? 'danger' : 'warn') }}">
                                        {{ $vacancy->status }}
                                    </span>

                                    <br>
                                    <small>
                                        {{ $vacancy->remaining_slots }} positions remaining
                                    </small>
                                </td>

                                <td>
                                    <div class="actions"
                                        style="display:flex;align-items: center; gap: 0.5rem; width: fit-content; justify-content: center; margin: 0 auto;">

                                        {{-- Edit --}}
                                        @if ($vacancy->status == 'Open')
                                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vacancies.edit'))
                                                <button data-url="{{ route('admin.vacancies.update', $vacancy->id) }}"
                                                    data-vacancy="{{ json_encode($vacancy) }}"
                                                    data-vessel-name="{{ $vacancy->vessel?->name }}" type="button"
                                                    class="btn primary modal-btn" data-target=".vacancy-modal">
                                                    Edit
                                                </button>
                                            @endif
                                        @endif

                                        {{-- Candidates --}}
                                        @if ($vacancy->applications->count() > 0)
                                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vacancies.view'))
                                                <a href="{{ route('admin.vacancies.applications', $vacancy->id) }}"
                                                    class="btn good">
                                                    Candidates
                                                </a>
                                            @endif
                                        @else
                                            {{-- Delete --}}
                                            @if ($vacancy->status == 'Open')
                                                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vacancies.delete'))
                                                    <form action="{{ route('admin.vacancies.destroy', $vacancy->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Are you sure you want to delete this vacancy?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn danger">
                                                            Delete
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        @endif

                                        {{-- Match --}}
                                        @if ($vacancy->status == 'Open')
                                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vacancies.match'))
                                                <a href="{{ route('admin.vacancies.match', $vacancy->id) }}"
                                                    class="btn">
                                                    Match
                                                </a>
                                            @endif
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="empty">
                                    No vacancies found / কোনো ভ্যাকেন্সি নেই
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
                        <select id="f-vessel" name="vessel_id" required>
                            <option value="">Select Vessel</option>

                            @foreach ($vessels as $vessel)
                                <option value="{{ $vessel->id }}">
                                    {{ $vessel->name }}
                                </option>
                            @endforeach
                        </select>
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
        $(document).ready(function() {

            const $modal = $('.vacancy-modal');
            const $form = $('#editor');
            const $vessel = $('#f-vessel');

            // Initialize Select2 only once
            $vessel.select2({
                placeholder: 'Search vessel name...',
                allowClear: true,
                width: '100%',
                dropdownParent: $modal,

                ajax: {
                    url: "{{ route('admin.ajax.vessels') }}",
                    dataType: 'json',
                    delay: 300,

                    data: function(params) {
                        return {
                            q: params.term || '',
                            page: params.page || 1
                        };
                    },

                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: data.pagination
                        };
                    },

                    cache: true
                },

                minimumInputLength: 1
            });


            // Open modal
            $(document).on('click', '.modal-btn', function() {

                let vacancy = $(this).data('vacancy') || {};
                let vesselName = $(this).data('vessel-name') || '';

                let isEdit = !!vacancy.id;

                let $button = $(this);

                // Reset form
                $form[0].reset();

                $('#formerror').html('');

                // Reset Select2
                $vessel.val(null).trigger('change');

                // Form action
                $form.attr(
                    'action',
                    isEdit ?
                    $button.data('url') :
                    "{{ route('admin.vacancies.store') }}"
                );

                // HTTP method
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
                    notes: 'notes'
                };

                // Populate normal fields
                $.each(fields, function(inputName, dbField) {

                    let value = vacancy[dbField] ?? '';

                    if (inputName === 'joining' && value) {
                        value = value.substring(0, 10);
                    }

                    $form.find('[name="' + inputName + '"]').val(value);

                });

                // Set existing vessel in edit mode
                if (isEdit && vacancy.vessel_id) {

                    let option = new Option(
                        vesselName,
                        vacancy.vessel_id,
                        true,
                        true
                    );

                    $vessel.append(option).trigger('change');

                }

                // Open modal
                $modal[0].showModal();

            });


            // Close modal
            window.closeModal = function() {

                $modal[0].close();

            };

        });
    </script>
@endsection
