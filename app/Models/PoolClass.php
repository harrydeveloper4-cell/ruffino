<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class PoolClass extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'classes';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'type',
        'location_link',
        'jitsi_room',
        'description',
        'price',
        'date',
        'start_time',
        'end_time',
        'available_seats',
        'instructor_id',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'date' => 'date',
        ];
    }

    /**
     * Bookings made for this class.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(ClassBooking::class, 'class_id');
    }

    /**
     * The instructor assigned to run this class.
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * The moment the class starts, or null when no date is set.
     */
    public function startsAt(): ?Carbon
    {
        if (! $this->date) {
            return null;
        }

        return $this->date->copy()->setTimeFromTimeString($this->start_time ?: '00:00:00');
    }

    /**
     * A short human readable schedule summary for emails and lists.
     */
    public function scheduleSummary(): string
    {
        $date = $this->date ? $this->date->format('d M Y') : 'Date to be announced';
        $start = $this->start_time ? date('h:i A', strtotime($this->start_time)) : null;
        $end = $this->end_time ? date('h:i A', strtotime($this->end_time)) : null;

        if ($start && $end) {
            return $date.' from '.$start.' to '.$end;
        }

        if ($start) {
            return $date.' at '.$start;
        }

        return $date;
    }

    /**
     * Whether the class has already finished.
     */
    public function hasEnded(): bool
    {
        if (! $this->date) {
            return false;
        }

        $endTime = $this->end_time ?: '23:59:59';

        return $this->date->copy()->setTimeFromTimeString($endTime)->isPast();
    }

    /**
     * Cancel the class and give every paid student one credit back.
     */
    public function cancelAndRefundCredits(): int
    {
        $this->update(['status' => 'cancelled']);

        $credited = 0;

        $paidBookings = $this->bookings()
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->get();

        foreach ($paidBookings as $booking) {
            $booking->update(['status' => 'cancelled']);
            $booking->user?->increment('credits');
            $credited++;
        }

        if ($credited > 0) {
            $this->increment('available_seats', $credited);
        }

        return $credited;
    }

    public function canJoinOnline(User $user): bool
    {
        if ($this->type !== 'online' || $this->status === 'cancelled') {
            return false;
        }

        // Assigned instructor
        if ((int) $this->instructor_id === (int) $user->id) {
            return true;
        }

        // Paid & non-cancelled booked student
        return $this->bookings()
            ->where('user_id', $user->id) // agar column student_id ho to 'student_id' kar dein
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->exists();
    }
}
