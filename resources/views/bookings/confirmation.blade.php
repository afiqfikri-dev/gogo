@extends('layouts.user')

@section('title', 'Confirmation')

@section('content')
    <section class="app-hero">
        <div class="shell" style="text-align:center">
            <span class="badge green"><span class="material-symbols-outlined">check_circle</span> Confirmed</span>
            <h1 style="margin-top:18px">Booking Confirmation</h1>
            <p style="margin-left:auto;margin-right:auto">Reference {{ $booking->reference_number }} is ready. Keep this page handy for check-in.</p>
            <div class="stepper" style="width:min(360px,100%);margin-left:auto;margin-right:auto">
                <span class="step active"></span>
                <span class="step active"></span>
                <span class="step active"></span>
            </div>
        </div>
    </section>

    <section>
        <div class="shell split-layout" style="padding-top:34px">
            <div class="grid">
                <article class="card pad">
                    <div class="toolbar" style="align-items:flex-start">
                        <img src="{{ $booking->schedule->activity->image_url }}" alt="{{ $booking->schedule->activity->name }}" style="width:230px;height:170px;object-fit:cover;border-radius:8px">
                        <div>
                            <span class="badge">{{ $booking->schedule->activity->category }}</span>
                            <h2>{{ $booking->schedule->activity->name }}</h2>
                            <div class="meta-row">
                                <span><span class="material-symbols-outlined">calendar_month</span> {{ $booking->schedule->scheduled_date->format('d M Y') }}</span>
                                <span><span class="material-symbols-outlined">schedule</span> {{ $booking->schedule->start_time->format('H:i') }}</span>
                                <span><span class="material-symbols-outlined">group</span> {{ $booking->quantity }} guests</span>
                            </div>
                            <p class="muted"><span class="material-symbols-outlined">location_on</span> {{ $booking->schedule->meeting_point ?? $booking->schedule->activity->location }}</p>
                        </div>
                    </div>
                </article>

                <div class="grid two">
                    <article class="card pad">
                        <span class="eyebrow">Meeting point</span>
                        <h3>{{ $booking->schedule->meeting_point ?? 'GoGo counter' }}</h3>
                        <p class="muted">Arrive 15 minutes before start time and bring a valid ID.</p>
                    </article>
                    <article class="card pad">
                        <span class="eyebrow">Guide</span>
                        <h3>{{ $booking->schedule->guide_name ?? 'Assigned later' }}</h3>
                        <p class="muted">Your guide will verify the reference number at check-in.</p>
                    </article>
                </div>

                <article class="card pad">
                    <div class="section-title" style="margin-bottom:16px">
                        <div>
                            <span class="eyebrow">Participants</span>
                            <h2 style="margin:0">Guest List</h2>
                        </div>
                    </div>
                    <div class="grid two">
                        @foreach($booking->participants as $participant)
                            <div class="info-tile">
                                <span class="material-symbols-outlined">person</span>
                                <div><strong>{{ $participant->name }}</strong><p class="muted" style="margin:4px 0 0">{{ $participant->phone_number ?: 'No phone provided' }}</p></div>
                            </div>
                        @endforeach
                    </div>
                </article>
            </div>

            <aside class="card pad summary-panel">
                <span class="eyebrow">Check-in code</span>
                <div class="qr-box">{{ $booking->reference_number }}</div>
                <div class="summary-row"><span>Payment</span><strong>{{ ucfirst($booking->payment?->status ?? 'pending') }}</strong></div>
                <div class="summary-row"><span>Transaction</span><strong>{{ $booking->payment?->transaction_reference ?? '-' }}</strong></div>
                <div class="summary-row total"><span>Total</span><span>RM {{ number_format($booking->total_amount, 2) }}</span></div>
                <div class="toolbar" style="margin-top:20px">
                    <a class="btn secondary" href="{{ route('bookings.index') }}"><span class="material-symbols-outlined">list_alt</span> My Bookings</a>
                    @if(! $booking->review)
                        <a class="btn" href="{{ route('reviews.create', $booking) }}"><span class="material-symbols-outlined">rate_review</span> Review</a>
                    @endif
                </div>
            </aside>
        </div>
    </section>
@endsection
