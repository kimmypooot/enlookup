<?php

namespace App\Http\Controllers\Api;

use App\Enums\ScheduleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\LookupRequest;
use App\Models\EnlookupExaminee;
use App\Support\Enlookup\VisitorCounter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * The public lookup's two calls. `search` answers with the examinee number
 * only when name (and middle name, if given) and birth date match the chosen
 * examination exactly; it says nothing else about anyone. Matching ignores
 * case and accents because the database collation (utf8mb4_unicode_ci) does.
 */
class LookupController extends Controller
{
    public function search(LookupRequest $request): JsonResponse
    {
        $data = $request->validated();

        $examinee = EnlookupExaminee::query()
            ->where('schedule_id', $data['schedule_id'])
            ->whereHas('schedule', fn ($query) => $query->whereIn('status', [ScheduleStatus::Active, ScheduleStatus::Completed]))
            ->where('lname', $data['last_name'])
            ->where('fname', $data['first_name'])
            ->when(filled($data['middle_name'] ?? null), fn ($query) => $query->where('mname', $data['middle_name']))
            ->whereDate('date_birth', $data['date_of_birth'])
            ->first();

        if ($examinee === null) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found' => true,
            'examinee_number' => ctype_digit($examinee->examinee_no) ? str_pad((string) (int) $examinee->examinee_no, 6, '0', STR_PAD_LEFT) : $examinee->examinee_no,
            'lname' => Str::title(mb_strtolower($examinee->lname)),
            'fname' => Str::title(mb_strtolower($examinee->fname)),
            'mname' => Str::title(mb_strtolower((string) $examinee->mname)),
        ]);
    }

    /**
     * Counts this visit (once per 30 minutes per address) and returns the total.
     */
    public function visit(Request $request, VisitorCounter $visitors): JsonResponse
    {
        return response()->json(['success' => true, 'total' => $visitors->record((string) $request->ip())]);
    }
}
