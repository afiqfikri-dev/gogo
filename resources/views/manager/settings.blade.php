@extends('layouts.manager')

@section('title', 'Manager Settings')

@section('content')
    <div class="page-title"><h1>Settings</h1><p>Operational schedule status summary.</p></div>
    <div class="grid three"><div class="card stat"><small>Open Schedules</small><strong>{{ $openSchedules }}</strong></div><div class="card stat"><small>Closed Schedules</small><strong>{{ $closedSchedules }}</strong></div><div class="card stat"><small>Completed Schedules</small><strong>{{ $completedSchedules }}</strong></div></div>
    <div class="card pad" style="margin-top:30px"><h2>Manager Permissions</h2><p style="color:var(--muted)">Managers can view operations, submit activities for approval, monitor bookings, and review staffing. User and payment administration remains Admin-only.</p></div>
@endsection
