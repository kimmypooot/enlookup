<?php

namespace App\Models;

use App\Enums\ScheduleStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * An examination whose examinee list ENLOOKUP serves. Owned and written by
 * ERIS (`../new-eris`); this app only reads it.
 */
class EnlookupSchedule extends Model
{
    public function getConnectionName(): ?string
    {
        return config('enlookup.connection');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'exam_date' => 'date:Y-m-d',
            'status' => ScheduleStatus::class,
        ];
    }

    /**
     * @return HasMany<EnlookupExaminee, $this>
     */
    public function examinees(): HasMany
    {
        return $this->hasMany(EnlookupExaminee::class, 'schedule_id');
    }
}
