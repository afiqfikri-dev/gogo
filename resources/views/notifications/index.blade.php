@extends('layouts.user')

@section('title', 'Notifications')

@section('content')
    <section class="app-hero">
        <div class="shell section-title">
            <div>
                <span class="eyebrow" style="color:#ffb59d"><span class="material-symbols-outlined">notifications</span> Notification center</span>
                <h1>Your GoGo Alerts</h1>
                <p>Booking confirmations, cancellation notices, and system updates appear here.</p>
            </div>
            <a class="btn" href="{{ route('bookings.index') }}"><span class="material-symbols-outlined">confirmation_number</span> View Bookings</a>
        </div>
    </section>

    <section>
        <div class="shell dashboard-grid">
            <aside class="side-rail">
                <a class="rail-link" href="{{ route('dashboard') }}"><span class="material-symbols-outlined">dashboard</span> Overview</a>
                <a class="rail-link" href="{{ route('bookings.index') }}"><span class="material-symbols-outlined">confirmation_number</span> My Bookings</a>
                <a class="rail-link active" href="{{ route('notifications.index') }}"><span class="material-symbols-outlined">notifications</span> Notifications</a>
                <a class="rail-link" href="{{ route('activities.index') }}"><span class="material-symbols-outlined">travel_explore</span> Explore</a>
            </aside>

            <div class="grid">
                @forelse($notifications as $notification)
                    <article class="card pad">
                        <div class="toolbar" style="justify-content:space-between">
                            <span class="badge {{ $notification->read_at ? 'green' : 'orange' }}">{{ $notification->read_at ? 'Read' : 'New' }}</span>
                            <span class="muted">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                        <h3>{{ $notification->title }}</h3>
                        <p>{{ $notification->message }}</p>
                    </article>
                @empty
                    <div class="empty-state">
                        <span class="material-symbols-outlined" style="font-size:44px;color:var(--primary)">notifications_off</span>
                        <h3>No notifications yet</h3>
                        <p class="muted">When you book or cancel an adventure, updates will appear here.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
