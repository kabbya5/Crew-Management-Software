@extends('layouts.app')
@section('content')
    <div id="page">

        @include('_dashboard_header', ['active_class' => 'correction'])

        <div class="card">
            <div class="head">
                <h2> Cv correction </h2>
                <a href="{{route('crews.create')}}" class="btn primary">Edit / CV</a>
            </div>
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th> Missing Type </th>
                            <th> Missing Item </th>
                            <th> Remark / Action </th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($crew->document_alert['missing_documents'] as $missing)
                            <tr>
                                <td> {{ucfirst($missing->document_type)}}</td>
                                <td> {{$missing->document_name}}</td>
                                <td>
                                    <a class="btn danger" href="{{route('crews.create.document', $crew->id)}}"> Update Document </a>
                                </td>
                            </tr>
                        @endforeach
                        @foreach($crew->document_alert['missing_courses'] as $missing)
                            <tr>
                                <td> STCW  {{ucfirst($missing->document_type)}}</td>
                                <td> {{$missing->document_name}}</td>
                                <td>
                                    <a class="btn danger" href="{{route('crews.create.stcw', $crew->id)}}"> Update STCW Course </a>
                                </td>
                            </tr>
                        
                        @endforeach
                        @foreach ($crew->correctionItems as $item)
                            <tr>
                                <td>{{ $item->missing_type }}</td>

                                <td>{{ $item->missing_item ?? '-' }}</td>
                                <td> {{$item->remark}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
