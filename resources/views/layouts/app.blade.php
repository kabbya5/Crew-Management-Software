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

    <link rel="stylesheet" href="{{ asset('asset/bootstrap-5.3/css/bootstrap.min.css') }}">
    <script src="{{ asset('asset/jquery/jquery-4.0.js') }}"></script>
    <script src="{{ asset('asset/bootstrap-5.3/js/bootstrap.bundle.min.js') }}"></script>

    {{-- Custome css --}}
    <link rel="stylesheet" href="{{ asset('asset/tostar/tostar-2.1.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">

    {{-- Extra Link  --}}
    @yield('link')
</head>

<body>
    <header>
        <div>
            <a href="/">
                <strong>MARITIME • CREW PORTAL</strong><br>
                <small>Personal career workspace</small>
            </a>

        </div>

        <div class="actions nav">
            <a href="{{ route('vacancies') }}">
                <button type="button" class="btn {{ request()->routeIs('vacancies') ? 'active' : '' }}">
                    Vacancies
                </button>
            </a>

            <a href="{{ route('cadets') }}">
                <button type="button" class="btn {{ request()->routeIs('cadets') ? 'active' : '' }}">
                    Cadet Programs
                </button>
            </a>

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
                <a href="{{ route('register') }}">
                    <button type="button" class="btn {{ request()->routeIs('register') ? 'active' : '' }}">
                        Register
                    </button>
                </a>
            @endauth
        </div>
    </header>

    <div class="p-2 p-lg-4">
        @yield('content')
    </div>

    <script src="{{ asset('asset/tostar/tostar-2.1.js') }}"></script>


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
