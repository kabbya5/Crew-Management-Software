@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Principal demand</div>
                <h1>Vacancies &amp; Matching</h1>
            </div>
            <div class="actions">
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vessels.create'))
                    <div class="actions">
                        <button type="button" class="btn primary modal-btn" data-target=".vessel-modal" data-vessel="{}">

                            + New Vessel

                        </button>
                    </div>
                @endif

                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vacancies.create'))
                    <button type="button" class="primary btn modal-btn" data-vacancy="{}" data-target=".vacancy-modal">
                        + New Vacancy
                    </button>
                @endif
            </div>
        </div>

        <div class="card">
            <form action="{{ route('admin.vacancies.index') }}" method="GET">
                <div class="filterbar">

                    <label>
                        Rank
                        <select name="rank_id">
                            <option value=""> Select Rank </option>
                            @foreach ($ranks as $rank)
                                <option value="{{ $rank->id }}" {{ request('rank_id') == $rank->id ? 'selected' : '' }}>
                                    {{ $rank->name }} </option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        Vessel
                        <select name="vessel_id">
                            <option value=""> Select Vessel </option>
                            @foreach ($vessels as $vessel)
                                <option value="{{ $vessel->id }}"
                                    {{ request('vessel_id') == $vessel->id ? 'selected' : '' }}> {{ $vessel->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        Status
                        <select name="status">
                            <option value="Open" {{ $status == 'Open' ? 'selected' : ' ' }}>
                                Open
                            </option>
                            <option value="Completed" {{ $status == 'Completed' ? 'selected' : ' ' }}>
                                Completed
                            </option>
                            <option value="On hold" {{ $status == 'On hold' ? 'selected' : ' ' }}>
                                On hold
                            </option>
                            <option value="Closed" {{ $status == 'Closed' ? 'selected' : ' ' }}>
                                Closed
                            </option>
                        </select>
                    </label>

                    <button type="submit" class="btn primary">Filter</button>

                    <a href="{{ route('admin.vacancies.index') }}" class="btn">
                        Reset
                    </a>

                </div>
            </form>
        </div>

        <div class="card">
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Vacancy / Principal</th>
                            <th>Rank / Vessel / Imo </th>
                            <th>Positions / Status</th>
                            <th> Bonus </th>
                            <th>Salary / Joining</th>
                            
                            <th style="width: fit-content;text-align: center;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($vacancies as $vacancy)
                            <tr>  
                                <td>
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

                                <td style="text-align: left">
                                    <div>
                                        <strong>Basic :</strong> {{ number_format($vacancy->basic_salary ?? 0, 2) }}
                                    </div>
                                    <div><strong>Leave_pay:</strong>
                                        {{ number_format($vacancy->leave_pay ?? 0, 2) }}</div>
                                    <div><strong>Allowance:</strong>
                                        {{ number_format($vacancy->allowance ?? 0, 2) }}</div>
                                    
                                    <div><strong>Overtime:</strong>
                                        {{ number_format($vacancy->overtime ?? 0, 2) }}</div>
                                </td>

                                <td>
                                    USD {{ number_format($vacancy->salary ?? 0, 2) }}
                                    <br>
                                    {{ $vacancy->deadline?->format('Y-m-d') ?? 'Not specified' }}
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
                                        @if ($vacancy->applications->where('status', 'onborded')->count() > 0)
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

    </div>

    <dialog id="modal" class="vacancy-modal">
        <form id="editor" method="POST">

            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="modalhead">
                <h2 id="modal-title" style="margin:0">New Vacancy</h2>
                <button class="btn" type="button" onclick="closeModal()">✕</button>
            </div>

            <div class="modalbody">
                <div class="error" id="formerror" role="alert"></div>

                <div class="formgrid">
                    <div>
                        <label>Principal / Client *</label>
                        <input id="f-client" name="client" required>
                    </div>

                    <div>
                        <label>Vessel Name *</label>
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
                        <label>Required Rank *</label>
                        <select id="f-rank_id" name="rank_id" required>
                            @foreach ($ranks as $rank)
                                <option value="{{ $rank->id }}">{{ $rank->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Minimum Rank Months</label>
                        <input id="f-min_months" name="min_months" type="number" min="0" step="any">
                    </div>

                    <div>
                        <label>Number of Positions *</label>
                        <input id="f-slots" name="slots" type="number" min="1" required>
                    </div>

                    <div>
                        <label>Deadline</label>
                        <input id="f-deadline" name="deadline" type="date">
                    </div>

                    <div>
                        <label>Contract duration months</label>
                        <input id="f-contract_months" name="contract_months" type="text">
                    </div>

                    <div>
                        <label>Joining Port</label>
                        <input id="f-port" name="port">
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

                    <div>
                        <label>Monthly Salary USD</label>
                        <input id="f-salary" name="salary" type="number" min="0" step="any">
                    </div>

                    <div>
                        <label>Vacancy Status</label>
                        <select id="f-status" name="status">
                            <option value="Open">Open</option>
                            <option value="On hold">On hold</option>
                            <option value="Closed">Closed</option>
                        </select>
                    </div>

                    <div class="full">
                        <label>Principal / Client Notes</label>
                        <textarea id="f-notes" name="notes"></textarea>
                    </div>

                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vessels.is_pinned'))
                        <div>
                            <label>
                                <input type="checkbox" id="f-is_pinned" name="is_pinned" value="0">
                                Pin This Vacancy
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="modalfoot">
                <button class="btn" type="button" onclick="closeModal()">Cancel</button>
                <button class="btn primary" type="submit" id="submit-btn">
                    Save Vacancy
                </button>
            </div>

        </form>
    </dialog>

    {{-- Add / Edit Vessel Modal --}}
    <dialog class="vessel-modal">

        <form id="editor" method="POST" action="{{ route('admin.vessels.store') }}">

            @csrf

            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="modalhead">

                <h2 id="modal-title" style="margin:0">
                    New Vessel
                </h2>

                <button class="btn" type="button" onclick="closeModal('.vessel-modal')">
                    ✕
                </button>

            </div>

            <div class="modalbody">

                <div class="error" id="formerror" role="alert"></div>

                <div class="formgrid">

                    <div class="full">
                        <label>Vessel Name *</label>

                        <input type="text" name="name" id="f-name" placeholder="Enter vessel name" required>
                    </div>

                    <div>
                        <label>IMO Number</label>

                        <input type="text" name="imo_number" id="f-imo_number" placeholder="Example: 9876543">
                    </div>

                    <div>
                        <label>Vessel Type</label>

                        <select name="vessel_type" id="f-vessel_type">
                            <option value="">Select Vessel Type</option>
                            <option value="Bulk Carrier">Bulk Carrier</option>
                            <option value="Container Ship">Container Ship</option>
                            <option value="General Cargo Ship">General Cargo Ship</option>
                            <option value="Multipurpose Vessel (MPP)">Multipurpose Vessel (MPP)</option>
                            <option value="Heavy Lift Vessel">Heavy Lift Vessel</option>
                            <option value="Reefer Vessel">Reefer Vessel</option>

                            <option value="Crude Oil Tanker">Crude Oil Tanker</option>
                            <option value="Product Tanker">Product Tanker</option>
                            <option value="Chemical Tanker">Chemical Tanker</option>
                            <option value="Oil/Chemical Tanker">Oil/Chemical Tanker</option>
                            <option value="Asphalt Tanker">Asphalt Tanker</option>
                            <option value="Bunker Tanker">Bunker Tanker</option>

                            <option value="LNG Carrier">LNG Carrier</option>
                            <option value="LPG Carrier">LPG Carrier</option>
                            <option value="Ethylene Carrier">Ethylene Carrier</option>
                            <option value="Ammonia Carrier">Ammonia Carrier</option>
                            <option value="Liquid CO₂ Carrier">Liquid CO₂ Carrier</option>

                            <option value="Platform Supply Vessel (PSV)">Platform Supply Vessel (PSV)</option>
                            <option value="Anchor Handling Tug Supply (AHTS)">Anchor Handling Tug Supply (AHTS)</option>
                            <option value="Offshore Supply Vessel (OSV)">Offshore Supply Vessel (OSV)</option>
                            <option value="Diving Support Vessel (DSV)">Diving Support Vessel (DSV)</option>
                            <option value="Crew Transfer Vessel (CTV)">Crew Transfer Vessel (CTV)</option>
                            <option value="Emergency Response and Rescue Vessel (ERRV)">Emergency Response and Rescue
                                Vessel (ERRV)</option>
                            <option value="Service Operation Vessel (SOV)">Service Operation Vessel (SOV)</option>

                            <option value="FPSO">FPSO</option>
                            <option value="FSO">FSO</option>
                            <option value="FSRU">FSRU</option>
                            <option value="FLNG">FLNG</option>
                            <option value="Drillship">Drillship</option>
                            <option value="Jack-up Rig">Jack-up Rig</option>
                            <option value="Semi-submersible Rig">Semi-submersible Rig</option>

                            <option value="Cruise Ship">Cruise Ship</option>
                            <option value="Passenger Ferry">Passenger Ferry</option>
                            <option value="Ro-Pax Vessel">Ro-Pax Vessel</option>
                            <option value="Ocean Liner">Ocean Liner</option>
                            <option value="High-Speed Passenger Craft">High-Speed Passenger Craft</option>
                            <option value="River Cruise Vessel">River Cruise Vessel</option>

                            <option value="Ro-Ro Cargo Vessel">Ro-Ro Cargo Vessel</option>
                            <option value="Pure Car Carrier (PCC)">Pure Car Carrier (PCC)</option>
                            <option value="Pure Car and Truck Carrier (PCTC)">Pure Car and Truck Carrier (PCTC)
                            </option>
                            <option value="Livestock Carrier">Livestock Carrier</option>
                            <option value="Cement Carrier">Cement Carrier</option>
                            <option value="Woodchip Carrier">Woodchip Carrier</option>
                            <option value="Log Carrier">Log Carrier</option>

                            <option value="Harbour Tug">Harbour Tug</option>
                            <option value="Ocean-going Tug">Ocean-going Tug</option>
                            <option value="Pusher Tug">Pusher Tug</option>
                            <option value="Cargo Barge">Cargo Barge</option>
                            <option value="Tank Barge">Tank Barge</option>
                            <option value="Inland Cargo Vessel">Inland Cargo Vessel</option>
                            <option value="Landing Craft">Landing Craft</option>

                            <option value="Dredger">Dredger</option>
                            <option value="Cable Laying Vessel">Cable Laying Vessel</option>
                            <option value="Pipe Laying Vessel">Pipe Laying Vessel</option>
                            <option value="Crane Vessel">Crane Vessel</option>
                            <option value="Survey Vessel">Survey Vessel</option>
                            <option value="Research Vessel">Research Vessel</option>
                            <option value="Salvage Vessel">Salvage Vessel</option>
                            <option value="Wind Turbine Installation Vessel">Wind Turbine Installation Vessel</option>
                            <option value="Icebreaker">Icebreaker</option>

                            <option value="Fishing Trawler">Fishing Trawler</option>
                            <option value="Longliner">Longliner</option>
                            <option value="Purse Seiner">Purse Seiner</option>
                            <option value="Factory Fishing Vessel">Factory Fishing Vessel</option>
                            <option value="Fish Carrier">Fish Carrier</option>

                            <option value="Aircraft Carrier">Aircraft Carrier</option>
                            <option value="Destroyer">Destroyer</option>
                            <option value="Frigate">Frigate</option>
                            <option value="Corvette">Corvette</option>
                            <option value="Submarine">Submarine</option>
                            <option value="Patrol Vessel">Patrol Vessel</option>
                            <option value="Coast Guard Vessel">Coast Guard Vessel</option>
                            <option value="Naval Auxiliary Vessel">Naval Auxiliary Vessel</option>

                            <option value="Yacht">Yacht</option>
                            <option value="Superyacht">Superyacht</option>
                            <option value="Sailing Yacht">Sailing Yacht</option>
                            <option value="Motor Yacht">Motor Yacht</option>
                            <option value="Pleasure Craft">Pleasure Craft</option>

                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div id="other-vessel-wrapper" style="display: none;">
                        <label for="f-other_vessel_type">Specify Vessel Type</label>
                        <input type="text" name="other_vessel_type" id="f-other_vessel_type"
                            placeholder="Enter vessel type">
                    </div>

                    <div class="full">
                        <label>Flag / Country</label>

                        <input type="text" name="flag" id="f-flag" placeholder="Example: Panama">
                    </div>

                    <div class="full">
                        <label>Status</label>

                        <select name="status" id="f-status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                </div>

            </div>

            <div class="modalfoot">

                <button class="btn" type="button" onclick="closeModal('.vessel-modal')">
                    Cancel
                </button>

                <button class="btn primary" type="submit" id="submit-btn">
                    Save Vessel
                </button>

            </div>

        </form>

    </dialog>
@endsection
@section('js')
    <script>
        $('#f-vessel_type').on('change', function() {
            const isOther = $(this).val() === 'Other';

            $('#other-vessel-wrapper').toggle(isOther);

            $('#f-other_vessel_type')
                .prop('required', isOther);

            if (!isOther) {
                $('#f-other_vessel_type').val('');
            }
        });

        $(document).on('input', '#f-basic-salary, #f-allowance, #f-leave-pay, #f-overtime', function() {

            let basicSalary = parseFloat($('#f-basic-salary').val()) || 0;
            let allowance = parseFloat($('#f-allowance').val()) || 0;
            let leavePay = parseFloat($('#f-leave-pay').val()) || 0;
            let overtime = parseFloat($('#f-overtime').val()) || 0;

            let grossSalary = basicSalary + allowance + leavePay + overtime;

            $('#f-salary').val(grossSalary.toFixed(2));
        });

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

            $('#f-is_pinned').on('change', function() {
                $(this).val(this.checked ? 1 : 0);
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
                    client: 'client',
                    rank_id: 'rank_id',
                    type: 'type',
                    min_months: 'min_months',
                    salary: 'salary',
                    slots: 'slots',
                    deadline: 'deadline',
                    contract_months: 'contract_months',
                    port: 'port',

                    basic_salary: 'basic_salary',
                    allowance: 'allowance',
                    leave_pay: 'leave_pay',
                    overtime: 'overtime',

                    status: 'status',
                    notes: 'notes',
                    is_pinned: 'is_pinned',
                };

                // Populate normal fields
                $.each(fields, function(inputName, dbField) {

                    let value = vacancy[dbField] ?? '';

                    if (inputName === 'is_pinned') {
                        $('#f-is_pinned').val(Number(value));
                        $form.find('[name="is_pinned"]')
                            .prop('checked', Number(value) === 1);

                        return;
                    }

                    if (inputName === 'deadline' && value) {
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

            });
        });
    </script>
@endsection
