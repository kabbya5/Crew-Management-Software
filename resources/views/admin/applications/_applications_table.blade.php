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
                <th>Actions</th>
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

                    {{-- Actions --}}
                    <td>
                        {{-- Edit --}}
                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.edit'))
                            <button type="button" class="btn primary edit-application modal-btn"
                                data-target=".application-modal"
                                data-url="{{ route('admin.application.joining.update', $application->id) }}"
                                data-application="{{ json_encode($application->loadMissing(['crew.rank', 'vacancy'])) }}">
                                Edit
                            </button>
                        @endif

                        {{-- View --}}
                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.view'))
                            <a href="{{ route('admin.application.joining.show', $application->id) }}" class="btn">
                                View
                            </a>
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
