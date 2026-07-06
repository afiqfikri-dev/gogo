@extends('layouts.user')

@section('title', 'Availability')

@section('content')
    <style>
        .availability-action {
            min-width: 150px;
            min-height: 54px;
            border-radius: 8px;
        }

        @media (max-width:900px) {
            .availability-action {
                width: 100%;
            }
        }
    </style>

    <section class="app-hero">
        <div class="shell section-title">
            <div>
                <span class="eyebrow" style="color:#ffb59d"><span class="material-symbols-outlined">event_available</span> Availability</span>
                <h1>{{ $activity->name }}</h1>
                <p>Choose a date, check remaining seats, and reserve your place instantly.</p>
            </div>
            <a class="btn secondary" href="{{ route('activities.show', $activity) }}"><span class="material-symbols-outlined">chevron_left</span> Details</a>
        </div>
    </section>

    <section>
        <div class="shell split-layout" style="padding-top:34px">
            <div class="grid">
                @forelse($schedules as $schedule)
                    <article class="card pad booking-card">
                        <div class="info-tile" style="justify-content:center;text-align:center">
                            <div>
                                <span class="eyebrow">Date</span>
                                <h2 style="margin:0">{{ $schedule->scheduled_date->format('d M') }}</h2>
                                <p class="muted" style="margin:0">{{ $schedule->scheduled_date->format('Y') }}</p>
                            </div>
                        </div>
                        <div>
                            <div class="toolbar">
                                <span class="badge green">{{ $schedule->remainingSeats() }} seats</span>
                                <span class="badge">{{ $activity->category }}</span>
                            </div>
                            <h3 style="margin:10px 0">{{ $schedule->start_time->format('H:i') }} - {{ $schedule->end_time?->format('H:i') ?? 'Finish' }}</h3>
                            <div class="meta-row">
                                <span><span class="material-symbols-outlined">person_pin</span> {{ $schedule->guide_name ?? 'Assigned later' }}</span>
                                <span><span class="material-symbols-outlined">location_on</span> {{ $schedule->meeting_point ?? 'GoGo counter' }}</span>
                            </div>
                        </div>
                        <div class="toolbar" style="justify-content:flex-end">
                            @auth
                                <a class="btn availability-action" href="{{ route('bookings.create', ['schedule' => $schedule->id]) }}"><span class="material-symbols-outlined">confirmation_number</span> Reserve</a>
                            @else
                                <a class="btn secondary availability-action" href="{{ route('login') }}"><span class="material-symbols-outlined">login</span> Sign In</a>
                            @endauth
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <span class="material-symbols-outlined" style="font-size:44px;color:var(--primary)">event_busy</span>
                        <h3>No available seats yet</h3>
                        <p class="muted">Check back soon or browse another activity.</p>
                        <a class="btn" href="{{ route('activities.index') }}">Browse Experiences</a>
                    </div>
                @endforelse
            </div>

            <aside class="card pad summary-panel">
                <img src="{{ $activity->image_url }}" alt="{{ $activity->name }}" style="width:100%;height:220px;object-fit:cover;border-radius:8px">
                <span class="eyebrow" style="margin-top:20px">Experience summary</span>
                <h2 style="margin-top:0">RM {{ number_format($activity->price, 2) }}</h2>
                <p class="muted">{{ $activity->location }}</p>
                <p>{{ Str::limit($activity->description, 150) }}</p>
            </aside>
        </div>
    </section>
@endsection
