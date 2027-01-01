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
                    <td>{{ optional($crew->rank)->name }}<br>{{ $crew->nationality }}</td>
                    <td>{{ $crew->mobile }}</td>
                    <td>
                        @if($crew->total_service_days >= 180)
                        <span class="badge ">Experienced</span>
                        @else
                        <span class="badge "> New </span>
                        @endif
                        <br>
                        <span class="badge good">
                            {{$crew->profile_completion_details['percentage']}} %
                        </span>

                    </td>
                    <td>
                        @if($crew->profile_completion_details['first_missing_section']['label'] ?? null)
                        <span class="badge warn">
                            {{ $crew->profile_completion_details['first_missing_section']['label'] }}
                        </span>
                         <br>
                        @endif
                       
                        @if($crew->documents->count() > 0)
                        <span class="badge {{ $crew->correctionItems->count() > 0 ? 'warn' : 'good' }}">
                            {{ $crew->correctionItems->count() }}
                            Document gaps
                        </span>
                       @endif
                        
                    </td>

                    <td><span class="badge {{$crew->status}}">
                        {{ status_label($crew->status) }}
                    </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.crews.view', $crew->id) }}" class="btn good">View</a>
                        @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('crews.edit'))
                        <a href="{{route('crews.create', ['crew_id' => $crew->id]) }}" style="margin-left: 10px" class="btn primary"> Edit </a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<x-custom-pagination :data="$crews" />
