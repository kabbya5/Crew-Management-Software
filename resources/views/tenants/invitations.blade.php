@extends('layouts.app')
@section('content')
<main style="max-width:840px;margin:35px auto;padding:25px;background:white"><h1>My Organization Membership Invitations</h1>
<p>An invitation never grants access automatically. You must accept it from your own authenticated account.</p>
@forelse($rows as $row)
<div style="padding:15px;margin:10px 0;border:1px solid #dbe6ef;border-radius:12px"><strong>{{ ucfirst($row->organization_type) }} #{{ $row->organization_id }}</strong> — {{ $row->role?->name }}
<form method="post" action="{{ route('tenant.invitations.accept',$row->id) }}">@csrf<button type="submit">Accept Membership</button></form></div>
@empty<p>No pending invitations.</p>@endforelse
</main>
@endsection
