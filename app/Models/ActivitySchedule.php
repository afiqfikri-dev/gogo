<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivitySchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'scheduled_date',
        'start_time',
        'end_time',
        'capacity',
        'booked_count',
        'status',
        'guide_name',
        'meeting_point',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
            'start_time' => 'datetime:H:i',
            'end_time' => 'datetime:H:i',
        ];
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeAvailableToBook($query)
    {
        return $query->where('status', 'open')
            ->whereColumn('capacity', '>', 'booked_count');
    }

    public function remainingSeats(): int
    {
        return max(0, $this->capacity - $this->booked_count);
    }
}
