<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestService extends Model
{
    protected $fillable = [
        'service_id',
        'instructor_id',
        'status',
        'name',
        'phone',
        'email',
        'address',
        'preferred_date',
        'preferred_time_window',
        'describe',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
}
