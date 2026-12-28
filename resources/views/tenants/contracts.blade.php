@extends('layouts.tenant')
@section('workspace-title','Onboard, Contracts & Rejoining')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">CREW LIFECYCLE</div><h1>Onboard &amp; Rejoining</h1><p>One Crew ID links each voyage, contract, payroll and subsequent rejoining.</p></div></div>
<x-frontend.panel title="Actual Sign On · Approved Application" subtitle="Requires approved vacancy, vessel details and signed contract PDF">
<form method="post" action="{{ route($tenantRole.'.contracts.sign-on') }}" enctype="multipart/form-data" class="tenant-entry-form tenant-form-grid">@csrf
 <label>Ready-to-Join Application<select name="application_id" required><option value="">Select Application</option>@foreach($apps as $a)<option value="{{ $a->id }}">APP-{{ $a->id }} — {{ $a->crew?->full_name }} / {{ $a->vacancy?->vessel }}</option>@endforeach</select></label>
 <label>Actual Sign On Date<input name="sign_on" type="date" required></label>
 <label>Planned Sign Off<input name="planned_sign_off" type="date" required></label>
 <label>Joining Port<input name="joining_port"></label>
 <label>Monthly Contract Salary<input name="monthly_salary" type="number" min="1" step="0.01" required></label>
 <label>Currency<select name="currency"><option>USD</option><option>BDT</option><option>CNY</option><option>AED</option><option>EUR</option></select></label>
 <label>Signed Contract PDF<input name="signed_contract" type="file" accept=".pdf" required></label>
 <button class="tenant-button tenant-button--primary">Confirm Actual Sign On</button>
</form>
</x-frontend.panel>
<x-frontend.panel title="Contract & Onboard Register">
<form method="get" class="tenant-filters"><select name="status"><option value="">All</option>@foreach(['onboard','signed_off'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select><button class="tenant-button">Filter</button></form>
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Crew / Contract</th><th>Vessel</th><th>Sign On</th><th>Expected End</th><th>Actual Sign Off / Rejoining</th></tr></thead><tbody>
@forelse($rows as $c)<tr><td>{{ $c->crew?->full_name }}<small>#{{ $c->id }} — {{ $c->crew?->crew_id }}</small></td><td>{{ $c->vessel_name }}<br>@if($c->signed_contract_file)<a href="{{ route($tenantRole.'.contracts.download',$c->id) }}">Download signed contract</a>@endif</td><td>{{ $c->sign_on?->format('d M Y') }}</td><td>{{ $c->planned_sign_off?->format('d M Y') }}</td><td>
@if($c->status==='onboard')
<form method="post" action="{{ route($tenantRole.'.contracts.sign-off',$c->id) }}" class="tenant-inline-edit">@csrf
 <label>Actual Sign Off<input name="sign_off" type="date" required></label>
 <label>Port<input name="sign_off_port"></label>
 <label>Reason<input name="reason" required></label>
 <label>Next Available<input name="next_available" type="date" required></label>
 <label>Final Settlement<select name="settlement_status"><option value="pending">Pending</option><option value="under_review">Under review</option><option value="completed">Completed</option></select></label>
 <button class="tenant-button">Sign Off</button>
</form>
@else{{ $c->sign_off?->format('d M Y') }} <small>Available {{ $c->next_available?->format('d M Y') }} / {{ $c->settlement_status }}</small>@endif
</td></tr>
@empty<tr><td colspan="5">No vessel contracts yet.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}
</x-frontend.panel>
@endsection
