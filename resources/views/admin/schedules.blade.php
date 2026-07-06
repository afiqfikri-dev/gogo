@extends('layouts.admin')

@section('title', 'Schedules')

@section('content')
    <section class="section">
        <div class="shell">
            <h1>Schedule and Capacity Management</h1>
            <div class="card pad" style="margin:18px 0">
                <form class="form" method="POST" action="{{ route('admin.schedules.store') }}">
                    @csrf
                    <div class="grid three">
                        <label>Activity <select name="activity_id">@foreach($activities as $activity)<option value="{{ $activity->id }}">{{ $activity->name }}</option>@endforeach</select></label>
                        <label>Date <input name="scheduled_date" type="date" required></label>
                        <label>Start <input name="start_time" type="time" required></label>
                        <label>End <input name="end_time" type="time"></label>
                        <label>Capacity <input name="capacity" type="number" min="1" required></label>
                        <label>Status <select name="status"><option>open</option><option>closed</option><option>completed</option></select></label>
                        <label>Guide <input name="guide_name"></label>
                        <label>Meeting point <input name="meeting_point"></label>
                    </div>
                    <button class="button" type="submit">Add Schedule</button>
                </form>
            </div>
            <table>
                <thead><tr><th>Activity</th><th>Date</th><th>Booked</th><th>Capacity</th><th>Status</th><th>Guide</th><th>Update</th></tr></thead>
                <tbody>
                    @foreach($schedules as $schedule)
                        <tr>
                            <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}">
                                @csrf
                                @method('PATCH')
                                <td>{{ $schedule->activity->name }}</td>
                                <td>{{ $schedule->scheduled_date->format('d M Y') }} {{ $schedule->start_time->format('H:i') }}</td>
                                <td>{{ $schedule->booked_count }}</td>
                                <td><input name="capacity" type="number" min="{{ $schedule->booked_count }}" value="{{ $schedule->capacity }}"></td>
                                <td><select name="status"><option @selected($schedule->status === 'open')>open</option><option @selected($schedule->status === 'closed')>closed</option><option @selected($schedule->status === 'completed')>completed</option></select></td>
                                <td><input name="guide_name" value="{{ $schedule->guide_name }}"></td>
                                <td><input type="hidden" name="meeting_point" value="{{ $schedule->meeting_point }}"><button class="button secondary" type="submit">Save</button></td>
                            </form>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
