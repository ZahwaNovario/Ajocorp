<?php

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

class CleanArchitectureTest extends TestCase
{
    public function test_domain_layer_is_pure_php_without_framework_or_infrastructure_dependencies(): void
    {
        $forbidden = [
            'use Illuminate\\',
            'use App\\Models\\',
            'use App\\Http\\',
            'use App\\Filament\\',
            'use App\\Infrastructure\\',
        ];

        $violations = $this->scanDirectoryForForbiddenImports(app_path('Domain'), $forbidden);

        $this->assertSame([], $violations, "Domain layer violated Clean Architecture:\n".implode("\n", $violations));
    }

    public function test_application_layer_does_not_depend_on_http_filament_or_concrete_infrastructure(): void
    {
        $forbidden = [
            'use App\\Http\\',
            'use App\\Filament\\',
            'use App\\Infrastructure\\',
        ];

        $violations = $this->scanDirectoryForForbiddenImports(app_path('Application'), $forbidden);

        $this->assertSame([], $violations, "Application layer violated Clean Architecture:\n".implode("\n", $violations));
    }

    public function test_controllers_do_not_query_eloquent_models_directly(): void
    {
        $violations = [];

        foreach (glob(app_path('Http/Controllers/*.php')) ?: [] as $file) {
            $contents = file_get_contents($file) ?: '';

            if (preg_match('/::query\s*\(/', $contents) === 1) {
                $violations[] = basename($file).' queries Eloquent directly instead of delegating to an Application Handler.';
            }
        }

        $this->assertSame([], $violations, implode("\n", $violations));
    }

    public function test_no_unparameterized_raw_sql_string_concatenation_exists_in_app(): void
    {
        $violations = [];
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(app_path()));

        foreach ($iterator as $file) {
            if (! $file instanceof \SplFileInfo || $file->getExtension() !== 'php') {
                continue;
            }

            $contents = file_get_contents($file->getPathname()) ?: '';

            if (preg_match('/\b(DB::raw|whereRaw|orderByRaw|selectRaw|havingRaw)\s*\([^)]*(?:\$|"\s*\.)/s', $contents) === 1) {
                $violations[] = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname());
            }
        }

        $this->assertSame([], $violations, "Potential unparameterized raw SQL found:\n".implode("\n", $violations));
    }

    public function test_no_usable_hardcoded_credentials_exist_in_source_or_tests(): void
    {
        $patterns = [
            '/0x4[A-Za-z0-9_-]{20,}/',
            '/sk_live_[A-Za-z0-9]{16,}/',
            '/AKIA[0-9A-Z]{16}/',
            '/-----BEGIN (?:RSA |EC |)PRIVATE KEY-----/',
        ];

        $violations = [];
        $directories = [app_path(), resource_path(), base_path('tests')];

        foreach ($directories as $dir) {
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir));

            foreach ($iterator as $file) {
                if (! $file instanceof \SplFileInfo || ! in_array($file->getExtension(), ['php', 'blade.php', 'js', 'mjs'], true)) {
                    continue;
                }

                if ($file->getFilename() === 'CleanArchitectureTest.php') {
                    continue;
                }

                $contents = file_get_contents($file->getPathname()) ?: '';

                foreach ($patterns as $pattern) {
                    if (preg_match($pattern, $contents) === 1) {
                        $violations[] = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname())." matched {$pattern}";
                    }
                }
            }
        }

        $this->assertSame([], $violations, "Hardcoded credential pattern detected:\n".implode("\n", $violations));
    }

    /**
     * @param  list<string>  $forbidden
     * @return list<string>
     */
    private function scanDirectoryForForbiddenImports(string $directory, array $forbidden): array
    {
        $violations = [];
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory));

        foreach ($iterator as $file) {
            if (! $file instanceof \SplFileInfo || $file->getExtension() !== 'php') {
                continue;
            }

            $contents = file_get_contents($file->getPathname()) ?: '';
            $relative = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file->getPathname());

            foreach ($forbidden as $needle) {
                if (str_contains($contents, $needle)) {
                    $violations[] = "{$relative} contains forbidden dependency [{$needle}]";
                }
            }
        }

        return $violations;
    }
}
