@extends('layouts.admin')

@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Central master data</div>
                <h1>Cadet batches & training</h1>
                <div class="muted">Fresh Deck / Engine cadets; experienced recruitment follows a separate policy.</div>
            </div>
            <div class="actions">
                <button class="primary btn modal-btn" data-target=".cadet-create">+ Register Cadet Program </button>
            </div>
        </div>
        <div class="card">
            <div class="filters">
                <input type="text" id="search" placeholder="Search name, city, institute">
                <select id="status" style="max-width:200px;">
                    <option value=""> Select Status </option>
                    <option value="new"> New </option>
                    <option value="active"> Active </option>
                    <option value="Finished"> Finished </option>
                </select>
            </div>

            <div id="crewtable">
                @include('admin.cadet_program._cadet_list')
            </div>
        </div>
        <footer>MARITIME UNIFIED HRMS • Developer reference v1.0 • Local browser data only. No real login, cloud sharing,
            banking or file storage.</footer>
    </div>

    <dialog id="modal" class="cadet-create">

        <form id="editor" method="POST" action="{{ route('admin.cadet.program.store') }}">
            @csrf

            <div class="modalhead">
                <h2 style="margin:0">Batch configuration</h2>
                <button type="button" class="btn" onclick="closeModal()" aria-label="Close">✕</button>
            </div>

            <div class="modalbody">

                {{-- Laravel Validation Errors --}}
                @if ($errors->any())
                    <div class="error" id="formerror" role="alert">
                        <strong>Please fix the following errors:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="error" id="formerror" role="alert" style="display:none"></div>
                @endif

                <div class="notice">
                    Configure batch capacity, Deck and Engine seats, training location, institute, and package amount.
                </div>

                <div class="formgrid">

                    {{-- Batch Name --}}
                    <div>
                        <label for="f-name">Batch name *</label>
                        <input id="f-name" name="name" type="text" value="{{ old('name') }}" required
                            placeholder="'China-Ready • Demonstration Batch'">
                    </div>

                    {{-- China City --}}
                    <div>
                        <label for="f-city">China city *</label>
                        <input id="f-city" name="city" type="text" value="{{ old('city') }}"
                            placeholder="Enter China city" required>
                    </div>

                    {{-- Training Institute --}}
                    <div>
                        <label for="f-institute">Training institute *</label>
                        <input id="f-institute" name="institute" type="text" value="{{ old('institute') }}"
                            placeholder="Enter training institute" required>
                    </div>

                    {{-- Deck Seats --}}
                    <div>
                        <label for="f-deck-seats">Deck seats *</label>
                        <input id="f-deck-seats" name="deck_seats" type="number" min="0"
                            value="{{ old('deck_seats') }}" required placeholder="14">
                    </div>

                    {{-- Engine Seats --}}
                    <div>
                        <label for="f-engine-seats">Engine seats *</label>
                        <input id="f-engine-seats" name="engine_seats" type="number" min="0"
                            value="{{ old('engine_seats') }}" required placeholder="10">
                    </div>

                    {{-- Package Amount --}}
                    <div>
                        <label for="f-package-amount">Package amount (BDT) *</label>
                        <input id="f-package-amount" name="package_amount" type="number" min="0" step="0.01"
                            value="{{ old('package_amount') }}" required placeholder="200000">
                    </div>

                    <div>
                        <label for="f-status">Status *</label>
                        <select id="f-status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="new">New</option>
                            <option value="active">Active</option>
                            <option value="finished">Finished</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="f-start-date">Start Date</label>
                        <input
                            type="date"
                            id="f-start-date"
                            name="start_date"
                            value="{{ old('start_date') }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="f-end-date">End Date</label>
                        <input
                            type="date"
                            id="f-end-date"
                            name="end_date"
                            value="{{ old('end_date') }}"
                        >
                    </div>



                    {{-- Description --}}
                    <div class="full">
                        <label for="f-description">Written refund / extension policy</label>
                        <textarea id="f-description" name="description" rows="6" placeholder="Enter batch description...">{{ old('description', 'China-Ready maritime cadet program for fresh Deck and Engine cadets. Demonstration batch with 24 total seats: 14 Deck and 10 Engine. Package amount BDT 350,000.') }}</textarea>
                    </div>

                </div>
            </div>

            <div class="modalfoot">
                <button type="button" class="btn" onclick="closeModal()">Cancel</button>
                <button class="btn primary" type="submit">Save changes</button>
            </div>
        </form>

    </dialog>
@endsection

@section('js')

    <script>
        
        $(document).ready(function() {
            let timer;

            function filterCrews(url = "{{ route('admin.cadet.program.index') }}") {

                $.ajax({
                    url: url,
                    type: "GET",

                    data: {
                        search: $('#search').val(),
                        rank: $('#rank').val(),
                        nation: $('#nation').val(),
                        status: $('#status').val()
                    },

                    beforeSend: function() {
                        $('#crewtable').css('opacity', '0.5');
                    },

                    success: function(response) {
                        $('#crewtable').html(response);
                    },

                    error: function(xhr) {
                        alert('Something went wrong!');
                    },

                    complete: function() {
                        $('#crewtable').css('opacity', '1');
                    }
                });
            }

            // Search debounce
            $('#search').on('input', function() {
                clearTimeout(timer);

                timer = setTimeout(function() {
                    filterCrews();
                }, 400);
            });

            // Dropdown filters
            $('#status').on('change', function() {
                filterCrews();
            });

            // Custom AJAX pagination
            $(document).on('click', '#crewtable .pagination-buttons a', function(e) {
                e.preventDefault();

                let url = $(this).attr('href');

                filterCrews(url);
            });

            @if ($errors->any())
                const modal = $('#modal')[0];

                if (modal && !modal.open) {
                    modal.showModal();
                }
            @endif
        });

        $(document).on('click', '.cadet-edit', function() {

            const button = $(this);

            // Get JSON data
            const cadet = JSON.parse(button.attr('data-cadet'));

            const form = $('#editor');

            // Change form action to update URL
            form.attr('action', button.data('url'));

            // Add PUT method for Laravel
            if (form.find('input[name="_method"]').length === 0) {
                form.append('<input type="hidden" name="_method" value="PUT">');
            } else {
                form.find('input[name="_method"]').val('PUT');
            }

            // Fill modal inputs
            $('#f-name').val(cadet.name);
            $('#f-city').val(cadet.city);
            $('#f-institute').val(cadet.institute);
            $('#f-capacity').val(cadet.capacity);
            $('#f-deck-seats').val(cadet.deck_seats);
            $('#f-engine-seats').val(cadet.engine_seats);
            $('#f-package-amount').val(cadet.package_amount);
            $('#f-description').val(cadet.description);
            $('#f-status').val(cadet.status);
            // Update modal title and button
            $('#modal-title').text('Edit Batch Configuration');
            $('#submit-btn').text('Update changes');
            $('#f-start-date').val(cadet.start_date?.substring(0, 10));
            $('#f-end-date').val(cadet.end_date?.substring(0, 10));

            // Hide previous errors
            $('#formerror').hide().empty();

            // Open modal
            const modal = $('#modal')[0];

            if (modal && !modal.open) {
                modal.showModal();
            }
        });
    </script>
@endsection
