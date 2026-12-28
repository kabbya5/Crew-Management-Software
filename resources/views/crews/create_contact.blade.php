@extends('layouts.app')

@section('link')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/css/intlTelInput.css">

    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>

    <style>
        .iti {
            width: 100%;
        }

        .iti input[type="tel"] {
            width: 100%;
            min-height: 42px;
        }

        .iti__dropdown-content {
            z-index: 9999;
        }
    </style>
@endsection

@section('content')

    @php
        $rows = old('contacts');

        if ($rows === null) {
            $rows = $crewContacts
                ->map(function ($contact) {
                    return [
                        'id' => $contact->id,
                        'name' => $contact->full_name,
                        'relation' => $contact->relationship,
                        'mobile' => $contact->mobile,
                        'whatsapp' => $contact->whatsapp,
                        'email' => $contact->email,
                        'address' => $contact->address,
                        'priority' => $contact->priority,
                    ];
                })
                ->toArray();
        }

        if (empty($rows)) {
            $rows = [[]];
        }
    @endphp
    <main id="app">
        <form action="{{ route('crews.store.contact', $crew->id) }}" method="POST" class="screen active" id="entryScreen">

            @csrf

            <div class="sectiontop">
                <div>
                    <h2>05. Crew Contact Entry</h2>
                    <p>
                        Add Next of Kin (NOK) and emergency contact information.
                        Primary and alternate contacts can be managed separately.
                    </p>
                </div>

                <a href="{{ route('crews.view', $crew->id) }}" type="submit" class="btn primary">
                    New CV Preview →
                </a>
            </div>

            <div class="panel">

                <div class="listheader">
                    <div>
                        <h3>Next of Kin (NOK) / Emergency Contacts</h3>
                    </div>

                    <button type="button" class="btn primary" id="addKin">
                        + Add Emergency Contact
                    </button>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="kinRows">

                    @foreach ($rows as $index => $row)
                        <div class="editableRow" data-kin-row>

                            <input type="hidden" name="contacts[{{ $index }}][id]" value="{{ $row['id'] ?? '' }}">

                            <div class="rowtag">
                                <span class="kin-title">
                                    {{ strtoupper($row['priority'] ?? 'ALTERNATE') }}
                                    NOK #{{ $index + 1 }}
                                </span>

                                <button type="button" class="btn mini danger removeKin">
                                    Remove
                                </button>
                            </div>

                            <div class="nokgrid">

                                <div class="mini-field">
                                    <label>Full Name </label>

                                    <input type="text" name="contacts[{{ $index }}][name]"
                                        value="{{ $row['name'] ?? '' }}" placeholder="Enter full name" required>
                                </div>

                                <div class="mini-field">
                                    <label>Relationship</label>

                                    <select name="contacts[{{ $index }}][relation]">
                                        <option value="">Select Relationship</option>

                                        @foreach (['Spouse', 'Father', 'Mother', 'Brother', 'Sister', 'Son', 'Daughter', 'Relative', 'Other'] as $relation)
                                            <option value="{{ $relation }}"
                                                {{ ($row['relation'] ?? '') == $relation ? 'selected' : '' }}>
                                                {{ $relation }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- MOBILE --}}
                                <div class="mini-field">
                                    <label>Mobile / WhatsApp</label>

                                    <input type="hidden" name="contacts[{{ $index }}][mobile]" class="mobile-full">

                                    <input type="tel" class="phone-input" value="{{ $row['mobile'] ?? '' }}"
                                        placeholder="Enter mobile number" required>
                                </div>


                                <div class="mini-field">
                                    <label>Email (Optional)</label>

                                    <input type="email" name="contacts[{{ $index }}][email]"
                                        value="{{ $row['email'] ?? '' }}" placeholder="example@email.com">
                                </div>

                                <div class="mini-field wide">
                                    <label>Address & Country</label>

                                    <input type="text" name="contacts[{{ $index }}][address]"
                                        value="{{ $row['address'] ?? '' }}" placeholder="Enter address and country">
                                </div>

                                <div class="mini-field">
                                    <label>Contact Priority</label>

                                    <select name="contacts[{{ $index }}][priority]" class="primarySelect">

                                        <option value="primary"
                                            {{ ($row['priority'] ?? '') === 'primary' ? 'selected' : '' }}>
                                            Primary
                                        </option>

                                        <option value="alternate"
                                            {{ ($row['priority'] ?? 'alternate') === 'alternate' ? 'selected' : '' }}>
                                            Alternate
                                        </option>

                                    </select>
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>

                <div class="note">
                    NOK information is confidential. External CV visibility
                    should be controlled according to the applicable permissions.
                </div>

            </div>

            <div class="d-flex justify-content-between mt-4">

                <a href="{{ route('crews.create.stcw', $crew->id) }}" class="btn">
                    Back
                </a>

                <button type="submit" class="btn primary">
                    Emergency Contacts
                </button>
            </div>

        </form>


        {{-- DYNAMIC CONTACT TEMPLATE --}}

        <template id="kinTemplate">

            <div class="editableRow" data-kin-row>

                <input type="hidden" name="contacts[__INDEX__][id]" value="">

                <div class="rowtag">
                    <span class="kin-title">ALTERNATE NOK</span>

                    <button type="button" class="btn mini danger removeKin">
                        Remove
                    </button>
                </div>

                <div class="nokgrid">

                    <div class="mini-field">
                        <label>Full Name </label>

                        <input type="text" name="contacts[__INDEX__][name]" placeholder="Enter full name" required>
                    </div>

                    <div class="mini-field">
                        <label>Relationship</label>

                        <select name="contacts[__INDEX__][relation]">
                            <option value="">Select Relationship</option>
                            <option value="Spouse">Spouse</option>
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Brother">Brother</option>
                            <option value="Sister">Sister</option>
                            <option value="Son">Son</option>
                            <option value="Daughter">Daughter</option>
                            <option value="Relative">Relative</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>


                    <div class="mini-field">
                        <label>Mobile / WhatsApp</label>

                        <input type="hidden" name="contacts[{{ $index }}][mobile]" class="mobile-full">

                        <input type="tel" class="phone-input" value="{{ $row['mobile'] ?? '' }}"
                            placeholder="Enter mobile number" required>
                    </div>

                    <div class="mini-field">
                        <label>Email (Optional)</label>

                        <input type="email" name="contacts[__INDEX__][email]" placeholder="example@email.com">
                    </div>

                    <div class="mini-field wide">
                        <label>Address & Country</label>

                        <input type="text" name="contacts[__INDEX__][address]"
                            placeholder="Enter address and country">
                    </div>

                    <div class="mini-field">
                        <label>Contact Priority</label>

                        <select name="contacts[__INDEX__][priority]" class="primarySelect">
                            <option value="primary">Primary</option>
                            <option value="alternate" selected>Alternate</option>
                        </select>
                    </div>

                </div>
            </div>

        </template>
    </main>
