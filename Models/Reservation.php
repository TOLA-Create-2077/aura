<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'seating_area',
        'date',
        'time',
        'party_size',
        'name',
        'email',
        'phone',
        'reach_on',
        'special_requests',
        'status',
    ];

    protected $casts = [
        'date'       => 'date',
        'party_size' => 'integer',
    ];

    /**
     * Auto-generate Reference Number and default status on create
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($reservation) {
            if (empty($reservation->reference)) {
                $reservation->reference = self::generateReference();
            }

            if (empty($reservation->status)) {
                $reservation->status = 'pending';
            }
        });
    }

    /**
     * Generate unique reference like AURA-0008
     */
    public static function generateReference(): string
    {
        return DB::transaction(function () {
            $lastReservation = self::whereNotNull('reference')
                ->orderBy('id', 'desc')
                ->lockForUpdate()
                ->first();

            if ($lastReservation && preg_match('/AURA-(\d+)/', $lastReservation->reference, $matches)) {
                $nextNumber = (int) $matches[1] + 1;
            } else {
                $nextNumber = 1;
            }

            return 'AURA-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        });
    }
}