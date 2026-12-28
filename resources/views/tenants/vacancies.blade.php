@extends('layouts.tenant')
@section('workspace-title','Vacancies & Publishing')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">COMPANY RECRUITMENT</div><h1>My Vacancies</h1><p>Publish after Super Admin review. Your company can manage only its own vacancies.</p></div></div>
<x-frontend.panel title="Post New Vacancy" subtitle="Submitted vacancies remain Pending Approval until the platform reviews them">
 <form method="post" action="{{ route($tenantRole.'.vacancies.store') }}" class="tenant-entry-form tenant-form-grid">@csrf
  <label>Vacancy Title<input name="title" required placeholder="Third Engineer — Bulk Carrier"></label>
  <label>Client / Principal<input name="client" required value="{{ $tenantName }}"></label>
  <label>Required Rank<select name="rank_id" required><option value="">Select Rank</option>@foreach($ranks as $rank)<option value="{{ $rank->id }}">{{ $rank->name }}</option>@endforeach</select></label>
  @if($tenantRole==='shipowner')
   <label>My Vessel<select name="vessel_id" required><option value="">Choose owned vessel</option>@foreach($vessels as $v)<option value="{{ $v->id }}">{{ $v->name }} ({{ $v->imo_number }})</option>@endforeach</select></label>
  @else
   <label>Vessel Name<input name="vessel" required></label><label>IMO Number<input name="imo" maxlength="7" pattern="[0-9]{7}"></label>
   <label>Vessel Type<input name="type" required placeholder="Bulk Carrier"></label>
  @endif
  <label>Required Nationality<input name="nationality" value="Any"></label>
  <label>Rank Experience (months)<input name="min_months" type="number" min="0"></label>
  <label>Salary Offered (USD)<input name="salary" type="number" min="0" step="0.01"></label>
  <label>Number of Crew<input name="slots" type="number" min="1" max="500" required></label>
  <label>Contract Duration (months)<input name="contract_months" type="number" min="1" max="36"></label>
  <label>Expected Joining Date<input name="joining" type="date"></label>
  <label>Application Deadline<input name="deadline" type="date"></label>
  <label>Joining Port<input name="port"></label>
  <label>Special Requirements<textarea name="notes"></textarea></label>
  <button type="submit" class="tenant-button tenant-button--primary">Submit for Approval</button>
 </form>
</x-frontend.panel>
<x-frontend.panel title="Own Vacancy Register">
<form method="get" class="tenant-filters"><input name="search" value="{{ request('search') }}" placeholder="Search vacancy"><select name="status"><option value="">All Statuses</option>@foreach(['Pending Approval','Open','Closed','Rejected','Filled'] as $st)<option value="{{ $st }}" @selected(request('status')===$st)>{{ $st }}</option>@endforeach</select><button class="tenant-button" type="submit">Filter</button></form>
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Vacancy</th><th>Vessel</th><th>Rank</th><th>Status</th><th>Applicants</th><th>Actions</th></tr></thead><tbody>
@forelse($rows as $v)<tr><td>{{ $v->vacancy_code }}<small>{{ $v->title }}</small></td><td>{{ $v->vessel?->name??$v->vessel }}</td><td>{{ $v->rank?->name }}</td><td><x-frontend.status-pill :status="$v->status" /></td><td>{{ $v->applications()->count() }}</td><td>
 @if($tenantRole==='agency' && $v->status==='Open')<a class="tenant-button" href="{{ route('agency.vacancies.match',$v->id) }}">Match Own Crew</a>@endif
 <form method="post" action="{{ route($tenantRole.'.vacancies.close',$v->id) }}">@csrf<button class="tenant-button" type="submit">Close</button></form>
</td></tr>@empty<tr><td colspan="6">No vacancies.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}
</x-frontend.panel>
@endsection
