@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">Organization - Super Admin</div>
                <h1>Organization Management</h1>
            </div>

            <div class="actions">
                @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('organizations.create'))
                    <button type="button" class="btn primary modal-btn" data-role="{}" data-target=".orgaizations-modal">
                        + New Organization
                    </button>
                @endif
            </div>
        </div>

         <div class="card">
            <form action="{{ route('admin.organizations.index') }}" method="GET">
                <div class="filterbar">

                    <label>
                        Search by name, email, phone number 
                        <input type="text" name="search" value="{{old('search',request('search'))}}">
                    </label>

                    <label>
                        Organization Type
                        <select name="type">
                            <option value="shipowner" {{request('type') == 'shipowner' ? 'select' : ''}}> Shipowner </option>
                            <option value="agency" {{request('type') == 'agency' ? 'select' : ''}}> Agency </option>
                        </select>
                    </label>

                    <label>
                        Status
                        <select name="status">
                            <option value="">All Status</option>
                            @foreach (['pending', 'approved', 'rejected', 'suspended'] as $item)
                                <option value="{{ $item }}" @selected(request('status') == $item)>
                                    {{ ucfirst($item) }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <button type="submit" class="btn primary">Filter</button>

                    <a href="{{ route('admin.organizations.index') }}" class="btn">
                        Reset
                    </a>

                </div>
            </form>
        </div>

        <div class="card">

            <h2>Organization Registrations</h2>

            <div class="table-responsive">
                <table class="table">
                    <tr>
                        <th>Company</th>
                        <th>Representative</th>
                        <th>Email / Phone</th>
                        <th>Status</th>
                        <th>Review</th>
                    </tr>
                    @foreach ($organizations as $o)
                        <tr>
                            <td>{{ $o->company }}</td>
                            <td>{{ $o->name ?? $o->representative_name }}</td>
                            <td>{{ $o->email }} <br> {{ $o->phone }}</td>
                            <td>
                                <span class="badge {{$o->status == 'approved' ? 'good' : 'bad'}}"> {{ status_label($o->status) }} </span>
                            </td>
                            <td>
                                <form method="post"
                                    action="{{ route('admin.organizations.decide', ['type' => 'shipowner', 'id' => $o->id]) }}">
                                    @csrf<select name="decision">
                                        <option value="approved">Approve</option>
                                        <option value="rejected">Reject</option>
                                        <option value="suspended">Suspend</option>
                                    </select><input name="reason" placeholder="Reason if not approved"><button
                                        type="submit">Save</button></form>
                            </td>
                        </tr>
                    @endforeach
                </table>

                @if ($organizations->hasPages())
                    <x-custom-pagination :data="$organizations" />
                @endif
            </div>



            <h2>Specific Shipowner Crew Database Grants</h2>
            <form method="post" action="{{ route('admin.organizations.grants.store') }}">@csrf
                <label>Shipowner ID<input type="number" name="shipowner_id" required></label>
                <label>Crew Internal ID<input type="number" name="crew_id" required></label>
                <label>Expiry Date/Time<input type="datetime-local" name="expires_at" required></label>
                <label>Allow CV Download<input type="checkbox" name="can_download" value="1"></label>
                <button type="submit">Grant Individual Access</button>
            </form>
            <div class="table-responsive">
                <table class="table">
                    <tr>
                        <th>Grant</th>
                        <th>Shipowner</th>
                        <th>Crew</th>
                        <th>Expiry</th>
                        <th>Revoke</th>
                    </tr>
                    @foreach ($grants as $g)
                        <tr>
                            <td>{{ $g->id }}</td>
                            <td>{{ $g->shipowner_id }}</td>
                            <td>{{ $g->crew_id }}</td>
                            <td>{{ $g->expires_at }}</td>
                            <td>
                                <form method="post" action="{{ route('admin.organizations.grants.revoke', $g->id) }}">
                                    @csrf<button type="submit">Revoke</button></form>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
    @endsection
