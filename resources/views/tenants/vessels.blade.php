@extends('layouts.tenant')
@section('workspace-title','Vessel Management')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">SHIPOWNER</div><h1>My Vessels</h1><p>Only vessels belonging to this shipowner are shown.</p></div></div>
<x-frontend.panel title="Register Vessel">
 <form method="post" action="{{ route('shipowner.vessels.store') }}" class="tenant-entry-form tenant-form-grid">@csrf
  <label>Vessel Name<input name="name" required maxlength="180"></label>
  <label>IMO Number (7 digits)<input name="imo_number" inputmode="numeric" maxlength="7" pattern="[0-9]{7}"></label>
  <label>Vessel Type<input name="vessel_type" required placeholder="Bulk Carrier"></label>
  <label>Flag<input name="flag" placeholder="Flag state"></label>
  <button class="tenant-button tenant-button--primary" type="submit">Save Vessel</button>
 </form>
</x-frontend.panel>
<x-frontend.panel title="Registered Vessels">
<form method="get" class="tenant-filters"><input name="search" placeholder="Vessel name" value="{{ request('search') }}"><button class="tenant-button" type="submit">Search</button></form>
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Name</th><th>IMO</th><th>Type</th><th>Flag</th><th>Status / Edit</th></tr></thead><tbody>
@forelse($rows as $v)<tr><td>{{ $v->name }}</td><td>{{ $v->imo_number?:'—' }}</td><td>{{ $v->vessel_type }}</td><td>{{ $v->flag }}</td><td>
  <form method="post" action="{{ route('shipowner.vessels.update',$v->id) }}" class="tenant-inline-edit">@csrf @method('PUT')
    <input name="name" value="{{ $v->name }}" required aria-label="Vessel name"><input name="imo_number" value="{{ $v->imo_number }}" maxlength="7" aria-label="IMO Number">
    <input name="vessel_type" value="{{ $v->vessel_type }}" required aria-label="Vessel type"><input name="flag" value="{{ $v->flag }}" aria-label="Flag">
    <button class="tenant-button" type="submit">Update</button>
  </form></td></tr>
@empty<tr><td colspan="5">No vessels added.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}
</x-frontend.panel>
@endsection
