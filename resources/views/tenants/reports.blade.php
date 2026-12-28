@extends('layouts.tenant')
@section('workspace-title','Reports & Alerts')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">REPORTS</div><h1>Organization Reports</h1><p>All statistics and exports are restricted by current organization ownership.</p></div></div>
<div class="tenant-grid">
<x-frontend.panel title="Recruitment Status Distribution">
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Status</th><th>Total</th></tr></thead><tbody>@forelse($statuses as $s)<tr><td>{{ $s->status }}</td><td>{{ $s->total }}</td></tr>@empty<tr><td colspan="2">No applications.</td></tr>@endforelse</tbody></table></div>
</x-frontend.panel>
<x-frontend.panel title="Monthly Payroll Trend by Currency">
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Month</th><th>Currency</th><th>Net</th><th>Paid</th></tr></thead><tbody>@forelse($monthly as $m)<tr><td>{{ $m->month }}/{{ $m->year }}</td><td>{{ $m->currency }}</td><td>{{ number_format($m->net,2) }}</td><td>{{ number_format($m->paid,2) }}</td></tr>@empty<tr><td colspan="4">No payroll records.</td></tr>@endforelse</tbody></table></div>
</x-frontend.panel>
</div>
@if($tenantRole==='agency')
<x-frontend.panel title="Certificate Expiry Alerts — Next 90 Days & Overdue" subtitle="Only your agency's registered crew. Includes documents and STCW; missing dates are not assumed to expire.">
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Crew</th><th>Certificate</th><th>Expiry</th><th>Action</th></tr></thead><tbody>
@forelse($expiringDocs as $d)<tr><td>{{ $d->crew?->full_name }} ({{ $d->crew?->crew_id }})</td><td>{{ $d->custom_name?:$d->document_type }}</td><td>{{ $d->expiry_date?->format('d M Y') }} @if($d->expiry_date?->isPast()) — EXPIRED @endif</td><td><a href="{{ route('agency.crews.edit',$d->crew_id) }}">Review</a></td></tr>
@empty @endforelse
@foreach($expiringStcw as $d)<tr><td>{{ $d->crew?->full_name }} ({{ $d->crew?->crew_id }})</td><td>{{ $d->course_name }}</td><td>{{ $d->expiry_date?->format('d M Y') }} @if($d->expiry_date?->isPast()) — EXPIRED @endif</td><td><a href="{{ route('agency.crews.edit',$d->crew_id) }}">Review</a></td></tr>@endforeach
@if($expiringDocs->isEmpty() && $expiringStcw->isEmpty())<tr><td colspan="4">No expiring certificates recorded for your agency.</td></tr>@endif
</tbody></table></div>
<p>In-app reminders require the production scheduler. Alerts do not replace formal document verification.</p>
</x-frontend.panel>
@endif
<x-frontend.panel title="Download Authorized Reports" subtitle="CSV exports have spreadsheet-formula injection protection and backend tenant filters">
<div class="tenant-filters"><a class="tenant-button" href="{{ route($tenantRole.'.reports.export',['type'=>'vacancies']) }}">Vacancies CSV</a><a class="tenant-button" href="{{ route($tenantRole.'.reports.export',['type'=>'applications']) }}">Applications CSV</a>
@if($tenantRole==='agency')<a class="tenant-button" href="{{ route('agency.reports.export',['type'=>'crew']) }}">My Crew CSV</a>@endif</div>
</x-frontend.panel>
@endsection
