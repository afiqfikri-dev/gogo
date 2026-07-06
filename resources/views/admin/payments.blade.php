@extends('layouts.admin')

@section('title', 'Payment Management')

@section('content')
    <div class="page-title"><div><h1>Payment Management</h1><p>Track simulated checkout records and refunds.</p></div></div>
    <form class="management-search" method="GET" action="{{ route('admin.payments') }}">
        <label><span class="material-symbols-outlined">search</span><input type="search" name="search" value="{{ $search }}" placeholder="Search payments by transaction, customer, booking, activity, method, or status"></label>
        <button class="btn" type="submit"><span class="material-symbols-outlined">search</span>Search</button>
        @if($search)
            <a class="btn secondary" href="{{ route('admin.payments') }}"><span class="material-symbols-outlined">close</span>Clear</a>
        @endif
    </form>
    <div class="grid three"><div class="card stat"><small>Paid</small><strong>RM {{ number_format($paidTotal, 2) }}</strong></div><div class="card stat"><small>Pending</small><strong>RM {{ number_format($pendingTotal, 2) }}</strong></div><div class="card stat"><small>Refunded</small><strong>RM {{ number_format($refundedTotal, 2) }}</strong></div></div>
    <div class="card" style="margin-top:30px">
        <table>
            <thead><tr><th>Transaction</th><th>Customer</th><th>Activity</th><th>Method</th><th>Status</th><th>Amount</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->transaction_reference }}</td>
                    <td>{{ $payment->booking->user->name }}</td>
                    <td>{{ $payment->booking->schedule->activity->name }}</td>
                    <td>{{ str_replace('_', ' ', $payment->method) }}</td>
                    <td><span class="badge {{ $payment->status === 'paid' ? 'ok' : ($payment->status === 'refunded' ? 'red' : 'warn') }}">{{ $payment->status }}</span></td>
                    <td>RM {{ number_format($payment->amount, 2) }}</td>
                    <td>
                        @if($payment->status === 'paid')
                            <form method="POST" action="{{ route('admin.payments.refund', $payment) }}">
                                @csrf
                                @method('PATCH')
                                <button class="pill-control warn" type="submit" onclick="return confirm('Refund this payment and cancel the booking?')">Refund</button>
                            </form>
                        @else
                            <span class="pill-control neutral">{{ $payment->status === 'refunded' ? 'Refunded' : 'No Action' }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No payments yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
