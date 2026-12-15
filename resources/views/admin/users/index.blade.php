@extends('layouts.admin')

@section('link')
    <style>
        .iti {
            width: 100%;
        }

        .iti input {
            width: 100%;
        }

        .iti__dropdown-content {
            z-index: 99999;
        }
    </style>
@endsection

@section('content')

    <div id="page">

        {{-- Page Header --}}
        <div class="head">
            <div>
                <div class="eyebrow">Administration</div>
                <h1>User Management</h1>
                <div class="muted">
                    Manage system users and their access permissions.
                </div>
            </div>

            <div class="actions">
                <button type="button" class="btn primary user-modal-btn" data-user="{}">
                    + New User
                </button>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="error" style="margin-bottom:15px">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Success Message --}}
        @if (session('success'))
            <div class="badge success" style="margin-bottom:15px">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            {{-- Search and filters --}}
            <form id="user-filter-form" method="GET" action="{{ route('admin.users.index') }}"
                class="user-filter-form filters">


                <input type="text" name="search" id="search" class="form-control"
                    placeholder="Type name or phone number..." autocomplete="off">



                <select name="system_role" id="system_role" class="form-control">
                    <option value="admin">Admin</option>
                    <option value="user">User</option>

                </select>



                <select name="rbac_role" id="rbac_role" class="form-control">

                    <option value="">All RBAC Roles</option>

                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">
                            {{ $role->name }}
                        </option>
                    @endforeach

                </select>


                <div class="filter-actions">
                    <button type="button" id="reset-user-filter" class="btn secondary">
                        Reset
                    </button>
                </div>

            </form>

            <div id="user-search-status" class="filter-result"></div>

            {{-- AJAX table results --}}
            <div id="users-result">
                @include('admin.users._list')
            </div>

        </div>

        <footer>
            MARITIME UNIFIED HRMS • User Management
        </footer>

    </div>


    {{-- ================================================= --}}
    {{-- CREATE / EDIT USER MODAL --}}
    {{-- ================================================= --}}

    <dialog id="user-modal" class="user-modal" style="max-width: 500px">

        <form id="user-editor" method="POST">

            @csrf

            <input type="hidden" name="_method" id="user-form-method" value="POST">

            <div class="modalhead">

                <h2 id="user-modal-title" style="margin:0">
                    New User
                </h2>

                <button class="btn" type="button" onclick="closeUserModal()">
                    ✕
                </button>

            </div>

            <div class="modalbody">

                <div class="error" id="user-formerror" role="alert"></div>

                <div class="formgrid">

                    {{-- Name --}}
                    <div class="full">

                        <label>User Name *</label>

                        <input type="text" name="name" id="f-name" placeholder="Enter user name" required>

                    </div>

                    {{-- Phone --}}
                    <div class="full">

                        <label>Phone Number *</label>

                        <input type="tel" name="phone" id="f-phone" placeholder="Enter phone number"
                            autocomplete="tel" required>

                    </div>

                    {{-- System Role --}}
                    <div class="full">

                        <label>System Role *</label>

                        <select name="role" id="f-role" required>

                            <option value="user">User</option>
                            <option value="admin">Admin</option>

                        </select>

                    </div>

                    {{-- Password --}}
                    <div class="full">

                        <label>
                            Password
                            <span id="password-required">*</span>
                        </label>

                        <input type="password" name="password" id="f-password" placeholder="Enter password" minlength="8"
                            autocomplete="new-password">

                        <small class="muted" id="password-help">
                            Minimum 8 characters.
                        </small>

                    </div>

                </div>

            </div>

            <div class="modalfoot">

                <button class="btn" type="button" onclick="closeUserModal()">
                    Cancel
                </button>

                <button class="btn primary" type="submit" id="user-submit-btn">
                    Save User
                </button>

            </div>

        </form>

    </dialog>


    {{-- ================================================= --}}
    {{-- ASSIGN RBAC ROLES MODAL --}}
    {{-- ================================================= --}}

    <dialog id="role-modal" class="role-modal">

        <form id="role-editor" method="POST">

            @csrf
            @method('PUT')

            <div class="modalhead">

                <h2 style="margin:0">
                    Assign RBAC Roles
                </h2>

                <button class="btn" type="button" onclick="closeRoleModal()">
                    ✕
                </button>

            </div>

            <div class="modalbody">

                <div class="error" id="role-formerror" role="alert"></div>

                <div class="card" style="padding:15px;margin-bottom:15px">

                    <div class="eyebrow">Selected User</div>

                    <h3 id="role-user-name" style="margin:5px 0">
                    </h3>

                    <div class="muted">
                        Choose the RBAC roles assigned to this user.
                    </div>

                </div>

                <div class="permission-list">

                    @forelse($roles as $role)
                        <div class="card permission-module" style="padding:12px;margin-bottom:8px">

                            <label style="display:flex;align-items:center;gap:10px">

                                <input type="checkbox" name="roles[]" class="assign-role-checkbox"
                                    value="{{ $role->id }}">

                                <strong>{{ $role->name }}</strong>

                            </label>

                            @if ($role->description)
                                <small class="muted">
                                    {{ $role->description }}
                                </small>
                            @endif

                        </div>

                    @empty

                        <div class="empty">
                            No active RBAC roles available.
                            Please create roles first.
                        </div>
                    @endforelse

                </div>

            </div>

            <div class="modalfoot">

                <button class="btn" type="button" onclick="closeRoleModal()">
                    Cancel
                </button>

                <button class="btn primary" type="submit">
                    Save Roles
                </button>

            </div>

        </form>

    </dialog>

