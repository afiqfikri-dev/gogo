@extends('layouts.manager')

@section('title', 'Manager Central')

@section('content')
    <div class="page-title">
        <div><h1>Manager Central</h1><p>Monitor your adventure operations in real time for {{ now()->format('d M Y') }}.</p></div>
        <div class="toolbar"><a class="btn secondary" href="{{ route('manager.bookings') }}"><span class="material-symbols-outlined">event_note</span>View Bookings</a><a class="btn" href="{{ route('manager.activities') }}"><span class="material-symbols-outlined">add_circle</span>New Activity</a></div>
    </div>

    <div class="grid four">
        <div class="card stat"><div class="toolbar" style="justify-content:space-between"><span class="icon material-symbols-outlined">payments</span><span class="badge ok">Paid</span></div><small>Total Revenue</small><strong>RM {{ number_format($revenue, 0) }}</strong></div>
        <div class="card stat"><div class="toolbar" style="justify-content:space-between"><span class="icon material-symbols-outlined">confirmation_number</span><span class="badge ok">Live</span></div><small>Active Bookings</small><strong>{{ $activeBookings }}</strong></div>
        <div class="card stat" style="border-color:var(--primary)"><div class="toolbar" style="justify-content:space-between"><span class="icon material-symbols-outlined">event_busy</span><span class="badge warn">Needs Review</span></div><small>Pending Bookings</small><strong>{{ $pendingBookings }}</strong></div>
        <div class="card stat"><div class="toolbar" style="justify-content:space-between"><span class="icon material-symbols-outlined">hiking</span><span class="badge ok">Stable</span></div><small>Active Activities</small><strong>{{ $activityCount }}</strong></div>
    </div>

    <div class="grid two" style="margin-top:36px">
        @php
            $activityStatuses = ['confirmed', 'pending', 'completed', 'cancelled'];
            $activityStatusCounts = $latestBookings->groupBy('status')->map->count();
            $maxStatusCount = max(1, $activityStatusCounts->max() ?? 0);
            $recentGuestTotal = $latestBookings->sum('quantity');
            $recentRevenueTotal = $latestBookings->sum('total_amount');
        @endphp
        <div class="card pad">
            <div class="toolbar" style="justify-content:space-between"><h2>Recent Operations Activity</h2><a class="btn secondary" href="{{ route('manager.bookings') }}">View All Logs</a></div>
            <div class="activity-chart" aria-label="Recent booking status chart">
                @foreach($activityStatuses as $status)
                    @php
                        $count = $activityStatusCounts->get($status, 0);
                        $width = $count > 0 ? max(10, ($count / $maxStatusCount) * 100) : 0;
                    @endphp
                    <div class="chart-row">
                        <div class="chart-label"><span class="chart-dot {{ $status }}"></span>{{ $status }}</div>
                        <div class="chart-track"><span class="chart-fill {{ $status }}" style="width:{{ $width }}%"></span></div>
                        <span class="chart-value">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
            <div class="chart-summary">
                <div><small>Recent Bookings</small><strong>{{ $latestBookings->count() }}</strong></div>
                <div><small>Guests</small><strong>{{ $recentGuestTotal }}</strong></div>
                <div><small>Revenue</small><strong>RM {{ number_format($recentRevenueTotal, 0) }}</strong></div>
            </div>
        </div>

        <div class="grid">
            <div class="card pad">
                <div class="toolbar" style="justify-content:space-between"><h2>Pending Approvals</h2><a class="btn secondary" href="{{ route('manager.activities') }}">View All</a></div>
                @forelse($pendingActivities as $activity)
                    <div class="toolbar" style="justify-content:space-between;border-top:1px solid var(--line);padding:14px 0">
                        <div class="toolbar">
                            <img src="{{ $activity->image_url }}" style="width:54px;height:54px;object-fit:cover;border-radius:4px" alt="">
                            <div><strong>{{ $activity->name }}</strong><p style="color:var(--muted);margin:4px 0 0">Submitted by manager - {{ $activity->category }}</p></div>
                        </div>
                        <span class="badge warn">Review</span>
                    </div>
                @empty
                    <p style="color:var(--muted);border-top:1px solid var(--line);padding-top:16px">No pending activity approvals.</p>
                @endforelse
            </div>
            <div class="card pad" style="background:linear-gradient(rgba(171,53,0,.78),rgba(171,53,0,.78)),url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80') center/cover;color:white"><span class="badge">Operations</span><h3>Adventure Teams Ready</h3><p>Bookings, approvals, and capacity signals are available for review.</p></div>
        </div>
    </div>

@endsection
