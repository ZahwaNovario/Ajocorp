<?php

namespace Tests\Unit\Domain;

use App\Domain\Exceptions\InvalidValueException;
use App\Domain\ValueObjects\Slug;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SlugTest extends TestCase
{
    public function test_normalizes_valid_slug_to_lowercase(): void
    {
        $slug = Slug::fromString('  Custom-Web-App  ');

        $this->assertSame('custom-web-app', $slug->value);
        $this->assertTrue(Slug::isValid('custom-web-app'));
    }

    #[DataProvider('invalidSlugProvider')]
    public function test_rejects_malformed_or_traversal_slugs(string $candidate): void
    {
        $this->assertFalse(Slug::isValid($candidate));

        $this->expectException(InvalidValueException::class);
        Slug::fromString($candidate);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function invalidSlugProvider(): array
    {
        return [
            'empty' => [''],
            'path traversal' => ['../admin'],
            'slash inside' => ['web/app'],
            'double hyphen' => ['web--app'],
            'leading hyphen' => ['-web'],
            'trailing hyphen' => ['web-'],
            'spaces' => ['web app'],
            'symbols' => ['web_app!'],
        ];
    }
}
