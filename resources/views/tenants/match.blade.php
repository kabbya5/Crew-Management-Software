@extends('layouts.tenant')
@section('workspace-title','Vacancy Matching — Own Agency Pool')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">AGENCY-PRIVATE MATCHING</div><h1>{{ $vacancy->title }}</h1><p>Only candidates owned by your agency are returned. Matching is advisory, not principal approval.</p></div></div>
<x-frontend.panel title="Matching Crew">
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Crew ID</th><th>Candidate</th><th>Rank</th><th>Nationality</th><th>Submit Application</th></tr></thead><tbody>
@forelse($rows as $c)<tr><td>{{ $c->crew_id }}</td><td>{{ $c->full_name }}</td><td>{{ $c->rank?->name }}</td><td>{{ $c->nationality }}</td><td>
<form method="post" action="{{ route('agency.applications.store') }}">@csrf<input type="hidden" name="crew_id" value="{{ $c->id }}"><input type="hidden" name="vacancy_id" value="{{ $vacancy->id }}"><button class="tenant-button" type="submit">Create Application</button></form>
</td></tr>@empty<tr><td colspan="5">No matching agency-owned crew.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}
</x-frontend.panel>
@endsection
