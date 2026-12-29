@extends('layouts.admin')

@section('title', 'Next-action Queue')

@section('content')
    <div id="page">

        <div class="head">
            <div>
                <div class="eyebrow">Follow-up desk</div>
                <h1> Document Requried </h1>
            </div>

            <div class="actions">
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('document_required.create'))
                    <a href="{{route('admin.document.required.create')}}" class="btn primary ">
                        + Add Required
                    </a>
                @endif
            </div>
        </div>

        <div class="card">
            <form id="task-filter-form" method="GET" action="{{ route('admin.document.required.index') }}"
                class="user-filter-form filters">

                {{-- Search --}}
                <input type="text" name="search" id="search" class="form-control"
                    placeholder="Search task, owner, crew name or phone..." value="{{ request('search') }}"
                    autocomplete="off">

                <select name="rank_id" id="">
                    <option value=""> Select Rank </option>
                    @foreach($ranks as $rank)
                    <option value="{{$rank->id}}" {{request('rank_id') == $rank->id ? 'selected' : ''}}> {{$rank->name}}  </option>
                    @endforeach 
                    
                </select>


                <div class="filter-actions">
                    <button type="submit" class="btn primary">
                        Search
                    </button>

                    <a href="{{ route('admin.document.required.index') }}" class="btn secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:60px">#</th>
                            <th>Profile Code </th>
                            <th>Profile Name </th>
                            <th> Rank </th>
                            <th> Document Required </th>
                            <th> Course Requied  </th>
                            <th style="width:150px;text-align:center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($documents as $document)
                            <tr>
                                <td>
                                    {{ $loop->iteration + ($documents->firstItem() - 1) }}
                                </td>

                                <td>
                                    <strong>{{ $document->profile_code }}</strong>
                                    <br>
                                </td>

                                <td>
                                    <strong>{{ $document->profile_name }}</strong>
                                </td>

                                <td>
                                    @foreach ($document->documentRanks as $rank)
                                        <span class="badge warning"> {{ ucfirst($rank->rank->name) }} </span>
                                    @endforeach  
                                </td>

                                <td>
                                    @foreach ($document->documentTypes()->where('document_type', 'document')->get() as $type)
                                    <span>{{$type->document_name}}</span>
                                    @endforeach  
                                </td>

                                <td>
                                    @foreach ($document->documentTypes()->where('document_type', 'course')->get() as $type)
                                    <span>{{$type->document_name}}</span>
                                    @endforeach  
                                </td>

                                <td>
                                    <a class="btn primary" href="{{route('admin.document.required.edit', $document->id)}}"> Edit </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    No Document Requried found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($documents->hasPages())
                <x-custom-pagination :data="$documents" />
            @endif
        </div>
    </div>
@endsection

