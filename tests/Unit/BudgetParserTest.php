<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\BudgetParser;
use PHPUnit\Framework\TestCase;

class BudgetParserTest extends TestCase
{
    public function test_it_reads_rupiah_ranges_in_mixed_admin_formats(): void
    {
        $this->assertSame(['min' => 25_000_000.0, 'max' => 40_000_000.0], BudgetParser::rangeRupiah('IDR 25M - 40M'));
        $this->assertSame(['min' => 20_000_000.0, 'max' => 35_000_000.0], BudgetParser::rangeRupiah('20-35 million IDR'));
        $this->assertSame(['min' => 15_000_000.0, 'max' => 25_000_000.0], BudgetParser::rangeRupiah('15-25 juta'));
        $this->assertSame(['min' => 1_500_000_000.0, 'max' => 2_000_000_000.0], BudgetParser::rangeRupiah('1.5 - 2 billion'));
        $this->assertSame(['min' => 2_500_000.0, 'max' => 4_000_000.0], BudgetParser::rangeRupiah('2.5 - 4 million'));
        $this->assertSame(['min' => 500_000.0, 'max' => 500_000.0], BudgetParser::rangeRupiah('500k'));
        $this->assertNull(BudgetParser::rangeRupiah('flexible'));
        $this->assertNull(BudgetParser::rangeRupiah(''));
    }

    public function test_it_computes_a_midpoint_and_compact_label(): void
    {
        $this->assertSame(32_500_000.0, BudgetParser::midpointRupiah('IDR 25M - 40M'));
        $this->assertSame(27_500_000.0, BudgetParser::midpointRupiah('20-35 million IDR'));
        $this->assertSame(0.0, BudgetParser::midpointRupiah(null));
        $this->assertSame('IDR 20M - 35M', BudgetParser::label('20-35 million IDR'));
        $this->assertSame('IDR 25M - 40M', BudgetParser::label('IDR 25M - 40M'));
        $this->assertSame('flexible', BudgetParser::label('flexible'));
    }
}
