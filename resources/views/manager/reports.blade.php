@extends('layouts.manager')

@section('title', 'Reports')

@section('content')
    <div class="page-title">
        <div><h1>Reports</h1><p>Booking, activity, payment, and review performance.</p></div>
        <a class="btn" href="{{ route('manager.reports.export') }}"><span class="material-symbols-outlined">download</span>Export Report</a>
    </div>
    <div class="grid three"><div class="card stat"><small>Confirmed Revenue</small><strong>RM {{ number_format($revenue, 2) }}</strong></div><div class="card stat"><small>Paid Payments</small><strong>RM {{ number_format($paymentTotal, 2) }}</strong></div><div class="card stat"><small>Reviews</small><strong>{{ $reviewCount }}</strong></div></div>
    <div class="grid two" style="margin-top:30px"><div class="card pad"><h2>Booking Status</h2><table>@foreach($statusCounts as $status => $total)<tr><th>{{ ucfirst($status) }}</th><td>{{ $total }}</td></tr>@endforeach</table></div><div class="card pad"><h2>Activity Capacity</h2><table><thead><tr><th>Activity</th><th>Schedules</th><th>Total Capacity</th></tr></thead>@foreach($activityTotals as $activity)<tr><td>{{ $activity->name }}</td><td>{{ $activity->schedules_count }}</td><td>{{ $activity->capacity_total ?? 0 }}</td></tr>@endforeach</table></div></div>
@endsection
