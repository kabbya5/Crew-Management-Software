
@extends('layouts.app')
@section('link')
    <style>
        :root {
            --green: #14845f;
            --green-dark: #086344;
            --green-soft: #eaf5ef;
            --ink: #142238;
            --muted: #687783;
            --line: #e7eeea;
            --surface: #ffffff;
            --page: #f4f8f5;
            --shadow: 0 18px 55px rgba(19, 55, 41, .08);
            --radius: 22px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            color: var(--ink);
            background: var(--page);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.65;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        textarea {
            font: inherit;
        }

        .container {
            width: min(1160px, calc(100% - 44px));
            margin: 0 auto;
        }

        .topbar {
            background: rgba(255, 255, 255, .9);
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(14px);
        }

        .nav {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .brand-mark {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            color: white;
            font-size: 15px;
            background: linear-gradient(145deg, #1b9a70, #086344);
            box-shadow: 0 7px 18px rgba(20, 132, 95, .2);
        }

        .brand small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .back-link {
            color: #53636c;
            font-weight: 700;
            font-size: 14px;
        }

        .back-link:hover {
            color: var(--green);
        }

        .hero {
            padding: 10px 0 82px;
            background:
                radial-gradient(ellipse at 88% 10%, rgba(37, 163, 119, .14), transparent 34%),
                linear-gradient(135deg, #edf7f1 0%, #f7faf7 65%, #eaf5ef 100%);
            border-bottom: 1px solid #e5eee8;
        }

        .crumb {
            color: #74847d;
            font-size: 13px;
            margin-bottom: 26px;
        }

        .crumb span {
            color: var(--green);
            font-weight: 700;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 220px;
            gap: 40px;
            align-items: center;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--green-dark);
            background: #dff1e8;
            padding: 7px 13px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
        }

        h1 {
            font-size: 20px;
            line-height: 1.12;
            margin: 10px 0 10px;
            max-width: 800px;
        }

        h1 span {
            color: var(--green);
        }

        .company-name {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 24px;
            color: #64736d;
            font-size: 14px;
        }

        .hero-meta span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .hero-meta svg {
            width: 17px;
            height: 17px;
            color: var(--green);
        }

        .company-logo {
            width: 190px;
            min-height: 170px;
            padding: 24px 16px;
            border: 1px solid #dce9e1;
            border-radius: 22px;
            background: rgba(255, 255, 255, .82);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            box-shadow: 0 14px 35px rgba(23, 76, 53, .06);
        }

        .company-logo strong {
            font-size: 25px;
            color: #287bb4;
            line-height: 1.15;
        }

        .company-logo b {
            color: #e59a45;
            font-size: 15px;
        }

        .company-logo small {
            color: #7b8588;
            letter-spacing: 2px;
            font-size: 10px;
            margin-top: 8px;
        }

        .content-wrap {
            margin-top: -34px;
            padding-bottom: 80px;
            position: relative;
        }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 28px;
            align-items: start;
        }

        .main-card,
        .side-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .main-card {
            padding: 38px 42px;
        }

        .side-card {
            padding: 27px;
            position: sticky;
            top: 98px;
        }

        .section {
            padding: 0 0 30px;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--line);
        }

        .section:last-child {
            border: 0;
            margin: 0;
            padding-bottom: 0;
        }

        h2 {
            font-size: 21px;
            letter-spacing: -.5px;
            margin: 0 0 16px;
        }

        .section p {
            color: #687782;
            margin: 0 0 12px;
            font-size: 14px;
        }

        .section p:last-child {
            margin-bottom: 0;
        }

        .check-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 12px;
        }

        .check-list li {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            color: #5e6d75;
            font-size: 14px;
        }

        .check {
            flex: 0 0 21px;
            width: 21px;
            height: 21px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: var(--green);
            background: var(--green-soft);
            font-size: 12px;
            font-weight: 900;
            margin-top: 1px;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .tag {
            background: #f0f6f2;
            color: #34745c;
            border: 1px solid #e0eee5;
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .side-title {
            font-size: 18px;
            margin: 0 0 20px;
            color: #8a9691;
        }

        .apply-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            width: 100%;
            padding: 15px 18px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, #18966c, #08704f);
            color: white;
            font-weight: 800;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s;
            box-shadow: 0 9px 20px rgba(20, 132, 95, .2);
        }

        .apply-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 13px 25px rgba(20, 132, 95, .27);
        }

        .side-note {
            font-size: 11px;
            color: #89958f;
            text-align: center;
            margin: 11px 0 24px;
        }

        .side-divider {
            height: 1px;
            background: var(--line);
            margin: 20px 0;
        }

        .detail-row {
            display: flex;
            gap: 12px;
            margin: 17px 0;
            align-items: flex-start;
        }

        .detail-icon {
            width: 37px;
            height: 37px;
            flex: 0 0 37px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: var(--green-soft);
            color: var(--green);
        }

        .detail-icon svg {
            width: 18px;
            height: 18px;
        }

        .detail-row small {
            display: block;
            color: #8a9691;
            font-size: 11px;
            margin-bottom: 2px;
        }

        .detail-row strong {
            display: block;
            font-size: 13px;
            line-height: 1.45;
            color: #53636c;
        }

        .share-row {
            display: flex;
            gap: 9px;
        }

        .share-btn {
            border: 1px solid var(--line);
            border-radius: 9px;
            background: white;
            padding: 9px 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            color: #586a61;
        }

        .share-btn:hover {
            border-color: #a8d4bd;
            color: var(--green);
        }

        .apply-section {
            margin-top: 28px;
        }

        .apply-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .field {
            display: grid;
            gap: 7px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label {
            font-size: 12px;
            color: #5d6c66;
            font-weight: 700;
        }

        .field input,
        .field textarea {
            width: 100%;
            border: 1px solid #dfe9e3;
            border-radius: 10px;
            padding: 12px 13px;
            background: #fbfdfb;
            outline: none;
            color: var(--ink);
        }

        .field input:focus,
        .field textarea:focus {
            border-color: #70b99a;
            box-shadow: 0 0 0 3px rgba(20, 132, 95, .08);
        }

        .field textarea {
            min-height: 105px;
            resize: vertical;
        }

        .form-message {
            grid-column: 1 / -1;
            color: var(--green-dark);
            font-size: 13px;
            display: none;
        }

        footer {
            background: #122b25;
            color: #dce9e2;
            padding: 28px 0;
            font-size: 12px;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        footer span {
            color: #9cb7aa;
        }

        @media (max-width: 900px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .side-card {
                position: static;
                grid-row: 1;
            }

            .side-card .detail-list {
                display: grid;
                grid-template-columns: 1fr 1fr;
                column-gap: 18px;
            }

            .hero-grid {
                grid-template-columns: 1fr 160px;
                gap: 20px;
            }

            .company-logo {
                width: 155px;
                min-height: 145px;
            }
        }

        @media (max-width: 600px) {
            .container {
                width: min(100% - 30px, 1160px);
            }

            .nav {
                min-height: 66px;
            }

            .hero {
                padding: 38px 0 65px;
            }

            .hero-grid {
                grid-template-columns: 1fr;
            }

            .company-logo {
                display: none;
            }

            h1 {
                font-size: 16px;
                letter-spacing: -1.3px;
                margin-top: 15px;
            }

            .company-name {
                font-size: 16px;
            }

            .hero-meta {
                gap: 10px 16px;
                font-size: 12px;
            }

            .main-card {
                padding: 27px 21px;
            }

            .side-card {
                padding: 22px;
            }

            .side-card .detail-list {
                grid-template-columns: 1fr;
            }

            .apply-form {
                grid-template-columns: 1fr;
            }

            .field.full,
            .form-message {
                grid-column: auto;
            }

            .back-link {
                font-size: 12px;
            }
        }
    </style>
@endsection
@section('content')

@php
    use Carbon\Carbon;

    $program = $cadet;

    $startDate = $program->start_date
        ? Carbon::parse($program->start_date)
        : null;

    $endDate = $program->end_date
        ? Carbon::parse($program->end_date)
        : null;

    $duration = ($startDate && $endDate)
        ? $startDate->diffInDays($endDate) + 1
        : null;

    $capacity = (int) $program->capacity;
    $deckSeats = (int) $program->deck_seats;
    $engineSeats = (int) $program->engine_seats;

    $deckPercentage = $capacity > 0
        ? min(100, ($deckSeats / $capacity) * 100)
        : 0;

    $enginePercentage = $capacity > 0
        ? min(100, ($engineSeats / $capacity) * 100)
        : 0;

    $packageAmount = number_format((float) $program->package_amount, 0);

    $isActive = strtolower($program->status) === 'active';
@endphp

<div>

    {{-- HERO --}}
    <section class="hero">
        <div class="container">

            <div class="hero-grid">

                <div>

                    <span class="eyebrow"
                          style="{{ !$isActive ? 'background:#fee2e2;color:#b91c1c;' : '' }}">
                        <i class="dot"
                           style="{{ !$isActive ? 'background:#b91c1c;' : '' }}"></i>

                        {{ ucfirst($program->status) }} Program
                    </span>

                    <h1>
                        {{ $program->name }}
                    </h1>

                    <div class="company-name">
                        Maritime Cadet Training Program
                    </div>

                    <div class="hero-meta">

                        <span>
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                            {{ $program->city ?: 'Location to be confirmed' }}
                        </span>

                        <span>
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8">
                                <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                            </svg>
                            {{ $program->institute ?: 'Institute not specified' }}
                        </span>

                        <span>
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>
                            </svg>
                            {{ $duration ? $duration . ' Days' : 'Schedule not announced' }}
                        </span>

                    </div>

                </div>

                <div class="company-logo">

                    <div class="program-logo">
                        <i class="fas fa-ship"></i>
                    </div>

                    <strong style="font-size:20px;color:#14845f;">
                        CADET
                    </strong>

                    <b>PROGRAM</b>

                    <small>MARITIME TRAINING</small>

                </div>

            </div>

        </div>
    </section>


    <div class="container content-wrap">

        <div class="content-grid">

            {{-- MAIN CONTENT --}}
            <article class="main-card">

                {{-- ABOUT PROGRAM --}}
                <section class="section" id="program-overview">

                    <h2>About the Program</h2>

                    <p>
                        {{ $program->description ?: 'Program details will be announced soon.' }}
                    </p>

                    <p>
                        This maritime cadet program is designed for fresh
                        Deck and Engine cadets who want to begin their
                        professional maritime careers.
                    </p>

                </section>


                {{-- PROGRAM HIGHLIGHTS --}}
                <section class="section">

                    <h2>Program Highlights</h2>

                    <ul class="check-list">

                        <li>
                            <span class="check">✓</span>
                            <span>
                                Total capacity of
                                <strong>{{ $capacity }} cadets</strong>.
                            </span>
                        </li>

                        <li>
                            <span class="check">✓</span>
                            <span>
                                Dedicated
                                <strong>{{ $deckSeats }} Deck Cadet</strong>
                                seats.
                            </span>
                        </li>

                        <li>
                            <span class="check">✓</span>
                            <span>
                                Dedicated
                                <strong>{{ $engineSeats }} Engine Cadet</strong>
                                seats.
                            </span>
                        </li>

                        <li>
                            <span class="check">✓</span>
                            <span>
                                Organized maritime cadet training program.
                            </span>
                        </li>

                        <li>
                            <span class="check">✓</span>
                            <span>
                                Program package:
                                <strong>BDT {{ $packageAmount }}</strong>.
                            </span>
                        </li>

                    </ul>

                </section>


                {{-- SEAT DISTRIBUTION --}}
                <section class="section">

                    <h2>Cadet Seat Distribution</h2>

                    <p>
                        The program has separate seat allocations
                        for Deck and Engine cadets.
                    </p>

                    <div class="program-stat-grid">

                        <div class="program-stat">
                            <small>Total Capacity</small>
                            <strong>{{ $capacity }}</strong>
                            <div class="program-date">Total cadet seats</div>
                        </div>

                        <div class="program-stat">
                            <small>Deck Cadets</small>
                            <strong>{{ $deckSeats }}</strong>
                            <div class="program-date">Allocated seats</div>
                        </div>

                        <div class="program-stat">
                            <small>Engine Cadets</small>
                            <strong>{{ $engineSeats }}</strong>
                            <div class="program-date">Allocated seats</div>
                        </div>

                    </div>

                    <div style="margin-top:25px;">

                        <div style="display:flex;justify-content:space-between;
                                    margin-bottom:8px;font-size:13px;">
                            <strong>Deck Cadets</strong>
                            <strong>{{ number_format($deckPercentage, 1) }}%</strong>
                        </div>

                        <div style="height:10px;background:#edf3ef;
                                    border-radius:20px;overflow:hidden;">
                            <div style="width:{{ $deckPercentage }}%;
                                        height:100%;background:#14845f;
                                        border-radius:20px;"></div>
                        </div>

                        <div style="display:flex;justify-content:space-between;
                                    margin:20px 0 8px;font-size:13px;">
                            <strong>Engine Cadets</strong>
                            <strong>{{ number_format($enginePercentage, 1) }}%</strong>
                        </div>

                        <div style="height:10px;background:#edf3ef;
                                    border-radius:20px;overflow:hidden;">
                            <div style="width:{{ $enginePercentage }}%;
                                        height:100%;background:#287bb4;
                                        border-radius:20px;"></div>
                        </div>

                    </div>

                    <p style="margin-top:15px;font-size:12px;">
                        Seat figures represent the configured allocation,
                        not confirmed enrollment numbers.
                    </p>

                </section>


                {{-- PROGRAM SCHEDULE --}}
                <section class="section">

                    <h2>Program Schedule</h2>

                    <ul class="check-list">

                        <li>
                            <span class="check">✓</span>
                            <span>
                                Start Date:
                                <strong>
                                    {{ $startDate?->format('d M Y') ?? 'To be announced' }}
                                </strong>
                            </span>
                        </li>

                        <li>
                            <span class="check">✓</span>
                            <span>
                                End Date:
                                <strong>
                                    {{ $endDate?->format('d M Y') ?? 'To be announced' }}
                                </strong>
                            </span>
                        </li>

                        <li>
                            <span class="check">✓</span>
                            <span>
                                Duration:
                                <strong>
                                    {{ $duration ? $duration . ' Days' : 'Not specified' }}
                                </strong>
                            </span>
                        </li>

                    </ul>

                </section>


                {{-- PACKAGE DETAILS --}}
                <section class="section">

                    <h2>Program Package</h2>

                    <p>
                        The package amount for this cadet program is:
                    </p>

                    <div class="program-price">
                        BDT {{ $packageAmount }}
                    </div>

                    <p style="font-size:12px;margin-top:8px;">
                        Please contact the institute for detailed
                        package inclusions and payment information.
                    </p>

                </section>


                {{-- PROGRAM INFORMATION --}}
                <section class="section">

                    <h2>Program Information</h2>

                    <div class="tags">

                        <span class="tag">Deck Cadet</span>

                        <span class="tag">Engine Cadet</span>

                        <span class="tag">
                            {{ $capacity }} Total Seats
                        </span>

                        <span class="tag">
                            {{ ucfirst($program->status) }}
                        </span>

                        @if($program->city)
                            <span class="tag">{{ $program->city }}</span>
                        @endif

                    </div>

                </section>


                {{-- CALL TO ACTION --}}
                <section class="apply-section">

                    <h2>Interested in This Cadet Program?</h2>

                    <p style="color:#687782;font-size:14px;margin:0 0 22px;">
                        Contact our team to learn more about eligibility,
                        admission requirements and enrollment procedures.
                    </p>

                    <a href="{{route('cadet.apply', $cadet->id)}}"
                       class="apply-btn"
                       style="text-align:center;">
                        Join Cadet Program  →
                    </a>

                </section>

            </article>


            {{-- SIDEBAR --}}
            <aside class="side-card">

                <h2 class="side-title">
                    Cadet Program Overview
                </h2>

                <div class="program-stat" style="margin-bottom:18px;">

                    <small>PROGRAM PACKAGE</small>

                    <div class="program-price">
                        ৳{{ $packageAmount }}
                    </div>

                    <div class="program-date">
                        Bangladeshi Taka (BDT)
                    </div>

                </div>

                <div class="side-note">
                    {{ $program->name }}
                </div>

                <div class="side-divider"></div>

                <h2 class="side-title">Program Details</h2>

                <div class="detail-list">

                    <div class="detail-row">

                        <span class="detail-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </span>

                        <div>
                            <small>Program City</small>
                            <strong>{{ $program->city ?: 'Not specified' }}</strong>
                        </div>

                    </div>


                    <div class="detail-row">

                        <span class="detail-icon">
                            <i class="fas fa-university"></i>
                        </span>

                        <div>
                            <small>Institute</small>
                            <strong>{{ $program->institute ?: 'Not specified' }}</strong>
                        </div>

                    </div>


                    <div class="detail-row">

                        <span class="detail-icon">
                            <i class="fas fa-users"></i>
                        </span>

                        <div>
                            <small>Total Capacity</small>
                            <strong>{{ $capacity }} Cadets</strong>
                        </div>

                    </div>


                    <div class="detail-row">

                        <span class="detail-icon">
                            <i class="fas fa-ship"></i>
                        </span>

                        <div>
                            <small>Deck Seats</small>
                            <strong>{{ $deckSeats }} Cadets</strong>
                        </div>

                    </div>


                    <div class="detail-row">

                        <span class="detail-icon">
                            <i class="fas fa-cogs"></i>
                        </span>

                        <div>
                            <small>Engine Seats</small>
                            <strong>{{ $engineSeats }} Cadets</strong>
                        </div>

                    </div>


                    <div class="detail-row">

                        <span class="detail-icon">
                            <i class="fas fa-calendar-check"></i>
                        </span>

                        <div>
                            <small>Start Date</small>
                            <strong>
                                {{ $startDate?->format('d M Y') ?? 'Not announced' }}
                            </strong>
                        </div>

                    </div>


                    <div class="detail-row">

                        <span class="detail-icon">
                            <i class="fas fa-calendar-times"></i>
                        </span>

                        <div>
                            <small>End Date</small>
                            <strong>
                                {{ $endDate?->format('d M Y') ?? 'Not announced' }}
                            </strong>
                        </div>

                    </div>


                    <div class="detail-row">

                        <span class="detail-icon">
                            <i class="fas fa-info-circle"></i>
                        </span>

                        <div>
                            <small>Program Status</small>
                            <strong>{{ ucfirst($program->status) }}</strong>
                        </div>

                    </div>

                </div>


                <div class="side-divider"></div>


                <h2 class="side-title">Share this Program</h2>

                <div class="share-row">

                    <button class="share-btn" type="button" id="copyLink">
                        Copy link
                    </button>

                    <button class="share-btn" type="button" id="shareJob">
                        Share
                    </button>

                </div>

            </aside>

        </div>

    </div>

</div>


<footer>

    <div class="container footer-inner">

        <div>
            <strong>Expert Associate Ltd.</strong>
            <span>Maritime Cadet Program</span>
        </div>

        <div>
            © {{ date('Y') }} Expert Associate Ltd. All rights reserved.
        </div>

    </div>

</footer>


<script>
    document.getElementById("copyLink").addEventListener("click", async function() {
        try {
            await navigator.clipboard.writeText(window.location.href);
            this.textContent = "Copied!";
        } catch (error) {
            this.textContent = "Copy unavailable";
        }
    });

    document.getElementById("shareJob").addEventListener("click", async function() {

        const shareData = {
            title: @json($program->name),
            text: @json($program->description),
            url: window.location.href
        };

        if (navigator.share) {
            try {
                await navigator.share(shareData);
            } catch (error) {}
        } else {
            document.getElementById("copyLink").click();
        }
    });
</script>

@endsection

