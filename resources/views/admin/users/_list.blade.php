<div class="table-responsive">
    <table class="user-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Phone</th>
                <th>System Role</th>
                <th>RBAC Roles</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $users->firstItem() + $loop->index }}</td>

                    <td>{{ $user->name }}</td>

                    <td>{{ $user->phone }}</td>

                    <td>{{ ucfirst($user->role) }}</td>

                    <td>
                        @forelse($user->roles as $assignedRole)
                            <span class="role-badge">
                                {{ $assignedRole->name }}
                            </span>
                        @empty
                            <span style="color:#94a3b8;">No roles</span>
                        @endforelse
                    </td>

                    <td>{{ $user->created_at?->format('d M Y') }}</td>

                    <td>
                        <div class="action-buttons">

                            <button
                                type="button"
                                class="btn primary user-modal-btn"
                                data-url="{{ route('admin.users.update', $user->id) }}"
                                data-user="{{ $user->toJson() }}">
                                Edit
                            </button>

                            @if($user->role == 'admin')

                            <button type="button" class="btn role-modal-btn"
                                data-url="{{ route('admin.users.roles.update', $user->id) }}"
                                data-user="{{ $user->name }}"
                                data-roles="{{ $user->roles->pluck('id')->values()->toJson() }}">
                                Assign Roles
                            </button>
                            @endif 
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:25px;">
                        No users found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:20px;">
    <x-custom-pagination :data="$users" />
</div>
