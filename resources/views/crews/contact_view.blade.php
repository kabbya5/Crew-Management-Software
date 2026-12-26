@extends('layouts.app')

@section('content')
    <div id="page">
        @include('_dashboard_header', ['active_class' => 'contact'])

        <div class="card">
            <div class="head">
                <div>
                    <h2>My Next of Kin</h2>
                    <p>Manage your emergency contacts and family information.</p>
                </div>

                <a class="btn primary" href="{{ route('crews.create.contact', $crew->id) }}">
                  Add  Emergency Contact
                </a>
            </div>

            <div class="tablewrap">
                <table>
                    <colgroup>
                        <col style="width:5%">
                        <col style="width:18%">
                        <col style="width:13%">
                        <col style="width:15%">
                        <col style="width:17%">
                        <col style="width:22%">
                        <col style="width:10%">
                    </colgroup>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Relationship</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Priority</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($crew->nextOfKins as $kin)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $kin->full_name }}</strong>
                                </td>

                                <td>{{ $kin->relationship ?? '-' }}</td>

                                <td>{{ $kin->mobile ?? '-' }}</td>

                                <td>{{ $kin->email ?? '-' }}</td>

                                <td>{{ $kin->address ?? '-' }}</td>

                                <td>
                                    <span class="good">
                                        {{ ucfirst($kin->priority) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    No next of kin records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p>
                Please keep your emergency contact information updated.
                Your primary contact will be used as the first point of
                contact in case of an emergency.
            </p>
        </div>

        <footer>
            English-only crew workspace • Your permanent Crew ID never changes.
        </footer>
    </div>
@endsection
