<?php

namespace Tests\Unit\Domain;

use App\Domain\Exceptions\InvalidValueException;
use App\Domain\ValueObjects\SortOrder;
use App\Domain\ValueObjects\WhatsAppNumber;
use PHPUnit\Framework\TestCase;

class WhatsAppNumberAndSortOrderTest extends TestCase
{
    public function test_normalizes_local_leading_zero_into_international_whatsapp_chat_url(): void
    {
        $number = WhatsAppNumber::tryFrom('0867-1241-8418');

        $this->assertNotNull($number);
        $this->assertSame('6286712418418', $number->digits);
        $this->assertSame('https://wa.me/6286712418418', $number->toChatUrl());
    }

    public function test_returns_null_for_blank_whatsapp_input_and_rejects_invalid_digit_lengths(): void
    {
        $this->assertNull(WhatsAppNumber::tryFrom(null));
        $this->assertNull(WhatsAppNumber::tryFrom('   '));

        $this->expectException(InvalidValueException::class);
        WhatsAppNumber::tryFrom('12345');
    }

    public function test_sort_order_enforces_non_negative_bounded_range(): void
    {
        $zero = SortOrder::fromInt(0);
        $max = SortOrder::fromInt(9999);

        $this->assertTrue($zero->equals(SortOrder::fromInt(0)));
        $this->assertSame(9999, $max->value);

        $this->expectException(InvalidValueException::class);
        SortOrder::fromInt(-1);
    }

    public function test_sort_order_rejects_values_above_upper_bound(): void
    {
        $this->expectException(InvalidValueException::class);
        SortOrder::fromInt(10000);
    }
}
