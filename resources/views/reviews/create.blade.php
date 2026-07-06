@extends('layouts.user')

@section('title', 'Review')

@section('content')
    <style>
        .star-rating {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            min-height: 58px;
            padding: 10px 14px;
            border: 1px solid var(--line-soft);
            border-radius: 8px;
            background: white;
        }

        .star-option {
            display: inline-grid;
            place-items: center;
            cursor: pointer;
        }

        .star-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .star-option .material-symbols-outlined {
            color: #c5b2aa;
            font-size: 34px;
            font-variation-settings: 'FILL' 1, 'wght' 600, 'GRAD' 0, 'opsz' 40;
            transition: color .15s ease, transform .15s ease;
        }

        .star-option.active .material-symbols-outlined,
        .star-option:hover .material-symbols-outlined {
            color: var(--orange);
            transform: translateY(-1px);
        }

        .rating-value {
            margin-left: auto;
            color: var(--primary);
            font-family: Montserrat;
            font-weight: 900;
            white-space: nowrap;
        }

        @media (max-width:520px) {
            .star-rating {
                gap: 4px;
                padding-inline: 10px;
            }

            .star-option .material-symbols-outlined {
                font-size: 29px;
            }
        }
    </style>

    <section class="app-hero">
        <div class="shell section-title">
            <div>
                <span class="eyebrow" style="color:#ffb59d"><span class="material-symbols-outlined">rate_review</span> Review submission</span>
                <h1>Rate {{ $booking->schedule->activity->name }}</h1>
                <p>Help future explorers choose confidently with a clear rating and a few practical details.</p>
            </div>
            <a class="btn secondary" href="{{ route('bookings.index') }}"><span class="material-symbols-outlined">chevron_left</span> Back to Bookings</a>
        </div>
    </section>

    <section>
        <div class="shell split-layout" style="padding-top:34px">
            <article class="card pad">
                <div class="toolbar" style="align-items:flex-start">
                    <img src="{{ $booking->schedule->activity->image_url }}" alt="{{ $booking->schedule->activity->name }}" style="width:220px;height:160px;object-fit:cover;border-radius:8px">
                    <div>
                        <span class="badge green">Confirmed trip</span>
                        <h2>{{ $booking->schedule->activity->name }}</h2>
                        <div class="meta-row">
                            <span><span class="material-symbols-outlined">calendar_month</span> {{ $booking->schedule->scheduled_date->format('d M Y') }}</span>
                            <span><span class="material-symbols-outlined">location_on</span> {{ $booking->schedule->activity->location }}</span>
                            <span><span class="material-symbols-outlined">tag</span> {{ $booking->reference_number }}</span>
                        </div>
                    </div>
                </div>
            </article>

            <aside class="card pad summary-panel">
                <span class="eyebrow">Your feedback</span>
                <h2 style="margin-top:0">Publish a Review</h2>
                <form class="form" method="POST" action="{{ route('reviews.store', $booking) }}">
                    @csrf
                    <label>Rating</label>
                    <div class="star-rating" role="radiogroup" aria-label="Rating">
                        @for($i = 1; $i <= 5; $i++)
                            <label class="star-option" data-rating-star="{{ $i }}" aria-label="{{ $i }} {{ Str::plural('star', $i) }}">
                                <input type="radio" name="rating" value="{{ $i }}" required @checked((int) old('rating', 5) === $i)>
                                <span class="material-symbols-outlined">star</span>
                            </label>
                        @endfor
                        <span class="rating-value" data-rating-value>{{ (int) old('rating', 5) }}/5</span>
                    </div>
                    <label>Comment
                        <textarea name="comment" required placeholder="What stood out about the guide, route, safety, or overall experience?">{{ old('comment') }}</textarea>
                    </label>
                    <button class="btn" type="submit"><span class="material-symbols-outlined">send</span> Submit Review</button>
                </form>
            </aside>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        (() => {
            const rating = document.querySelector('.star-rating');

            if (!rating) {
                return;
            }

            const options = [...rating.querySelectorAll('[data-rating-star]')];
            const value = rating.querySelector('[data-rating-value]');

            function syncStars(selected) {
                options.forEach((option) => {
                    option.classList.toggle('active', Number(option.dataset.ratingStar) <= selected);
                });

                if (value) {
                    value.textContent = `${selected}/5`;
                }
            }

            options.forEach((option) => {
                const input = option.querySelector('input');

                input?.addEventListener('change', () => syncStars(Number(input.value)));
            });

            syncStars(Number(rating.querySelector('input:checked')?.value || 5));
        })();
    </script>
@endsection
