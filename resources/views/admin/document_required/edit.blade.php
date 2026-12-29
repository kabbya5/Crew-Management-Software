```blade
@extends('layouts.admin')

@section('content')
    @php
        $selectedRanks = old(
            'rank_id',
            $document->documentRanks->pluck('rank_id')->toArray()
        );

        $selectedDocuments = old(
            'document_type',
            $document->documentTypes
                ->where('document_type', 'document')
                ->pluck('document_name')
                ->toArray()
        );

        $selectedCourses = old(
            'course',
            $document->documentTypes
                ->where('document_type', 'course')
                ->pluck('document_name')
                ->toArray()
        );

        $documentTypeGroups = [
             'Core Identity / Licenses' => [
                 'Passport',
                 'Seaman Book / CDC',
                 'Certificate of Competency (COC)',
                 'Flag State Endorsement / CEC',
                 'Seafarer Identity Document (SID)',
                 'Medical Fitness Certificate (ENG1 / Equivalent)',
                 'Visa / Work Permit',
                 'Yellow Fever Vaccination',
             ],

             'Ratings Certificate of Proficiency (COP)' => [
                 'COP – Navigational Watch Rating (STCW II/4)',
                 'COP – Able Seafarer Deck / AB (STCW II/5)',
                 'COP – Engine-Room Watch Rating / Oiler (STCW III/4)',
                 'COP – Able Seafarer Engine / ASE (STCW III/5)',
                 'COP – Electro-Technical Rating / ETR (STCW III/7)',
             ],

             'Additional Maritime / Trade Certificates' => [
                 'GMDSS General Operator Certificate (GOC)',
                 'GMDSS Restricted Operator Certificate (ROC)',
                 'Dynamic Positioning Operator (DPO) Certificate',
                 'Ship’s Cook Certificate',
                 'Welding / Welder Competency Certificate',
                 'Dangerous Cargo Endorsement',
                 'National Rating Certificate / Other Endorsement',
             ],

             'Custom' => ['Others — Custom Certificate Name'],
         ];

         $courseGroups = [
             'STCW Basic & Safety' => [
                 'Basic Safety Training (BST / BT)',
                 'Personal Survival Techniques (PST)',
                 'Fire Prevention and Fire Fighting (FPFF)',
                 'Elementary First Aid (EFA)',
                 'Personal Safety and Social Responsibilities (PSSR)',
                 'Basic Training Refresher (PST / FPFF)',
                 'Proficiency in Survival Craft and Rescue Boats (PSCRB)',
                 'PSCRB Refresher',
                 'Proficiency in Fast Rescue Boats (PFRB)',
                 'PFRB Refresher',
                 'Advanced Fire Fighting (AFF)',
                 'Advanced Fire Fighting Refresher',
                 'Medical First Aid (MFA)',
                 'Medical Care',
                 'Security Awareness Training',
                 'Designated Security Duties (DSD)',
                 'Ship Security Officer (SSO)',
             ],

             'STCW Tanker & Specialized' => [
                 'Basic Training for Oil and Chemical Tanker Cargo Operations',
                 'Advanced Training for Oil Tanker Cargo Operations',
                 'Advanced Training for Chemical Tanker Cargo Operations',
                 'Basic Training for Liquefied Gas Tanker Cargo Operations',
                 'Advanced Training for Liquefied Gas Tanker Cargo Operations',
                 'Basic Training for Ships Subject to IGF Code',
                 'Advanced Training for Ships Subject to IGF Code',
                 'Basic Training for Ships Operating in Polar Waters',
                 'Advanced Training for Ships Operating in Polar Waters',
                 'Passenger Ship Emergency Familiarization (STCW V/2)',
                 'Passenger Ship Safety Training — Direct Service to Passengers (STCW V/2)',
                 'Passenger Ship Crowd Management (STCW V/2)',
                 'Passenger Ship Crisis Management and Human Behaviour (STCW V/2)',
                 'Passenger Safety, Cargo Safety and Hull Integrity — Ro-Ro (STCW V/2)',
                 'Passenger Ship Safety / Familiarization Training',
             ],

             'Navigation / Engineering / Radio / Other Training' => [
                 'ECDIS Generic Training',
                 'Radar / ARPA Training - Operational Level',
                 'Radar / ARPA Training - Management Level',
                 'Bridge Resource Management (BRM)',
                 'Engine Room Resource Management (ERM)',
                 'GMDSS General Operator Certificate (GOC)',
                 'GMDSS Restricted Operator Certificate (ROC)',
                 'High Voltage - Operational Level',
                 'High Voltage - Management Level',
                 'Leadership and Teamworking Skills',
                 'Leadership and Managerial Skills',
                 'Marine Environmental Awareness',
                 'Dynamic Positioning (DP) Training',
                 'Ship Simulator & Bridge Teamwork',
                 'Company / Flag-Specific Training',
                 'Other Course (specify)',
             ],
         ];
    @endphp

    <div id="page">

        <div class="head">
            <div>
                <div class="eyebrow">Follow-up desk</div>
                <h1>Edit Document Required</h1>
            </div>

            <div class="actions">
                <a href="{{ route('admin.document.required.index') }}"
                   class="btn primary">
                    Document Required List
                </a>
            </div>
        </div>

        <div class="card">

            <form action="{{ route('admin.document.required.update', $document->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="formgrid">

                    {{-- Profile Code --}}
                    <div>
                        <label>Profile Code</label>

                        <input type="text"
                               name="profile_code"
                               value="{{ old('profile_code', $document->profile_code) }}"
                               maxlength="10"
                               required>

                        @error('profile_code')
                            <p class="bad">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Profile Name --}}
                    <div>
                        <label>Profile Name</label>

                        <input type="text"
                               name="profile_name"
                               value="{{ old('profile_name', $document->profile_name) }}"
                               required>

                        @error('profile_name')
                            <p class="bad">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ranks --}}
                    <div class="full">
                        <label>Select Ranks</label>

                        <select name="rank_id[]"
                                class="select2"
                                multiple
                                style="width: 100%">

                            @foreach ($ranks as $rank)
                                <option value="{{ $rank->id }}"
                                    {{ in_array($rank->id, $selectedRanks) ? 'selected' : '' }}>
                                    {{ $rank->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('rank_id')
                            <p class="bad">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Document Types --}}
                    <div class="full">
                        <label>Select Document Types</label>

                        <select name="document_type[]"
                                class="select2"
                                multiple
                                style="width: 100%">

                            @foreach ($documentTypeGroups as $group => $types)
                                <optgroup label="{{ $group }}">

                                    @foreach ($types as $option)
                                        <option value="{{ $option }}"
                                            {{ in_array($option, $selectedDocuments) ? 'selected' : '' }}>
                                            {{ $option }}
                                        </option>
                                    @endforeach

                                </optgroup>
                            @endforeach

                        </select>

                        @error('document_type')
                            <p class="bad">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Courses --}}
                    <div class="full">
                        <label>Select Required Courses</label>

                        <select name="course[]"
                                class="select2"
                                multiple
                                style="width: 100%">

                            @foreach ($courseGroups as $group => $courses)
                                <optgroup label="{{ $group }}">

                                    @foreach ($courses as $course)
                                        <option value="{{ $course }}"
                                            {{ in_array($course, $selectedCourses) ? 'selected' : '' }}>
                                            {{ $course }}
                                        </option>
                                    @endforeach

                                </optgroup>
                            @endforeach

                        </select>

                        @error('course')
                            <p class="bad">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <button type="submit"
                        class="btn primary"
                        style="margin-top: 14px;">
                    Update
                </button>

            </form>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function () {
            $('.select2').select2({
                width: '100%',
                placeholder: 'Select options',
                allowClear: true,
                closeOnSelect: false
            });
        });
    </script>
@endsection
```
