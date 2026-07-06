@extends('layouts.user')

@section('title', 'Experiences')

@section('content')
    <section class="hero" style="min-height:360px">
        <img class="bg" src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1800&q=85" alt="">
        <div class="hero-content">
            <h1>Find Your Next <span>Rush</span></h1>
            <p>Expert-led adventures curated for the thrill-seeker in you. Filter by activity, price, and landscape.</p>
            <form class="search-panel" method="GET" action="{{ route('activities.index') }}" style="grid-template-columns:1fr 1fr auto">
                <label><span class="material-symbols-outlined" style="color:var(--primary)">search</span><input name="search" value="{{ request('search') }}" placeholder="Search adventures..."></label>
                <label><span class="material-symbols-outlined" style="color:var(--primary)">location_on</span><input name="location" value="{{ request('location') }}" placeholder="Location"></label>
                <button class="btn" type="submit">Search</button>
            </form>
        </div>
    </section>
    <section class="section">
        <div class="shell filters-layout">
            <aside class="filter-panel">
                <div class="toolbar" style="justify-content:space-between"><h2>Filters</h2><a class="btn ghost" href="{{ route('activities.index') }}">Reset</a></div>
                <div class="filter-group"><strong>Activity Type</strong><div>@foreach($categories as $category)<a class="chip {{ request('category') === $category ? 'active' : '' }}" href="{{ route('activities.index', ['category' => $category]) }}">{{ $category }}</a>@endforeach</div></div>
                <div class="filter-group"><strong>Difficulty</strong><div><span class="chip">Easy</span><span class="chip active">Moderate</span><span class="chip">Expert</span></div></div>
                <div class="filter-group"><strong>Help Center</strong><p class="muted">Need support choosing an activity? Contact GoGo support.</p></div>
            </aside>
            <div>
                <div class="grid three">
                    @foreach($activities as $activity)
                        <article class="card activity-card">
                            <div style="position:relative">
                                <img src="{{ $activity->image_url }}" alt="{{ $activity->name }}">
                                <span class="badge" style="position:absolute;left:16px;top:16px">{{ $activity->category }}</span>
                                <span class="price-pill" style="position:absolute;right:16px;top:16px">RM {{ number_format($activity->price, 0) }} <small>/ person</small></span>
                            </div>
                            <div class="pad">
                                <div class="toolbar muted"><span class="material-symbols-outlined" style="color:var(--navy)">star</span> {{ $activity->rating_label }}</div>
                                <h3>{{ $activity->name }}</h3>
                                <p class="muted">{{ $activity->location }}</p>
                                <p>{{ Str::limit($activity->description, 85) }}</p>
                                <div class="toolbar"><a class="btn" href="{{ route('activities.show', $activity) }}">Book Now</a><a class="btn secondary" href="{{ route('activities.availability', $activity) }}">Slots</a></div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div style="margin-top:32px">{{ $activities->links() }}</div>
            </div>
        </div>
    </section>
@endsection
