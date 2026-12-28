@extends('layouts.tenant')
@section('workspace-title','Applications & Recruitment')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">RECRUITMENT PIPELINE</div><h1>Applications &amp; Selection</h1><p>Applications shown here are scoped to your company.</p></div></div>
@if($tenantRole==='agency')
<x-frontend.panel title="Submit Own Crew to Open Vacancy">
 <form method="post" action="{{ route('agency.applications.store') }}" class="tenant-entry-form tenant-form-grid">@csrf
 <label>Select Crew — Own Agency Only<select name="crew_id" required><option value="">Select Crew</option>@foreach($crews as $c)<option value="{{ $c->id }}">{{ $c->crew_id }} — {{ $c->full_name }} ({{ $c->rank?->name }})</option>@endforeach</select></label>
 <label>Open Vacancy<select name="vacancy_id" required><option value="">Select Vacancy</option>@foreach($vacancies as $v)<option value="{{ $v->id }}">{{ $v->vacancy_code }} — {{ $v->title }}</option>@endforeach</select></label>
 <button class="tenant-button tenant-button--primary">Submit Application</button>
 </form>
</x-frontend.panel>
@endif
<x-frontend.panel title="Application Register">
<form method="get" class="tenant-filters"><select name="stage"><option value="">All Stages</option>@foreach(['applied','shortlisted','interview_scheduled','interview_passed','selected','ready_to_join','joined','rejected','on_hold'] as $stage)<option @selected(request('stage')===$stage)>{{ $stage }}</option>@endforeach</select><button class="tenant-button">Filter</button></form>
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Application</th><th>Candidate</th><th>Vacancy</th><th>Stage</th><th>Update</th></tr></thead><tbody>
@forelse($rows as $a)
<tr><td>#{{ $a->id }}</td><td>{{ $a->crew?->full_name }} <small>{{ $a->crew?->rank?->name }}</small></td><td>{{ $a->vacancy?->vacancy_code }} <small>{{ $a->vacancy?->rank?->name }}</small></td><td><x-frontend.status-pill :status="$a->status" /></td><td>
 <form method="post" action="{{ route($tenantRole.'.applications.update',$a->id) }}" class="tenant-inline-edit">@csrf @method('PUT')
 <select name="status" aria-label="Recruitment status" required>@foreach(['applied','shortlisted','interview_scheduled','interview_passed','interview_failed','selected','ready_to_join','rejected','on_hold','withdrawn'] as $stage)<option value="{{ $stage }}" @selected($stage===$a->status)>{{ ucwords(str_replace('_',' ',$stage)) }}</option>@endforeach</select>
 <select name="interview_result" aria-label="Interview Result">@foreach(['Pending','Scheduled','Passed','Failed'] as $result)<option @selected($result===$a->interview_result)>{{ $result }}</option>@endforeach</select>
 <select name="principal_approval" aria-label="Principal Approval">@foreach(['Pending','Approved','Rejected'] as $result)<option @selected($result===$a->principal_approval)>{{ $result }}</option>@endforeach</select>
 <label>Contract Signed <input type="checkbox" name="contract_signed" value="1" @checked($a->contract_signed)></label>
 <label>Expected Joining<input type="date" name="expected_joining" value="{{ $a->expected_joining?->format('Y-m-d') }}"></label>
 <label>Notes<input name="notes" value="{{ $a->notes }}" maxlength="4000"></label>
 <button class="tenant-button" type="submit">Save</button>
 </form>
 </td></tr>
@empty<tr><td colspan="5">No applications found.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}
</x-frontend.panel>
@endsection
