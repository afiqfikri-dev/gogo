<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'location',
        'price',
        'image_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function schedules()
    {
        return $this->hasMany(ActivitySchedule::class);
    }

    public function activeSchedules()
    {
        return $this->hasMany(ActivitySchedule::class)->where('status', 'open');
    }

    public function availableSchedules()
    {
        return $this->hasMany(ActivitySchedule::class)->availableToBook();
    }

    public function scopeAvailableToBook($query)
    {
        return $query->where('status', 'active')
            ->whereHas('availableSchedules');
    }

    public function scopeWithPublishedReviewStats($query)
    {
        return $query->addSelect([
            'published_reviews_count' => Review::query()
                ->selectRaw('count(*)')
                ->join('bookings', 'reviews.booking_id', '=', 'bookings.id')
                ->join('activity_schedules', 'bookings.activity_schedule_id', '=', 'activity_schedules.id')
                ->whereColumn('activity_schedules.activity_id', 'activities.id')
                ->where('reviews.status', 'published'),
            'published_reviews_avg_rating' => Review::query()
                ->selectRaw('avg(reviews.rating)')
                ->join('bookings', 'reviews.booking_id', '=', 'bookings.id')
                ->join('activity_schedules', 'bookings.activity_schedule_id', '=', 'activity_schedules.id')
                ->whereColumn('activity_schedules.activity_id', 'activities.id')
                ->where('reviews.status', 'published'),
        ]);
    }

    public function getRatingCountAttribute(): int
    {
        if (array_key_exists('published_reviews_count', $this->attributes)) {
            return (int) $this->attributes['published_reviews_count'];
        }

        return (int) $this->publishedReviewsQuery()->count();
    }

    public function getRatingAverageAttribute(): ?float
    {
        $average = array_key_exists('published_reviews_avg_rating', $this->attributes)
            ? $this->attributes['published_reviews_avg_rating']
            : $this->publishedReviewsQuery()->avg('reviews.rating');

        return $average === null ? null : (float) $average;
    }

    public function getRatingLabelAttribute(): string
    {
        if ($this->rating_count === 0 || $this->rating_average === null) {
            return 'No reviews yet';
        }

        return number_format($this->rating_average, 1).' ('.$this->formattedRatingCount().')';
    }

    private function publishedReviewsQuery()
    {
        return Review::query()
            ->join('bookings', 'reviews.booking_id', '=', 'bookings.id')
            ->join('activity_schedules', 'bookings.activity_schedule_id', '=', 'activity_schedules.id')
            ->where('activity_schedules.activity_id', $this->getKey())
            ->where('reviews.status', 'published');
    }

    private function formattedRatingCount(): string
    {
        $count = $this->rating_count;

        if ($count >= 1000) {
            return number_format($count / 1000, 1).'k';
        }

        return (string) $count;
    }
}
