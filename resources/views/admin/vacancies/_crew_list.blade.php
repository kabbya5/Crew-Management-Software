<div class="tablewrap">
    <table>
        <thead>
            <tr>
                <th>Crew / ID</th>
                <th>Rank / Nationality</th>
                <th>Phone </th>
                <th>Track</th>
                <th>Readiness</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($crews as $crew)
                <tr>
                    <td><b>{{ $crew->full_name }}</b><br><small>{{ $crew->crew_id }}</small></td>
                    <td>{{ $crew->rank->name }}<br>{{ $crew->nationality }}</td>
                    <td>{{ $crew->mobile }}</td>
                    <td>
                        @if ($crew->total_service_days >= 180)
                            <span class="badge ">Experienced</span>
                            <br>
                            <span class="badge good">
                                No Service
                                Charge
                            </span>
                        @else
                            <span class="badge "> New </span>
                        @endif

                    </td>
                    <td>
                        @if ($crew->documents->count() > 0)
                            <span class="badge {{ $crew->correctionItems->count() > 0 ? 'warn' : 'good' }}">
                                {{ $crew->correctionItems->count() }}
                                Document gaps
                            </span>
                        @else
                            <span class="badge warn">
                                Missing Document
                            </span>
                        @endif
                    </td>
                    <td><span class="badge {{ $crew->status }}">
                            {{ ucfirst(str_replace('_', ' ', $crew->status)) }}</span>
                    </td>
                    <td>
                        {{-- Apply --}}
                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('applications.apply'))
                            <form action="{{ route('admin.vacancies.application', [$vacancy->id, $crew->id]) }}"
                                method="POST" style="display:inline-block">
                                @csrf
                                <button type="submit" class="btn primary">Apply</button>
                            </form>
                        @endif

                        {{-- View Crew --}}
                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('crews.view'))
                            <a href="{{ route('admin.crews.view', $crew->id) }}" class="btn btn-sm">
                                View
                            </a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<x-custom-pagination :data="$crews" />
