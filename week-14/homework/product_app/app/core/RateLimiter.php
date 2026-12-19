<?php
declare(strict_types=1);

namespace App\Core;

class RateLimiter
{
    private const MAX_ATTEMPTS = 5;
    private const WINDOW_SECONDS = 900; // 15 minutes
    private string $storageDir;

    public function __construct()
    {
        $this->storageDir = __DIR__ . '/../../storage/ratelimit/';
        if (!is_dir($this->storageDir)) {
            @mkdir($this->storageDir, 0755, true);
        }
    }

    public function getClientIp(): string
    {
        return (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    }

    public function isBlocked(string $ip): bool
    {
        $attempts = $this->pruneAttempts($this->loadAttempts($ip));
        return count($attempts) >= self::MAX_ATTEMPTS;
    }

    public function remainingMinutes(string $ip): int
    {
        $attempts = $this->pruneAttempts($this->loadAttempts($ip));
        if (empty($attempts)) {
            return 0;
        }
        $oldest = min($attempts);
        $remainingSec = ($oldest + self::WINDOW_SECONDS) - time();
        return max(1, (int) ceil($remainingSec / 60));
    }

    public function recordFailure(string $ip): void
    {
        $attempts = $this->pruneAttempts($this->loadAttempts($ip));
        $attempts[] = time();
        $this->saveAttempts($ip, $attempts);
    }

    public function reset(string $ip): void
    {
        $file = $this->getFilePath($ip);
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private function getFilePath(string $ip): string
    {
        return $this->storageDir . hash('sha256', $ip) . '.json';
    }

    /**
     * @return array<int, int>
     */
    private function loadAttempts(string $ip): array
    {
        $file = $this->getFilePath($ip);
        if (!is_file($file)) {
            return [];
        }
        $raw = @file_get_contents($file);
        if (!is_string($raw) || $raw === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? array_map('intval', $decoded) : [];
    }

    /**
     * @param array<int, int> $attempts
     * @return array<int, int>
     */
    private function pruneAttempts(array $attempts): array
    {
        $cutoff = time() - self::WINDOW_SECONDS;
        return array_values(array_filter($attempts, static fn(int $t): bool => $t >= $cutoff));
    }

    /**
     * @param array<int, int> $attempts
     */
    private function saveAttempts(string $ip, array $attempts): void
    {
        @file_put_contents($this->getFilePath($ip), json_encode($attempts), LOCK_EX);
    }
}
