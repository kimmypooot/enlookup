<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A person on an ENLOOKUP schedule. Personal data (RA 10173), written by ERIS;
 * this app only reads it, and only to answer a lookup that matches exactly.
 */
class EnlookupExaminee extends Model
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
        return ['date_birth' => 'date:Y-m-d'];
    }

    /**
     * @return BelongsTo<EnlookupSchedule, $this>
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(EnlookupSchedule::class, 'schedule_id');
    }
}
