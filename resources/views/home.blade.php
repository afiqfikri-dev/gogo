@extends('layouts.user')

@section('title', 'Discover')

@section('content')
    @php
        $categoryImages = [
            'Hiking' => [
                'url' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=80',
                'position' => 'center',
            ],
            'Kayaking' => [
                'url' => 'https://images.unsplash.com/photo-1719258264857-9c380d840a1a?auto=format&fit=crop&w=900&q=80',
                'position' => 'center 42%',
            ],
            'Tour' => [
                'url' => 'https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=900&q=80',
                'position' => 'center',
            ],
        ];
    @endphp

    <section class="hero">
        <img class="bg" src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1800&q=85" alt="">
        <div class="hero-content">
            <h1>Discover Your Next <span>Great Adventure</span></h1>
            <p>Curated experiences by local experts. From mountain peaks to deep-sea dives, find your thrill with GoGo.</p>
            <form class="search-panel" method="GET" action="{{ route('activities.index') }}">
                <label><span class="material-symbols-outlined" style="color:var(--primary)">location_on</span><span><small>Where to?</small><input name="location" placeholder="Location"></span></label>
                <label><span class="material-symbols-outlined" style="color:var(--primary)">hiking</span><span><small>What activity?</small><input name="search" placeholder="Hiking, Kayaking..."></span></label>
                <label><span class="material-symbols-outlined" style="color:var(--primary)">calendar_month</span><span><small>When?</small><input name="date" placeholder="Add dates"></span></label>
                <button class="btn" type="submit"><span class="material-symbols-outlined">search</span>Search</button>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="shell">
            <div class="section-title">
                <div><h2>Explore by Category</h2><p class="muted">Find exactly what moves you.</p></div>
                <a class="btn ghost" href="{{ route('activities.index') }}">View all <span class="material-symbols-outlined">arrow_forward</span></a>
            </div>
            <div class="grid three">
                @foreach(['Hiking','Kayaking','Tour'] as $category)
                    @php($categoryImage = $categoryImages[$category])
                    <a class="card" href="{{ route('activities.index', ['category' => $category]) }}" style="min-height:230px;position:relative;background:url('{{ $categoryImage['url'] }}') {{ $categoryImage['position'] }}/cover;color:white">
                        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.76),transparent)"></div>
                        <div style="position:absolute;left:24px;bottom:20px"><h3>{{ $category }}</h3><p>{{ $featuredActivities->where('category', $category)->count() ?: 'Curated' }} Experiences</p></div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" id="about" style="background:#fff">
        <div class="shell grid two" style="align-items:center">
            <div>
                <span class="badge orange">Why choose us</span>
                <h2>Engineered for the <span style="color:var(--primary)">Curious Explorer</span></h2>
                <div class="grid" style="gap:18px;margin-top:24px">
                    <div class="toolbar"><span class="badge green"><span class="material-symbols-outlined">verified_user</span></span><div><strong>Expert-Led Quality</strong><p class="muted">Every activity is vetted for safety, skill, and memorable adventure.</p></div></div>
                    <div class="toolbar"><span class="badge"><span class="material-symbols-outlined">bolt</span></span><div><strong>Instant Confirmation</strong><p class="muted">Book with real-time availability and simulated checkout confirmation.</p></div></div>
                    <div class="toolbar"><span class="badge orange"><span class="material-symbols-outlined">support_agent</span></span><div><strong>Adventure Support</strong><p class="muted">Notifications and booking tools keep every trip clear.</p></div></div>
                </div>
            </div>
            <div class="card"><img src="https://images.unsplash.com/photo-1522163182402-834f871fd851?auto=format&fit=crop&w=900&q=85" alt="Adventure guide" style="height:480px;width:100%;object-fit:cover"></div>
        </div>
    </section>

    <section class="section">
        <div class="shell">
            <div class="section-title"><div><h2>Top Rated Experiences</h2><p class="muted">Highly recommended by our community.</p></div></div>
            <div class="grid three">
                @forelse($featuredActivities as $activity)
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
                            <a class="btn secondary" href="{{ route('activities.show', $activity) }}">View Details</a>
                        </div>
                    </article>
                @empty
                    <p class="muted">Run the seed command to load GoGo activities.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
