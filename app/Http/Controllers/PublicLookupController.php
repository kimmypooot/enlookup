<?php

namespace App\Http\Controllers;

use App\Enums\ScheduleStatus;
use App\Models\EnlookupSchedule;
use App\Support\Enlookup\VisitorCounter;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The public Examinee Number Lookup page (the site's home). Offers the active
 * and completed schedules; cancelled and inactive ones are not shown.
 */
class PublicLookupController extends Controller
{
    public function __invoke(VisitorCounter $visitors): Response
    {
        return Inertia::render('Public/Lookup', [
            'schedules' => EnlookupSchedule::query()
                ->whereIn('status', [ScheduleStatus::Active, ScheduleStatus::Completed])
                ->orderByDesc('exam_date')
                ->orderBy('exam_title')
                ->get(['id', 'exam_title', 'exam_date'])
                ->map(fn (EnlookupSchedule $schedule) => [
                    'id' => $schedule->id,
                    'title' => $schedule->exam_title,
                    'date' => $schedule->exam_date->toDateString(),
                ]),
            'visitors' => $visitors->total(),
            'links' => [
                'ocsergs' => config('enlookup.ocsergs_url'),
                'email' => config('enlookup.contact_email'),
                'phone' => config('enlookup.contact_phone'),
            ],
        ]);
    }
}
