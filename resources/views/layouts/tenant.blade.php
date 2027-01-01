<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Maritime HRMS · Organization Workspace')</title>
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/header.css') }}">

    <link rel="stylesheet" href="{{ asset('asset/tostar/tostar-2.1.css') }}">
    <link href="{{ asset('asset/select2/select2.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body class="tenant-shell">
    <div class="tenant-app">
        @php
            $user = auth()->user();
        @endphp
        <aside class="tenant-sidebar" id="tenant-sidebar">
            <a class="tenant-brand" href="{{ route('agency.dashboard') }}"><img
                    src="{{ asset('asset/images/maritime-partnership-logo.webp') }}" width="84"
                    alt="Maritime HRMS logo"><span><strong>Maritime HRMS</strong><small>{{ ucfirst(auth()->user()->role) }}
                        Workspace</small></span></a>
            <p class="tenant-side-heading">WORKSPACE</p>
            <nav aria-label="Organization workspace">
                <a href="{{ route('agency.dashboard') }}">◫ &nbsp; Overview</a>
                <a href="{{ route('agency.profile') }}">▣ &nbsp; Company Profile</a>
         
                @if ($user->agency->status == 'approved')
                    @if ($user->role === 'shipowner')
                        <a href="{{ route('agency.vessels.index') }}">⚓ &nbsp; My Vessels</a>
                        <a href="{{ route('agency.crew-grants.index') }}">♙ &nbsp; Approved Crew Access</a>
                    @elseif(auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('crews.view'))
                        <a href="{{ route('agency.crews.index') }}">♙ &nbsp; My Agency Crew Pool</a>
                    @endif
                    @if ($user->hasRole('super-admin') || $user->hasPermission('vacancies.view'))
                        <a href="{{ route('agency.vacancies.index') }}">▤ &nbsp; Vacancies</a>
                    @endif

                    @if ($user->hasRole('super-admin') || $user->hasPermission('applications.view'))
                        <a href="{{ route('agency.applications.index') }}">☑ &nbsp; Applications &amp; Matching</a>
                    @endif

                    @if ($user->hasRole('super-admin') || $user->hasPermission('contracts.view'))
                        <a href="{{ route('agency.contracts.index') }}">◈ &nbsp; Onboard &amp; Rejoining</a>
                    @endif

                    @if ($user->hasRole('super-admin') || $user->hasPermission('payroll.view'))
                        <a href="{{ route('agency.payroll.index') }}">＄ &nbsp; Payroll &amp; Dispatch</a>
                    @endif

                    @if ($user->hasRole('super-admin') || $user->hasPermission('reports.view'))
                        <a href="{{ route('agency.reports.index') }}">▥ &nbsp; Reports &amp; Alerts</a>
                    @endif

                    @if ($user->hasRole('super-admin') || $user->hasPermission('users.view'))
                        <a href="{{ route('agency.users.index') }}">♧ &nbsp; Admin &amp; Permissions</a>
                    @endif

                    @if ($user->hasRole('super-admin') || $user->hasPermission('roles.view'))
                        <a href="{{ route('agency.roles.index') }}" class="{{ request()->routeIs('agency.roles.*') ? 'active' : '' }}">♤ &nbsp; Roles  </a>
                    @endif
                    
                @endif 
                <a href="{{ route('tenant.invitations') }}">✉ &nbsp; My Invitations</a>
            </nav>
            <div class="tenant-side-note">Data belongs to {{ucfirst($user->role)}} Name .<br>All queries and downloads are
                organization-scoped.</div>
        </aside>
        <div class="tenant-workspace">
            <header class="tenant-topbar">
                <div class="tenant-topbar-title"><button class="tenant-menu-btn" type="button"
                        aria-controls="tenant-sidebar" aria-expanded="false" id="tenant-menu">☰</button>
                    <div><strong>@yield('workspace-title', 'Organization Dashboard')</strong><small>Global Maritime Crew &amp; Recruitment
                            Platform</small></div>
                </div>
                <div class="tenant-topbar-side"><span class="tenant-identity"> {{ucfirst($user->role)}}</span><span
                        class="tenant-avatar" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="tenant-button"
                            type="submit">Log out</button></form>
                </div>
            </header>
            <main class="tenant-main" id="overview">
                @if (!auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('vessels.create'))
                    <div class="tenant-preview-note"><strong>Company verification pending:</strong> Your profile and
                        registration documents can be completed. Recruitment and financial features remain locked until
                        Super Admin approval.</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script src="{{ asset('asset/jquery/jquery-4.0.js') }}"></script>
    <script src="{{ asset('asset/tostar/tostar-2.1.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('asset/select2/select2.js') }}"></script>
    <script>
        (() => {
            const btn = document.getElementById('tenant-menu');
            btn?.addEventListener('click', () => {
                const open = document.body.classList.toggle('tenant-sidebar-open');
                btn.setAttribute('aria-expanded', String(open));
            });
            document.querySelectorAll('.tenant-sidebar a').forEach(a => a.addEventListener('click', () => document.body
                .classList.remove('tenant-sidebar-open')));
        })();
    </script>
    <script>
        function toggleNotifications() {

            const dropdown = document.getElementById(
                'notificationDropdown'
            );

            dropdown.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {

            const wrapper = document.querySelector(
                '.notification-wrapper'
            );

            const dropdown = document.getElementById(
                'notificationDropdown'
            );

            if (wrapper && !wrapper.contains(event.target)) {
                dropdown.classList.remove('show');
            }

        });

        $(document).on('click', '.modal-btn', function() {
            const target = $(this).data('target') ?? '#modal';
            const dialog = document.querySelector(target);

            if (dialog && !dialog.open) {
                dialog.showModal();
            }
        });

        function closeModal(selector = '#modal') {

            let modal = $(selector);

            if (modal.length && modal[0].open) {
                modal[0].close();
            }
        }

        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "4000",
            "extendedTimeOut": "1000",
            "preventDuplicates": true
        };

        @if (session('success'))
            toastr.success(@json(session('success')));
        @endif

        @if (session('error'))
            toastr.error(@json(session('error')));
        @endif

        @if (session('warning'))
            toastr.warning(@json(session('warning')));
        @endif

        @if (session('info'))
            toastr.info(@json(session('info')));
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error(@json($error));
            @endforeach
        @endif

        $(document).ready(function() {

            let $nation = $('#nation');

            // Get all country data from intl-tel-input
            let countries = window.intlTelInput.getCountryData();

            // Sort alphabetically
            countries.sort((a, b) => a.name.localeCompare(b.name));

            // Add all countries
            $.each(countries, function(index, country) {

                $nation.append(
                    $('<option>', {
                        value: country.name,
                        text: country.name
                    })
                );

            });

            $nation.select2({
                placeholder: 'Select / blank',
                allowClear: true,
                width: '100%'
            });
        });

        $(document).on('change', '#company', function() {

            let companyId = $(this).val();

            $.ajax({
                url: "{{ route('admin.companies.active') }}",
                method: 'PATCH',
                data: {
                    company_id: companyId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    toastr.success(response.message);
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                }
            });

        });
    </script>
    @yield('js')
</body>

</html>
