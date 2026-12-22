<?php

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\UnsafeExternalUrlException;

final readonly class SafeUrl
{
    private const BLOCKED_HOSTS = [
        'localhost',
        'localhost.localdomain',
        'ip6-localhost',
        'ip6-loopback',
        'metadata.google.internal',
    ];

    private const BLOCKED_SUFFIXES = [
        '.localhost',
        '.local',
        '.localdomain',
        '.internal',
        '.home.arpa',
    ];

    private function __construct(
        public string $value,
        public string $scheme,
        public string $host,
    ) {}

    public static function fromString(string $raw): self
    {
        $trimmed = trim($raw);
        $parts = parse_url($trimmed);

        if (! is_array($parts)) {
            throw new UnsafeExternalUrlException('URL could not be parsed.');
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new UnsafeExternalUrlException('Only http and https URL schemes are allowed.');
        }

        if (isset($parts['user']) || isset($parts['pass'])) {
            throw new UnsafeExternalUrlException('Embedded URL credentials are not permitted.');
        }

        $rawHost = strtolower(trim((string) ($parts['host'] ?? ''), '[]'));

        if ($rawHost === '' || str_contains($rawHost, "\0") || preg_match('/\s/', $rawHost) === 1) {
            throw new UnsafeExternalUrlException('URL must contain a valid host.');
        }

        return new self($trimmed, $scheme, $rawHost);
    }

    public static function tryFrom(?string $raw): ?self
    {
        if (! is_string($raw) || trim($raw) === '') {
            return null;
        }

        try {
            return self::fromString($raw);
        } catch (UnsafeExternalUrlException) {
            return null;
        }
    }

    /**
     * Validate scheme, host, and IP reachability before issuing any server-side HTTP request.
     * Rejects localhost, loopback, private, link-local, CGNAT, and reserved targets.
     *
     * @param  (callable(string): list<string>)|null  $hostResolver
     */
    public function assertSafeExternalEndpoint(?callable $hostResolver = null): self
    {
        if (in_array($this->host, self::BLOCKED_HOSTS, true)) {
            throw new UnsafeExternalUrlException('Requests to local hostnames are not permitted.');
        }

        foreach (self::BLOCKED_SUFFIXES as $suffix) {
            if (str_ends_with($this->host, $suffix)) {
                throw new UnsafeExternalUrlException('Requests to internal network suffixes are not permitted.');
            }
        }

        $literalHost = $this->normalizeIpLiteral($this->host);

        if ($literalHost !== null) {
            if (! self::isPublicIp($literalHost)) {
                throw new UnsafeExternalUrlException('Requests to private, loopback, or reserved IP addresses are not permitted.');
            }

            return $this;
        }

        $ips = $hostResolver !== null
            ? $hostResolver($this->host)
            : self::defaultResolveHost($this->host);

        if ($ips === []) {
            throw new UnsafeExternalUrlException('Target host could not be resolved to a public IP address.');
        }

        foreach ($ips as $ip) {
            $normalized = $this->normalizeIpLiteral($ip);

            if ($normalized === null || ! self::isPublicIp($normalized)) {
                throw new UnsafeExternalUrlException('Target host resolved to a non-public IP address.');
            }
        }

        return $this;
    }

    public static function isPublicIp(string $ip): bool
    {
        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return false;
        }

        if (str_contains($ip, ':')) {
            $packed = inet_pton($ip);

            if ($packed === false || strlen($packed) !== 16) {
                return false;
            }

            // Reject IPv4-mapped IPv6 addresses if embedded IPv4 is non-public.
            $v4Prefix = "\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\xff\xff";

            if (str_starts_with($packed, $v4Prefix)) {
                $ipv4 = inet_ntop(substr($packed, 12, 4));

                return is_string($ipv4) && self::isPublicIp($ipv4);
            }

            // Reject unspecified (::), loopback (::1), unique local (fc00::/7), link-local (fe80::/10), multicast (ff00::/8), documentation (2001:db8::/32).
            $firstByte = ord($packed[0]);
            $secondByte = ord($packed[1]);

            if ($packed === str_repeat("\x00", 15)."\x01" || $packed === str_repeat("\x00", 16)) {
                return false;
            }

            if (($firstByte & 0xFE) === 0xFC) {
                return false;
            }

            if ($firstByte === 0xFE && ($secondByte & 0xC0) === 0x80) {
                return false;
            }

            if ($firstByte === 0xFF) {
                return false;
            }

            if ($firstByte === 0x20 && $secondByte === 0x01 && ord($packed[2]) === 0x0D && ord($packed[3]) === 0xB8) {
                return false;
            }

            return true;
        }

        $long = ip2long($ip);

        if ($long === false) {
            return false;
        }

        $unsigned = sprintf('%u', $long);

        // Reject CGNAT 100.64.0.0/10 and 0.0.0.0/8 in addition to PHP's private/reserved flags.
        if ((int) ($long >> 24) === 0) {
            return false;
        }

        if (((int) ($long >> 24) === 100) && (((int) ($long >> 16) & 0xFF) >= 64 && ((int) ($long >> 16) & 0xFF) <= 127)) {
            return false;
        }

        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) !== false && $unsigned !== '0';
    }

    private function normalizeIpLiteral(string $host): ?string
    {
        $candidate = trim($host, '[]');

        if (filter_var($candidate, FILTER_VALIDATE_IP) !== false) {
            return $candidate;
        }

        // Catch shorthand (127.1), octal (0177.0.0.1), hex (0x7f000001), and decimal IPv4 literals.
        if (preg_match('/^(?:0x[0-9a-f]+|[0-9]+)(?:\.(?:0x[0-9a-f]+|[0-9]+)){0,3}$/i', $candidate) === 1) {
            $long = ip2long($candidate);

            if ($long !== false) {
                return long2ip($long) ?: null;
            }

            // Reject malformed numeric-only hosts rather than passing them to DNS.
            return '0.0.0.0';
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private static function defaultResolveHost(string $host): array
    {
        $ips = [];

        $ipv4Records = @gethostbynamel($host);

        if (is_array($ipv4Records)) {
            $ips = array_merge($ips, $ipv4Records);
        }

        $aaaaRecords = @dns_get_record($host, DNS_AAAA);

        if (is_array($aaaaRecords)) {
            foreach ($aaaaRecords as $record) {
                if (isset($record['ipv6']) && is_string($record['ipv6'])) {
                    $ips[] = $record['ipv6'];
                }
            }
        }

        return array_values(array_unique($ips));
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
