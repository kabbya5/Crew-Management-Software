@extends('layouts.app')
@section('content')

<style>
.loginCard{
    width: 50%;
    margin: 0px auto;
        display: block;
}

@media screen and (max-width: 768px){
    .loginCard{
        width: 100%;
        margin: 0px auto;
    }
}
</style>

<div id="page" style="height: 73vh">
    <div class="grid authgrid loginCard">
        <div class="card">
            <div class="eyebrow">For seafarers</div>
            <h2>Crew sign in</h2>
            
            <form id="loginForm" method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Phone Number --}}
                <label for="phone">
                    WhatsApp / mobile number *
                </label>

                <input
                    id="phone"
                    name="phone"
                    type="tel"
                    value="{{ old('phone') }}"
                    placeholder="Enter mobile number"
                    autocomplete="username"
                    required
                >

                @error('phone')
                    <p class="bad">{{ $message }}</p>
                @enderror

                {{-- Password --}}
                <label for="password" style="margin-top:12px">
                    Password *
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                >

                @error('password')
                    <p class="bad">{{ $message }}</p>
                @enderror

                {{-- Remember Me --}}
                <div style="margin-top:14px">
                    <label style="display:flex; align-items:center; gap:9px; cursor:pointer">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            style="width:16px; height:16px; min-height:16px; padding:0"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        <span>Remember me</span>

                    </label>
                </div>

                {{-- Buttons --}}
                <div class="actions" style="margin-top:16px">

                    <button type="submit" class="primary">
                        Sign in
                    </button>

                    <a href="{{ route('register') }}">
                        <button type="button">
                            Create account
                        </button>
                    </a>

                    <a href="{{ route('password.request.form') }}">
                        <button type="button">
                            Forgot password
                        </button>
                    </a>

                </div>

                <p id="loginError" class="bad" role="alert"></p>

            </form>
    </div>
</div>
@endsection

@section('link')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/css/intlTelInput.css">

<style>
    .iti {
        width: 100%;
        display: block;
    }

    .iti input {
        width: 100% !important;
        box-sizing: border-box;
    }

    .iti__dropdown-content {
        z-index: 99999 !important;
    }
</style>

@endsection

@section('js')

<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const phoneInput = document.querySelector("#phone");
    const loginForm = document.querySelector("#loginForm");

    const iti = window.intlTelInput(phoneInput, {

        initialCountry: "bd",

        separateDialCode: true,

        countrySearch: true,

        nationalMode: true,

        autoPlaceholder: "aggressive",

        loadUtils: () => import(
            "https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/utils.js"
        )

    });

    @if(old('phone'))
        iti.setNumber(@json(old('phone')));
    @endif

    loginForm.addEventListener("submit", async function (e) {

        e.preventDefault();

        try {
            await iti.promise;
        } catch (error) {
            alert("Phone validation could not load.");
            return;
        }

        if (!iti.isValidNumber()) {

            alert("Please enter a valid WhatsApp/mobile number.");

            phoneInput.focus();

            return;
        }

        // Add country code automatically
        phoneInput.value = iti.getNumber();

        // Submit login form
        loginForm.submit();

    });

    phoneInput.addEventListener("input", function () {
        this.value = this.value.replace(/-/g, '');
    });

});
</script>

@endsection