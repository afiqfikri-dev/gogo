@extends('layouts.admin')

@section('title', 'Activity Management')

@section('content')
    <style>
        .activity-form-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px 34px}.activity-form-grid .wide{grid-column:1/-1}.create-panel[hidden],.activity-edit-card[hidden]{display:none}.file-box{border:1px dashed #d8a79a;border-radius:10px;padding:16px;background:#fff8f5}.activity-stack{display:grid;gap:24px;margin-top:24px}.activity-editor{display:grid;grid-template-columns:220px 1fr;gap:24px}.activity-preview{width:100%;height:180px;border-radius:10px;object-fit:cover;background:#f1f4f6}.create-preview{min-height:180px;border:1px dashed #d8a79a;border-radius:10px;background:#fff8f5}.empty-preview{display:grid;place-items:center;color:var(--muted);font-weight:800}.activity-fields{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}.activity-fields .wide{grid-column:1/-1}.schedule-panel{border-top:1px solid #edf0f2;margin-top:24px;padding-top:22px}.schedule-add{display:grid;grid-template-columns:1.1fr .8fr .8fr .8fr .9fr 1fr 1fr auto;gap:12px;align-items:end}.schedule-list{display:grid;gap:10px;margin-top:18px}.schedule-row{display:grid;grid-template-columns:1fr .75fr .75fr .7fr .75fr .85fr 1fr 1fr auto;gap:10px;align-items:end;padding:12px;border:1px solid #edf0f2;border-radius:10px;background:#fbfcfd}.result-strip{display:grid;grid-auto-flow:column;grid-auto-columns:minmax(280px,360px);gap:18px;overflow-x:auto;padding:4px 4px 16px;scroll-snap-type:x proximity}.result-card{border:1px solid #e8edf0;border-radius:10px;background:white;overflow:hidden;box-shadow:0 4px 14px rgba(0,0,0,.03);cursor:pointer;text-align:left;scroll-snap-align:start;transition:border-color .15s ease,box-shadow .15s ease,transform .15s ease}.result-card:hover,.result-card.active{border-color:var(--primary);box-shadow:0 12px 28px rgba(171,53,0,.14);transform:translateY(-2px)}.result-media{height:210px;position:relative;background:#f1f4f6}.result-media img,.result-media .empty-preview{width:100%;height:100%;object-fit:cover}.category-pill{position:absolute;left:18px;top:18px;border-radius:999px;background:#d8f4ff;color:#075f61;padding:11px 15px;font-weight:900;text-transform:uppercase;letter-spacing:.04em}.price-pill{position:absolute;right:18px;top:18px;border-radius:10px;background:white;color:var(--primary);padding:13px 15px;font-weight:900;box-shadow:0 8px 20px rgba(0,0,0,.08)}.result-card .pad{padding:24px}.rating-row{display:flex;align-items:center;gap:12px;color:#3b2018;font-size:20px;margin-bottom:20px}.rating-row .material-symbols-outlined{color:var(--secondary);font-size:28px}.result-card h3{font-size:24px;margin:0 0 16px}.result-card p{font-size:18px;line-height:1.5;margin:0 0 16px}.mini-meta{display:flex;justify-content:space-between;gap:12px;color:var(--muted);font-weight:800}.schedule-chips{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px}.schedule-chip{display:inline-flex;border-radius:999px;background:#edf2f7;color:#35465c;padding:5px 9px;font-size:12px;font-weight:800}.section-title{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:18px}.section-title h2{margin:0}.edit-hint{color:var(--muted);font-weight:800;margin:0 0 18px}@media(max-width:1200px){.activity-form-grid,.activity-fields,.schedule-add,.schedule-row{grid-template-columns:1fr 1fr}.activity-editor{grid-template-columns:1fr}}@media(max-width:760px){.activity-form-grid,.activity-fields,.schedule-add,.schedule-row{grid-template-columns:1fr}.result-strip{grid-auto-columns:minmax(280px,86vw)}}
        .result-strip{display:grid;grid-auto-flow:row;grid-auto-columns:unset;grid-template-columns:1fr;gap:18px;overflow:visible;padding:0;scroll-snap-type:none}.result-card{display:grid;grid-template-columns:280px minmax(0,1fr);min-height:190px}.result-card:hover,.result-card.active{transform:none}.result-media{height:100%;min-height:190px}.category-pill{left:12px;top:12px;padding:6px 10px;font-size:12px}.price-pill{right:12px;top:12px;padding:6px 10px;border-radius:6px;font-size:12px}.activity-card-body{padding:24px 26px}.activity-card-head{display:flex;justify-content:space-between;gap:20px;align-items:flex-start}.activity-card-head h3{font-size:24px;margin:0 0 6px}.activity-location{color:var(--secondary);font-weight:800;margin:0 0 16px}.activity-description{font-size:16px;line-height:1.5;margin:0 0 18px;color:#263238}.rating-row{font-size:14px;margin:0;color:var(--primary);font-weight:900;white-space:nowrap}.rating-row .material-symbols-outlined{font-size:18px;color:var(--primary)}@media(max-width:820px){.result-card{grid-template-columns:1fr}.result-media{height:210px}.activity-card-head{display:block}.rating-row{margin:12px 0 0}}
    </style>

    <div class="page-title">
        <div><h1>Activity Management</h1><p>Create packages, upload pictures, and manage schedules in one place.</p></div>
        <button class="btn" id="createActivityToggle" type="button" aria-expanded="false" aria-controls="createActivityPanel"><span class="material-symbols-outlined">add</span>Create Activity</button>
    </div>

    <form class="management-search" method="GET" action="{{ route('admin.activities') }}">
        <label><span class="material-symbols-outlined">search</span><input type="search" name="search" value="{{ $search }}" placeholder="Search activities by name, category, location, schedule, guide, or status"></label>
        <button class="btn" type="submit"><span class="material-symbols-outlined">search</span>Search</button>
        @if($search)
            <a class="btn secondary" href="{{ route('admin.activities') }}"><span class="material-symbols-outlined">close</span>Clear</a>
        @endif
    </form>

    <div class="card pad create-panel" id="createActivityPanel" style="margin-bottom:30px" hidden>
        <div class="section-title"><h2>New Activity</h2></div>
        <form class="form" method="POST" action="{{ route('admin.activities.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="activity-editor">
                <div>
                    <div class="activity-preview create-preview empty-preview">New picture</div>
                    <label class="file-box" style="display:block;margin-top:12px">Picture from file<input name="image_file" type="file" accept="image/*"></label>
                </div>
                <div class="activity-fields">
                    <label>Name<input name="name" required></label>
                    <label>Category<input name="category" required></label>
                    <label>Location<input name="location" required></label>
                    <label>Price<input name="price" type="number" step="0.01" min="0" required></label>
                    <label>Status<select name="status"><option>active</option><option>inactive</option></select></label>
                    <label class="wide">Description<textarea name="description" required></textarea></label>
                    <div class="wide"><button class="btn" type="submit"><span class="material-symbols-outlined">add</span>Add Activity</button></div>
                </div>
            </div>
        </form>
    </div>

    <div class="card pad" style="margin-top:30px">
        <div class="section-title">
            <h2>Activities</h2>
            <span class="badge">{{ $activities->count() }} total</span>
        </div>
        <p class="edit-hint">Tap an activity card to edit its details and schedules.</p>
        <div class="result-strip">
            @forelse($activities as $activity)
                <article class="result-card" data-edit-target="activity-editor-{{ $activity->id }}" role="button" tabindex="0" aria-controls="activity-editor-{{ $activity->id }}">
                    <div class="result-media">
                        @if($activity->image_url)
                            <img src="{{ $activity->image_url }}" alt="{{ $activity->name }}">
                        @else
                            <div class="empty-preview">No picture</div>
                        @endif
                        <span class="category-pill">{{ $activity->category }}</span>
                        <span class="price-pill">RM {{ number_format($activity->price, 0) }} / person</span>
                    </div>
                    <div class="activity-card-body">
                        <div class="activity-card-head">
                            <div>
                                <h3>{{ $activity->name }}</h3>
                                <p class="activity-location">{{ $activity->location }}</p>
                            </div>
                            <div class="rating-row"><span class="material-symbols-outlined">star</span> {{ $activity->rating_label }}</div>
                        </div>
                        <p class="activity-description">{{ Str::limit($activity->description, 150) }}</p>
                        <div class="schedule-chips">
                            @forelse($activity->schedules->take(3) as $schedule)
                                <span class="schedule-chip">{{ $schedule->scheduled_date->format('d M') }} {{ $schedule->start_time->format('H:i') }}</span>
                            @empty
                                <span class="schedule-chip">No schedules</span>
                            @endforelse
                        </div>
                    </div>
                </article>
            @empty
                <p style="color:var(--muted);margin:0">No activities match your search.</p>
            @endforelse
        </div>
    </div>

    <div class="activity-stack" id="activityEditors">
        @foreach($activities as $activity)
            <div class="card pad activity-edit-card" id="activity-editor-{{ $activity->id }}" hidden>
                <div class="section-title">
                    <div>
                        <h2>{{ $activity->name }}</h2>
                        <p style="margin:6px 0 0;color:var(--muted)">{{ $activity->schedules_count }} schedules &bull; {{ ucfirst($activity->status) }}</p>
                    </div>
                    <span class="badge {{ $activity->status === 'active' ? 'ok' : 'warn' }}">{{ $activity->status }}</span>
                </div>

                <form method="POST" action="{{ route('admin.activities.update', $activity) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="activity-editor">
                        <div>
                            @if($activity->image_url)
                                <img class="activity-preview" src="{{ $activity->image_url }}" alt="{{ $activity->name }}">
                            @else
                                <div class="activity-preview empty-preview">No picture</div>
                            @endif
                            <label class="file-box" style="display:block;margin-top:12px">Replace picture<input name="image_file" type="file" accept="image/*"></label>
                            <input type="hidden" name="image_url" value="{{ $activity->image_url }}">
                        </div>
                        <div class="activity-fields">
                            <label>Name<input name="name" value="{{ $activity->name }}" required></label>
                            <label>Category<input name="category" value="{{ $activity->category }}" required></label>
                            <label>Location<input name="location" value="{{ $activity->location }}" required></label>
                            <label>Price<input name="price" type="number" step="0.01" min="0" value="{{ $activity->price }}" required></label>
                            <label>Status<select name="status"><option @selected($activity->status === 'active')>active</option><option @selected($activity->status === 'inactive')>inactive</option></select></label>
                            <label class="wide">Description<textarea name="description" required>{{ $activity->description }}</textarea></label>
                            <div class="wide"><button class="btn secondary" type="submit"><span class="material-symbols-outlined">edit</span>Save Activity</button></div>
                        </div>
                    </div>
                </form>

                <div class="schedule-panel">
                    <div class="section-title"><h3 style="margin:0">Schedules</h3></div>
                    <form class="schedule-add" method="POST" action="{{ route('admin.schedules.store') }}">
                        @csrf
                        <input type="hidden" name="activity_id" value="{{ $activity->id }}">
                        <label>Date<input name="scheduled_date" type="date" required></label>
                        <label>Start<input name="start_time" type="time" required></label>
                        <label>End<input name="end_time" type="time"></label>
                        <label>Capacity<input name="capacity" type="number" min="1" required></label>
                        <label>Status<select name="status"><option>open</option><option>closed</option><option>completed</option></select></label>
                        <label>Guide<input name="guide_name"></label>
                        <label>Meeting point<input name="meeting_point"></label>
                        <button class="pill-control" type="submit">Add</button>
                    </form>

                    <div class="schedule-list">
                        @forelse($activity->schedules as $schedule)
                            <form class="schedule-row" method="POST" action="{{ route('admin.schedules.update', $schedule) }}">
                                @csrf
                                @method('PATCH')
                                <label>Date<input name="scheduled_date" type="date" value="{{ $schedule->scheduled_date->format('Y-m-d') }}" required></label>
                                <label>Start<input name="start_time" type="time" value="{{ $schedule->start_time->format('H:i') }}" required></label>
                                <label>End<input name="end_time" type="time" value="{{ $schedule->end_time?->format('H:i') }}"></label>
                                <label>Booked<input value="{{ $schedule->booked_count }}" disabled></label>
                                <label>Capacity<input name="capacity" type="number" min="{{ $schedule->booked_count }}" value="{{ $schedule->capacity }}" required></label>
                                <label>Status<select name="status"><option @selected($schedule->status === 'open')>open</option><option @selected($schedule->status === 'closed')>closed</option><option @selected($schedule->status === 'completed')>completed</option></select></label>
                                <label>Guide<input name="guide_name" value="{{ $schedule->guide_name }}"></label>
                                <label>Meeting point<input name="meeting_point" value="{{ $schedule->meeting_point }}"></label>
                                <button class="pill-control neutral" type="submit">Save</button>
                            </form>
                        @empty
                            <p style="color:var(--muted);margin:14px 0 0">No schedules yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        const createActivityToggle = document.getElementById('createActivityToggle');
        const createActivityPanel = document.getElementById('createActivityPanel');

        createActivityToggle?.addEventListener('click', () => {
            const isHidden = createActivityPanel.hasAttribute('hidden');
            createActivityPanel.toggleAttribute('hidden', !isHidden);
            createActivityToggle.setAttribute('aria-expanded', String(isHidden));
            createActivityToggle.innerHTML = isHidden
                ? '<span class="material-symbols-outlined">close</span>Close'
                : '<span class="material-symbols-outlined">add</span>Create Activity';

            if (isHidden) {
                createActivityPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });

        const activityCards = document.querySelectorAll('[data-edit-target]');
        const activityEditors = document.querySelectorAll('.activity-edit-card');

        const openActivityEditor = (card) => {
            const targetId = card.dataset.editTarget;
            const target = document.getElementById(targetId);

            if (!target) {
                return;
            }

            activityCards.forEach((item) => item.classList.toggle('active', item === card));
            activityEditors.forEach((editor) => editor.toggleAttribute('hidden', editor.id !== targetId));
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        };

        activityCards.forEach((card) => {
            card.addEventListener('click', () => openActivityEditor(card));
            card.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openActivityEditor(card);
                }
            });
        });
    </script>
@endsection
