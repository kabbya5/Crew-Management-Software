@extends('layouts.admin')

@section('title', 'Coordination Logs')

@section('content')

    <div id="page">

        <div class="head">
            <div>
                <div class="eyebrow">Three-office operations</div>
                <h1>Bangladesh–China–Dubai coordination</h1>
                <div class="muted">
                    Internal notes only. Saving a log does not send a WeChat, WhatsApp or email message.
                </div>
            </div>

            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('coordination_logs.create'))
                <button type="button" class="btn primary modal-btn" data-log="{}">
                    + Coordination note
                </button>
            @endif
        </div>

        <div class="card">
            <form id="coordination-filter-form" method="GET" action="{{ route('admin.coordination-logs.index') }}"
                class="user-filter-form filters">

                {{-- Search --}}
                <input type="text" name="search" id="search" class="form-control"
                    placeholder="Search coordination, crew ID, name or phone..." value="{{ request('search') }}"
                    autocomplete="off">

                {{-- Date From --}}
                <input type="date" name="date_from" id="date_from" class="form-control"
                    value="{{ request('date_from') }}" title="Date From">

                {{-- Date To --}}
                <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}"
                    title="Date To">

                {{-- From Office --}}
                <select name="from_office" id="from_office" class="form-control">
                    <option value="">All From Offices</option>
                    @foreach (['Bangladesh', 'China', 'Dubai'] as $office)
                        <option value="{{ $office }}" @selected(request('from_office') == $office)>
                            {{ $office }}
                        </option>
                    @endforeach
                </select>

                {{-- To Office --}}
                <select name="to_office" id="to_office" class="form-control">
                    <option value="">All To Offices</option>
                    @foreach (['Bangladesh', 'China', 'Dubai'] as $office)
                        <option value="{{ $office }}" @selected(request('to_office') == $office)>
                            {{ $office }}
                        </option>
                    @endforeach
                </select>

                {{-- Channel --}}
                <select name="channel" id="channel" class="form-control">
                    <option value="">All Channels</option>
                    <option value="internal" @selected(request('channel') == 'internal')>
                        Internal
                    </option>
                    <option value="wechat" @selected(request('channel') == 'wechat')>
                        WeChat
                    </option>
                    <option value="whatsapp" @selected(request('channel') == 'whatsapp')>
                        WhatsApp
                    </option>
                    <option value="email" @selected(request('channel') == 'email')>
                        Email
                    </option>
                </select>

                <div class="filter-actions">
                    <button type="submit" class="btn primary">
                        Search
                    </button>

                    <a href="{{ route('admin.coordination-logs.index') }}" class="btn secondary">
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
                            <th>When / Crew</th>
                            <th>Coordination</th>
                            <th>Channel / Recorded by</th>
                            <th>Note</th>
                            <th style="width:150px;text-align:center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>
                                    {{ $log->coordinated_at?->format('Y-m-d H:i') }}
                                    <br>
                                    {{ $log->crew?->full_name ?? 'General / No crew' }}
                                </td>

                                <td>
                                    {{ $log->from_office }}
                                    →
                                    {{ $log->to_office }}
                                </td>

                                <td>
                                    <span class="badge">
                                        {{ ucfirst($log->channel) }}
                                    </span>
                                    <br>
                                    {{ $log->user?->name ?? 'Unknown user' }}
                                </td>

                                <td>
                                    {{ $log->note }}
                                </td>

                                <td>
                                    <div class="actions" style="display:flex;justify-content:center;gap:.5rem">
                                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('coordination_logs.edit'))
                                            <button type="button" class="btn primary modal-btn"
                                                data-url="{{ route('admin.coordination-logs.update', $log->id) }}"
                                                data-log="{{ $log->toJson() }}">
                                                Edit
                                            </button>
                                        @endif
                                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('coordination_logs.delete'))
                                            <form action="{{ route('admin.coordination-logs.destroy', $log->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this coordination note?')">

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
                                <td colspan="5" class="empty">
                                    No coordination notes found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <x-custom-pagination :data="$logs" />
            @endif
        </div>

        <footer>
            MARITIME UNIFIED HRMS • Coordination Management
        </footer>

    </div>


    {{-- Add / Edit Coordination Modal --}}

    <dialog id="modal" class="coordination-modal">

        <form id="editor" method="POST">

            @csrf

            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="modalhead">
                <h2 id="modal-title" style="margin:0">
                    New coordination note
                </h2>

                <button type="button" class="btn" onclick="closeModal()" aria-label="Close">
                    ✕
                </button>
            </div>

            <div class="modalbody">

                <div class="error" id="formerror" role="alert"></div>

                <div class="formgrid">

                    <div>
                        <label>Related crew (optional)</label>

                        <select name="crew_id" id="f-crew">
                            <option value="">General / no crew</option>

                            @foreach ($crews as $crew)
                                <option value="{{ $crew->id }}">
                                    {{ $crew->crew_id }} - {{ $crew->full_name }} - {{ $crew->mobile }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Date and time *</label>

                        <input type="datetime-local" name="coordinated_at" id="f-date" required>
                    </div>

                    <div>
                        <label>From office *</label>

                        <select name="from_office" id="f-from" required>
                            <option value="">Select office</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="China">China</option>
                            <option value="Dubai">Dubai</option>
                        </select>
                    </div>

                    <div>
                        <label>To office *</label>

                        <select name="to_office" id="f-to" required>
                            <option value="">Select office</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="China">China</option>
                            <option value="Dubai">Dubai</option>
                        </select>
                    </div>

                    <div class="full">
                        <label>Communication channel *</label>

                        <select name="channel" id="f-channel" required>
                            <option value="internal">Internal</option>
                            <option value="wechat">WeChat</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="email">Email</option>
                        </select>
                    </div>

                    <div class="full">
                        <label>Coordination note *</label>

                        <textarea name="note" id="f-note" placeholder="Write coordination details..." required></textarea>
                    </div>

                </div>
            </div>

            <div class="modalfoot">

                <button type="button" class="btn" onclick="closeModal()">
                    Cancel
                </button>

                <button class="primary btn" type="submit" id="submit-btn">
                    Save note
                </button>

            </div>

        </form>

    </dialog>

@endsection


@section('js')

    <script>
        $(document).on('click', '.modal-btn', function() {

            let log = $(this).data('log') || {};

            let isEdit = !!log.id;

            let $modal = $('.coordination-modal');
            let $form = $modal.find('#editor');

            // Reset form
            $form[0].reset();

            $('#formerror').html('');

            // Form action
            $form.attr(
                'action',
                isEdit ?
                $(this).data('url') :
                "{{ route('admin.coordination-logs.store') }}"
            );

            // HTTP method
            $('#form-method').val(isEdit ? 'PUT' : 'POST');

            // Modal title
            $('#modal-title').text(
                isEdit ? 'Edit coordination note' : 'New coordination note'
            );

            // Submit button
            $('#submit-btn').text(
                isEdit ? 'Update note' : 'Save note'
            );

            // Field mapping
            let fields = {
                crew_id: 'crew_id',
                coordinated_at: 'coordinated_at',
                from_office: 'from_office',
                to_office: 'to_office',
                channel: 'channel',
                note: 'note'
            };

            // Populate form
            $.each(fields, function(inputName, dbField) {

                let value = log[dbField] ?? '';

                // Format datetime-local
                if (dbField === 'coordinated_at' && value) {
                    value = value.substring(0, 16);
                }

                $form.find('[name="' + inputName + '"]').val(value);

            });

            // Open modal
            $modal[0].showModal();

        });
    </script>

@endsection
