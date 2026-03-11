<?php

namespace App\Services;

use Carbon\Carbon;

class DateTimeService
{
    public function currentDate(): string
    {
        return Carbon::now()->toDateString(); // Format: YYYY-MM-DD
    }
    public function currentDateTime(): string
    {
        return Carbon::now()->toDateTimeString(); // Format: YYYY-MM-DD HH:MM:SS
    }
    public function customFormat(string $format = 'Y-m-d H:i:s'): string
    {
        return Carbon::now()->format($format);
    }
}
