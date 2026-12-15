@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Compliance readiness</div>
                <h1>Documents &amp; expiry alerts</h1>

                <div class="muted">Required document matrix is illustrative; flag, rank, vessel and principal-specific rules
                    need approval.
                </div>
            </div>
            <div class="actions">
                <a href="{{ route('admin.crews.document.corrections') }}" class="btn primary"> Document Corrections</a>
            </div>
        </div>
        <div class="card">
            <h2>Expiry watch • 180 / 90 / 60 / 30 / 14 / 7 / 0 days</h2>
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Crew</th>
                            <th>Type</th>
                            <th>Document / Certificate</th>
                            <th>Certificate No.</th>
                            <th>Expiry Date</th>
                            <th>Days Remaining</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expiringItems as $item)
                            <tr>
                                <td>{{ $item->crew->full_name ?? 'N/A' }}</td>

                                <td>
                                    <span class="badge">
                                        {{ $item->record_type }}
                                    </span>
                                </td>

                                <td>
                                    {{ $item->document_type ?? ($item->course_name ?? 'N/A') }}
                                </td>

                                <td>
                                    {{ $item->document_number ?? ($item->certificate_number ?? 'N/A') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->expiry_date)->format('Y-m-d') }}
                                </td>

                                <td>
                                    <span class="badge warn">
                                        {{ (int) ceil(\Carbon\Carbon::parse($item->expiry_date)->diffInDays(now(), false) * -1) }} Days
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    No expiring documents found.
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
@endsection
