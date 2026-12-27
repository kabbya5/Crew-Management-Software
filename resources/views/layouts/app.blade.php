<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Maritime Unified HRMS — Crew Portal &amp; Office Operations</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    {{-- <link rel="stylesheet" href="{{ asset('asset/bootstrap-5.3/css/bootstrap.min.css') }}"> --}}

    <link href="{{ asset('asset/select2/select2.css') }}" rel="stylesheet">

    <script src="{{ asset('asset/jquery/jquery-4.0.js') }}"></script>
    <script src="{{ asset('asset/bootstrap-5.3/js/bootstrap.bundle.min.js') }}"></script>

    {{-- Custome css --}}
    <link rel="stylesheet" href="{{ asset('asset/tostar/tostar-2.1.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/homepage.css') }}">

    {{-- Extra Link  --}}
    @yield('link')
</head>

<body>
    <header class="mock-header">
        <a class="brand-link" href="/" aria-label="Maritime HRMS - home">
           <img src="{{asset('logo.webp')}}" alt="Maritime HRMS — Global Crew & Recruitment Platform">
        </a>
        <div class="actions nav">
            <a href="{{ route('vacancies') }}">
                <button type="button" class="btn {{ request()->routeIs('vacancies') ? 'active' : '' }}">
                    Vacancies
                </button>
            </a>

            {{-- <a href="{{ route('cadets') }}">
                <button type="button" class="btn {{ request()->routeIs('cadets') ? 'active' : '' }}">
                    Cadet Programs
                </button>
            </a> --}}

            @auth
                @if (auth()->user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}">
                        <button type="button" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            Dashboard
                        </button>
                    </a>
                @else
                    <a href="{{ route('home') }}">
                        <button type="button" class="btn {{ request()->routeIs('home') ? 'active' : '' }}">
                            Dashboard
                        </button>
                    </a>
                @endif

                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Sign out</button>
                </form>
            @else
                <a href="{{ route('login') }}">
                    <button type="button" class="btn {{ request()->routeIs('login') ? 'active' : '' }}">
                        Login 
                    </button>
                </a>
                <a href="{{ route('register.forms') }}">
                    <button type="button" class="btn {{ request()->routeIs('register') ? 'active' : '' }}">
                        Register
                    </button>
                </a>
            @endauth
        </div>
    </header>

    <div class="">
        @yield('content')
    </div>

    <footer>
        <img class="footer-ship-art" src="data:image/webp;base64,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"
            alt="" aria-hidden="true">
        <div class="foot-grid">
            <div>
                <div class="brand-footer"><svg viewBox="0 0 64 64" fill="none" stroke="white" stroke-width="4"><path d="M4 40l12 10h34l10-10-13 4H15zM17 35h31l-5-13H23zM30 21V6h8v15M2 58c6-3 12-3 18 0s12 3 18 0 12-3 18 0"/></svg><span>Maritime <em>HRMS</em></span></div>
                <p>Global Crew & Recruitment Platform</p>
                <p>A unified platform for seafarers, shipowners and manning agencies — recruitment, deployment and complete crew management.</p>
            </div>
            <div>
                <h3>Quick Links</h3><a href="#about">› About</a><a href="#contact">› Contact</a><a href="#vacancies">› Vacancies</a></div>
            <div>
                <h3>Contact</h3>
                <p>✉ &nbsp;Support: support@maritimehrms.com</p>
                <p>☎ &nbsp;Phone: +880 1234 567 890</p>
                <p>📍 &nbsp;Address: Global Service</p>
            </div>
            <div>
                <div class="support">🎧 24 Hours / 7 Days Support Globally</div>
                <div class="region">📍 &nbsp;UAE • China • Bangladesh</div>
            </div>
        </div>
        <div class="copyright">© 2026 Maritime HRMS. All Rights Reserved. · Offline UI Prototype</div>
    </footer>

    <script src="{{ asset('asset/tostar/tostar-2.1.js') }}"></script>
    <script src="{{ asset('asset/select2/select2.js') }}"></script>
    <script>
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

            let $nation = $('#country');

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
    </script>

    @yield('js')
</body>

</html>
