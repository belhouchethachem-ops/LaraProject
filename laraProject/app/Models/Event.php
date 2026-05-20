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
        'discount_days',
        'discount_percentage',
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

    // Restituisce true se oggi siamo nella finestra di sconto last-minute
    public function hasActiveDiscount(): bool
    {
        if (!$this->discount_days || !$this->discount_percentage) {
            return false;
        }

        $today = now()->startOfDay();
        $eventDate = $this->event_date->copy()->startOfDay();
        $discountStart = $eventDate->copy()->subDays($this->discount_days);

        return $today->gte($discountStart) && $today->lt($eventDate);
    }

    // Restituisce il prezzo effettivo (scontato se attivo, pieno altrimenti)
    public function getEffectivePrice(): float
    {
        if ($this->hasActiveDiscount()) {
            return round($this->price * (1 - $this->discount_percentage / 100), 2);
        }

        return $this->price;
    }
}
