@extends('layouts.user')

@section('title', 'Review Booking')

@section('content')
    <section class="app-hero">
        <div class="shell">
            <a class="btn ghost" style="color:white" href="{{ route('activities.show', $booking->schedule->activity) }}"><span class="material-symbols-outlined">chevron_left</span> Back to Activity Details</a>
            <div class="section-title" style="margin-top:24px">
                <div>
                    <span class="eyebrow" style="color:#ffb59d"><span class="material-symbols-outlined">lock</span> Secure checkout</span>
                    <h1>Review Your Booking</h1>
                    <p>Confirm the trip details and complete the simulated payment to reserve your seats.</p>
                </div>
                <div class="stepper" style="width:280px">
                    <span class="step active"></span>
                    <span class="step active"></span>
                    <span class="step"></span>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="shell split-layout" style="padding-top:34px">
            <div class="grid">
                <article class="card pad">
                    <div class="toolbar" style="align-items:flex-start">
                        <img src="{{ $booking->schedule->activity->image_url }}" alt="{{ $booking->schedule->activity->name }}" style="width:260px;height:190px;object-fit:cover;border-radius:8px">
                        <div>
                            <div class="toolbar">
                                <span class="badge">{{ $booking->schedule->activity->category }}</span>
                                <span class="badge orange"><span class="material-symbols-outlined">star</span> {{ $booking->schedule->activity->rating_label }}</span>
                                <span class="badge {{ $booking->status === 'confirmed' ? 'green' : 'orange' }}">{{ $booking->status }}</span>
                            </div>
                            <h2>{{ $booking->schedule->activity->name }}</h2>
                            <div class="meta-row">
                                <span><span class="material-symbols-outlined">calendar_month</span> {{ $booking->schedule->scheduled_date->format('M d, Y') }}</span>
                                <span><span class="material-symbols-outlined">schedule</span> {{ $booking->schedule->start_time->format('H:i') }}</span>
                                <span><span class="material-symbols-outlined">location_on</span> {{ $booking->schedule->activity->location }}</span>
                            </div>
                            <p><strong>Led by {{ $booking->schedule->guide_name ?? 'GoGo Guide' }}</strong></p>
                        </div>
                    </div>
                </article>

                <article class="card pad">
                    <div class="section-title" style="margin-bottom:16px">
                        <div>
                            <span class="eyebrow">Guest manifest</span>
                            <h2 style="margin:0">Participants</h2>
                        </div>
                        @if($booking->status === 'pending')
                            <a class="btn secondary" href="{{ route('activities.availability', $booking->schedule->activity) }}"><span class="material-symbols-outlined">event_repeat</span> Change Slot</a>
                        @endif
                    </div>
                    <div class="grid two">
                        @foreach($booking->participants as $participant)
                            <div class="info-tile">
                                <span class="material-symbols-outlined">person_check</span>
                                <div>
                                    <strong>{{ $participant->name }}</strong>
                                    <p class="muted" style="margin:4px 0 0">{{ $participant->phone_number ?: 'No phone provided' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </article>

                <div class="grid two">
                    <div class="info-tile" style="background:#fff6f2">
                        <span class="material-symbols-outlined">warning</span>
                        <div><strong>Activity Requirements</strong><p class="muted">Bring water, suitable footwear, identification, and arrive 15 minutes early.</p></div>
                    </div>
                    <div class="info-tile" style="background:#ecfffa">
                        <span class="material-symbols-outlined">verified_user</span>
                        <div><strong>Cancellation Policy</strong><p class="muted">Pending bookings can be cancelled before payment. Confirmed bookings restore capacity when cancelled.</p></div>
                    </div>
                </div>
            </div>

            <aside class="card pad summary-panel">
                <span class="eyebrow">Payment summary</span>
                <h2 style="margin-top:0">{{ $booking->reference_number }}</h2>
                <div class="summary-row"><span>Base price</span><strong>RM {{ number_format($booking->schedule->activity->price, 2) }}</strong></div>
                <div class="summary-row"><span>Guests</span><strong>{{ $booking->quantity }}</strong></div>
                <div class="summary-row"><span>Service fee</span><strong>RM 0.00</strong></div>
                <div class="summary-row"><span>Taxes and levies</span><strong>RM 0.00</strong></div>
                <div class="summary-row total"><span>Total</span><span>RM {{ number_format($booking->total_amount, 2) }}</span></div>

                <form class="form" method="POST" action="{{ route('checkout.pay', $booking) }}" style="margin-top:22px">
                    @csrf
                    <label>Payment method
                        <select name="method">
                            <option value="simulated_card">Simulated card</option>
                            <option value="online_banking">Online banking</option>
                        </select>
                    </label>
                    @if($booking->status === 'pending')
                        <button class="btn" type="submit"><span class="material-symbols-outlined">credit_card</span> Pay and Confirm</button>
                    @else
                        <a class="btn success" href="{{ route('confirmation.show', $booking) }}"><span class="material-symbols-outlined">task_alt</span> View Confirmation</a>
                    @endif
                </form>
                <p class="muted" style="text-align:center"><span class="material-symbols-outlined">lock</span> Secure simulated checkout</p>
            </aside>
        </div>
    </section>
@endsection
