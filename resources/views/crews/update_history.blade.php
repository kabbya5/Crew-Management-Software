
@extends('layouts.app')

@section('content')
    <div id="page">
        @include('_dashboard_header', ['active_class' => 'history'])

        <div class="card">
            <div class="head">
                <div>
                    <h2>Crew Update History</h2>
                    <p>Complete history of your crew profile activities.</p>
                </div>
            </div>

            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Module</th>
                            <th>Activity</th>
                            <th>Description</th>
                            <th>Updated By</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Details</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($histories as $history)
                            <tr>
                                <td>
                                    {{ $histories->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ ucwords(str_replace('_', ' ', $history->module)) }}
                                </td>

                                <td>
                                    @php
                                        $colors = [
                                            'created' => 'good',
                                            'updated' => 'warning',
                                            'deleted' => 'danger',
                                        ];
                                    @endphp

                                    <span class="{{ $colors[$history->action] ?? '' }}">
                                        {{ ucfirst($history->action) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $history->description ?? '-' }}
                                </td>

                                <td>
                                    {{ $history->user->name ?? 'System' }}
                                </td>

                                <td>
                                    {{ $history->created_at?->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $history->created_at?->format('h:i A') }}
                                </td>

                                <td>
                                    <details>
                                        <summary style="cursor:pointer">
                                            View Details
                                        </summary>

                                        <div style="min-width:250px; padding:10px">
                                            @if($history->old_values)
                                                <strong>Previous Values</strong>

                                                <pre style="white-space:pre-wrap; font-size:11px">{{ json_encode($history->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            @endif

                                            @if($history->new_values)
                                                <strong>New Values</strong>

                                                <pre style="white-space:pre-wrap; font-size:11px">{{ json_encode($history->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            @endif
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty">
                                    No activity history found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($histories->hasPages())
                <x-custom-pagination :data="$histories" />
            @endif
        </div>

        <footer>
            English-only crew workspace • Your permanent Crew ID never changes.
        </footer>
    </div>
@endsection
