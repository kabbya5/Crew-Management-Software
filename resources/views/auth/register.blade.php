@extends('layouts.app')

@section('content')
    
<main id="app">
    <div class="wrap">
        <div class="dash-head">
            <a href="/" class="btn ghost small">← Home</a>

            <h1 style="color:var(--navy);margin:10px 0 3px">
                Register as Seafarer / Crew
            </h1>
        </div>

        <div class="card form-panel">

            <form id="registerForm" action="{{ route('register') }}" method="POST">
                @csrf

                <div class="formgrid">

                    {{-- Full Name --}}
                    <label>
                        Full Name *
                        <input
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            required
                            maxlength="180"
                        >
                        @error('name')
                            <span class="bad">{{ $message }}</span>
                        @enderror
                    </label>

                    {{-- Email --}}
                    <label>
                        Work / Personal Email
                        <input
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            maxlength="180"
                        >
                        @error('email')
                            <span class="bad">{{ $message }}</span>
                        @enderror
                    </label>

                    {{-- Phone --}}
                    <label>
                        Phone / WhatsApp (+Country Code) *
                        <input
                            name="phone"
                            id="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            placeholder="Enter mobile number"
                            autocomplete="tel"
                            required
                        >
                        @error('phone')
                            <span class="bad">{{ $message }}</span>
                        @enderror
                    </label>

                    {{-- Country --}}
                    <label>
                        Country *
                        <input id="country"
                            name="country"
                            type="text"
                            value="{{ old('country') }}"
                            placeholder="Enter your country"
                            required
                            maxlength="180"
                        >
                        @error('country')
                            <span class="bad">{{ $message }}</span>
                        @enderror
                    </label>
                    
                    {{-- Password --}}
                    <label>
                        Create Password *
                        <input
                            name="password"
                            type="password"
                            placeholder="Minimum 8 characters"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                        @error('password')
                            <span class="bad">{{ $message }}</span>
                        @enderror
                    </label>

                    {{-- Confirm Password --}}
                    <label>
                        Confirm Password *
                        <input
                            name="password_confirmation"
                            type="password"
                            placeholder="Confirm your password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                    </label>

                </div>

                {{-- Consent --}}
                <label class="inline">
                    <input
                        type="checkbox"
                        name="consent"
                        value="1"
                        {{ old('consent') ? 'checked' : '' }}
                        required
                    >
                    I agree to submit my career information for recruitment review.
                </label>

                @error('consent')
                    <span class="bad">{{ $message }}</span>
                @enderror

                {{-- Buttons --}}
                <div class="actions">
                    <button type="submit" class="btn">
                        Create Account
                    </button>

                    <a href="{{ route('login') }}" class="btn ghost">
                        Already Registered? Login
                    </a>
                </div>

            </form>

        </div>
    </div>
</main>


    {{-- <div class="grid authgrid loginCard">

        <div class="card">

            <div class="eyebrow">For seafarers</div>

            <h2>Create your crew account</h2>

            <p>
                Register to manage your CV, renew documents and
                submit updates for office review.
            </p>


            <form id="registerForm" action="{{ route('register') }}" method="POST">

                @csrf

    
                <label for="phone">
                    FUll Name
                </label>

                <input name="name" type="text" value="{{ old('name') }}" placeholder="Enter Full Name" required>

                @error('name')
                    <p class="bad">{{ $message }}</p>
                @enderror

              
                <label for="phone">
                    WhatsApp / mobile number *
                </label>

                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                    placeholder="Enter mobile number" autocomplete="tel" required>

                @error('phone')
                    <p class="bad">{{ $message }}</p>
                @enderror


              
                <label for="password" style="margin-top:12px">
                    Create password (minimum 8 characters) *
                </label>

                <input id="password" name="password" type="password" placeholder="Create password" minlength="8"
                    autocomplete="new-password" required>

                @error('password')
                    <p class="bad">{{ $message }}</p>
                @enderror



                <label for="password_confirmation" style="margin-top:12px">
                    Confirm password *
                </label>

                <input id="password_confirmation" name="password_confirmation" type="password"
                    placeholder="Confirm password" minlength="8" autocomplete="new-password" required>


                <div style="margin-top:16px">

                    <label style="display:flex; align-items:flex-start; gap:10px">

                        <input type="checkbox" name="consent" value="1" style="width:auto; margin-top:4px"
                            {{ old('consent') ? 'checked' : '' }} required>

                        <span>
                            I agree to submit my career information
                            for recruitment review.
                        </span>

                    </label>

                    @error('consent')
                        <p class="bad">{{ $message }}</p>
                    @enderror

                </div>


                <div class="actions" style="margin-top:16px">

                    <button type="submit" class="primary">
                        Create account
                    </button>

                    <a href="{{ route('login') }}">
                        <button type="button">
                            Already have an account? Sign in
                        </button>
                    </a>

                </div>

            </form>

        </div>

    </div> --}}
@endsection


{{-- Country Selector CSS --}}
@section('link')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/css/intlTelInput.css">

    <style>
        .iti {
            width: 100%;
        }

        .iti input {
            width: 100% !important;
            box-sizing: border-box;
        }

        .iti__dropdown-content {
            z-index: 9999;
        }
    </style>
@endsection


{{-- Country Selector JavaScript --}}
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const phoneInput = document.querySelector("#phone");
            const registerForm = document.querySelector("#registerForm");

            if (!phoneInput || !registerForm || !window.intlTelInput) {
                console.error("Phone input initialization failed.");
                return;
            }

            const iti = window.intlTelInput(phoneInput, {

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

                const number = phoneInput.value.trim();

                if (!number) {
                    alert("Please enter your mobile number.");
                    phoneInput.focus();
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

                    phoneInput.focus();

                    return;
                }

                // Get complete international number
                const fullNumber = iti.getNumber();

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
