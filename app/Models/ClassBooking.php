<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassBooking extends Model
{
    protected $fillable = [
        'user_id',
        'class_id',
        'preferred_contact',
        'merchant_type',
        'transaction_id',
        'payment_status',
        'status',
        'result_grade',
        'result_remarks',
        'certificate_path',
        'certificate_name',
        'result_published_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'result_published_at' => 'datetime',
        ];
    }

    /**
     * The student who made the booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The class that was booked.
     */
    public function poolClass(): BelongsTo
    {
        return $this->belongsTo(PoolClass::class, 'class_id');
    }
}