@endsection


@section('js')
    <script>
        $(document).ready(function() {

            let nextIndex = {{ count($rows) }};

            // Store intl-tel-input instances
            const phoneInstances = new WeakMap();

            // Initialize phone inputs
            function initializePhoneInputs(container) {

                $(container).find('.phone-input').each(function() {

                    let phoneInput = this;

                    // Prevent duplicate initialization
                    if ($(phoneInput).data('iti')) {
                        return;
                    }

                    let hiddenInput = $(phoneInput)
                        .closest('.mini-field')
                        .find('.mobile-full');

                    let iti = window.intlTelInput(phoneInput, {
                        initialCountry: 'bd',
                        separateDialCode: true,
                        nationalMode: true,
                        formatOnDisplay: true,
                        autoPlaceholder: 'aggressive',
                        loadUtils: () => import(
                            'https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/utils.js'
                        )
                    });

                    // Save instance
                    phoneInstances.set(phoneInput, iti);
                    $(phoneInput).data('iti', iti);

                    // Restore existing number
                    let savedNumber = hiddenInput.val();


                    if (savedNumber) {
                        iti.setNumber(savedNumber);
                    }


                    // Remove dashes while typing
                    $(phoneInput).on('focus', function() {

                        this.value = this.value.replace(/-/g, '');

                        $(this).get(0).setCustomValidity('');
                    });

                    phoneInput.focus();

                    // Clear validation on country change
                    phoneInput.addEventListener('countrychange', function() {
                        phoneInput.setCustomValidity('');
                    });

                });
            }


            // Initialize existing contacts
            initializePhoneInputs($('#kinRows'));


            // Add new contact
            $('#addKin').on('click', function() {

                let template = $('#kinTemplate').html();

                template = template.replace(/__INDEX__/g, nextIndex);

                $('#kinRows').append(template);

                let newRow = $('#kinRows [data-kin-row]').last();

                // Initialize new phone input
                initializePhoneInputs(newRow);

                nextIndex++;

                updateKinNumbers();
            });


            // Remove contact
            $(document).on('click', '.removeKin', function() {

                $(this).closest('[data-kin-row]').remove();

                updateKinNumbers();
            });


            // Update contact titles
            function updateKinNumbers() {

                $('#kinRows [data-kin-row]').each(function(index) {

                    let priority = $(this).find('.primarySelect').val();

                    let title = priority === 'primary' ?
                        'PRIMARY' :
                        'ALTERNATE';

                    $(this).find('.kin-title').text(
                        title + ' NOK #' + (index + 1)
                    );

                });
            }


            // Update title when priority changes
            $(document).on('change', '.primarySelect', function() {
                updateKinNumbers();
            });


            // Submit form
            let submitting = false;

            $('#entryScreen').on('submit', async function(e) {

                if (submitting) {
                    return;
                }

                e.preventDefault();

                let form = this;

                let valid = true;
                let firstInvalid = null;

                // Process all phone inputs
                for (const phoneInput of form.querySelectorAll('.phone-input')) {

                    let iti = phoneInstances.get(phoneInput);

                    let hiddenInput = $(phoneInput)
                        .closest('.mini-field')
                        .find('.mobile-full');

                    phoneInput.setCustomValidity('');

                    if (!iti) {

                        phoneInput.setCustomValidity(
                            'Phone input is not initialized.'
                        );

                        valid = false;

                    } else {

                        // Wait for utility library
                        if (iti.promise) {
                            await iti.promise;
                        }

                        let number = phoneInput.value.trim();

                        if (!number) {

                            phoneInput.setCustomValidity(
                                'Please enter a mobile / WhatsApp number.'
                            );

                            valid = false;

                        } else if (!iti.isValidNumber()) {

                            phoneInput.setCustomValidity(
                                'Please enter a valid international phone number.'
                            );

                            valid = false;

                        } else {

                            // Save complete international number
                            hiddenInput.val(iti.getNumber());

                        }
                    }

                    if (!valid && !firstInvalid) {
                        firstInvalid = phoneInput;
                    }
                }


                // Stop submission if invalid
                if (!valid) {

                    firstInvalid.reportValidity();

                    firstInvalid.focus();

                    return;
                }


                // Allow actual form submission
                submitting = true;

                form.submit();

            });


            // Initial contact titles
            updateKinNumbers();

        });
    </script>
@endsection
