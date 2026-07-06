@extends('layouts.admin')

@section('title', 'Booking Management')

@section('content')
    <div class="page-title"><div><h1>Bookings</h1><p>Monitor, approve, complete, or cancel reservations.</p></div><a class="btn secondary" href="{{ route('admin.payments') }}"><span class="material-symbols-outlined">payments</span>Payments</a></div>
    <form class="management-search" method="GET" action="{{ route('admin.bookings') }}">
        <label><span class="material-symbols-outlined">search</span><input type="search" name="search" value="{{ $search }}" placeholder="Search bookings by reference, customer, activity, date, participant, or status"></label>
        <button class="btn" type="submit"><span class="material-symbols-outlined">search</span>Search</button>
        @if($search)
            <a class="btn secondary" href="{{ route('admin.bookings') }}"><span class="material-symbols-outlined">close</span>Clear</a>
        @endif
    </form>
    <div class="card"><table><thead><tr><th>Reference</th><th>Customer</th><th>Activity</th><th>Participants</th><th>Total</th><th>Status</th><th>Override</th></tr></thead><tbody>
    @forelse($bookings as $booking)
        <tr>
            <td><strong>{{ $booking->reference_number }}</strong></td>
            <td>{{ $booking->user->name }}<br><span style="color:var(--muted)">{{ $booking->user->email }}</span></td>
            <td>{{ $booking->schedule->activity->name }}<br><span style="color:var(--muted)">{{ $booking->schedule->scheduled_date->format('d M Y') }}</span></td>
            <td>{{ $booking->participants->pluck('name')->join(', ') }}</td>
            <td>RM {{ number_format($booking->total_amount, 2) }}</td>
            <td>
                <form id="booking-status-{{ $booking->id }}" method="POST" action="{{ route('admin.bookings.update', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <select class="pill-select booking-status-select {{ $booking->status }}" name="status" aria-label="Status for {{ $booking->reference_number }}">
                        <option @selected($booking->status === 'pending')>pending</option>
                        <option @selected($booking->status === 'confirmed')>confirmed</option>
                        <option @selected($booking->status === 'completed')>completed</option>
                        <option @selected($booking->status === 'cancelled')>cancelled</option>
                    </select>
                </form>
            </td>
            <td><button class="pill-control neutral" type="submit" form="booking-status-{{ $booking->id }}">Save</button></td>
        </tr>
    @empty
        <tr><td colspan="7">No bookings match your search.</td></tr>
    @endforelse
    </tbody></table></div>
@endsection
