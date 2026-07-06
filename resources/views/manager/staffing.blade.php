@extends('layouts.manager')

@section('title', 'Staffing')

@section('content')
    <div class="page-title"><h1>Staffing</h1><p>Guide assignments and manager roster overview.</p></div>
    <div class="grid two">
        <div class="card"><table><thead><tr><th>Schedule</th><th>Guide</th><th>Meeting Point</th><th>Status</th></tr></thead><tbody>@foreach($schedules as $schedule)<tr><td>{{ $schedule->activity->name }}<br><span style="color:var(--muted)">{{ $schedule->scheduled_date->format('d M Y') }}</span></td><td>{{ $schedule->guide_name ?? 'Unassigned' }}</td><td>{{ $schedule->meeting_point }}</td><td><span class="badge {{ $schedule->status === 'open' ? 'ok' : 'warn' }}">{{ $schedule->status }}</span></td></tr>@endforeach</tbody></table></div>
        <div class="card pad"><h2>Manager Roster</h2>@foreach($managers as $manager)<div class="toolbar" style="justify-content:space-between;border-top:1px solid var(--line);padding:14px 0"><div><strong>{{ $manager->name }}</strong><p style="color:var(--muted)">{{ $manager->email }}</p></div><span class="badge ok">Active</span></div>@endforeach</div>
    </div>
@endsection
