@extends('layouts.tenant')
@section('workspace-title','Mariner CV-First Data Entry')
@section('content')
@php($editing=$crew->exists)
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">MARINER CV / PRIVATE AGENCY DATA</div><h1>{{ $editing?'Edit Crew CV — '.$crew->crew_id:'Register New Crew' }}</h1><p>One entry creates the permanent crew profile. Certificates and sea service are repeatable records.</p></div>
@if($editing)<div><a class="tenant-button" href="{{ route('agency.crews.cv',[$crew->id,'format'=>'external']) }}">Export Shipowner CV (PDF)</a><a class="tenant-button" href="{{ route('agency.crews.cv',[$crew->id,'format'=>'internal']) }}">Internal HR CV (PDF)</a></div>@endif
</div>
<x-frontend.panel title="01 · Personal & Physical Information" subtitle="Mariner CV data, photo and contact details">
<form method="post" action="{{ $editing?route('agency.crews.update',$crew->id):route('agency.crews.store') }}" enctype="multipart/form-data" class="tenant-entry-form tenant-form-grid">@csrf @if($editing)@method('PUT')@endif
  <label>Full Name *<input name="full_name" required value="{{ old('full_name',$crew->full_name) }}"></label>
  <label>Rank Applied For *<select name="rank_id" required><option value="">Select Rank</option>@foreach($ranks as $rank)<option value="{{ $rank->id }}" @selected(old('rank_id',$crew->rank_id)===$rank->id)>{{ $rank->name }}</option>@endforeach</select></label>
  <label>Nationality *<input name="nationality" required value="{{ old('nationality',$crew->nationality) }}"></label>
  <label>Date of Birth<input name="date_of_birth" type="date" value="{{ old('date_of_birth',$crew->date_of_birth?->format('Y-m-d')) }}"></label>
  <label>Place of Birth<input name="place_of_birth" value="{{ old('place_of_birth',$crew->place_of_birth) }}"></label>
  <label>Gender<select name="gender"><option value="">Select</option>@foreach(['Male','Female','Other'] as $gender)<option @selected(old('gender',$crew->gender)===$gender)>{{ $gender }}</option>@endforeach</select></label>
  <label>Mobile / WhatsApp<input name="mobile" value="{{ old('mobile',$crew->mobile) }}"></label>
  <label>Email<input name="email" type="email" value="{{ old('email',$crew->email) }}"></label>
  <label>Current Location<input name="current_location" value="{{ old('current_location',$crew->current_location) }}"></label>
  <label>Available From<input name="available_from" type="date" value="{{ old('available_from',$crew->available_from?->format('Y-m-d')) }}"></label>
  <label>Height (cm)<input type="number" step="0.1" name="height" value="{{ old('height',$crew->height) }}"></label>
  <label>Weight (kg)<input type="number" step="0.1" name="weight" value="{{ old('weight',$crew->weight) }}"></label>
  <label>Blood Group<select name="blood_group"><option value="">Not specified</option>@foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-','Unknown'] as $b)<option @selected(old('blood_group',$crew->blood_group)===$b)>{{ $b }}</option>@endforeach</select></label>
  <label>Shoe Size<input name="shoe_size" value="{{ old('shoe_size',$crew->shoe_size) }}"></label>
  <label>Shoe Size Standard<select name="shoe_size_standard"><option value="">Select</option>@foreach(['EU','UK','US','CN','Other'] as $a)<option @selected(old('shoe_size_standard',$crew->shoe_size_standard)===$a)>{{ $a }}</option>@endforeach</select></label>
  <label>Boiler Suit Size<input name="boiler_suit_size" value="{{ old('boiler_suit_size',$crew->boiler_suit_size) }}" placeholder="M / L / XL"></label>
  <label>English Proficiency<input name="english_proficiency" value="{{ old('english_proficiency',$crew->english_proficiency) }}"></label>
  <label>Chinese Proficiency<input name="chinese_proficiency" value="{{ old('chinese_proficiency',$crew->chinese_proficiency) }}"></label>
  <label>Personal Photo — Choose File (Optional)<input name="photo" type="file" accept=".jpg,.jpeg,.png,.webp"></label>
  <label class="tenant-span-2">Remarks<textarea name="remarks">{{ old('remarks',$crew->remarks) }}</textarea></label>
  <button class="tenant-button tenant-button--primary" type="submit">{{ $editing?'Save Crew CV':'Register Crew & Generate Crew ID' }}</button>
</form>
</x-frontend.panel>
@if($editing)
<x-frontend.panel title="02 · Core Maritime Documents" subtitle="No duplicate section. Add a new row for each Passport, CDC, COC, COP or Other certificate.">
  <form method="post" action="{{ route('agency.crews.documents.store',$crew->id) }}" enctype="multipart/form-data" class="tenant-entry-form tenant-form-grid">@csrf
   <label>Document / COP<select name="document_type" required><option value="">Choose document</option>@foreach(config('maritime.documents') as $d)<option>{{ $d }}</option>@endforeach</select></label>
   <label>Others — Custom Certificate Name<input name="custom_name"></label>
   <label>Document Number<input name="document_number"></label>
   <label>Issue Date<input type="date" name="issue_date"></label>
   <label>Expiry Date<input type="date" name="expiry_date"></label>
   <label><input type="checkbox" name="no_expiry" value="1"> Expiry N/A</label>
   <label>Choose File (Optional)<input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.webp"></label>
   <button class="tenant-button tenant-button--primary">+ Add Document</button>
  </form>
  <div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Certificate</th><th>Number</th><th>Expiry</th><th>Attachment</th></tr></thead><tbody>
   @forelse($crew->documents as $d)<tr><td>{{ $d->custom_name ?: $d->document_type }}</td><td>{{ $d->document_number }}</td><td>{{ $d->no_expiry?'N/A':($d->expiry_date?->format('d M Y')??'Not supplied') }}</td><td>@if($d->file_path)<a href="{{ route('agency.crews.documents.download',[$crew->id,$d->id]) }}">Download</a>@else—@endif</td></tr>
   @empty<tr><td colspan="4">No documents recorded.</td></tr>@endforelse
  </tbody></table></div>
