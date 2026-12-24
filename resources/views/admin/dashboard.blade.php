@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Operations / </div>
                <h1>Recruitment to rejoining</h1>
                <div class="muted"> crew, ID — CV contract ।</div>
            </div>
            <div class="actions">
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('crews.create'))
                <a href="{{ route('crews.create', ['admin_create' => 1]) }}" class="btn primary" onclick="editCrew()">+
                    Register crew</a>
                @endif
            </div>
        </div>
        <div class="notice warn"><b>Developer prototype / :</b> software visual workflow reference। Changes stay in
            this browser via localStorage; use JSON backup before moving files or clearing browser data.</div>
        <div class="grid four">
            <a href="{{ route('admin.crews.index') }}" class="kpi card">
                Registered crew
                <b>{{ $crews->count() }}</b>
                <small>Open
                    records →</small>
            </a>
            <a class="kpi card" href="{{ route('admin.application.joining.index') }}">
                Open applications
                <b>{{ $vacancy?->applications?->count() ?? 0 }}</b>
                <small>Open records →</small>
            </a>
            <a class="kpi card" href="{{ route('admin.crews.onboarded') }}">
                Onboard crew
                <b>{{ $onboard_counts }}</b>
                <small>Open records →</small>
            </a>
            <a href="{{ route('admin.crews.document.corrections') }}" class="kpi card" onclick="go('alerts')">Action
                required<b>{{ $document_corrections }}</b>
                <small>Openrecords→</small>
            </a>
        </div>

        <div class="grid">
            @php
                $enrolled = $cadet->enrollments()->where('status', 'enrolled')->count();

                $capacity = $cadet->capacity ?? 0;

                $remaining = max(0, $capacity - $enrolled);

                $percentage = $capacity > 0 ? min(100, ($enrolled / $capacity) * 100) : 0;
            @endphp
            <div class="card">

                <div class="eyebrow">
                    {{ $cadet->name }}
                </div>

                <h2>
                    {{ $cadet->capacity }} seats •
                    {{ $cadet->deck_seats }} Deck +
                    {{ $cadet->engine_seats }} Engine
                </h2>

                <p>
                    {{ $cadet->start_date ? \Carbon\Carbon::parse($cadet->start_date)->format('d M Y') : 'TBA' }}
                    -
                    {{ $cadet->end_date ? \Carbon\Carbon::parse($cadet->end_date)->format('d M Y') : 'TBA' }}
                    ·
                    BDT {{ number_format($cadet->package_amount) }} per cadet
                </p>

                <div class="progress">
                    <span style="width: {{ $percentage }}%"></span>
                </div>

                <p>
                    {{ $enrolled }} enrolled;
                    {{ $remaining }} seats remaining.
                </p>

                <a class="btn" href="{{ route('admin.cadet.program.active') }}">
                    Open cadet workspace
                </a>

            </div>
            <div class="card">
                <div class="eyebrow">Experienced seafarers</div>
                <h2>Officers · Engineers · Crew</h2><span class="badge good">No Service Charge</span>
                <p>Rank experience, vacancy matching, screening, approval and joining.</p>
                <a href="{{ route('admin.crews.experience.list') }}" class="btn">Open recruitment workspace</a>
            </div>
        </div>
         <div class="card">
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Next Action / Crew</th>
                            <th>Owner / Office</th>
                            <th>Due Date / Priority</th>
                            <th>Status</th>
                            <th style="width:150px;text-align:center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td>
                                    <strong>{{ $task->title }}</strong>
                                    <br>

                                    <span class="muted">
                                        {{ $task->crew?->full_name ?? 'General / No crew' }}
                                    </span>
                                </td>

                                <td>
                                    <strong>{{ $task->owner }}</strong>
                                    <br>

                                    <span class="muted">
                                        {{ $task->office ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $task->due_date?->format('Y-m-d') }}

                                    @if ($task->status !== 'done' && $task->due_date && $task->due_date->isPast())
                                        <span class="badge danger">Overdue</span>
                                    @endif

                                    <br>

                                    <span
                                        class="badge
                                        {{ $task->priority === 'urgent' ? 'danger' : ($task->priority === 'high' ? 'warning' : '') }}">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </td>

                                <td>
                                    <span
                                        class="badge
                                        {{ $task->status === 'done' ? 'success' : ($task->status === 'in_progress' ? 'warning' : '') }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions" style="display:flex;justify-content:center;gap:.5rem">

                                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('tasks.edit'))
                                            <button type="button" class="btn primary modal-btn"
                                                data-url="{{ route('admin.tasks.update', $task->id) }}"
                                                data-task="{{ json_encode($task) }}" data-target=".task-modal">
                                                Edit
                                            </button>
                                        @endif

                                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('tasks.delete'))
                                            <form action="{{ route('admin.tasks.destroy', $task->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this task?')">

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
                                <td colspan="6" class="empty">
                                    No tasks found / কোনো টাস্ক নেই
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <h2>Connected lifecycle</h2>
            <div class="steps">
                <div class="step">1 · CV &amp; documents</div>
                <div class="step">2 · Vacancy / cadet batch</div>
                <div class="step">3 · Interview &amp; approval</div>
                <div class="step">4 · Sign-on &amp; contract</div>
                <div class="step">5 · Payroll &amp; sign-off</div>
                <div class="step">6 · Rejoining</div>
            </div>
        </div>
        <footer>MARITIME UNIFIED HRMS • Developer reference v2.0 • Local browser data only. No real login, cloud
            sharing, banking or file storage.</footer>
    </div>

    {{-- Add / Edit Task Modal --}}

    <dialog id="modal" class="task-modal">
        <form id="editor" method="POST">

            @csrf

            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="modalhead">
                <h2 id="modal-title" style="margin:0">New tasks</h2>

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
                                    {{ $crew->crew_id }} - {{ $crew->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="f-title">Next action *</label>
                        <input id="f-title" name="title" type="text" placeholder="Enter next action" required>
                    </div>

                    <div>
                        <label for="f-owner">Assigned person *</label>
                        <input id="f-owner" name="owner" type="text" placeholder="Enter assigned person"
                            required>
                    </div>

                    <div>
                        <label for="f-office">Office</label>

                        <select id="f-office" name="office">
                            <option value="">Select office</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="China">China</option>
                            <option value="Dubai">Dubai</option>
                        </select>
                    </div>

                    <div>
                        <label for="f-due">Due date *</label>
                        <input id="f-due" name="due_date" type="date" required>
                    </div>

                    <div>
                        <label for="f-priority">Priority</label>

                        <select id="f-priority" name="priority">
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>

                    <div>
                        <label for="f-status">Status</label>

                        <select id="f-status" name="status">
                            <option value="open" selected>Open</option>
                            <option value="in_progress">In progress</option>
                            <option value="done">Done</option>
                        </select>
                    </div>

                    <div class="full">
                        <label for="f-notes">Notes</label>
                        <textarea id="f-notes" name="notes"></textarea>
                    </div>

                </div>
            </div>

            <div class="modalfoot">
                <button type="button" class="btn" onclick="closeModal()">Cancel</button>

                <button class="primary btn" type="submit" id="submit-btn">
                    Save changes
                </button>
            </div>

        </form>
    </dialog>
@endsection

@section('js')

    <script>
        $(document).on('click', '.modal-btn', function() {

            let task = $(this).data('task') || {};

            let isEdit = !!task.id;

            let $modal = $('.task-modal');
            let $form = $modal.find('#editor');

            // Reset form
            $form[0].reset();

            $('#formerror').html('');

            // Form action
            $form.attr(
                'action',
                isEdit ?
                $(this).data('url') :
                "{{ route('admin.tasks.store') }}"
            );

            // HTTP method
            $('#form-method').val(isEdit ? 'PUT' : 'POST');

            // Modal title
            $('#modal-title').text(
                isEdit ? 'Edit task' : 'New task'
            );

            // Submit button
            $('#submit-btn').text(
                isEdit ? 'Update task' : 'Save task'
            );

            // Field mapping
            let fields = {
                crew_id: 'crew_id',
                title: 'title',
                owner: 'owner',
                office: 'office',
                due_date: 'due_date',
                priority: 'priority',
                status: 'status',
                notes: 'notes'
            };

            // Populate form
            $.each(fields, function(inputName, dbField) {

                let value = task[dbField] ?? '';

                if (dbField === 'due_date' && value) {
                    value = value.substring(0, 10);
                }

                $form.find('[name="' + inputName + '"]').val(value);

            });

            // Refresh Select2 if initialized
            $('#f-crew').trigger('change');

            // Open modal
            $modal[0].showModal();

        });
    </script>

@endsection
