@extends('layouts.app')

@section('content')
    <div id="page">
        @include('_dashboard_header', ['active_class' => 'dashboard'])
        <div class="portalhero">
            @if ($crew)
                <small>YOUR PERMANENT CREW ID · {{ $crew->crew_id }}</small>
            @endif
            <h1>Welcome, {{ auth()->user()->name }}</h1>
            @if ($crew)
                <p>{{ $crew->rank?->name }} · {{ $crew->nationality }} · {{ ucfirst($crew->status) }} Verification</p>
            @endif

            <div class="actions">
                <a href="{{ route('crews.create') }}" class="btn primary">{{ $crew ? 'Edit' : 'Create' }} CV</a>
                @if ($crew)
                    <a class="btn" href="{{ route('crews.view', $crew->id) }}">View My CV</a>
                @endif
            </div>
        </div>
        <div class="grid four">
            <div class="card"><small>Profile completeness</small>
                <h2>{{ $crew->profile_completion ?? 0 }}%</h2>
            </div>
            <div class="card"><small>Verified profile</small>
                <h2 style="text-transform: capitalize;">{{ $crew->status ?? '' }}</h2>
            </div>

            <div class="card"><small>Latest submission</small>
                @php
                    $latestActivity = $crew->activityLogs()->latest()->first();
                @endphp

                @if ($latestActivity)
                    <h2>{{ $latestActivity->created_at->format('d M, Y h:i A') }}</h2>
                @else
                    <h2>Not submitted</h2>
                @endif
            </div>
            @if ($crew)
                <a href="{{ route('crews.correction', $crew->id) }}" class="card"><small>Document alerts</small>
                    <h2>{{ $crew->correctionItems ? $crew->correctionItems->count() : 0 }}</h2>
                </a>
            @endif
        </div>
        <div class="grid">
            <div class="card">
                <h2>Your next action</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Next Action </th>
                            <th>Owner / Office</th>
                            <th>Due Date / Priority</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($crew->tasks as $task)
                            <tr>
                                <td>
                                    <strong>{{ $task->title }}</strong>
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
                                        <span class="badge bad">Overdue</span>
                                    @endif

                                    <br>

                                    <span
                                        class="badge good
                                        {{ $task->priority === 'urgent' ? 'warn' : ($task->priority === 'high' ? 'bad' : '') }}">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </td>

                                <td>
                                    <span
                                        class="badge
                                        {{ $task->status === 'done' ? 'good' : ($task->status === 'in_progress' ? 'warn' : '') }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    No tasks found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($crew)
                    <a href="{{ route('crew.update.history', $crew->id) }}" class="btn">View update history</a>
                @endif
            </div>
            @if ($crew)
            <div class="card">
                <h2>Availability</h2>
                <p>{{ ucfirst($crew->status ?? '') }}</p>
                <p>Next available:
                    <b>{{ $crew->available_from ? \Carbon\Carbon::parse($crew->available_from)->format('d M, Y') : 'Not specified' }}</b>
                </p>
                <a href="{{ route('crews.create') }}" class="btn">Update
                    availability
                </a>
                <p class="muted">Office confirmation is required. This does not change an active contract.</p>
            </div>
            @endif
        </div>
        <footer>English-only crew workspace • Local demonstration • Your permanent Crew ID never changes.</footer>
    </div>
@endsection
