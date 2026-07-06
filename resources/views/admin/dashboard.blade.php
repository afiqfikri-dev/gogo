@extends('layouts.admin')

@section('title', 'Admin Central')

@section('content')
    <div class="page-title">
        <div><h1>Admin Central</h1><p>Monitor your adventure ecosystem's heartbeat in real time.</p></div>
        <div class="toolbar"><a class="btn secondary" href="{{ route('admin.reports') }}"><span class="material-symbols-outlined">download</span>Export Reports</a><a class="btn" href="{{ route('admin.activities') }}"><span class="material-symbols-outlined">add_circle</span>Add New Activity</a></div>
    </div>
    <div class="grid four">
        <div class="card stat"><div class="toolbar" style="justify-content:space-between"><span class="icon material-symbols-outlined">payments</span><span class="badge ok">+12.5%</span></div><small>Total Revenue</small><strong>RM {{ number_format($revenue, 0) }}</strong></div>
        <div class="card stat"><div class="toolbar" style="justify-content:space-between"><span class="icon material-symbols-outlined">group</span><span class="badge ok">+8.2%</span></div><small>Active Users</small><strong>{{ $activeUsers }}</strong></div>
        <div class="card stat" style="border-color:var(--primary)"><div class="toolbar" style="justify-content:space-between"><span class="icon material-symbols-outlined">event_busy</span><span class="badge warn">High Load</span></div><small>Pending Bookings</small><strong>{{ $pendingBookings }}</strong></div>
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
            <div class="toolbar" style="justify-content:space-between"><h2>Recent System Activity</h2><a class="btn secondary" href="{{ route('admin.bookings') }}">View All Logs</a></div>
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
            <div class="card pad"><h3>Server Infrastructure</h3><p class="toolbar" style="justify-content:space-between">Booking Processing <strong style="color:var(--green)">99.9%</strong></p><div style="height:10px;background:#edf2f7;border-radius:999px"><span style="display:block;width:99%;height:100%;background:var(--green);border-radius:999px"></span></div><p class="toolbar" style="justify-content:space-between">API Latency <strong style="color:var(--primary)">42ms</strong></p></div>
            <div class="card pad" style="background:linear-gradient(rgba(171,53,0,.78),rgba(171,53,0,.78)),url('https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?auto=format&fit=crop&w=900&q=80') center/cover;color:white"><span class="badge">Next Update</span><h3>Dynamic Pricing Ready</h3><p>Operational reports and payment metrics are available for review.</p></div>
        </div>
    </div>
@endsection
