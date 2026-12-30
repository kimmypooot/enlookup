<?php

namespace Tests\Feature;

use App\Enums\ScheduleStatus;
use App\Models\EnlookupExaminee;
use App\Models\EnlookupSchedule;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PublicLookupTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ERIS owns these two tables; the tests stand in for it with the same columns.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('enlookup_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('exam_title');
            $table->date('exam_date');
            $table->string('status', 16)->default('active');
            $table->timestamps();
        });
        Schema::create('enlookup_examinees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schedule_id');
            $table->string('examinee_no', 32);
            $table->string('lname');
            $table->string('fname');
            $table->string('mname')->nullable();
            $table->date('date_birth');
            $table->timestamps();
        });
    }

    private function schedule(array $overrides = []): EnlookupSchedule
    {
        return EnlookupSchedule::forceCreate([
            'exam_title' => 'Career Service Examination',
            'exam_date' => '2026-09-01',
            'status' => ScheduleStatus::Active,
            ...$overrides,
        ]);
    }

    private function examinee(EnlookupSchedule $schedule, array $overrides = []): EnlookupExaminee
    {
        return EnlookupExaminee::forceCreate([
            'schedule_id' => $schedule->id,
            'examinee_no' => '123',
            'lname' => 'DELA CRUZ',
            'fname' => 'JUAN',
            'mname' => 'SANTOS',
            'date_birth' => '1990-02-03',
            ...$overrides,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function lookup(EnlookupSchedule $schedule, array $overrides = []): array
    {
        return [
            'schedule_id' => $schedule->id,
            'last_name' => 'Dela Cruz',
            'first_name' => 'Juan',
            'middle_name' => 'Santos',
            'date_of_birth' => '1990-02-03',
            ...$overrides,
        ];
    }

    public function test_the_home_page_offers_only_active_and_completed_schedules(): void
    {
        $this->schedule(['exam_title' => 'Older', 'exam_date' => '2026-03-01', 'status' => ScheduleStatus::Completed]);
        $this->schedule(['exam_title' => 'Newer', 'exam_date' => '2026-09-01']);
        $this->schedule(['status' => ScheduleStatus::Cancelled]);
        $this->schedule(['status' => ScheduleStatus::Inactive]);

        $this->get('/')->assertOk()->assertInertia(fn ($page) => $page
            ->component('Public/Lookup')
            ->has('schedules', 2)
            ->where('schedules.0.title', 'Newer')
            ->where('schedules.1.title', 'Older')
            ->where('links.email', 'ro08.esd@csc.gov.ph'));
    }

    public function test_the_examinee_number_is_found_and_zero_padded(): void
    {
        $schedule = $this->schedule();
        $this->examinee($schedule);

        $this->postJson('/api/public/lookup', $this->lookup($schedule, ['last_name' => 'DELA CRUZ', 'first_name' => 'JUAN', 'middle_name' => 'SANTOS']))
            ->assertOk()
            ->assertExactJson(['found' => true, 'examinee_number' => '000123', 'lname' => 'Dela Cruz', 'fname' => 'Juan', 'mname' => 'Santos']);
    }

    public function test_a_number_that_is_not_all_digits_is_returned_as_it_is(): void
    {
        $schedule = $this->schedule();
        $this->examinee($schedule, ['examinee_no' => 'A-77']);

        $this->postJson('/api/public/lookup', $this->lookup($schedule, ['last_name' => 'DELA CRUZ', 'first_name' => 'JUAN', 'middle_name' => '']))
            ->assertJsonPath('examinee_number', 'A-77');
    }

    public function test_the_middle_name_is_optional_but_must_match_when_given(): void
    {
        $schedule = $this->schedule();
        $this->examinee($schedule);
        $as = ['last_name' => 'DELA CRUZ', 'first_name' => 'JUAN'];

        $this->postJson('/api/public/lookup', $this->lookup($schedule, [...$as, 'middle_name' => '']))->assertJsonPath('found', true);
        $this->postJson('/api/public/lookup', $this->lookup($schedule, [...$as, 'middle_name' => 'SANTOS']))->assertJsonPath('found', true);
        $this->postJson('/api/public/lookup', $this->lookup($schedule, [...$as, 'middle_name' => 'REYES']))->assertExactJson(['found' => false]);
    }

    public function test_a_different_birth_date_name_or_examination_finds_nothing(): void
    {
        $schedule = $this->schedule();
        $other = $this->schedule(['exam_date' => '2026-10-01']);
        $this->examinee($schedule);
        $as = ['last_name' => 'DELA CRUZ', 'first_name' => 'JUAN', 'middle_name' => 'SANTOS'];

        $this->postJson('/api/public/lookup', $this->lookup($schedule, [...$as, 'date_of_birth' => '1990-02-04']))->assertExactJson(['found' => false]);
        $this->postJson('/api/public/lookup', $this->lookup($schedule, [...$as, 'first_name' => 'PEDRO']))->assertExactJson(['found' => false]);
        $this->postJson('/api/public/lookup', $this->lookup($other, $as))->assertExactJson(['found' => false]);
    }

    public function test_cancelled_and_inactive_schedules_are_not_searchable(): void
    {
        $as = ['last_name' => 'DELA CRUZ', 'first_name' => 'JUAN', 'middle_name' => 'SANTOS'];

        foreach ([ScheduleStatus::Cancelled, ScheduleStatus::Inactive] as $status) {
            $schedule = $this->schedule(['status' => $status]);
            $this->examinee($schedule);

            $this->postJson('/api/public/lookup', $this->lookup($schedule, $as))->assertExactJson(['found' => false]);
        }

        $completed = $this->schedule(['status' => ScheduleStatus::Completed]);
        $this->examinee($completed);
        $this->postJson('/api/public/lookup', $this->lookup($completed, $as))->assertJsonPath('found', true);
    }

    public function test_the_details_are_required_and_markup_is_stripped(): void
    {
        $schedule = $this->schedule();

        $this->postJson('/api/public/lookup', [])->assertUnprocessable()->assertJsonValidationErrors(['schedule_id', 'last_name', 'first_name', 'date_of_birth']);
        $this->postJson('/api/public/lookup', $this->lookup($schedule, ['date_of_birth' => now()->addDay()->toDateString()]))->assertJsonValidationErrors('date_of_birth');
        $this->postJson('/api/public/lookup', $this->lookup($schedule, ['date_of_birth' => '03/02/1990']))->assertJsonValidationErrors('date_of_birth');
        $this->postJson('/api/public/lookup', $this->lookup($schedule, ['last_name' => '<b></b>']))->assertJsonValidationErrors('last_name');
    }

    public function test_lookups_are_limited_per_address(): void
    {
        $schedule = $this->schedule();

        foreach (range(1, 10) as $attempt) {
            $this->postJson('/api/public/lookup', $this->lookup($schedule))->assertOk();
        }

        $this->postJson('/api/public/lookup', $this->lookup($schedule))->assertTooManyRequests();
        $this->withServerVariables(['REMOTE_ADDR' => '10.9.9.9'])->postJson('/api/public/lookup', $this->lookup($schedule))->assertOk();
    }

    public function test_a_visitor_is_counted_once_in_half_an_hour(): void
    {
        $this->get('/')->assertInertia(fn ($page) => $page->where('visitors', 0));

        $this->postJson('/api/public/visits')->assertExactJson(['success' => true, 'total' => 1]);
        $this->postJson('/api/public/visits')->assertExactJson(['success' => true, 'total' => 1]);
        $this->withServerVariables(['REMOTE_ADDR' => '10.1.1.1'])->postJson('/api/public/visits')->assertJsonPath('total', 2);

        $this->travel(31)->minutes();
        $this->postJson('/api/public/visits')->assertJsonPath('total', 3);
    }

    public function test_the_site_has_no_sign_in(): void
    {
        $this->get('/login')->assertNotFound();
        $this->get('/dashboard')->assertNotFound();
    }
}
