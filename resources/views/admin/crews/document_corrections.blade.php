@extends('layouts.admin')
@section('content')
    <div id="page">

        <div class="card">
            <div class="head">
                <h2> Document correction </h2>
                <div>
                    <a href="{{route('admin.crews.document.corrections.alert')}}" class="btn primary"> Documents Alerts </a>
                </div>
            </div>
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th> Crew </th>
                            <th> Crew ID</th>
                            <th> Missing Type </th>
                            <th> Missing Item </th>
                            <th> Remark </th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($documents as $item)
                            <tr>
                                <td>{{ $item->crew->full_name ?? '-' }}</td>
                                <td>{{ $item->crew->crew_id ?? '-' }}</td>
                                <td>{{ $item->missing_type }}</td>

                                <td>{{ $item->missing_item ?? '-' }}</td>
                                <td> {{$item->remark}}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty">No records found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
