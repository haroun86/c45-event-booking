<?php

namespace App\Models;

use App\Models\Booking;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'events';
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'location',
        'price',
        'category_id',
        'available_seats',
        'image',
        'is_active',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
