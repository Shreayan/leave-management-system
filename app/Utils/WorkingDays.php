<?php

namespace App\Utils;

use Carbon\Carbon;

final class WorkingDays
{
    /**
     * Calculate the number of working days between two dates inclusive.
     *
     * @param Carbon $start
     * @param Carbon $end
     * @param array $weekendDays Array of integer days, defaulting to [0, 6] (Sunday, Saturday)
     * @return int
     */
    public static function calculate(Carbon $start, Carbon $end, array $weekendDays = [0, 6]): int
    {
        // Must never return a negative number
        if ($end->lessThan($start)) {
            return 0;
        }

        // Clone to avoid modifying the passed instances, and normalize to start of day
        $current = $start->copy()->startOfDay();
        $endDate = $end->copy()->startOfDay();

        $workingDays = 0;

        while ($current->lessThanOrEqualTo($endDate)) {
            // Carbon dayOfWeek returns 0 (Sunday) through 6 (Saturday)
            if (!in_array($current->dayOfWeek, $weekendDays, true)) {
                $workingDays++;
            }
            $current->addDay();
        }

        return $workingDays;
    }
}
