@extends('layouts.app')
@section('content')

<main id="app">
    <div class="wrap">
        <div class="dash-head">
            <a href="/" class="btn ghost small">← Home</a>
            <h1 style="color:var(--navy);margin:10px 0 3px">Register as Shipowner / Principal</h1>
        </div>

        <div class="card form-panel">
            <p class="muted">
                After registration: complete the company verification profile.
                Posting is disabled until Super Admin approval.
            </p>

            <form id="entry-form" action="{{ route('shipowner.register') }}" method="POST">
                @csrf

                <div class="formgrid">

                    <label>
                        Authorized Representative Name *
                        <input
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            maxlength="180"
                        >
                        @error('name')
                            <span class="bad">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        Registered Company Name *
                        <input
                            name="company"
                            type="text"
                            value="{{ old('company') }}"
                            required
                            maxlength="180"
                        >
                        @error('company')
                            <span class="bad">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        Work / Personal Email *
                        <input
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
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

                    <label>
                        Password *
                        <input
                            name="password"
                            type="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                        >
                        @error('password')
                            <span class="bad">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        Confirm Password *
                        <input
                            name="password_confirmation"
                            type="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                        >
                    </label>

                </div>

                <label class="inline">
                    <input
                        type="checkbox"
                        name="agree"
                        value="1"
                        {{ old('agree') ? 'checked' : '' }}
                        required
                    >
                    I agree to submit these details for account review and understand this is a demo.
                </label>

                @error('agree')
                    <span class="bad">{{ $message }}</span>
                @enderror

                <div class="actions">
                    <button type="submit" class="btn">Create Account</button>
                    <a href="{{route('login')}}" class="btn ghost" type="button">
                        Already Registered? Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>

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
            const registerForm = document.querySelector("#entry-form");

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
