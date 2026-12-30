<?php

namespace App\Support\Enlookup;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * The lookup page's visitor total. A visitor counts once per 30 minutes: the
 * address is remembered only as a hash, in the cache, for that long.
 */
class VisitorCounter
{
    private const NAME = 'enlookup';

    private const MINUTES = 30;

    public function total(): int
    {
        return (int) DB::table('visitor_counters')->where('name', self::NAME)->value('total');
    }

    /**
     * Counts a visit unless this address was counted in the last 30 minutes.
     */
    public function record(string $ip): int
    {
        if (Cache::add('enlookup-visit:'.sha1($ip), true, now()->addMinutes(self::MINUTES))) {
            DB::table('visitor_counters')->insertOrIgnore(['name' => self::NAME, 'total' => 0, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('visitor_counters')->where('name', self::NAME)->update(['total' => DB::raw('total + 1'), 'updated_at' => now()]);
        }

        return $this->total();
    }
}
