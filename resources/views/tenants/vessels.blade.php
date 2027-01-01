@extends('layouts.tenant')
@section('workspace-title','Vessel Management')

@section('content')
    <div id="page">

        <div class="head">
            <div>
                <div class="eyebrow">Administration</div>
                <h1>Vessel Management</h1>
            </div>
            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vessels.create'))
                <div class="actions">
                    <button type="button" class="btn primary modal-btn" data-vessel="{}" data-target=".vessel-modal">

                        + New Vessel

                    </button>
                </div>
            @endif
        </div>

        {{-- Search and Filters --}}
        <div class="card" style="margin-bottom:15px;padding:15px;">

            <form action="{{ route('admin.vessels.index') }}" method="GET">

                <div
                    style="
                display:grid;
                grid-template-columns:2fr 1fr 1fr auto auto;
                gap:10px;
                align-items:end;
            ">

                    <div>
                        <label>Search Vessel</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Name, IMO number, flag...">
                    </div>

                    <div>
                        <label>Vessel Type</label>

                        <select name="vessel_type">
                            <option value="">All Types</option>

                            @foreach ($vessel_types as $type)
                                <option value="{{ $type }}" {{ request('vessel_type') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label>Status</label>

                        <select name="status">
                            <option value="">All Status</option>

                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn primary">
                        Search
                    </button>

                    <a href="{{ route('admin.vessels.index') }}" class="btn">
                        Reset
                    </a>

                </div>

            </form>

        </div>

        {{-- Vessel Table --}}
        <div class="card">

            <div class="tablewrap">

                <table>
                    <thead>
                        <tr>
                            <th style="width:60px">#</th>
                            <th>Vessel Name</th>
                            <th>IMO Number</th>
                            <th>Vessel Type</th>
                            <th>Flag</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th style="width:150px;text-align:center">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($vessels as $vessel)
                            <tr>

                                <td>
                                    {{ $loop->iteration + ($vessels->firstItem() - 1) }}
                                </td>

                                <td>
                                    <strong>{{ $vessel->name }}</strong>
                                </td>

                                <td>
                                    {{ $vessel->imo_number ?: '—' }}
                                </td>

                                <td>
                                    {{ $vessel->vessel_type ?: '—' }}
                                </td>

                                <td>
                                    {{ $vessel->flag ?: '—' }}
                                </td>

                                <td>
                                    <span class="badge {{ $vessel->status ? 'success' : 'danger' }}">
                                        {{ $vessel->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $vessel->created_at?->format('Y-m-d') }}
                                </td>

                                <td>
                                    <div class="actions" style="display:flex;justify-content:center;gap:.5rem">
                                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vessels.create'))
                                            <button type="button" class="btn primary modal-btn" data-target=".vessel-modal"
                                                data-url="{{ route('agency.vessels.update', $vessel->id) }}"
                                                data-vessel="{{ $vessel->toJson() }}">

                                                Edit

                                            </button>
                                        @endif
                                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vessels.delete'))
                                            <form action="{{ route('admin.vessels.destroy', $vessel->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this vessel?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn danger">
                                                    Delete
                                                </button>

                                            </form>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty">
                                    No vessels found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            @if ($vessels->hasPages())
                <x-custom-pagination :data="$vessels" />
            @endif

        </div>
    </div>


    {{-- Add / Edit Vessel Modal --}}
    <dialog id="modal" class="vessel-modal">

        <form id="editor" method="POST">

            @csrf

            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="modalhead">

                <h2 id="modal-title" style="margin:0">
                    New Vessel
                </h2>

                <button class="btn" type="button" onclick="closeModal()">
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

                <button class="btn" type="button" onclick="closeModal()">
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


        $(document).on('click', '.modal-btn', function() {
  
            let vessel = $(this).data('vessel') || {};

            let isEdit = !!vessel.id;

            let $modal = $('.vessel-modal');
            let $form = $modal.find('#editor');

            // Reset form
            $form[0].reset();

            $('#formerror').html('');

            // Form action
            $form.attr(
                'action',
                isEdit ?
                $(this).data('url') :
                "{{ route('agency.vessels.store')}}"
            );

            // HTTP method
            $('#form-method').val(isEdit ? 'PUT' : 'POST');

            // Modal title
            $('#modal-title').text(
                isEdit ? 'Edit Vessel' : 'New Vessel'
            );

            // Submit button
            $('#submit-btn').text(
                isEdit ? 'Update Vessel' : 'Save Vessel'
            );

            // Fields
            let fields = [
                'name',
                'imo_number',
                'vessel_type',
                'flag',
                'status'
            ];

            // Populate form
            $.each(fields, function(index, field) {

                let value = vessel[field] ?? '';

                if (field === 'vessel_type') {

                    let $select = $form.find('[name="vessel_type"]');

                    // Check whether vessel type exists in predefined options
                    let exists = $select.find('option').filter(function() {
                        return $(this).val() === value;
                    }).length > 0;

                    if (exists) {
                        $select.val(value);
                        $form.find('#other-vessel-wrapper').hide();
                        $form.find('[name="other_vessel_type"]').val('');
                    } else {
                        // Custom vessel type
                        $select.val('Other');

                        $form.find('#other-vessel-wrapper').show();
                        $form.find('[name="other_vessel_type"]').val(value);
                    }

                    return;
                }

                if (field === 'status') {
                    value = String(Number(value));
                }

                $form.find('[name="' + field + '"]').val(value);

                console.log(value);

            });
            // Open modal
            $modal[0].showModal();
        });

        function closeModal() {
            $('.vessel-modal')[0].close();
        }
    </script>
@endsection
