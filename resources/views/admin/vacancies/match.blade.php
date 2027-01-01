@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow"> {{$vacancy->title}} </div>
                <h1>Matching •{{$vacancy->rank->name}} - {{$vacancy->type}} </h1>
                <div class="muted status-filters">
                    <div class="notice">Checks: exact rank, nationality, rank months, preferred vessel type, availability and onboard status. Match is not approval. Verify actual vessel service manually.</div>
                </div>
            </div>
            <div class="actions"></div>
        </div>
        <div class="card">
            <div class="filters">
                <input type="text" id="search" placeholder="Search name, rank or Crew ID">

                <select id="status">
                    <option value="">Select / blank</option>
                    <option value="pending_verification">Pending Verification</option>
                    <option value="available">Available</option>
                    <option value="available_for_rejoining">Available for Rejoining</option>
                </select>
            </div>
            <div id="crewtable">
                @include('admin.vacancies._crew_list')
            </div>
        </div>
        <footer>MARITIME UNIFIED HRMS • Developer reference v1.0 • Local browser data only. No real login, cloud sharing,
            banking or file storage.</footer>
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {

            let timer;

            function filterCrews(url = "{{ route('admin.vacancies.match', $vacancy->id) }}") {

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
            $('#rank, #nation, #status').on('change', function() {
                filterCrews();
            });

            // Custom AJAX pagination
            $(document).on('click', '#crewtable .pagination-buttons a', function(e) {
                e.preventDefault();

                let url = $(this).attr('href');

                filterCrews(url);
            });
        });
    </script>
@endsection
