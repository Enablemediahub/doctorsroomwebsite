<?php

namespace App\Support;

use Carbon\CarbonInterface;

class Clinic
{
    public static function formatDate(CarbonInterface|string|null $date): string
    {
        if ($date === null) {
            return '';
        }

        if (is_string($date)) {
            $date = \Carbon\Carbon::parse($date);
        }

        return $date->format('d/m/Y');
    }

    public static function locale(): string
    {
        $locale = session('locale', 'en');

        return in_array($locale, ['en', 'pl'], true) ? $locale : 'en';
    }
}
