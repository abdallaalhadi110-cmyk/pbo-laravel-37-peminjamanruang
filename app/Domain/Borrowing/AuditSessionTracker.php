<?php

namespace App\Domain\Borrowing;

/**
 * Pelacak siklus hidup proses peminjaman (demonstrasi Constructor & Destructor).
 * Pertemuan 4: Constructor & Destructor.
 */
class AuditSessionTracker
{
    public string $sessionId;
    public float $startedAtMicrotime;

    /** @var array<int, string> */
    public array $events = [];

    /** @var array<int, string> */
    public static array $completedSessions = [];

    public function __construct(string $context = 'borrowing_process')
    {
        $this->sessionId = uniqid($context . '_', true);
        $this->startedAtMicrotime = microtime(true);
        $this->events[] = "Session started [{$this->sessionId}]";
    }

    public function record(string $message): void
    {
        $this->events[] = $message;
    }

    public function __destruct()
    {
        $elapsedMs = round((microtime(true) - $this->startedAtMicrotime) * 1000, 2);
        $summary = sprintf('%s (%d events, %.2f ms)', $this->sessionId, count($this->events), $elapsedMs);
        self::$completedSessions[] = $summary;
        $this->events = [];
    }
}
