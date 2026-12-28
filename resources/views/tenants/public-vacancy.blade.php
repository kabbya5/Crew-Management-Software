@extends('layouts.app')
@section('content')
<main style="max-width:930px;margin:35px auto;padding:25px;border-radius:18px;background:#fff">
<div style="color:#008c8a;font-weight:800">OPEN MARITIME VACANCY</div>
<h1>{{ $vacancy->title }} — {{ $vacancy->rank?->name }}</h1>
<p><strong>Vessel:</strong> {{ $vacancy->vessel?->name??$vacancy->vessel }} · <strong>IMO:</strong> {{ $vacancy->vessel?->imo_number??$vacancy->imo }}</p>
<p><strong>Vessel Type:</strong> {{ $vacancy->vessel?->vessel_type??$vacancy->type }} · <strong>Principal:</strong> {{ $vacancy->client }}</p>
<p><strong>Contract:</strong> {{ $vacancy->contract_months }} months · <strong>Salary:</strong> {{ $vacancy->salary ? 'USD '.number_format($vacancy->salary,2) : 'By agreement' }} · <strong>Deadline:</strong> {{ $vacancy->deadline?->format('d M Y')??'Open' }}</p>
<p><strong>Requirements:</strong> {{ $vacancy->notes?:'Subject to principal verification and selection.' }}</p>
@auth
<form method="post" action="{{ route('public.vacancy.apply',$vacancy->id) }}">@csrf<button class="tenant-button tenant-button--primary" type="submit">Apply for this Vacancy</button></form>
@else<a href="{{ route('login') }}" class="tenant-button tenant-button--primary">Log in as Seafarer to Apply</a>@endauth
</main>
@endsection
