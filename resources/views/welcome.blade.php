@extends('layouts.app')
@section('link')
    <style>
        .career-page {
            background: #f5f7fb;
            min-height: 100vh;
            padding: 20px 20px;
            font-family: inherit;
        }

        .career-container {
            max-width: 1200px;
            margin: auto;
        }

        /* Hero */
        .career-hero {
            text-align: center;
            max-width: 750px;
            margin: 0 auto 45px;
        }

        .career-hero .eyebrow {
            display: inline-block;
            color: #2563eb;
            background: #eaf1ff;
            padding: 7px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .career-hero h1 {
            font-size: clamp(30px, 5vw, 46px);
            line-height: 1.2;
            font-weight: 800;
            color: #172033;
            margin: 0 0 16px;
        }

        .career-hero h1 span {
            color: #2563eb;
        }

        .career-hero p {
            color: #697386;
            font-size: 16px;
            line-height: 1.8;
            margin: 0;
        }

        .career-sections {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 10px;
        }

        /* Section header */
        .career-section {
            width: 100%;
            max-width: 48%;
            margin-bottom: 50px;
            background: #fff;
            border: 1px solid #e8ecf2;
            border-radius: 15px;
            padding: 25px;
        }

        .career-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .career-section-header h2 {
            font-size: 23px;
            font-weight: 750;
            color: #172033;
            margin: 0;
        }

        .career-count {
            background: #eaf1ff;
            color: #2563eb;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        /* Job grid */
        .career-grid {
            display: grid;
            grid-template-columns: 1fr;
            width: 100%;
            gap: 22px;
        }

        .career-card {
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
            transition: .25s ease;
            display: flex;
            flex-direction: column;
        }

        .career-card:hover {
            transform: translateY(-4px);
            border-color: #c8d8ff;
            box-shadow: 0 12px 30px rgba(30, 64, 175, .08);
        }

        .career-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .job-category {
            color: #2563eb;
            background: #eff4ff;
            font-size: 11px;
            font-weight: 700;
            padding: 7px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .job-type {
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
        }

        .career-card h3 {
            color: #172033;
            font-size: 20px;
            line-height: 1.4;
            font-weight: 750;
            margin: 0 0 10px;
        }

        .company-name {
            color: #2563eb;
            font-size: 14px;
            font-weight: 650;
            margin-bottom: 5px;
        }

        .agency-name {
            color: #8490a2;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .job-info {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 18px;
            padding: 16px 0;
            border-top: 1px solid #edf0f5;
            border-bottom: 1px solid #edf0f5;
            margin-bottom: 20px;
        }

        .job-info-item {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #64748b;
            font-size: 13px;
        }

        .job-info-item svg {
            width: 16px;
            height: 16px;
            color: #94a3b8;
            flex-shrink: 0;
        }

        .career-card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: auto;
        }

        .deadline {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .deadline small {
            color: #94a3b8;
            font-size: 11px;
        }

        .deadline strong {
            color: #dc5b43;
            font-size: 13px;
        }

        .apply-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 19px;
            background: #2563eb;
            color: #fff !important;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .apply-btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .apply-btn svg {
            width: 15px;
            height: 15px;
        }

        /* Responsive */
        @media(max-width: 768px) {
            .career-sections {
                flex-direction: column;
            }

            .career-section {
                max-width: 100%;
                margin-bottom: 15px;
                padding: 10px;
            }

            .career-page {
                padding: 20px 0px;
            }

            .career-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .career-hero {
                margin-bottom: 35px;
            }

            .career-hero p {
                font-size: 14px;
            }

            .career-section-header h2 {
                font-size: 20px;
            }
        }

        @media(max-width: 420px) {
            .career-sections {
                flex-direction: column;
            }

            .career-card {
                padding: 5px;
            }

            .career-card h3 {
                font-size: 18px;
            }

            .career-card-bottom {
                align-items: flex-start;
                flex-direction: column;
            }

            .apply-btn {
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>
@endsection
@section('content')
    <div class="career-page">
        <div class="career-container">

            {{-- Hero --}}
            <div class="career-hero">
                <span class="eyebrow">Build Your Future With Us</span>

                <h1>
                    Explore <span>Career</span> Opportunities
                </h1>

                <p>
                    Discover exciting career opportunities and join our growing team.
                    Find the right role to build your future with us.
                </p>
            </div>

            <div class="career-sections">
                {{-- Crew Circular --}}
                @foreach ($vacancies as $vacancy)
                    @php
                        $crewId =  auth()->check() ? auth()->user()->crew?->id : null;

                        $alreadyApplied = $crewId ? $vacancy->applications->contains('crew_id', $crewId) : false;
                    @endphp
                    <section class="career-section">
                        <div class="career-section-header">
                            <h2> Vancancy </h2>
                            <span class="career-count">{{ $vacancy->slots }} Opportunity</span>
                        </div>

                        <div class="career-grid">

                            <a href="{{ route('vacancy.details', $vacancy->id) }}" class="career-card">
                                <div class="career-card-top">
                                    <span class="job-category"> {{ $vacancy->rank->name ?? ' ' }} </span>
                                    <span class="job-type">Full-time</span>
                                </div>

                                <h3>{{ $vacancy->title }} - {{ $vacancy->vessel->vessel_type ?? '' }} ({{ $vacancy->vessel->name ?? '' }})</h3>

                                <div class="company-name">
                                    Excel Technologies Ltd.
                                </div>

                                <div class="agency-name">
                                    Expart Associate LTD.
                                </div>

                                <div class="job-info">
                                    <div class="job-info-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                                            <circle cx="12" cy="10" r="2.5" />
                                        </svg>
                                        {{ $vacancy->nationality }}
                                    </div>

                                    <div class="job-info-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 6v6l4 2" />
                                        </svg>
                                        Min Months - {{ $vacancy->min_months }} , Contract Months -
                                        {{ $vacancy->contract_months }}
                                    </div>
                                </div>

                                <div class="career-card-bottom">
                                    <div class="deadline">
                                        <small>Application Deadline</small>
                                        <strong>{{ $vacancy->status }} </strong>
                                    </div>

                                    @if ($alreadyApplied)
                                        <button class="apply-btn" disabled style="opacity: .5; cursor: not-allowed;">
                                            Already Applied
                                        </button>
                                    @else
                                        <a href="{{ route('vacancy.apply', $vacancy->id) }}" class="apply-btn">
                                            Apply Now
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M5 12h14M13 6l6 6-6 6" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </a>
                        </div>
                    </section>
                @endforeach

                {{-- General Vacancies --}}
                @foreach ($cadets as $cadet)
                    @php
                        $crewId = auth()->check() ? auth()->user()->crew?->id : null;

                        $alreadyApplied = $crewId ? $cadet->enrollments->contains('crew_id', $crewId) : false;
                    @endphp
                    <section class="career-section">
                        <div class="career-section-header">
                            <h2> Cadet Program </h2>
                            <span class="career-count">{{ $cadet->capacity }} Opportunity</span>
                        </div>

                        <div class="career-grid">

                            <a href="{{ route('cadet.details', $cadet->id) }}" class="career-card">
                                <div class="career-card-top">
                                    <span class="job-category">
                                        {{ $cadet->deck_seats }} Deck / {{ $cadet->engine_seats }} Engine Seats
                                    </span>
                                    <span class="job-type">
                                        {{ ucfirst($cadet->status) }}
                                    </span>
                                </div>

                                <h3>{{ $cadet->name }}</h3>

                                <div class="company-name">
                                    {{ $cadet->institute ?? 'Maritime Cadet Program' }}
                                </div>

                                <div class="job-info">
                                    <div class="job-info-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                                            <circle cx="12" cy="10" r="2.5" />
                                        </svg>
                                        {{ $cadet->city }}
                                    </div>

                                    <div class="job-info-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 6v6l4 2" />
                                        </svg>
                                        Duration:
                                        {{ \Carbon\Carbon::parse($cadet->start_date)->diffInMonths(\Carbon\Carbon::parse($cadet->end_date)) }}
                                        Months
                                    </div>

                                    <div class="job-info-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="5" width="18" height="16" rx="2" />
                                            <path d="M16 3v4M8 3v4M3 11h18" />
                                        </svg>
                                        {{ \Carbon\Carbon::parse($cadet->start_date)->format('d M Y') }}
                                        -
                                        {{ \Carbon\Carbon::parse($cadet->end_date)->format('d M Y') }}
                                    </div>

                                    <div class="job-info-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 7v10M8 10h8M8 14h8" />
                                        </svg>
                                        Package:
                                        ৳{{ number_format($cadet->package_amount) }}
                                    </div>

                                    <div class="job-info-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="9" cy="8" r="4" />
                                            <path d="M3 21v-2a6 6 0 0 1 12 0v2M16 11a4 4 0 0 1 4 4v2" />
                                        </svg>
                                        Total Seats: {{ $cadet->capacity }}
                                    </div>
                                </div>

                                <div class="career-card-bottom">
                                    <div class="deadline">
                                        <small>Program Starts</small>
                                        <strong>
                                            {{ \Carbon\Carbon::parse($cadet->start_date)->format('d M Y') }}
                                        </strong>
                                    </div>
                                     @if ($alreadyApplied)
                                        <button class="apply-btn" disabled style="opacity: .5; cursor: not-allowed;">
                                            Already Applied
                                        </button>
                                    @else

                                    <a href="{{route('cadet.apply', $cadet->id)}}" class="apply-btn">
                                        Apply Now
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M5 12h14M13 6l6 6-6 6" />
                                        </svg>
                                    </a>
                                    @endif
                                </div>
                            </a>
                        </div>
                    </section>
                @endforeach
            </div>

            <x-custom-pagination :data="$vacancies->count() > $cadets->count() ? $vacancies : $cadets" />
        </div>
    </div>
@endsection
