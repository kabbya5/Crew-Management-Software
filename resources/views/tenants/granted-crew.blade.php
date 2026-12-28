@extends('layouts.tenant')
@section('workspace-title','Granted Mariner Profile')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">APPROVED CREW PROFILE</div><h1>{{ $crew->full_name }} — {{ $crew->crew_id }}</h1><p>{{ $crew->rank?->name }} · {{ $crew->nationality }} · {{ $crew->available_from?->format('d M Y') }}</p></div>
<a href="{{ route('shipowner.crew-grants.download',$crew->id) }}" class="tenant-button tenant-button--primary">Download CV (if granted)</a></div>
<x-frontend.panel title="Maritime Sea Service">
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Rank</th><th>Vessel</th><th>Type</th><th>Sign On</th><th>Sign Off</th></tr></thead><tbody>
@forelse($crew->services as $sea)<tr><td>{{ $sea->rank }}</td><td>{{ $sea->vessel_name }}</td><td>{{ $sea->vessel_type }}</td><td>{{ $sea->sign_on?->format('d M Y') }}</td><td>{{ $sea->sign_off?->format('d M Y') }}</td></tr>
@empty<tr><td colspan="5">No sea service entered.</td></tr>@endforelse
</tbody></table></div>
</x-frontend.panel>
@endsection
