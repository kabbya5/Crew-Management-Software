@extends('layouts.tenant')
@section('workspace-title','Team & Custom Role Permissions')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">CUSTOM RBAC · NO SPATIE</div><h1>Team &amp; Company Roles</h1><p>Users must accept an invitation before becoming active members of your company.</p></div></div>
<div class="tenant-grid">
<x-frontend.panel title="Invite Existing User">
<form method="post" action="{{ route($tenantRole.'.team.members.store') }}" class="tenant-entry-form">@csrf
<label>Account Email<input name="email" type="email" required placeholder="Existing registered user email"></label>
<label>Company Role<select name="tenant_role_id" required><option value="">Select Role</option>@foreach($roles as $role)<option value="{{ $role->id }}">{{ $role->name }}</option>@endforeach</select></label>
<button class="tenant-button tenant-button--primary">Send Internal Invitation</button>
</form>
</x-frontend.panel>
<x-frontend.panel title="Create Custom Role">
<form method="post" action="{{ route($tenantRole.'.team.roles.store') }}" class="tenant-entry-form">@csrf
<label>Role Name<input name="name" required></label><label>Role Code / Slug<input name="slug" required pattern="[a-zA-Z0-9_-]+"></label>
<label>Allowed Permissions<select name="permissions[]" multiple size="9">@foreach($allPermissions as $permission)<option value="{{ $permission }}">{{ $permission }}</option>@endforeach</select></label>
<button class="tenant-button tenant-button--primary">Create Role</button>
</form>
</x-frontend.panel>
</div>
<x-frontend.panel title="Company Users &amp; Permissions">
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Employee</th><th>Email</th><th>Role</th><th>Status</th><th>Revoke</th></tr></thead><tbody>
@forelse($members as $m)<tr><td>{{ $m->user?->name }}</td><td>{{ $m->user?->email }}</td><td>{{ $m->role?->name }}</td><td>{{ $m->status }}</td><td><form method="post" action="{{ route($tenantRole.'.team.members.revoke',$m->id) }}">@csrf<button class="tenant-button" type="submit">Revoke</button></form></td></tr>
@empty<tr><td colspan="5">No employees have been invited.</td></tr>@endforelse
</tbody></table></div>{{ $members->links() }}
</x-frontend.panel>
<x-frontend.panel title="Role Permission Matrix">
@foreach($roles as $role)
<details><summary>{{ $role->name }} ({{ $role->slug }})</summary>
<form method="post" action="{{ route($tenantRole.'.team.roles.update',$role->id) }}" class="tenant-entry-form">@csrf @method('PUT')
<label>Role Name<input name="name" value="{{ $role->name }}" required></label>
<div class="tenant-permission-grid">@foreach($allPermissions as $permission)<label><input type="checkbox" name="permissions[]" value="{{ $permission }}" @checked($role->permissions->contains('permission',$permission))> {{ $permission }}</label>@endforeach</div>
<button class="tenant-button" type="submit">Save Role Permissions</button>
</form></details>
@endforeach
</x-frontend.panel>
@endsection
