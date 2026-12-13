<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

        protected $fillable = [
        'category_id',
        'poster',
        'title',
        'event_date',
        'event_time',
        'end_time',
        'location',
        'event_type',
        'organizer',
        'price',
        'quota',
        'vip_price',
        'vip_quota',
        'description',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}