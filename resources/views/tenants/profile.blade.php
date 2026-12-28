@extends('layouts.tenant')
@section('title','Company Profile · Maritime HRMS')
@section('workspace-title','Company Profile & Verification')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">YOUR ORGANIZATION</div><h1>Company Profile</h1><p>Company details and supporting documents, including recruitment licence.</p></div><span class="tenant-button">{{ ucfirst($tenant->type==='agency'?$tenant->organization->status:$tenant->organization->approval_status) }}</span></div>
<div class="tenant-grid">
<x-frontend.panel title="Company Details">
 <form method="post" action="{{ route($tenantRole.'.profile.update') }}" class="tenant-entry-form">@csrf @method('PUT')
 <label>Registered Company Name<input name="company" required maxlength="180" value="{{ old('company',$tenant->organization->company) }}"></label>
 <label>Official Email<input type="email" name="email" required value="{{ old('email',$tenant->organization->email) }}"></label>
 <label>Phone / WhatsApp<input name="phone" required value="{{ old('phone',$tenant->organization->phone) }}"></label>
 <label>Country<input name="country" required value="{{ old('country',$tenant->organization->country) }}"></label>
 @if($tenant->type==='agency')<label>Recruitment / Manning Licence Number<input name="licence" required value="{{ old('licence',$tenant->organization->licence) }}"></label>
 @else<label>Registered Address<textarea name="address">{{ old('address',$tenant->organization->address) }}</textarea></label>@endif
 <button class="tenant-button tenant-button--primary" type="submit">Save Company Details</button>
 </form>
</x-frontend.panel>
<x-frontend.panel title="Verification Documents" subtitle="Stored privately, controlled download">
 <form method="post" action="{{ route($tenantRole.'.documents.store') }}" enctype="multipart/form-data" class="tenant-entry-form">@csrf
  <label>Document Type<input name="document_type" placeholder="Company registration / Manning licence" required></label>
  <label>Reference Number<input name="reference_number"></label>
  <label>Issue Date<input name="issued_at" type="date"></label>
  <label>Expiry Date<input name="expires_at" type="date"></label>
  <label>Choose File (Optional per document, required when creating upload record)<input name="file" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp" required></label>
  <button class="tenant-button tenant-button--primary" type="submit">Upload Document</button>
 </form>
 <h3>Submitted Documents</h3><div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Type</th><th>Reference</th><th>Expiry</th><th>Attachment</th></tr></thead><tbody>
 @forelse($docs as $d)<tr><td>{{ $d->document_type }}</td><td>{{ $d->reference_number }}</td><td>{{ $d->expires_at??'N/A' }}</td><td><a href="{{ route($tenantRole.'.documents.download',$d->id) }}">Download</a></td></tr>
 @empty<tr><td colspan="4">No documents uploaded.</td></tr>@endforelse
 </tbody></table></div>
</x-frontend.panel>
</div>
@endsection
