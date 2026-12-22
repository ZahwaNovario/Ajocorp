<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\BudgetParser;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class BudgetParserSeriesTest extends TestCase
{
    public function test_monthly_series_buckets_new_and_handled_inquiries_by_creation_month(): void
    {
        $make = static fn (string $status, string $date): object => (object) [
            'status' => $status,
            'created_at' => Carbon::parse($date),
        ];

        $now = Carbon::now();

        $series = BudgetParser::monthlySeries([
            $make('new', $now->copy()->format('Y-m-02')),
            $make('reviewed', $now->copy()->format('Y-m-03')),
            $make('new', $now->copy()->subMonthNoOverflow()->format('Y-m-05')),
        ], 4);

        $this->assertCount(4, $series);
        $this->assertSame($now->format('M'), $series[3]['m']);
        $this->assertSame(1, $series[3]['open']);
        $this->assertSame(1, $series[3]['won']);
        $this->assertSame(1, $series[2]['open']);
        $this->assertSame(0, $series[2]['won']);
        $this->assertSame(0, $series[0]['open'] + $series[0]['won']);
    }
}