@endsection


@section('js')
    <script>
        // Initialize International Telephone Input

        const phoneInput = document.querySelector("#f-phone");

        const iti = window.intlTelInput(phoneInput, {

            initialCountry: "bd",

            separateDialCode: true,

            nationalMode: true,

            formatOnDisplay: true,

            countrySearch: true,

            loadUtils: () => import(
                "https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/utils.js"
            )

        });

        /*
            |--------------------------------------------------------------------------
            | CREATE / EDIT USER MODAL
            |--------------------------------------------------------------------------
            */

        $(document).on('click', '.user-modal-btn', function() {

            let button = $(this);

            let user = button.attr('data-user') || '{}';

            try {
                user = JSON.parse(user);
            } catch (error) {
                console.error('User parsing error:', error);
                return;
            }

            let isEdit = !!user.id;

            let modal = document.getElementById('user-modal');
            let form = $('#user-editor');

            // Reset form
            form[0].reset();

            $('#user-formerror').html('');

            // Form action
            form.attr(
                'action',
                isEdit ?
                button.attr('data-url') :
                "{{ route('admin.users.store') }}"
            );

            // HTTP method
            $('#user-form-method').val(isEdit ? 'PUT' : 'POST');

            // Modal title
            $('#user-modal-title').text(
                isEdit ? 'Edit User' : 'New User'
            );

            // Submit button
            $('#user-submit-btn').text(
                isEdit ? 'Update User' : 'Save User'
            );

            // Populate fields
            $('#f-name').val(user.name ?? '');
            iti.setCountry('bd');

            if (isEdit && user.phone) {
                iti.setNumber(user.phone);
            } else {
                phoneInput.value = '';
            }
            $('#f-role').val(user.role ?? 'user');

            // Password
            $('#f-password').val('');
            $('#f-password').prop('required', !isEdit);

            $('#password-required').text(isEdit ? '(Optional)' : '*');

            $('#password-help').text(
                isEdit ?
                'Leave blank to keep the existing password.' :
                'Minimum 8 characters.'
            );

            // Open modal
            modal.showModal();

        });


        /*
        |--------------------------------------------------------------------------
        | ASSIGN RBAC ROLES MODAL
        |--------------------------------------------------------------------------
        */

        $(document).on('click', '.role-modal-btn', function(e) {
            e.preventDefault();

            const button = $(this);
            const rawRoles = button.attr('data-roles') || '[]';

            let assignedRoles = [];

            try {
                assignedRoles = JSON.parse(rawRoles);

                if (!Array.isArray(assignedRoles)) {
                    assignedRoles = [];
                }
            } catch (error) {
                console.error('Invalid role data:', rawRoles, error);
                return;
            }

            const modal = document.getElementById('role-modal');
            const form = $('#role-editor');

            form[0].reset();

            $('#role-formerror').html('');
            $('#role-user-name').text(button.attr('data-user') || '');

            form.attr('action', button.attr('data-url'));

            $('.assign-role-checkbox').prop('checked', false);

            assignedRoles.forEach(function(roleId) {
                $('.assign-role-checkbox').filter(function() {
                    return String(this.value) === String(roleId);
                }).prop('checked', true);
            });

            modal.showModal();
        });

        /*
        |--------------------------------------------------------------------------
        | CLOSE MODALS
        |--------------------------------------------------------------------------
        */

        function closeUserModal() {

            document.getElementById('user-modal').close();

        }

        function closeRoleModal() {

            document.getElementById('role-modal').close();

        }

        $('#user-editor').on('submit', function(e) {

            const phone = phoneInput.value.trim();

            if (!phone) {
                e.preventDefault();
                alert('Please enter phone number.');
                phoneInput.focus();
                return;
            }

            if (!iti.isValidNumber()) {
                e.preventDefault();
                alert('Please enter a valid phone number.');
                phoneInput.focus();
                return;
            }

            // Save complete international phone number
            phoneInput.value = iti.getNumber();

        });


        $(document).ready(function() {

            let searchTimer = null;
            let ajaxRequest = null;

            const filterForm = $('#user-filter-form');
            const resultsContainer = $('#users-result');
            const statusElement = $('#user-search-status');

            // =====================================
            // AJAX SEARCH FUNCTION
            // =====================================

            function loadUsers(url = null) {

                // Stop previous request if still running
                if (ajaxRequest) {
                    ajaxRequest.abort();
                }

                let requestUrl = url || filterForm.attr('action');
                let requestData = url ? {} : filterForm.serialize();

                statusElement.text('Loading users...');

                resultsContainer.addClass('loading');

                ajaxRequest = $.ajax({
                    url: requestUrl,
                    type: 'GET',
                    data: requestData,
                    dataType: 'html',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    success: function(response) {

                        resultsContainer.html(response);

                        statusElement.text('');

                    },

                    error: function(xhr, status) {

                        if (status !== 'abort') {
                            console.error('User search error:', xhr.responseText);

                            statusElement.text('Unable to load users. Please try again.');
                        }

                    },

                    complete: function() {

                        resultsContainer.removeClass('loading');

                    }
                });
            }


            // =====================================
            // TEXT SEARCH WITH DEBOUNCE
            // =====================================

            $('#search').on('input', function() {

                clearTimeout(searchTimer);

                searchTimer = setTimeout(function() {
                    loadUsers();
                }, 400);

            });


            // =====================================
            // SYSTEM ROLE FILTER
            // =====================================

            $('#system_role').on('change', function() {
                loadUsers();
            });


            // =====================================
            // RBAC ROLE FILTER
            // =====================================

            $('#rbac_role').on('change', function() {
                loadUsers();
            });


            // =====================================
            // RESET FILTERS
            // =====================================

            $('#reset-user-filter').on('click', function() {

                clearTimeout(searchTimer);

                filterForm[0].reset();

                loadUsers();

            });


            // =====================================
            // AJAX PAGINATION
            // =====================================

            $(document).on('click', '#users-result .pagination a, #users-result a.page-link', function(e) {

                e.preventDefault();

                let url = $(this).attr('href');

                if (url) {
                    loadUsers(url);
                }

            });


            // =====================================
            // PREVENT NORMAL FORM SUBMISSION
            // =====================================

            filterForm.on('submit', function(e) {

                e.preventDefault();

                clearTimeout(searchTimer);

                loadUsers();

            });

        });
    </script>
@endsection
