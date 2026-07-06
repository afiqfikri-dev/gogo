@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
    <section class="app-hero">
        <div class="shell section-title">
            <div>
                <span class="eyebrow"><span class="material-symbols-outlined">explore</span> Traveler dashboard</span>
                <h1>Welcome back, {{ auth()->user()->name }}</h1>
                <p>See your latest reservations at a glance. Manage payments, cancellations, and reviews from Bookings.</p>
            </div>
            <a class="btn" href="{{ route('activities.index') }}"><span class="material-symbols-outlined">add_circle</span> Book Adventure</a>
        </div>
    </section>

    <section>
        <div class="shell dashboard-grid">
            <aside class="side-rail">
                <a class="rail-link active" href="{{ route('dashboard') }}"><span class="material-symbols-outlined">dashboard</span> Overview</a>
                <a class="rail-link" href="{{ route('bookings.index') }}"><span class="material-symbols-outlined">confirmation_number</span> My Bookings</a>
                <a class="rail-link" href="{{ route('notifications.index') }}"><span class="material-symbols-outlined">notifications</span> Notifications</a>
                <a class="rail-link" href="{{ route('activities.index') }}"><span class="material-symbols-outlined">travel_explore</span> Explore</a>
            </aside>

            <div class="grid">
                <div class="stat-grid">
                    <article class="card pad stat-card">
                        <span class="badge green">Confirmed</span>
                        <strong>{{ $confirmedCount }}</strong>
                        <span class="muted">Ready-to-go adventures.</span>
                    </article>
                    <article class="card pad stat-card">
                        <span class="badge orange">Pending</span>
                        <strong>{{ $pendingCount }}</strong>
                        <span class="muted">Bookings waiting for payment.</span>
                    </article>
                    <article class="card pad stat-card">
                        <span class="badge">Alerts</span>
                        <strong>{{ $unreadNotifications }}</strong>
                        <span class="muted">Unread booking updates.</span>
                    </article>
                </div>

                <div class="card pad">
                    <div class="section-title" style="margin-bottom:18px">
                        <div>
                            <span class="eyebrow">Read-only overview</span>
                            <h2 style="margin:0">Recent Reservations</h2>
                            <p class="muted" style="margin:8px 0 0">Use Bookings to pay, cancel, or leave a review.</p>
                        </div>
                        <a class="btn secondary" href="{{ route('bookings.index') }}"><span class="material-symbols-outlined">confirmation_number</span> Manage Booking</a>
                    </div>
                    @include('partials.booking-table', ['bookings' => $upcomingBookings, 'admin' => false, 'cards' => true, 'readonly' => true])
                </div>
            </div>
        </div>
    </section>
@endsection
