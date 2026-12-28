@extends('layouts.app')

@section('content')
    <main id="app">
        <div class="wrap">
            <div class="dash-head">
                <a href="/" class="btn ghost small">
                    ← Home
                </a>
                <h1 style="color:var(--navy);margin:10px 0 3px">
                    Register as Manning &amp; Crew Management Agency
                </h1>
            </div>

            <div class="card form-panel">
                <form id="entry-form" action="{{ route('agency.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="formgrid">

                        <label>
                            Authorized Representative Name *
                            <input name="name" type="text" value="{{ old('name') }}" required maxlength="180">
                            @error('name')
                                <span class="bad">{{ $message }}</span>
                            @enderror
                        </label>

                        <label>
                            Registered Company Name *
                            <input name="company" type="text" value="{{ old('company') }}" required maxlength="180">
                            @error('company')
                                <span class="bad">{{ $message }}</span>
                            @enderror
                        </label>

                        {{-- Email --}}
                        <label>
                            Work / Personal Email
                            <input name="email" type="email" required value="{{ old('email') }}"
                                placeholder="Enter your email" maxlength="180">
                            @error('email')
                                <span class="bad">{{ $message }}</span>
                            @enderror
                        </label>

                        {{-- Phone --}}
                        <label>
                            Phone / WhatsApp (+Country Code) *

                            <input type="tel" id="phone" class="form-control" value="{{ old('phone') }}"
                                autocomplete="off">

                            <input type="hidden" name="phone" id="full_phone">
                            <input type="hidden" name="country" id="country">

                            @error('phone')
                                <span class="bad">{{ $message }}</span>
                            @enderror
                        </label>

                        <label>
                            Licence *
                            <input id="licence" name="licence" type="file" value="{{ old('licence') }}" required maxlength="100"
                                placeholder="Enter agency licence number">
                            @error('licence')
                                <span class="bad">{{ $message }}</span>
                            @enderror
                        </label>

                        {{-- Password --}}
                        <label>
                            Create Password *
                            <input name="password" type="password" placeholder="Minimum 8 characters" minlength="8"
                                autocomplete="new-password" required>
                            @error('password')
                                <span class="bad">{{ $message }}</span>
                            @enderror
                        </label>

                        {{-- Confirm Password --}}
                        <label>
                            Confirm Password *
                            <input name="password_confirmation" type="password" placeholder="Confirm your password"
                                minlength="8" autocomplete="new-password" required>
                        </label>

                    </div>

                    <label class="inline">
                        <input type="checkbox" name="agree" value="1" {{ old('agree') ? 'checked' : '' }} required>
                        I agree to submit these details for account review
                        and accept that registration requires administrator approval.
                    </label>

                    @error('agree')
                        <span class="bad">{{ $message }}</span>
                    @enderror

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
        $(document).ready(async function() {

            const $phone = $('#phone');
            const $form = $('#entry-form');

            const $fullPhone = $('#full_phone');
            const $countryName = $('#country');

            if (!$phone.length || !$form.length) {
                console.error('Phone input initialization failed.');
                return;
            }

            // Initialize phone input
            const iti = window.intlTelInput($phone[0], {

                initialCountry: 'bd',
                separateDialCode: true,
                countrySearch: true,
                nationalMode: true,
                autoPlaceholder: 'aggressive',
                formatOnDisplay: true,

                preferredCountries: ['bd', 'us', 'gb', 'in'],

                loadUtils: () => import(
                    'https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/utils.js'
                )

            });

            // Wait for utilities
            try {
                await iti.promise;
            } catch (error) {
                console.error('Phone utilities failed:', error);
            }

            // Restore old phone number
            @if (old('mobile'))
                iti.setNumber(@json(old('mobile')));
            @endif

            // Update hidden fields
            function updatePhone() {

                const country = iti.getSelectedCountryData();

                $fullPhone.val(iti.getNumber() || '');

  
                $countryName.val(country.name || '');
            }

            // Phone input events
            $phone.on('input change blur', function() {
                updatePhone();
            });

            // Country selection event
            $phone.on('countrychange', function() {
                updatePhone();
            });

            // Initial update
            updatePhone();

            // Form submission
            $form.on('submit', function(e) {

                updatePhone();

                if (!$phone.val().trim()) {

                    e.preventDefault();

                    alert('Please enter your mobile number.');

                    $phone.trigger('focus');

                    return false;
                }

                if (!iti.isValidNumber()) {

                    e.preventDefault();

                    alert('Please enter a valid WhatsApp/mobile number.');

                    $phone.trigger('focus');

                    return false;
                }

                // Save complete international number
                $fullPhone.val(iti.getNumber());

            });

        });
    </script>
@endsection
