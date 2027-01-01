@extends('layouts.tenant')
@section('link')
    <style>
        .permission-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .permission-module {
            margin: 0;
            padding: 15px;
            min-width: 0;
        }

        .module-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border, #ddd);
        }

        .permission-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .select-all-label,
        .permission-item {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .permission-item {
            font-size: 13px;
        }

        form {
            padding: 0;
            margin: 0;
        }

        @media (max-width: 768px) {
            .permission-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
@section('content')
    <div id="page">

        <div class="head">
            <div>
                <div class="eyebrow">Administration</div>
                <h1>Role Management</h1>
                <div class="muted">
                    Manage system roles and assign module permissions.
                </div>
            </div>

            <div class="actions">
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('roles.create'))
                    <button type="button" class="btn primary modal-btn" data-role="{}" data-target=".role-modal">
                        + New Role
                    </button>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:60px">#</th>
                            <th>Role Name</th>
                            <th>Permissions</th>
                            <th>Users</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th style="width:fit-content;text-align:center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($all_roles as $role)
                            <tr>
                                <td>
                                    {{ $loop->iteration + ($all_roles->firstItem() - 1) }}
                                </td>

                                <td>
                                    <strong>{{ $role->name }}</strong>

                                    @if ($role->is_system)
                                        <span class="badge info">System</span>
                                    @endif

                                    @if ($role->description)
                                        <div class="muted">
                                            {{ $role->description }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge">
                                        {{ $role->permissions->count() }} Permissions
                                    </span>
                                </td>

                                <td>{{ $role->users_count }}</td>

                                <td>
                                    <span class="badge {{ $role->status ? 'success' : 'danger' }}">
                                        {{ $role->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $role->created_at?->format('Y-m-d') }}
                                </td>

                                <td>
                                    <div class="actions"
                                        style="display:flex;justify-content:center; align-items:center;gap:.5rem">

                                        @if (!$role->is_system && (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('roles.edit')))
                                            <button type="button" class="btn primary modal-btn"
                                                data-url="{{ route('agency.roles.update', $role->id) }}"
                                                data-role="{{ json_encode([
                                                    'id' => $role->id,
                                                    'name' => $role->name,
                                                    'description' => $role->description,
                                                    'status' => $role->status,
                                                    'permissions' => $role->permissions->pluck('id')->values(),
                                                ]) }}"
                                                data-target=".role-modal">
                                                Edit
                                            </button>
                                        @endif

                                        @if (!$role->is_system && (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('roles.delete')))
                                            <form action="{{ route('agency.roles.destroy', $role->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this role?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn danger">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif

                                        @if ($role->is_system)
                                            <span class="muted">Protected</span>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    No roles found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($all_roles->hasPages())
                <x-custom-pagination :data="$all_roles" />
            @endif
        </div>

        <footer>
            MARITIME UNIFIED HRMS • Role Management
        </footer>

    </div>


    {{-- Add / Edit Role Modal --}}
    <dialog id="modal" class="role-modal">

        <form id="editor" method="POST">

            @csrf

            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="modalhead">
                <h2 id="modal-title" style="margin:0">New Role</h2>

                <button class="btn" type="button" onclick="closeModal()">
                    ✕
                </button>
            </div>

            <div class="modalbody">

                <div class="error" id="formerror" role="alert"></div>

                <div class="formgrid">

                    <div class="full">
                        <label>Role Name *</label>

                        <input type="text" id="f-name" name="name" placeholder="Example: Recruitment Manager"
                            required>
                    </div>

                    <div class="full">
                        <label>Description</label>

                        <textarea id="f-description" name="description" rows="3" placeholder="Describe this role"></textarea>
                    </div>

                    <div class="full">
                        <label>Status</label>

                        <select id="f-status" name="status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                </div>

                <hr>

                <div class="permission-heading">
                    <h3>Assign Permissions</h3>

                    <div class="muted">
                        Select the permissions this role can access.
                    </div>
                </div>

                <div class="permission-list">

                    @foreach ($permissions as $module => $items)
                        <div class="card permission-module">

                            <div class="module-header">
                                <strong>{{ ucfirst($module) }}</strong>

                                <label class="select-all-label">
                                    <input type="checkbox" class="select-module" data-module="{{ $module }}">
                                    Select All
                                </label>
                            </div>

                            <div class="permission-grid">

                                @foreach ($items as $permission)
                                    <label class="permission-item">
                                        <input type="checkbox" class="permission-checkbox" name="permissions[]"
                                            value="{{ $permission->id }}" data-module="{{ $module }}">

                                        <span>
                                            {{ ucfirst(str_replace(['.', '_'], ' ', $permission->slug)) }}
                                        </span>
                                    </label>
                                @endforeach

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

            <div class="modalfoot">

                <button class="btn" type="button" onclick="closeModal()">
                    Cancel
                </button>

                <button class="btn primary" type="submit" id="submit-btn">
                    Save Role
                </button>

            </div>

        </form>
    </dialog>
@endsection


@section('js')
    <script>
        $(document).on('click', '.modal-btn', function() {

            let rawRole = $(this).attr('data-role') || '{}';
            let role = JSON.parse(rawRole);

            let isEdit = !!role.id;

            let $modal = $('.role-modal');
            let $form = $modal.find('#editor');

            // Reset form
            $form[0].reset();

            // Reset all permission checkboxes
            $form.find('.permission-checkbox').prop('checked', false);
            $form.find('.select-module').prop('checked', false);

            $('#formerror').html('');

            // Form action
            $form.attr(
                'action',
                isEdit ?
                $(this).data('url') :
                "{{ route('agency.roles.store') }}"
            );

            // HTTP method
            $('#form-method').val(isEdit ? 'PUT' : 'POST');

            // Modal title
            $('#modal-title').text(
                isEdit ? 'Edit Role' : 'New Role'
            );

            // Submit button
            $('#submit-btn').text(
                isEdit ? 'Update Role' : 'Save Role'
            );

            // Populate role fields
            $('#f-name').val(role.name || '');
            $('#f-description').val(role.description || '');
            $('#f-status').val(role.status ? 1 : 0);

            // Populate permissions
            if (isEdit && Array.isArray(role.permissions)) {

                role.permissions.forEach(function(permissionId) {

                    $form.find(
                        '.permission-checkbox[value="' + permissionId + '"]'
                    ).prop('checked', true);

                });

            }

            // Update Select All checkboxes
            updateModuleCheckboxes($form);

            // Open modal
            $modal[0].showModal();

        });


        // Select all permissions in a module
        $(document).on('change', '.select-module', function() {

            let module = $(this).data('module');

            $('.permission-checkbox[data-module="' + module + '"]')
                .prop('checked', this.checked);

        });


        // Update Select All when individual permission changes
        $(document).on('change', '.permission-checkbox', function() {

            let module = $(this).data('module');

            let checkboxes = $(
                '.permission-checkbox[data-module="' + module + '"]'
            );

            let checked = checkboxes.filter(':checked').length;

            $('.select-module[data-module="' + module + '"]')
                .prop('checked', checked === checkboxes.length);

        });


        function updateModuleCheckboxes($form) {

            $form.find('.select-module').each(function() {

                let module = $(this).data('module');

                let checkboxes = $form.find(
                    '.permission-checkbox[data-module="' + module + '"]'
                );

                let checked = checkboxes.filter(':checked').length;

                $(this).prop(
                    'checked',
                    checkboxes.length > 0 && checked === checkboxes.length
                );

            });

        }


        function closeModal() {

            let modal = document.querySelector('.role-modal');

            if (modal && modal.open) {
                modal.close();
            }

        }
    </script>
@endsection
