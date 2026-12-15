
@extends('layouts.admin')

@section('content')

<div id="page">

    <div class="head">
        <div>
            <div class="eyebrow">Administration</div>
            <h1>Vessel Management</h1>
            <div class="muted">
                Manage maritime vessels and their availability.
            </div>
        </div>
        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vessels.create'))
        <div class="actions">
            <button type="button"
                class="btn primary modal-btn"
                data-vessel="{}">

                + New Vessel

            </button>
        </div>
        @endif
    </div>

    {{-- Search and Filters --}}
    <div class="card" style="margin-bottom:15px;padding:15px;">

        <form action="{{ route('admin.vessels.index') }}"
            method="GET">

            <div style="
                display:grid;
                grid-template-columns:2fr 1fr 1fr auto auto;
                gap:10px;
                align-items:end;
            ">

                <div>
                    <label>Search Vessel</label>
                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Name, IMO number, flag...">
                </div>

                <div>
                    <label>Vessel Type</label>

                    <select name="vessel_type">
                        <option value="">All Types</option>

                        @foreach($vessel_types as $type)
                            <option value="{{ $type }}"
                                {{ request('vessel_type') == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label>Status</label>

                    <select name="status">
                        <option value="">All Status</option>

                        <option value="1"
                            {{ request('status') === '1' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0"
                            {{ request('status') === '0' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn primary">
                    Search
                </button>

                <a href="{{ route('admin.vessels.index') }}"
                    class="btn">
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
                                <div class="actions"
                                    style="display:flex;justify-content:center;gap:.5rem">
                                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vessels.create'))
                                    <button
                                        type="button"
                                        class="btn primary modal-btn"
                                        data-url="{{ route('admin.vessels.update', $vessel->id) }}"
                                        data-vessel="{{ $vessel->toJson() }}">

                                        Edit

                                    </button>
                                    @endif
                                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vessels.delete'))
                                    <form
                                        action="{{ route('admin.vessels.destroy', $vessel->id) }}"
                                        method="POST"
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

        @if($vessels->hasPages())
            <x-custom-pagination :data="$vessels" />
        @endif

    </div>

    <footer>
        MARITIME UNIFIED HRMS • Vessel Management
    </footer>

</div>


{{-- Add / Edit Vessel Modal --}}
<dialog id="modal" class="vessel-modal">

    <form id="editor" method="POST">

        @csrf

        <input type="hidden"
            name="_method"
            id="form-method"
            value="POST">

        <div class="modalhead">

            <h2 id="modal-title" style="margin:0">
                New Vessel
            </h2>

            <button class="btn"
                type="button"
                onclick="closeModal()">
                ✕
            </button>

        </div>

        <div class="modalbody">

            <div class="error"
                id="formerror"
                role="alert"></div>

            <div class="formgrid">

                <div class="full">
                    <label>Vessel Name *</label>

                    <input type="text"
                        name="name"
                        id="f-name"
                        placeholder="Enter vessel name"
                        required>
                </div>

                <div>
                    <label>IMO Number</label>

                    <input type="text"
                        name="imo_number"
                        id="f-imo_number"
                        placeholder="Example: 9876543">
                </div>

                <div>
                    <label>Vessel Type</label>

                    <select name="vessel_type"
                        id="f-vessel_type">

                        <option value="">Select Type</option>
                        <option value="Bulk Carrier">Bulk Carrier</option>
                        <option value="Container">Container</option>
                        <option value="Oil Tanker">Oil Tanker</option>
                        <option value="Chemical Tanker">Chemical Tanker</option>
                        <option value="LNG Carrier">LNG Carrier</option>
                        <option value="LPG Carrier">LPG Carrier</option>
                        <option value="General Cargo">General Cargo</option>
                        <option value="Ro-Ro">Ro-Ro</option>
                        <option value="Passenger">Passenger</option>
                        <option value="Other">Other</option>

                    </select>
                </div>

                <div class="full">
                    <label>Flag / Country</label>

                    <input type="text"
                        name="flag"
                        id="f-flag"
                        placeholder="Example: Panama">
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

            <button class="btn"
                type="button"
                onclick="closeModal()">
                Cancel
            </button>

            <button class="btn primary"
                type="submit"
                id="submit-btn">
                Save Vessel
            </button>

        </div>

    </form>

</dialog>

@endsection


@section('js')

<script>

    $(document).on('click', '.modal-btn', function () {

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
            isEdit
                ? $(this).data('url')
                : "{{ route('admin.vessels.store') }}"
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
        $.each(fields, function (index, field) {

    let value = vessel[field] ?? '';

    if (field === 'status') {
        value = String(Number(value));
    }

    $form.find('[name="' + field + '"]').val(value);

});
        // Open modal
        $modal[0].showModal();

    });

    function closeModal() {
        $('.vessel-modal')[0].close();
    }

</script>

@endsection
