@extends('layouts.admin')

@section('title', 'Next-action Queue')

@section('content')
    <div id="page">

        <div class="head">
            <div>
                <div class="eyebrow">Follow-up desk</div>
                <h1>Next-action Queue</h1>
                <div class="muted">Assign an owner and due date to every follow-up.</div>
            </div>

            <div class="actions">
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('tasks.create'))
                    <button type="button" class="btn primary modal-btn" data-task="{}" data-target=".task-modal">
                        + Add action
                    </button>
                @endif
            </div>
        </div>

        <div class="card">
            <form id="task-filter-form" method="GET" action="{{ route('admin.tasks.index') }}"
                class="user-filter-form filters">

                {{-- Search --}}
                <input type="text" name="search" id="search" class="form-control"
                    placeholder="Search task, owner, crew name or phone..." value="{{ request('search') }}"
                    autocomplete="off">

                {{-- Status --}}
                <select name="status" id="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>
                        Open
                    </option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                        In Progress
                    </option>
                    <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>
                        Done
                    </option>
                </select>

                {{-- Priority --}}
                <select name="priority" id="priority" class="form-control">
                    <option value="">All Priorities</option>
                    <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>
                        Normal
                    </option>
                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>
                        High
                    </option>
                    <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>
                        Urgent
                    </option>
                </select>

                {{-- Office --}}
                <select name="office" id="office" class="form-control">
                    <option value="">All Offices</option>
                    <option value="Bangladesh" {{ request('office') == 'Bangladesh' ? 'selected' : '' }}>
                        Bangladesh
                    </option>
                    <option value="China" {{ request('office') == 'China' ? 'selected' : '' }}>
                        China
                    </option>
                    <option value="Dubai" {{ request('office') == 'Dubai' ? 'selected' : '' }}>
                        Dubai
                    </option>
                </select>

                <div class="filter-actions">
                    <button type="submit" class="btn primary">
                        Search
                    </button>

                    <a href="{{ route('admin.tasks.index') }}" class="btn secondary">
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
                            <th style="width:60px">#</th>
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
                                    {{ $loop->iteration + ($tasks->firstItem() - 1) }}
                                </td>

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

            @if ($tasks->hasPages())
                <x-custom-pagination :data="$tasks" />
            @endif
        </div>

        <footer>
            MARITIME UNIFIED HRMS • Next-action Queue
        </footer>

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
