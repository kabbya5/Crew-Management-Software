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

    {{-- Explicit stylesheet order: tokens → shared components → header → page-scoped styles --}}
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/homepage.css') }}">

    {{-- Extra Link  --}}
    @yield('link')
</head>

<body class="site-public">
    <header class="site-header">
        <div class="site-header-inner">
            <a class="site-brand" href="{{ url('/') }}" aria-label="Maritime HRMS homepage">
                <img src="{{ asset('asset/images/maritime-partnership-logo.webp') }}" alt="" width="106"
                    height="54">
                <span><strong>Maritime <em>HRMS</em></strong><small>Global Crew &amp; Recruitment
                        Platform</small></span>
            </a>
            <div class="site-header-actions">
                @auth
                    <a class="site-button"
                        href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('home') }}">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST">@csrf<button class="site-button site-button--solid"
                            type="submit">Sign out</button></form>
                @else
                    <a class="site-button" href="{{ route('login') }}">Login</a>
                    <a class="site-button site-button--solid" href="{{ route('register.forms') }}">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <div class="site-content">
        @yield('content')
    </div>


    <footer class="site-footer" id="site-footer">
        <div class="site-footer-inner">
            <div>
                <div class="site-footer-brand"><img src="{{ asset('asset/images/maritime-partnership-logo.webp') }}"
                        alt="" width="95"><b>Maritime <em>HRMS</em></b></div>
                <p>Global Crew &amp; Recruitment Platform</p>
                <p>Connecting seafarers, shipowners and manning agencies through one coordinated recruitment and crew
                    management platform.</p>
            </div>
            <div>
                <h3>Quick Links</h3>
                <a href="{{ url('/#about') }}">About</a>
                <a href="{{ url('/#contact') }}">Contact</a>
                <a href="{{ route('vacancies') }}">Vacancies</a>
            </div>
            <div>
                <h3>Contact</h3>
                @php($publicSupportEmail = config('mail.from.address'))
                @if ($publicSupportEmail && !str_contains($publicSupportEmail, 'example.com'))
                    <a href="mailto:{{ $publicSupportEmail }}">{{ $publicSupportEmail }}</a>
                @else
                    <p>Official support email: to be configured</p>
                @endif
                <p>Official phone: to be confirmed</p>
                <p>Service coverage: Worldwide</p>
            </div>
            <div><span class="site-footer-support">◉ &nbsp;24 Hours / 7 Days Support Globally</span>
                <div class="site-footer-regions">UAE &nbsp;•&nbsp; China &nbsp;•&nbsp; Bangladesh</div>
                <p>Public enquiries and recruitment coordination across regions.</p>
            </div>
        </div>
        <div class="site-footer-copy">© {{ now()->year }} Maritime HRMS. All Rights Reserved.</div>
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
    </script>

    @yield('js')
</body>

</html>
