<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    public const SLOT_MINUTES = 30;

    protected $fillable = ['user_id', 'specialization', 'phone', 'photo_path', 'bio', 'is_active'];    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
        /**
     * Public URL of the doctor's photo, or null when none is uploaded.
     * The ?v= part changes on every upload, so browsers never show an old photo.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        return asset('storage/'.$this->photo_path).'?v='.$this->updated_at?->timestamp;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Free time slots ("H:i") for this doctor on a given date.
     */
    public function availableSlots(string $date): array
    {
        $day = Carbon::parse($date);

        $schedules = $this->schedules()
            ->where('available_day', $day->format('l'))   // Monday, Tuesday, ...
            ->get();

        $taken = $this->appointments()
            ->whereDate('appointment_date', $day->toDateString())
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('appointment_time')
            ->map(fn ($time) => substr($time, 0, 5))
            ->all();

        $slots = [];

        foreach ($schedules as $schedule) {
            $cursor = Carbon::parse($day->toDateString().' '.$schedule->start_time);
            $end = Carbon::parse($day->toDateString().' '.$schedule->end_time);

            while ($cursor->lt($end)) {
                $time = $cursor->format('H:i');

                if (! in_array($time, $taken, true) && $cursor->gt(now())) {
                    $slots[] = $time;
                }

                $cursor->addMinutes(self::SLOT_MINUTES);
            }
        }

        sort($slots);

        return $slots;
    }
}