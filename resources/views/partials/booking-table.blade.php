@if(($cards ?? false) === true)
    <div class="booking-list">
        @forelse($bookings as $booking)
            @php
                $statusClass = $booking->status === 'confirmed' ? 'green' : ($booking->status === 'cancelled' ? 'red' : 'orange');
            @endphp
            <article class="booking-card">
                <img class="booking-thumb" src="{{ $booking->schedule->activity->image_url }}" alt="{{ $booking->schedule->activity->name }}">
                <div>
                    <div class="toolbar">
                        <span class="badge {{ $statusClass }}">{{ $booking->status }}</span>
                        <span class="muted">{{ $booking->reference_number }}</span>
                    </div>
                    <h3 style="margin:10px 0 8px">{{ $booking->schedule->activity->name }}</h3>
                    <div class="meta-row">
                        <span><span class="material-symbols-outlined">calendar_month</span> {{ $booking->schedule->scheduled_date->format('d M Y') }}</span>
                        <span><span class="material-symbols-outlined">schedule</span> {{ $booking->schedule->start_time->format('H:i') }}</span>
                        <span><span class="material-symbols-outlined">group</span> {{ $booking->quantity }} guests</span>
                        <span><span class="material-symbols-outlined">payments</span> RM {{ number_format($booking->total_amount, 2) }}</span>
                    </div>
                </div>
                @if(($admin ?? false) === true)
                    <span class="muted">{{ $booking->user->name }}</span>
                @elseif(($readonly ?? false) === true)
                    <span></span>
                @else
                    <div class="toolbar" style="justify-content:flex-end">
                        @if($booking->status === 'pending')
                            <a class="btn" href="{{ route('checkout.show', $booking) }}"><span class="material-symbols-outlined">credit_card</span> Pay</a>
                        @endif
                        @if($booking->status === 'confirmed' && ! $booking->review)
                            <a class="btn secondary" href="{{ route('reviews.create', $booking) }}"><span class="material-symbols-outlined">rate_review</span> Review</a>
                        @endif
                        @if(in_array($booking->status, ['pending', 'confirmed'], true))
                            <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                                @csrf
                                <button class="btn danger" type="submit"><span class="material-symbols-outlined">cancel</span> Cancel</button>
                            </form>
                        @endif
                    </div>
                @endif
            </article>
        @empty
            <div class="empty-state">
                <span class="material-symbols-outlined" style="font-size:44px;color:var(--primary)">hiking</span>
                <h3>No bookings yet</h3>
                <p class="muted">Choose an activity and reserve your first GoGo adventure.</p>
                <a class="btn" href="{{ route('activities.index') }}">Explore Experiences</a>
            </div>
        @endforelse
    </div>
@else
    <table>
        <thead><tr><th>Reference</th><th>Experience</th><th>Date</th><th>Guests</th><th>Status</th><th>Total</th><th>Action</th></tr></thead>
        <tbody>
        @forelse($bookings as $booking)
            <tr>
                <td><strong>{{ $booking->reference_number }}</strong></td>
                <td>{{ $booking->schedule->activity->name }}<br><span class="muted">{{ $booking->schedule->activity->location }}</span></td>
                <td>{{ $booking->schedule->scheduled_date->format('d M Y') }}<br>{{ $booking->schedule->start_time->format('H:i') }}</td>
                <td>{{ $booking->quantity }}</td>
                <td><span class="badge {{ $booking->status === 'confirmed' ? 'green' : ($booking->status === 'cancelled' ? 'red' : 'orange') }}">{{ $booking->status }}</span></td>
                <td>RM {{ number_format($booking->total_amount, 2) }}</td>
                <td>
                    @if(($admin ?? false) === true)
                        <span class="muted">{{ $booking->user->name }}</span>
                    @else
                        <div class="toolbar">
                            @if($booking->status === 'pending') <a class="btn secondary" href="{{ route('checkout.show', $booking) }}">Pay</a> @endif
                            @if(in_array($booking->status, ['pending', 'confirmed'], true)) <form method="POST" action="{{ route('bookings.cancel', $booking) }}">@csrf <button class="btn ghost" type="submit">Cancel</button></form> @endif
                            @if($booking->status === 'confirmed' && ! $booking->review) <a class="btn secondary" href="{{ route('reviews.create', $booking) }}">Review</a> @endif
                        </div>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">No bookings found.</td></tr>
        @endforelse
        </tbody>
    </table>
@endif
