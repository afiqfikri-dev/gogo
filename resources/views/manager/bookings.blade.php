@extends('layouts.manager')

@section('title', 'Manager Bookings')

@section('content')
    <div class="page-title"><h1>Bookings</h1><p>Operational booking ledger for schedules and attendees.</p></div>
    <form class="management-search" method="GET" action="{{ route('manager.bookings') }}">
        <label><span class="material-symbols-outlined">search</span><input type="search" name="search" value="{{ $search }}" placeholder="Search bookings by reference, user, activity, date, payment, or status"></label>
        <button class="btn" type="submit"><span class="material-symbols-outlined">search</span>Search</button>
        @if($search)
            <a class="btn secondary" href="{{ route('manager.bookings') }}"><span class="material-symbols-outlined">close</span>Clear</a>
        @endif
    </form>
    <div class="card"><table><thead><tr><th>Reference</th><th>User</th><th>Activity</th><th>Date</th><th>Status</th><th>Payment</th><th>Total</th></tr></thead><tbody>@forelse($bookings as $booking)<tr><td><strong>{{ $booking->reference_number }}</strong></td><td>{{ $booking->user->name }}</td><td>{{ $booking->schedule->activity->name }}</td><td>{{ $booking->schedule->scheduled_date->format('d M Y') }}</td><td><span class="badge {{ $booking->status === 'confirmed' ? 'ok' : ($booking->status === 'cancelled' ? 'red' : 'warn') }}">{{ $booking->status }}</span></td><td>{{ $booking->payment?->status ?? 'pending' }}</td><td>RM {{ number_format($booking->total_amount, 2) }}</td></tr>@empty<tr><td colspan="7">No bookings match your search.</td></tr>@endforelse</tbody></table></div>
@endsection
