<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Utils\WorkingDays;
use Carbon\Carbon;

class WorkingDaysTest extends TestCase
{
    public function test_single_working_day_returns_one()
    {
        $start = Carbon::create(2023, 10, 2); // Monday
        $end = Carbon::create(2023, 10, 2);

        $this->assertSame(1, WorkingDays::calculate($start, $end));
    }

    public function test_single_weekend_day_returns_zero()
    {
        $start = Carbon::create(2023, 10, 1); // Sunday
        $end = Carbon::create(2023, 10, 1);

        $this->assertSame(0, WorkingDays::calculate($start, $end));
    }

    public function test_standard_week_returns_five()
    {
        $start = Carbon::create(2023, 10, 2); // Monday
        $end = Carbon::create(2023, 10, 6);   // Friday

        $this->assertSame(5, WorkingDays::calculate($start, $end));
    }

    public function test_range_spanning_two_weekends()
    {
        // Span from Friday to next Tuesday
        // Friday(Work), Saturday(Off), Sunday(Off), Monday(Work), Tuesday(Work)
        // Total 5 days, 3 working days.
        $start = Carbon::create(2023, 10, 6); // Friday
        $end = Carbon::create(2023, 10, 10);  // Tuesday

        $this->assertSame(3, WorkingDays::calculate($start, $end));
    }

    public function test_start_equals_end_on_working_day()
    {
        $start = Carbon::create(2023, 10, 4); // Wednesday
        $end = clone $start;

        $this->assertSame(1, WorkingDays::calculate($start, $end));
    }

    public function test_start_equals_end_on_weekend()
    {
        $start = Carbon::create(2023, 10, 7); // Saturday
        $end = clone $start;

        $this->assertSame(0, WorkingDays::calculate($start, $end));
    }

    public function test_range_of_only_weekend_days_returns_zero()
    {
        $start = Carbon::create(2023, 10, 7); // Saturday
        $end = Carbon::create(2023, 10, 8);   // Sunday

        $this->assertSame(0, WorkingDays::calculate($start, $end));
    }

    public function test_custom_weekend_configuration_returns_correct_count()
    {
        // Custom Middle-Eastern work week where weekend is Friday (5) and Saturday (6)
        $weekendDays = [5, 6];

        // From Thursday to Sunday
        // Thursday(Work), Friday(Off), Saturday(Off), Sunday(Work)
        // Total 4 days, 2 working days.
        $start = Carbon::create(2023, 10, 5); // Thursday
        $end = Carbon::create(2023, 10, 8);   // Sunday

        $this->assertSame(2, WorkingDays::calculate($start, $end, $weekendDays));
    }

    public function test_end_before_start_returns_zero()
    {
        $start = Carbon::create(2023, 10, 5);
        $end = Carbon::create(2023, 10, 4);

        $this->assertSame(0, WorkingDays::calculate($start, $end));
    }
}
