 <div class="tablewrap">

     <table>
         <thead>
             <tr>
                 <th>Batch name</th>
                 <th>China city</th>
                 <th>Training institute</th>
                 <th>Capacity</th>
                 <th>Deck seats</th>
                 <th>Engine seats</th>
                 <th>Package amount</th>
                 <th> Status </th>
                 <th>Actions</th>
             </tr>
         </thead>

         <tbody>
             @forelse($cadets as $cadet)
                 <tr>
                     <td>
                         <strong>{{ $cadet->name }}</strong>
                         <br>
                         <small>Batch #{{ $cadet->id }}</small>
                     </td>

                     <td>{{ $cadet->city }}</td>

                     <td>{{ $cadet->institute }}</td>

                     <td>
                         <span class="badge">
                             {{ $cadet->capacity }} Seats
                         </span>
                     </td>

                     <td>
                         <span class="badge good">
                             {{ $cadet->deck_seats }}
                         </span>
                     </td>

                     <td>
                         <span class="badge warn">
                             {{ $cadet->engine_seats }}
                         </span>
                     </td>

                     <td>
                         <strong>
                             USD {{ number_format($cadet->package_amount, 2) }}
                         </strong>
                     </td>

                     <td>
                         <span class="badge warn">
                             {{ ucfirst($cadet->status) }}
                         </span>
                     </td>

                     <td>
                         @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('cadets.edit'))
                             <button type="button" class="btn cadet-edit modal-btn" data-target=".modal"
                                 data-url="{{ route('admin.cadet.program.update', $cadet->id) }}"
                                 data-cadet="{{ $cadet->toJson() }}">
                                 Edit
                             </button>
                         @endif
                     </td>
                 </tr>
             @empty
                 <tr>
                     <td colspan="8" class="text-center">
                         No cadet programs found.
                     </td>
                 </tr>
             @endforelse
         </tbody>
     </table>
 </div>

 <x-custom-pagination :data="$cadets" />
