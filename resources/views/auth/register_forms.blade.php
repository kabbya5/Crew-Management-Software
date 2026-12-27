@extends('layouts.app')
@section('content')
<main id="app">
    <div class="wrap">
        <div class="dash-head">
            <a class="btn ghost small" href="/" type="button">← Home</a>
            <h1 style="color:var(--navy);margin:10px 0 3px">Create Your Account</h1>
        </div>
        <div class="three">
            <div class="card">
                <h3>Seafarer / Crew</h3>
                <p class="muted">Register and manage your maritime CV and applications.</p>
                <a href="{{route('register')}}" class="btn ">Continue Registration</a>
            </div>
            <div class="card">
                <h3>Shipowner / Principal</h3>
                <p class="muted">Register your company, submit verification, and post your own vacancies.</p>
                <a class="btn " href="{{route('shipowner')}}">Continue Registration</a>
            </div>
            <div class="card">
                <h3>Manning &amp; Crew Management Agency</h3>
                <p class="muted">Register a licensed agency and manage its private crew pool.</p>
                <a href="{{route('agency.create')}}" class="btn">Continue Registration</a>
            </div>
        </div>
    </div>
</main>
@endsection

