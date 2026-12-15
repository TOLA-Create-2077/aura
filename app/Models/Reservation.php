<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'date',
        'time',
        'party_size',
        'seating_area',
        'name',
        'email',
        'phone',
        'reach_on',
        'special_requests',
        'status',
    ];

    /**
     * Auto-generate Reference Number on create
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($reservation) {
            if (empty($reservation->reference)) {
                $reservation->reference = self::generateReference();
            }
        });
    }

    /**
     * 🟢 Generate unique reference like AURA-0008
     * បន្តពីលេខចុងក្រោយបំផុត
     */
    public static function generateReference()
    {
        $lastReservation = self::whereNotNull('reference')
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = 1;

        if ($lastReservation && preg_match('/AURA-(\d+)/', $lastReservation->reference, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }

        return 'AURA-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}