</x-frontend.panel>
<x-frontend.panel title="03 · STCW Courses / Training Certificates" subtitle="Select one course, then + Add Course as many times as needed.">
<form method="post" action="{{ route('agency.crews.stcw.store',$crew->id) }}" enctype="multipart/form-data" class="tenant-entry-form tenant-form-grid">@csrf
 <label>STCW Course<select name="course_name" required><option value="">Select training</option>@foreach(config('maritime.stcw_courses') as $course)<option>{{ $course }}</option>@endforeach</select></label>
 <label>Certificate Number<input name="certificate_number"></label><label>Issue Date<input name="issue_date" type="date"></label>
 <label>Expiry Date<input name="expiry_date" type="date"></label><label><input name="no_expiry" type="checkbox" value="1"> No Expiry / N/A</label>
 <label>Choose File (Optional)<input name="file" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp"></label>
 <button class="tenant-button tenant-button--primary">+ Add STCW Course</button>
</form>
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Course</th><th>Certificate</th><th>Expiry</th><th>File</th></tr></thead><tbody>
@forelse($crew->stcws as $s)<tr><td>{{ $s->course_name }}</td><td>{{ $s->certificate_number }}</td><td>{{ $s->no_expiry?'N/A':($s->expiry_date?->format('d M Y')??'Not supplied') }}</td><td>@if($s->file_path)<a href="{{ route('agency.crews.stcw.download',[$crew->id,$s->id]) }}">Download</a>@else—@endif</td></tr>
@empty<tr><td colspan="4">No STCW courses recorded.</td></tr>@endforelse
</tbody></table></div>
</x-frontend.panel>
<x-frontend.panel title="04 · Sea Service Record" subtitle="Rank, Vessel, Type, DWT/BHP, Sign On, Sign Off and Duration are mandatory CV structure.">
<form method="post" action="{{ route('agency.crews.sea-service.store',$crew->id) }}" class="tenant-entry-form tenant-form-grid">@csrf
 <label>Rank Served<input name="rank" required></label><label>Vessel Name<input name="vessel_name" required></label>
 <label>Vessel Type<input name="vessel_type"></label><label>DWT / BHP<input name="dwt_bhp"></label>
 <label>IMO Number<input name="imo_number" maxlength="7"></label><label>Flag<input name="vessel_flag"></label>
 <label>Main Engine<input name="main_engine"></label><label>Sign On<input type="date" name="sign_on" required></label>
 <label>Sign Off<input type="date" name="sign_off" required></label>
 <button class="tenant-button tenant-button--primary">+ Add Sea Service</button>
</form>
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Rank</th><th>Vessel</th><th>Type</th><th>DWT/BHP</th><th>Sign On</th><th>Sign Off</th><th>Duration</th></tr></thead><tbody>
@forelse($crew->services as $s)
<tr><td>{{ $s->rank }}</td><td>{{ $s->vessel_name }}</td><td>{{ $s->vessel_type }}</td><td>{{ $s->dwt_bhp }}</td><td>{{ $s->sign_on?->format('d M Y') }}</td><td>{{ $s->sign_off?->format('d M Y') }}</td><td>{{ $s->sign_on && $s->sign_off ? $s->sign_on->diff($s->sign_off)->format('%yY %mM %dD') : 'Ongoing' }}</td></tr>
@empty<tr><td colspan="7">No sea service recorded.</td></tr>@endforelse
</tbody></table></div>
</x-frontend.panel>
<x-frontend.panel title="05 · Next of Kin & Emergency Contact" subtitle="Sensitive data: Internal HR only, never included in normal shipowner CV.">
<form method="post" action="{{ route('agency.crews.kin.store',$crew->id) }}" class="tenant-entry-form tenant-form-grid">@csrf
 <label>Contact Full Name<input name="full_name" required></label><label>Relationship<input name="relationship"></label>
 <label>Phone / WhatsApp<input name="mobile" required></label><label>Email<input type="email" name="email"></label>
 <label>Priority<select name="priority"><option value="primary">Primary</option><option value="alternate">Alternate</option></select></label><label>Full Address<textarea name="address"></textarea></label>
 <button class="tenant-button tenant-button--primary">+ Add Emergency Contact</button>
</form>
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Name</th><th>Relationship</th><th>Priority</th><th>Mobile</th></tr></thead><tbody>
@forelse($crew->nextOfKins as $kin)<tr><td>{{ $kin->full_name }}</td><td>{{ $kin->relationship }}</td><td>{{ $kin->priority }}</td><td>{{ $kin->mobile }}</td></tr>
@empty<tr><td colspan="4">No emergency contacts recorded.</td></tr>@endforelse
</tbody></table></div>
</x-frontend.panel>
@endif
@endsection
