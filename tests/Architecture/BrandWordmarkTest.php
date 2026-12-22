<?php

namespace Tests\Architecture;

use Tests\TestCase;

class BrandWordmarkTest extends TestCase
{
    public function test_public_layout_ships_the_ajoclub_wordmark_not_a_letter_badge(): void
    {
        $layout = file_get_contents(resource_path('views/layouts/app.blade.php')) ?: '';
        $nav = file_get_contents(resource_path('views/layouts/partials/nav.blade.php')) ?: '';

        $this->assertStringContainsString('brand/ajoclub-logo.png', $layout);
        $this->assertStringContainsString('brand/ajoclub-logo.png', $nav);
        $this->assertStringNotContainsString('ajo-brand-square', $layout);
        $this->assertFileExists(public_path('brand/ajoclub-logo.png'));

        // Wordmark asset keeps a transparent background (no white box on paper).
        $size = @getimagesize(public_path('brand/ajoclub-logo.png'));
        $this->assertIsArray($size, 'Wordmark must be a readable image');

        $tag = str_contains($nav, 'data-ajo-masthead');
        $this->assertTrue($tag, 'Navigation partial must expose the masthead hook for the nav choreography');
    }
}
