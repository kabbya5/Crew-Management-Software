<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Maritime Unified HRMS — Crew Portal &amp; Office Operations</title>

    <link rel="stylesheet" href="{{ asset('asset/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/header.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('asset/tostar/tostar-2.1.css') }}">
    <link href="{{ asset('asset/select2/select2.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/css/intlTelInput.css">

    @yield('link')

    <style>
        /* Notification wrapper */
        .notification-wrapper {
            position: relative;
        }

        /* Notification button */
        .notification-btn {
            position: relative;
            width: 42px;
            height: 42px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
            color: #333;
            cursor: pointer;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
        }

        .notification-btn:hover {
            background: #f1f5f9;
        }

        /* Red count badge */
        .notification-count {
            position: absolute;
            top: -7px;
            right: -7px;
            min-width: 19px;
            height: 19px;
            padding: 0 4px;
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            border: 2px solid #fff;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        /* Dropdown */
        .notification-dropdown {
            display: none;
            position: absolute;
            top: 52px;
            right: 0;
            width: 350px;
            max-width: calc(100vw - 30px);
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, .15);
            z-index: 99999;
            color: #222;
            overflow: hidden;
        }

        .notification-dropdown.show {
            display: block;
        }

        /* Header */
        .notification-header {
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #eee;
        }

        .notification-header strong {
            font-size: 15px;
        }

        .notification-header span {
            font-size: 12px;
            color: #64748b;
        }

        /* Notification list */
        .notification-list {
            max-height: 350px;
            overflow-y: auto;
        }

        .notification-item {
            display: flex;
            gap: 12px;
            padding: 14px;
            border-bottom: 1px solid #eee;
            transition: .2s;
        }

        .notification-item:hover {
            background: #f8fafc;
        }

        .notification-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-content strong {
            font-size: 13px;
            display: block;
        }

        .notification-content p {
            font-size: 12px;
            margin: 5px 0;
            color: #64748b;
            line-height: 1.5;
        }

        .notification-content small {
            font-size: 11px;
            color: #94a3b8;
        }

        /* Empty notification */
        .notification-empty {
            padding: 30px;
            text-align: center;
            color: #94a3b8;
        }

        .notification-empty i {
            font-size: 25px;
        }

        .notification-empty p {
            margin-bottom: 0;
            font-size: 13px;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-container .select2-selection--single {
            height: auto !important;
            min-height: 42px;
            padding: 0 !important;
            border: 1px solid #cbd9e2 !important;
            border-radius: 6px !important;
            background: white !important;
            display: flex;
            align-items: center;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            padding: 10px 11px !important;
            color: var(--ink) !important;
            line-height: normal !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100% !important;
            right: 8px !important;
        }

        /* Focus effect */
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: var(--ink) !important;
            outline: none;
        }

        @media (max-width: 600px) {
            .notification-dropdown {
                position: fixed;
                top: 75px;
                right: 12px;
                width: 350px;
            }
        }
    </style>
</head>

