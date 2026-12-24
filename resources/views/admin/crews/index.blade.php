@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Central database</div>
                <h1>Crew records</h1>
                <div class="muted">One permanent Crew ID. The approved CV form is shared by online and office registration.
                </div>
            </div>
            <div class="actions">
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('crews.create'))
                <a class="btn primary" href="{{ route('crews.create', ['admin_create' => 1]) }}">
                    + Register crew
                </a>
                @endif
            </div>
        </div>
        <div class="card">
            <div class="filters">
                <input type="text" id="search" placeholder="Search name, rank or Crew ID">

                <select id="rank">
                    <option value="">Select / blank</option>
                    @foreach($ranks as $rank)
                    <option value="{{$rank->id}}"> {{$rank->name}}</option>
                    @endforeach
                </select>

                <select id="nation">
                    <option value="">Select / blank</option>
                </select>

                <select id="status">
                    <option value="">Select / blank</option>
                    <option value="pending">Pending Verification</option>
                    <option value="Available">Available</option>
                    <option value="Onboard">Onboard</option>
                    <option value="On Leave">On Leave</option>
                    <option value="Available for Rejoining">Available for Rejoining</option>
                    <option value="Availability Confirmation Required">Availability Confirmation Required</option>
                    <option value="Cadet Pipeline">Cadet Pipeline</option>
                    <option value="Not Yet Available">Not Yet Available</option>
                </select>
            </div>
            <div id="crewtable">
                @include('admin.crews._crew_list')
            </div>
        </div>
        <footer>MARITIME UNIFIED HRMS • Developer reference v2.0 • Local browser data only. No real login, cloud sharing,
            banking or file storage.</footer>
    </div>
@endsection
@section('js')
<script>

$(document).ready(function () {

    let timer;

    function filterCrews(url = "{{ route('admin.crews.index') }}") {

        $.ajax({
            url: url,
            type: "GET",

            data: {
                search: $('#search').val(),
                rank: $('#rank').val(),
                nation: $('#nation').val(),
                status: $('#status').val()
            },

            beforeSend: function () {
                $('#crewtable').css('opacity', '0.5');
            },

            success: function (response) {
                $('#crewtable').html(response);
            },

            error: function (xhr) {
                alert('Something went wrong!');
            },

            complete: function () {
                $('#crewtable').css('opacity', '1');
            }
        });
    }

    // Search debounce
    $('#search').on('input', function () {
        clearTimeout(timer);

        timer = setTimeout(function () {
            filterCrews();
        }, 400);
    });

    // Dropdown filters
    $('#rank, #nation, #status').on('change', function () {
        filterCrews();
    });

        // Custom AJAX pagination
    $(document).on('click', '#crewtable .pagination-buttons a', function (e) {
        e.preventDefault();

        let url = $(this).attr('href');

        filterCrews(url);
    });
});

</script>
@endsection
