@extends('layouts.admin')

@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Central master data</div>
                <h1> {{ $enrollment->crew->full_name }} Training attendance </h1>
            </div>
            <div class="actions">
                <a href="{{ route('admin.cadet.program.active') }}" class="btn"> Cadet Programs </a>
                <button class="primary btn modal-btn" data-target=".attendance-create">+ Record Attendance </button>
            </div>
        </div>
        <div class="card">
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Subject</th>
                            <th>Hours</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($enrollment->attendances()->orderByDesc('training_date')->get() as $attendance)
                            <tr>
                                <td>
                                    {{ $attendance->training_date->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $attendance->subject }}
                                </td>

                                <td>
                                    {{ $attendance->hours }} hrs
                                </td>

                                <td>
                                    <span
                                        class="badge {{ $attendance->status === 'Present' ? 'success' : ($attendance->status === 'Absent' ? 'danger' : 'warn') }}">
                                        {{ $attendance->status }}
                                    </span>
                                </td>

                                <td>
                                    {{ $attendance->notes ?: '—' }}
                                </td>

                                <td>
                                    <button type="button" class="btn attendance-edit-btn modal-btn" data-target=".attendance-create"
                                        data-url="{{ route('admin.cadet.enrollments.attendance.update', [$enrollment->id, $attendance->id]) }}"
                                        data-attendance='@json($attendance)'>
                                        Edit
                                    </button>

                                    <form method="POST" action="{{ route('admin.cadet.enrollments.attendance.destroy', [$enrollment->id, $attendance->id]) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this attendance record?')">Delete</button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    No records / কোনো তথ্য নেই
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

    <dialog id="modal" class="attendance-create">
        <form id="editor" method="POST"
            action="{{ route('admin.cadet.enrollments.attendance.store', $enrollment->id) }}">

            @csrf
            <input type="hidden" name="_method" id="attendance-method" value="POST">

            <div class="modalhead">
                <h2 style="margin:0">Attendance record</h2>

                <button type="button" class="btn" onclick="closeModal('.attendance-create')" aria-label="Close">
                    ✕
                </button>
            </div>

            <div class="modalbody">

                <div class="error" id="formerror" role="alert"></div>

                <div class="formgrid">

                    <div>
                        <label for="f-date">Training date *</label>
                        <input id="f-date" name="date" type="date" value="" required>
                    </div>

                    <div>
                        <label for="f-subject">Training subject</label>
                        <select id="f-subject" name="subject">
                            @foreach (['Basic Chinese', 'Maritime Chinese', 'Chinese Culture', 'Safety Communication', 'Interview Preparation'] as $subject)
                                <option value="{{ $subject }}">{{ $subject }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="f-hours">Teaching hours *</label>
                        <input id="f-hours" name="hours" type="number" value="" required min="0"
                            step="any">
                    </div>

                    <div>
                        <label for="f-status">Attendance</label>
                        <select id="f-status" name="status">
                            @foreach (['Present', 'Absent', 'Excused'] as $status)
                                <option value="{{ $status }}">{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="full">
                        <label for="f-notes">Teacher notes</label>
                        <input id="f-notes" name="notes" type="text">
                    </div>

                </div>
            </div>

            <div class="modalfoot">
                <button type="button" class="btn" onclick="closeModal('.attendance-create')">Cancel</button>

                <button class="primary btn" type="submit">
                    Save changes
                </button>
            </div>

        </form>
    </dialog>
@endsection

@section('js')
    <script>
        $(document).on('click', '.attendance-edit-btn', function() {

            const url = $(this).data('url');
            const attendance = $(this).data('attendance');

            // Form action
            $('#editor').attr('action', url);

            // Change method to PATCH
            $('#attendance-method').val('PATCH');

            // Populate fields
            $('#f-date').val(attendance.training_date?.substring(0, 10) ?? '');
            $('#f-subject').val(attendance.subject ?? '');
            $('#f-hours').val(attendance.hours ?? 0);
            $('#f-status').val(attendance.status ?? 'Present');
            $('#f-notes').val(attendance.notes ?? '');

            // Clear previous errors
            $('#formerror').html('');

            // Open modal
            document.querySelector('.attendance-edit').showModal();
        });
    </script>
@endsection