<body class="admin-shell">

    <aside class="print-hide">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset('asset/images/maritime-partnership-logo.webp') }}" alt="" width="72"><span><strong>Maritime HRMS</strong><small>Global Crew &amp; Recruitment</small></span></a>

        <nav id="nav">
            <small>MASTER DATA</small>
            <a class="btn {{ Route::is('admin.dashboard') ? 'active' : '' }}"
                href="{{ route('admin.dashboard') }}">Overview</a>
            <a class="btn {{ Route::is('admin.crews.index') ? 'active' : '' }}"
                href="{{ route('admin.crews.index') }}">Crew Database</a>

            <small>RECRUITMENT</small>

            <a class="btn {{ Route::is('admin.cadet.program*') ? 'active' : '' }}"
                href="{{ route('admin.cadet.program.active') }}">Cadet Program</a>
            <a href="{{ route('admin.crews.experience.list') }}"
                class="btn {{ Route::is('admin.crews.experience.list') ? 'active' : '' }}">Experienced Recruitment</a>
            <a href="{{ route('admin.vacancies.index') }}" id="nav-vacancies"
                class="btn {{ Route::is('admin.vacancies.*') ? 'active' : '' }}">Vacancies &amp; Matching</a>
            <a href="{{ route('admin.application.joining.index') }}"
                class="btn {{ Route::is('admin.application.joining.*') ? 'active' : '' }}">Applications &amp;
                Joining</a>


            <small>CREW LIFECYCLE</small>

            <a href="{{ route('admin.crews.onboarded') }}"
                class="btn {{ Route::is('admin.crews.onboarded') ? 'active' : '' }}">Onboard &amp;
                Contracts
            </a>

            <a href="{{ route('admin.crews.document.corrections') }}"
                class="btn {{ Route::is('admin.crews.document.corrections*') ? 'active' : '' }}">Documents &amp;
                Alerts</a>

            <small> PAYROLL </small>

            <a href="{{ route('admin.payrolls.lists') }}"
                class="btn {{ Route::is('admin.payrolls.lists') ? 'active' : '' }}">
                Payroll Dispatch & Approvals
            </a>

            <a href="{{ route('admin.payrolls.index') }}"
                class="btn {{ Route::is('admin.payrolls.index') ? 'active' : '' }}">
                Payroll Overview
            </a>

            <a href="{{ route('admin.payrolls.vessel.summary') }}"
                class="btn {{ Route::is('admin.payrolls.vessel.summary') ? 'active' : '' }}">
                Ship-wise Payroll
            </a>

            <a href="{{ route('admin.payrolls.individual') }}"
                class="btn {{ Route::is('admin.payrolls.individual') ? 'active' : '' }}">
                Individual Payroll
            </a>

            <a href="{{ route('admin.payrolls.fleet.summary') }}"
                class="btn {{ Route::is('admin.payrolls.fleet.summary') ? 'active' : '' }}"> Fleet Summary </a>

        
            <small> COORDINATION </small>
            <a href="{{ route('admin.tasks.index') }}" class="btn {{ Route::is('admin.tasks.*') ? 'active' : '' }}">
                Next-action Queue
            </a>

            <a href="{{ route('admin.coordination-logs.index') }}" class="btn {{ Route::is('admin.coordination-logs.*') ? 'active' : '' }}">
                Coordination Logs
            </a>


            <small> ORGANIZATION APPROVALS </small>
            <a href="{{ route('admin.organizations.index') }}" class="btn {{ Route::is('admin.organizations.*') ? 'active' : '' }}">Shipowner &amp; Agency Verification</a>

            <small> ROLE & PERMISSION </small>
            <a href="{{ route('admin.users.index') }}" class="btn {{ Route::is('admin.users.*') ? 'active' : '' }}">
                Users </a>

            <a href="{{ route('admin.roles.index') }}" class="btn {{ Route::is('admin.roles.*') ? 'active' : '' }}">
                Role
            </a>

            <small> Others </small>

            <a href="{{ route('admin.document.required.index') }}"
                class="btn {{ Route::is('admin.document.required.*') ? 'active' : '' }}"> Document Requried
            </a>

            <a href="{{ route('admin.companies.index') }}"
                class="btn {{ Route::is('admin.companies.*') ? 'active' : '' }}"> Company
            </a>

            <a href="{{ route('admin.ranks.index') }}"
                class="btn {{ Route::is('admin.ranks.*') ? 'active' : '' }}">Ranks &amp;
                Positions
            </a>

            <a href="{{ route('admin.vessels.index') }}"
                class="btn {{ Route::is('admin.vessels.*') ? 'active' : '' }}"> Vessels
            </a>
        </nav>

    </aside>

    <main>

        <header class="print-hide admin-topbar">
            <button type="button" class="admin-sidebar-toggle" aria-expanded="false" aria-controls="nav" onclick="document.body.classList.toggle('sidebar-open');this.setAttribute('aria-expanded',document.body.classList.contains('sidebar-open'))">☰ Menu</button>

            <div>
                <strong>Maritime HRMS • Office operations</strong><br>
                <small>Bangladesh · China · Dubai</small>
            </div>

            <div class="actions">
                <div>
                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('companies.edit'))
                        <select id="company" name="company">
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}" {{ $company->status == 1 ? 'selected' : '' }}>
                                    {{ $company->name }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <span class="badge warn">
                    {{ auth()->user()->name }}
                </span>

                <!-- Notification -->
                <div class="notification-wrapper">

                    <button type="button" class="notification-btn" id="notificationButton"
                        onclick="toggleNotifications()">

                        <i class="fa-regular fa-bell"></i>

                        @if ($unreadCount > 0)
                            <span class="notification-count">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        @endif

                    </button>

                    <!-- Notification dropdown -->
                    <div class="notification-dropdown" id="notificationDropdown">

                        <div class="notification-header">

                            <strong>
                                <i class="fa-regular fa-bell"></i>
                                Notifications
                            </strong>

                            <span>
                                {{ $unreadCount }} unread
                            </span>

                        </div>

                        <div class="notification-list">

                            @forelse($notifications as $notification)
                                <a href="{{ route('admin.notifications.read', $notification->id) }}"
                                    class="notification-item">

                                    <div class="notification-icon">

                                        @if (($notification->data['type'] ?? '') === 'password_reset_requested')
                                            <i class="fa-solid fa-lock"></i>
                                        @else
                                            <i class="fa-solid fa-bell"></i>
                                        @endif

                                    </div>

                                    <div class="notification-content">

                                        <strong>
                                            {{ $notification->data['title'] ?? 'Notification' }}
                                        </strong>

                                        <p>
                                            {{ $notification->data['message'] ?? '' }}
                                        </p>

                                        @if (!empty($notification->data['phone_number']))
                                            <p>
                                                Phone:
                                                {{ $notification->data['phone_number'] }}
                                            </p>
                                        @endif

                                        <small>
                                            {{ $notification->created_at->diffForHumans() }}
                                        </small>

                                    </div>

                                </a>

                            @empty

                                <div class="notification-empty">

                                    <i class="fa-regular fa-bell-slash"></i>

                                    <p>No new notifications</p>

                                </div>
                            @endforelse

                        </div>

                    </div>

                </div>
            </div>

        </header>

        @yield('content')

    </main>

    <script src="{{ asset('asset/jquery/jquery-4.0.js') }}"></script>
    <script src="{{ asset('asset/tostar/tostar-2.1.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('asset/select2/select2.js') }}"></script>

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
