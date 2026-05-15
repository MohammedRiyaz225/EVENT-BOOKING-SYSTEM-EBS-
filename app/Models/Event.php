<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'date', 'time', 'location',
        'price', 'capacity', 'booked_seats', 'image', 'category', 'is_active',
    ];

    protected $casts = [
        'date' => 'date',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?: 0;
    }

    public function getAvailableSeatsAttribute(): int
    {
        return $this->capacity - $this->booked_seats;
    }

    public function isAvailable(): bool
    {
        return $this->is_active && $this->available_seats > 0 && $this->date->isFuture();
    }
}
