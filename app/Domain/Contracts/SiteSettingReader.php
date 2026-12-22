<?php

namespace App\Domain\Contracts;

interface SiteSettingReader
{
    /**
     * @return array<string, string>
     */
    public function allMap(): array;

    public function get(string $key, ?string $default = null): ?string;

    /**
     * @return array<string, string>
     */
    public function group(string $group): array;

    public function flushCache(): void;
}
