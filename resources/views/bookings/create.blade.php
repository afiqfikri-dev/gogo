@extends('layouts.user')

@section('title', 'Booking Form')

@section('content')
    @php
        $maxSeats = max(1, $schedule->remainingSeats());
        $selectedQuantity = max(1, min((int) old('quantity', $quantity), $maxSeats));
    @endphp

    <section class="app-hero">
        <div class="shell">
            <a class="btn ghost" style="color:white" href="{{ route('activities.availability', $schedule->activity) }}"><span class="material-symbols-outlined">chevron_left</span> Back to Availability</a>
            <div class="section-title" style="margin-top:24px">
                <div>
                    <span class="eyebrow" style="color:#ffb59d"><span class="material-symbols-outlined">edit_calendar</span> Booking form</span>
                    <h1>Reserve {{ $schedule->activity->name }}</h1>
                    <p>Add participant details and any requests before reviewing your payment summary.</p>
                </div>
                <div class="stepper" style="width:280px">
                    <span class="step active"></span>
                    <span class="step"></span>
                    <span class="step"></span>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="shell split-layout" style="padding-top:34px">
            <div class="grid">
                <div class="card pad">
                    <div class="toolbar" style="align-items:flex-start">
                        <img src="{{ $schedule->activity->image_url }}" alt="{{ $schedule->activity->name }}" style="width:180px;height:130px;object-fit:cover;border-radius:8px">
                        <div>
                            <span class="badge">{{ $schedule->activity->category }}</span>
                            <h2>{{ $schedule->activity->name }}</h2>
                            <div class="meta-row">
                                <span><span class="material-symbols-outlined">calendar_month</span> {{ $schedule->scheduled_date->format('d M Y') }}</span>
                                <span><span class="material-symbols-outlined">schedule</span> {{ $schedule->start_time->format('H:i') }}</span>
                                <span><span class="material-symbols-outlined">location_on</span> {{ $schedule->activity->location }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card pad">
                    <div class="section-title" style="margin-bottom:16px">
                        <div>
                            <span class="eyebrow">Traveler details</span>
                            <h2 style="margin:0">Participants</h2>
                        </div>
                        <span class="badge green">{{ $maxSeats }} seats left</span>
                    </div>

                    <form id="booking-form" class="form" method="POST" action="{{ route('bookings.store') }}">
                        @csrf
                        <input type="hidden" name="activity_schedule_id" value="{{ $schedule->id }}">

                        <label>Number of participants
                            <input id="quantity-input" type="number" name="quantity" value="{{ $selectedQuantity }}" min="1" max="{{ $maxSeats }}" required>
                        </label>

                        <div class="grid">
                            @for($i = 0; $i < $maxSeats; $i++)
                                @php
                                    $number = $i + 1;
                                    $defaultName = $i === 0 ? auth()->user()->name : '';
                                    $defaultPhone = $i === 0 ? auth()->user()->phone_number : '';
                                @endphp
                                <div class="participant-row card pad" data-participant-row="{{ $number }}" @if($number > $selectedQuantity) hidden @endif>
                                    <h3 style="margin-top:0">Participant {{ $number }}</h3>
                                    <div class="participant-grid">
                                        <label>Name
                                            <input name="participant_names[]" value="{{ old('participant_names.'.$i, $defaultName) }}" @if($number <= $selectedQuantity) required @endif>
                                        </label>
                                        <label>Phone
                                            <input name="participant_phones[]" value="{{ old('participant_phones.'.$i, $defaultPhone) }}">
                                        </label>
                                    </div>
                                </div>
                            @endfor
                        </div>

                        <label>Special request
                            <textarea name="special_request" placeholder="Dietary needs, accessibility notes, or anything your guide should know.">{{ old('special_request') }}</textarea>
                        </label>

                        <button class="btn" type="submit"><span class="material-symbols-outlined">receipt_long</span> Review Booking</button>
                    </form>
                </div>
            </div>

            <aside class="card pad summary-panel">
                <span class="eyebrow">Trip summary</span>
                <h2 style="margin-top:0">RM {{ number_format($schedule->activity->price, 2) }} <span class="muted" style="font-size:14px">per person</span></h2>
                <div class="summary-row"><span>Date</span><strong>{{ $schedule->scheduled_date->format('d M Y') }}</strong></div>
                <div class="summary-row"><span>Start</span><strong>{{ $schedule->start_time->format('H:i') }}</strong></div>
                <div class="summary-row"><span>Guide</span><strong>{{ $schedule->guide_name ?? 'Assigned later' }}</strong></div>
                <div class="summary-row"><span>Meeting</span><strong>{{ $schedule->meeting_point ?? 'GoGo counter' }}</strong></div>
                <div class="summary-row total"><span>Estimated total</span><span id="estimated-total">RM {{ number_format($schedule->activity->price * $selectedQuantity, 2) }}</span></div>
                <p class="muted"><span class="material-symbols-outlined">verified_user</span> Seats are only deducted after payment confirmation.</p>
            </aside>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        (() => {
            const quantityInput = document.querySelector('#quantity-input');
            const total = document.querySelector('#estimated-total');
            const rows = [...document.querySelectorAll('[data-participant-row]')];
            const price = Number(@json((float) $schedule->activity->price));

            function syncParticipants() {
                const quantity = Math.max(1, Math.min(Number(quantityInput.value || 1), Number(quantityInput.max)));
                quantityInput.value = quantity;
                rows.forEach((row) => {
                    const active = Number(row.dataset.participantRow) <= quantity;
                    row.hidden = !active;
                    row.querySelectorAll('input[name="participant_names[]"]').forEach((input) => {
                        input.required = active;
                    });
                });
                total.textContent = new Intl.NumberFormat('en-MY', { style: 'currency', currency: 'MYR' }).format(price * quantity).replace('MYR', 'RM');
            }

            quantityInput?.addEventListener('input', syncParticipants);
            syncParticipants();
        })();
    </script>
@endsection
