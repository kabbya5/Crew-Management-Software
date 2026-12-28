@extends('layouts.admin')
@section('content')
<div class="container-fluid"><h1>Organization & Vacancy Verification — Super Admin</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<h2>Shipowner Registrations</h2><div class="table-responsive"><table class="table"><tr><th>Company</th><th>Representative</th><th>Email / Phone</th><th>Status</th><th>Review</th></tr>
@foreach($shipowners as $o)<tr><td>{{ $o->company }}</td><td>{{ $o->name??$o->representative_name }}</td><td>{{ $o->email }} / {{ $o->phone }}</td><td>{{ $o->approval_status }}</td><td><form method="post" action="{{ route('admin.organizations.decide',['type'=>'shipowner','id'=>$o->id]) }}">@csrf<select name="decision"><option value="approved">Approve</option><option value="rejected">Reject</option><option value="suspended">Suspend</option></select><input name="reason" placeholder="Reason if not approved"><button type="submit">Save</button></form></td></tr>@endforeach</table></div>{{ $shipowners->links() }}
<h2>Agency Registrations</h2><div class="table-responsive"><table class="table"><tr><th>Company</th><th>Licence</th><th>Email / Phone</th><th>Status</th><th>Review</th></tr>
@foreach($agencies as $o)<tr><td>{{ $o->company }}</td><td>{{ $o->licence }}</td><td>{{ $o->email }} / {{ $o->phone }}</td><td>{{ $o->status }}</td><td><form method="post" action="{{ route('admin.organizations.decide',['type'=>'agency','id'=>$o->id]) }}">@csrf<select name="decision"><option value="approved">Approve</option><option value="rejected">Reject</option><option value="suspended">Suspend</option></select><input name="reason" placeholder="Reason if not approved"><button type="submit">Save</button></form></td></tr>@endforeach</table></div>{{ $agencies->links() }}
<h2>Vacancies Awaiting Publication</h2><div class="table-responsive"><table class="table"><tr><th>Vacancy Code</th><th>Company</th><th>Rank</th><th>Review</th></tr>
@foreach($vacancies as $v)<tr><td>{{ $v->vacancy_code }}</td><td>{{ $v->client }}</td><td>{{ $v->rank?->name }}</td><td><form method="post" action="{{ route('admin.organizations.vacancies.publish',$v->id) }}">@csrf<select name="decision"><option value="Open">Publish</option><option value="Rejected">Reject</option></select><button>Review</button></form></td></tr>@endforeach</table></div>{{ $vacancies->links() }}
<h2>Specific Shipowner Crew Database Grants</h2>
<form method="post" action="{{ route('admin.organizations.grants.store') }}">@csrf
<label>Shipowner ID<input type="number" name="shipowner_id" required></label>
<label>Crew Internal ID<input type="number" name="crew_id" required></label>
<label>Expiry Date/Time<input type="datetime-local" name="expires_at" required></label>
<label>Allow CV Download<input type="checkbox" name="can_download" value="1"></label>
<button type="submit">Grant Individual Access</button></form>
<div class="table-responsive"><table class="table"><tr><th>Grant</th><th>Shipowner</th><th>Crew</th><th>Expiry</th><th>Revoke</th></tr>
@foreach($grants as $g)<tr><td>{{ $g->id }}</td><td>{{ $g->shipowner_id }}</td><td>{{ $g->crew_id }}</td><td>{{ $g->expires_at }}</td><td><form method="post" action="{{ route('admin.organizations.grants.revoke',$g->id) }}">@csrf<button type="submit">Revoke</button></form></td></tr>@endforeach
</table></div></div>
@endsection
