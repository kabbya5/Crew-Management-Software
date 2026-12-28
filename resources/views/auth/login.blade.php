@extends('layouts.app')
@section('content')
    <style>
        .loginCard {
            width: 50%;
            margin: 0px auto;
            display: block;
        }

        @media screen and (max-width: 768px) {
            .loginCard {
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



                    {{-- Phone --}}
                    <label>
                        Phone / WhatsApp (+Country Code) *

                        <input id="full_phone" type="tel" value="{{ old('phone') }}" placeholder="Enter mobile number"
                            autocomplete="tel" required>

                        <input type="hidden" name="phone" id="phone">
                        <input type="hidden" name="country" id="country">


                        @error('phone')
                            <span class="bad">{{ $message }}</span>
                        @enderror
                    </label>

                    {{-- Password --}}
                    <label for="password" style="margin-top:12px">
                        Password *
                    </label>

                    <input id="password" name="password" type="password" required autocomplete="current-password">

                    @error('password')
                        <p class="bad">{{ $message }}</p>
                    @enderror

                    {{-- Remember Me --}}
                    <div style="margin-top:14px">
                        <label style="display:flex; align-items:center; gap:9px; cursor:pointer">

                            <input type="checkbox" name="remember" value="1"
                                style="width:16px; height:16px; min-height:16px; padding:0"
                                {{ old('remember') ? 'checked' : '' }}>

                            <span>Remember me</span>

                        </label>
                    </div>

                    {{-- Buttons --}}
                    <div class="actions" style="margin-top:16px">

                        <button type="submit" class="btn small primary">
                            Sign in
                        </button>

                        <a href="{{ route('register') }}">
                            <button type="button" class="btn">
                                Create account
                            </button>
                        </a>

                        <a href="{{ route('password.request.form') }}">
                            <button type="button" class="btn">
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
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/css/intlTelInput.css">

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
        document.addEventListener("DOMContentLoaded", function() {

            const phone = document.querySelector("#full_phone");
            const phoneInput = document.querySelector("#phone");
            const country = document.querySelector('#country');

            const registerForm = document.querySelector("#loginForm");

            if (!phone || !registerForm || !window.intlTelInput) {
                console.error("Phone input initialization failed.");
                return;
            }

            const iti = window.intlTelInput(phone, {

                initialCountry: "bd",

                separateDialCode: true,

                countrySearch: true,

                nationalMode: true,

                autoPlaceholder: "aggressive",

                formatOnDisplay: true,

                loadUtils: () => import(
                    "https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/utils.js"
                )

            });

            // Restore old number after validation error
            @if (old('phone'))
                iti.setNumber(@json(old('phone')));
            @endif

            // Submit registration form
            registerForm.addEventListener("submit", async function(e) {

                e.preventDefault();

                const number = phone.value.trim();
                

                if (!number) {
                    alert("Please enter your mobile number.");
                    phone.focus();
                    return;
                }

                // Wait for phone validation utilities
                try {
                    await iti.promise;
                } catch (error) {
                    alert("Phone validation could not load. Please refresh the page.");
                    return;
                }

                // Validate number
                if (!iti.isValidNumber()) {

                    alert("Please enter a valid WhatsApp/mobile number.");

                    phone.focus();

                    return;
                }

                // Get complete international number
                const fullNumber = iti.getNumber();
                const countryData = iti.getSelectedCountryData();
                country.value = countryData.name;

                // Submit full number to Laravel
                phoneInput.value = fullNumber;

                // Submit form
                registerForm.submit();

            });

            phoneInput.addEventListener("input", function() {
                this.value = this.value.replace(/-/g, '');
            });

        });
    </script>
@endsection
