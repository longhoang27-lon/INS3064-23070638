<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Secured Product Management - login rate limiting
 *             Max 5 failed logins per IP address in 15 minutes.
 *             Each IP has one JSON file in storage/ratelimit/ with the times
 *             of its failed attempts, e.g. {"attempts":[1766220000,1766220012]}.
 */

namespace App\Core;

class RateLimiter
{
    public const MAX_ATTEMPTS = 5;
    public const WINDOW       = 15 * 60; // 15 minutes in seconds

    private const DIR = __DIR__ . '/../../storage/ratelimit/';

    public function __construct(private string $ip)
    {
    }

    /**
     * True when this IP already has 5 failures in the last 15 minutes.
     */
    public function tooManyAttempts(): bool
    {
        return count($this->attempts()) >= self::MAX_ATTEMPTS;
    }

    /**
     * Minutes until the oldest failure leaves the window (rounded up).
     */
    public function minutesLeft(): int
    {
        $attempts = $this->attempts();
        if ($attempts === []) {
            return 0;
        }
        $seconds = min($attempts) + self::WINDOW - time();
        return max(1, (int) ceil($seconds / 60));
    }

    /**
     * How many tries are left before the lockout.
     */
    public function remaining(): int
    {
        return max(0, self::MAX_ATTEMPTS - count($this->attempts()));
    }

    /**
     * Record one failed login.
     */
    public function hit(): void
    {
        $attempts   = $this->attempts();
        $attempts[] = time();
        $this->save($attempts);
    }

    /**
     * Successful login: the counter goes back to zero.
     */
    public function clear(): void
    {
        if (is_file($this->file())) {
            unlink($this->file());
        }
    }

    // ---------- private helpers ----------

    /**
     * Failed attempts inside the window. Old entries are dropped here,
     * so the file never keeps growing.
     */
    private function attempts(): array
    {
        if (!is_file($this->file())) {
            return [];
        }
        $data     = json_decode((string) file_get_contents($this->file()), true);
        $attempts = is_array($data['attempts'] ?? null) ? $data['attempts'] : [];
        $since    = time() - self::WINDOW;

        return array_values(array_filter($attempts, fn($t) => is_int($t) && $t > $since));
    }

    private function save(array $attempts): void
    {
        if (!is_dir(self::DIR)) {
            mkdir(self::DIR, 0775, true);
        }
        // LOCK_EX: two requests at the same time cannot mix up the file
        file_put_contents($this->file(), json_encode(['attempts' => $attempts]), LOCK_EX);
    }

    /**
     * The file name is a hash of the IP: safe characters only, no path tricks.
     */
    private function file(): string
    {
        return self::DIR . hash('sha256', $this->ip) . '.json';
    }
}
