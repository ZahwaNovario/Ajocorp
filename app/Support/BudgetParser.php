<?php

declare(strict_types=1);

namespace App\Support;

use App\Domain\Enums\InquiryStatus;

/**
 * Turns free-text admin values ("IDR 25M - 40M", "20-35 million IDR") into one
 * rupiah figure so the dashboard can add them up. The old parser stripped the
 * currency word and the "M"/"million" unit, so 9 inquiries showed as $20,340.
 */
final class BudgetParser
{
    /**
     * @return array{min: float, max: float}|null Rupiah amounts, null when no usable number is present.
     */
    public static function rangeRupiah(?string $raw): ?array
    {
        $text = strtolower(trim((string) $raw));
        if ($text === '' || ! preg_match_all('/\d+(?:[.,]\d+)?/', $text, $m)) {
            return null;
        }

        $multiplier = self::unitMultiplier($text, (string) end($m[0]));
        $values = array_values(array_filter(
            array_map(static fn (string $n): float => (float) str_replace(',', '.', $n) * $multiplier, $m[0]),
            static fn (float $v): bool => $v > 0
        ));
        if ($values === []) {
            return null;
        }

        return ['min' => min($values), 'max' => max($values)];
    }

    private static function unitMultiplier(string $text, string $lastNumber): float
    {
        if (preg_match('/\d\s*(miliar|billion|milyar|bn)\b|\b(miliar|billion|milyar)\b/', $text)) {
            return 1_000_000_000.0;
        }
        if (preg_match('/\d\s*(juta|million|jt|m)\b|\b(juta|million)\b/', $text)) {
            return 1_000_000.0;
        }
        if (preg_match('/\d\s*(ribu|k)\b/', $text)) {
            return 1_000.0;
        }

        // A range often states the unit once, after the last number: "2.5 - 4 million".
        $pos = strrpos($text, $lastNumber);
        $tail = $pos === false ? '' : substr($text, $pos + strlen($lastNumber));
        if (preg_match('/^\s*(b|bn|miliar)\b/', $tail)) {
            return 1_000_000_000.0;
        }
        if (preg_match('/^\s*(m|jt|juta|million)\b/', $tail)) {
            return 1_000_000.0;
        }
        if (preg_match('/^\s*(k|rb|ribu)\b/', $tail)) {
            return 1_000.0;
        }

        return 1.0;
    }

    public static function midpointRupiah(?string $raw): float
    {
        $range = self::rangeRupiah($raw);

        return $range === null ? 0.0 : ($range['min'] + $range['max']) / 2;
    }

    /**
     * Compact rupiah label for dashboard rows: IDR 25M - 40M.
     */
    public static function label(?string $raw): string
    {
        $range = self::rangeRupiah($raw);
        if ($range === null) {
            return trim((string) $raw);
        }

        $fmt = static function (float $v): string {
            if ($v >= 1_000_000_000) {
                return rtrim(rtrim(number_format($v / 1_000_000_000, 1, '.', ''), '0'), '.').'B';
            }
            if ($v >= 1_000_000) {
                return rtrim(rtrim(number_format($v / 1_000_000, 1, '.', ''), '0'), '.').'M';
            }
            if ($v >= 1_000) {
                return rtrim(rtrim(number_format($v / 1_000, 1, '.', ''), '0'), '.').'K';
            }

            return number_format($v, 0, '.', ',');
        };

        return $range['min'] === $range['max']
            ? 'IDR '.$fmt($range['min'])
            : 'IDR '.$fmt($range['min']).' - '.$fmt($range['max']);
    }

    /**
     * Monthly series for the last $months months: new vs handled inquiries.
     *
     * @return list<array{m: string, open: int, won: int}>
     */
    public static function monthlySeries(iterable $inquiries, int $months = 8): array
    {
        $rows = collect($inquiries)->map(static fn ($r): array => [
            'month' => $r->created_at?->format('Y-m'),
            'status' => (string) ($r->status ?? InquiryStatus::New->value),
        ])->all();

        return collect(range($months - 1, 0))->map(static function (int $i) use ($rows): array {
            $d = now()->subMonthsNoOverflow($i);
            $bucket = array_values(array_filter($rows, static fn (array $r): bool => $r['month'] === $d->format('Y-m')));
            $handled = array_filter($bucket, static fn (array $r): bool => $r['status'] !== InquiryStatus::New->value);

            return ['m' => $d->format('M'), 'open' => count($bucket) - count($handled), 'won' => count($handled)];
        })->all();
    }
}
