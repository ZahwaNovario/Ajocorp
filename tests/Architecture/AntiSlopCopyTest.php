<?php

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

class AntiSlopCopyTest extends TestCase
{
    public function test_views_and_seeders_contain_zero_banned_ai_slop_buzzwords(): void
    {
        $banned = [
            'delve', 'foster', 'leverage', 'utilize', 'facilitate', 'empower',
            'streamline', 'robust', 'cutting-edge', 'paradigm shift', 'game changer',
            'tapestry', 'realm', 'beacon', 'multifaceted', 'meticulous', 'intricate',
            'paramount', 'transformative', 'elevate', 'embark', 'supercharge',
            'harness', 'ever-evolving', 'synergy', 'seamless',
        ];

        $violations = [];

        foreach ([resource_path('views'), database_path('seeders')] as $dir) {
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir));

            foreach ($iterator as $file) {
                if (! $file instanceof \SplFileInfo) {
                    continue;
                }

                if (! str_ends_with($file->getFilename(), '.php')) {
                    continue;
                }

                $contents = file_get_contents($file->getPathname()) ?: '';
                $relative = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname());

                foreach ($banned as $word) {
                    if (preg_match('/\b'.preg_quote($word, '/').'\b/i', $contents) === 1) {
                        $violations[] = "{$relative} contains banned AI buzzword [{$word}]";
                    }
                }
            }
        }

        $this->assertSame([], $violations, "Anti-slop copy gate failed:\n".implode("\n", $violations));
    }

    public function test_public_blade_views_and_seeders_avoid_em_dash_crutches_and_italic_display_headings(): void
    {
        $violations = [];

        foreach ([resource_path('views/pages'), resource_path('views/components'), database_path('seeders')] as $dir) {
            if (! is_dir($dir)) {
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir));

            foreach ($iterator as $file) {
                if (! $file instanceof \SplFileInfo || ! str_ends_with($file->getFilename(), '.php')) {
                    continue;
                }

                $contents = file_get_contents($file->getPathname()) ?: '';
                $relative = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname());

                if (str_contains($contents, '—')) {
                    $violations[] = "{$relative} contains em-dash crutch";
                }

                if (preg_match('/<h[12][^>]*class="[^"]*\bitalic\b/', $contents) === 1) {
                    $violations[] = "{$relative} uses italic display heading";
                }
            }
        }

        $this->assertSame([], $violations, "Editorial discipline gate failed:\n".implode("\n", $violations));
    }

    public function test_views_enforce_strict_csp_without_inline_event_handlers(): void
    {
        $violations = [];

        foreach (['pages', 'components', 'layouts'] as $subdir) {
            $dir = resource_path("views/{$subdir}");

            if (! is_dir($dir)) {
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir));

            foreach ($iterator as $file) {
                if (! $file instanceof \SplFileInfo || ! str_ends_with($file->getFilename(), '.php')) {
                    continue;
                }

                $contents = file_get_contents($file->getPathname()) ?: '';
                $relative = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname());

                if (preg_match('/\bon(click|change|submit|mouseover|keydown)\s*=/i', $contents) === 1) {
                    $violations[] = "{$relative} contains inline DOM event handler violating strict CSP";
                }
            }
        }

        $this->assertSame([], $violations, implode("\n", $violations));
    }

    public function test_no_blade_view_or_script_loads_third_party_cdns(): void
    {
        $violations = [];
        $needles = ['cdnjs.cloudflare.com', 'unpkg.com', 'cdn.jsdelivr.net', 'fonts.googleapis.com', 'fonts.bunny.net'];
        $directories = [resource_path('views'), resource_path('js')];

        foreach ($directories as $dir) {
            if (! is_dir($dir)) {
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir));

            foreach ($iterator as $file) {
                if (! $file instanceof \SplFileInfo || ! in_array($file->getExtension(), ['php', 'js'], true)) {
                    continue;
                }

                $contents = file_get_contents($file->getPathname()) ?: '';

                foreach ($needles as $needle) {
                    if (str_contains($contents, $needle)) {
                        $violations[] = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname())." references {$needle}";
                    }
                }
            }
        }

        $this->assertSame([], $violations, "External CDN reference found:\n".implode("\n", $violations));
    }
}
