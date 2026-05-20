<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Participation;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'title',
        'event_date',
        'location',
        'city',
        'description',
        'program',
        'indications',
        'price',
        'total_tickets',
        'available_tickets',
        'image',
        'organizer_id',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'price' => 'float',
    ];

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function participations()
    {
        return $this->hasMany(Participation::class);
    }
}
