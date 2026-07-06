@extends('layouts.user')

@section('title', 'Bookings')

@section('content')
    <section class="app-hero">
        <div class="shell section-title">
            <div>
                <span class="eyebrow"><span class="material-symbols-outlined">confirmation_number</span> Booking management</span>
                <h1>Your Adventure Reservations</h1>
                <p>Track payment status, cancel seats, and leave reviews after a confirmed trip.</p>
            </div>
            <a class="btn" href="{{ route('activities.index') }}"><span class="material-symbols-outlined">add</span> New Booking</a>
        </div>
    </section>

    <section>
        <div class="shell dashboard-grid">
            <aside class="side-rail">
                <a class="rail-link" href="{{ route('dashboard') }}"><span class="material-symbols-outlined">dashboard</span> Overview</a>
                <a class="rail-link active" href="{{ route('bookings.index') }}"><span class="material-symbols-outlined">confirmation_number</span> My Bookings</a>
                <a class="rail-link" href="{{ route('notifications.index') }}"><span class="material-symbols-outlined">notifications</span> Notifications</a>
                <a class="rail-link" href="{{ route('activities.index') }}"><span class="material-symbols-outlined">travel_explore</span> Explore</a>
            </aside>

            <div class="card pad">
                <div class="section-title" style="margin-bottom:18px">
                    <div>
                        <span class="eyebrow">Live itinerary</span>
                        <h2 style="margin:0">All Bookings</h2>
                    </div>
                    <span class="badge">{{ $bookings->count() }} total</span>
                </div>
                @include('partials.booking-table', ['bookings' => $bookings, 'admin' => false, 'cards' => true])
            </div>
        </div>
    </section>
@endsection
