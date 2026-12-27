<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

/**
 * Counts visitors per day, month and year in a small JSON file. Only totals
 * are stored, never an IP address or anything else about a visitor.
 */
class Visitors
{
    private const FORMATS = ['day' => 'Y-m-d', 'month' => 'Y-m', 'year' => 'Y'];

    /**
     * Count a visitor once in each period they have not been seen in yet.
     */
    public static function record(?CarbonInterface $lastSeen): void
    {
        $file = @fopen(self::path(), 'c+');
        if (! $file) {
            report('The visitor count could not be saved: '.self::path().' is not writable.');

            return;
        }

        flock($file, LOCK_EX);
        $totals = json_decode(stream_get_contents($file), true) ?: [];

        foreach (self::FORMATS as $period => $format) {
            $key = Date::now()->format($format);
            if ($lastSeen?->format($format) !== $key) {
                $totals[$period][$key] = ($totals[$period][$key] ?? 0) + 1;
            }
        }

        rewind($file);
        ftruncate($file, 0);
        fwrite($file, json_encode($totals, JSON_PRETTY_PRINT));
        fflush($file);
        flock($file, LOCK_UN);
        fclose($file);
    }

    /**
     * @return array{day: int, month: int, year: int}
     */
    public static function current(): array
    {
        $totals = [];
        if (is_file(self::path()) && $file = @fopen(self::path(), 'r')) {
            flock($file, LOCK_SH);
            $totals = json_decode(stream_get_contents($file), true) ?: [];
            fclose($file);
        }

        $current = [];
        foreach (self::FORMATS as $period => $format) {
            $current[$period] = $totals[$period][Date::now()->format($format)] ?? 0;
        }

        return $current;
    }

    private static function path(): string
    {
        return config('aussietobali.visitors_file');
    }
}
