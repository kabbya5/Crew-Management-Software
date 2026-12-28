@extends('layouts.tenant')
@section('workspace-title','Approved Crew Access')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">RESTRICTED SHIPOWNER ACCESS</div><h1>Specifically Approved Crew Records</h1><p>No global crew search. Records appear only with an unexpired, unrevoked Super Admin grant.</p></div></div>
<x-frontend.panel title="Authorized Profiles">
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Crew ID</th><th>Name</th><th>Rank</th><th>Profile</th></tr></thead><tbody>
@forelse($rows as $crew)<tr><td>{{ $crew->crew_id }}</td><td>{{ $crew->full_name }}</td><td>{{ $crew->rank?->name }}</td><td><a class="tenant-button" href="{{ route('shipowner.crew-grants.show',$crew->id) }}">View Authorized Profile</a></td></tr>
@empty<tr><td colspan="4">No crew database access has been granted.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}
</x-frontend.panel>
@endsection
