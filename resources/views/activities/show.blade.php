@extends('layouts.user')

@section('title', $activity->name)

@section('content')
    <style>
        .review-stars {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            margin-bottom: 12px;
            padding: 7px 10px;
            border-radius: 999px;
            background: #dff7ef;
        }

        .review-stars .material-symbols-outlined {
            color: #b8aaa4;
            font-size: 20px;
            font-variation-settings: 'FILL' 1, 'wght' 650, 'GRAD' 0, 'opsz' 24;
        }

        .review-stars .active {
            color: var(--orange);
        }
    </style>

    <section class="page-head">
        <div class="shell"><a class="btn ghost" href="{{ route('activities.index') }}"><span class="material-symbols-outlined">chevron_left</span> Back to Experiences</a></div>
    </section>
    <section>
        <div class="shell grid two" style="align-items:start">
            <div class="card"><img src="{{ $activity->image_url }}" alt="{{ $activity->name }}" style="height:560px;width:100%;object-fit:cover"></div>
            <div class="card pad">
                <div class="toolbar"><span class="badge">{{ $activity->category }}</span><span class="badge green"><span class="material-symbols-outlined">star</span> {{ $activity->rating_label }}</span></div>
                <h1 style="font-size:48px">{{ $activity->name }}</h1>
                <p class="muted"><span class="material-symbols-outlined">location_on</span> {{ $activity->location }}</p>
                <p>{{ $activity->description }}</p>
                <div class="grid two">
                    <div class="card pad"><strong>From</strong><h2 style="color:var(--primary)">RM {{ number_format($activity->price, 2) }}</h2></div>
                    <div class="card pad"><strong>Guide-led</strong><p class="muted">Safety-first local operations</p></div>
                </div>
                <br><a class="btn" href="{{ route('activities.availability', $activity) }}">Check Availability</a>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="shell">
            <h2>Community Reviews</h2>
            <div class="grid three" style="margin-top:20px">
                @forelse($reviews as $review)
                    <div class="card pad">
                        <span class="review-stars" aria-label="{{ $review->rating }} out of 5 stars">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="material-symbols-outlined {{ $i <= $review->rating ? 'active' : '' }}">star</span>
                            @endfor
                        </span>
                        <p>{{ $review->comment }}</p>
                        <p class="muted">{{ $review->user->name }}</p>
                    </div>
                @empty
                    <p class="muted">No reviews yet. Be the first adventurer to share feedback.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
