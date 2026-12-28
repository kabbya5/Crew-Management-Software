@extends('layouts.tenant')
@section('workspace-title','Private Agency Crew Database')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">PRIVATE CREW POOL</div><h1>My Agency Crew</h1><p>Direct platform crew and other agencies' crew cannot appear in this list.</p></div><a class="tenant-button tenant-button--primary" href="{{ route('agency.crews.create') }}">+ Register Crew</a></div>
<x-frontend.panel title="Search &amp; Filter">
<form method="get" class="tenant-filters"><input type="search" name="search" value="{{ request('search') }}" placeholder="Name / Crew ID / Nationality"><select name="rank_id"><option value="">All Ranks</option>@foreach($ranks as $rank)<option value="{{ $rank->id }}" @selected((string)request('rank_id')===(string)$rank->id)>{{ $rank->name }}</option>@endforeach</select><button class="tenant-button tenant-button--primary">Search</button><a class="tenant-button" href="{{ route('agency.crews.index') }}">Clear</a></form>
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Crew ID</th><th>Full Name</th><th>Rank</th><th>Nationality</th><th>Status</th><th>CV Entry</th></tr></thead><tbody>
@forelse($rows as $c)<tr><td>{{ $c->crew_id }}</td><td>{{ $c->full_name }}</td><td>{{ $c->rank?->name }}</td><td>{{ $c->nationality }}</td><td>{{ $c->status }}</td><td><a class="tenant-button" href="{{ route('agency.crews.edit',$c->id) }}">Open Profile</a></td></tr>
@empty<tr><td colspan="6">No matching crew from your agency.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}
</x-frontend.panel>
@endsection
