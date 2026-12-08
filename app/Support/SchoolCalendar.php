<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use DateTimeInterface;

final class SchoolCalendar
{
    public const TIMEZONE = 'Asia/Jakarta';

    public static function academicYear(?DateTimeInterface $date = null): string
    {
        $year = $date === null
            ? CarbonImmutable::now(self::TIMEZONE)->year
            : CarbonImmutable::instance($date)->setTimezone(self::TIMEZONE)->year;

        return $year.'/'.($year + 1);
    }
}
