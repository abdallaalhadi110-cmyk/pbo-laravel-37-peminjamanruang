<?php

namespace App\Domain\Borrowing;

/**
 * Pelacak siklus hidup proses peminjaman terenkapsulasi.
 * Pertemuan 5: Encapsulation.
 */
class AuditSessionTracker
{
    private string $sessionId;
    private float $startedAtMicrotime;

    /** @var array<int, string> */
    private array $events = [];

    /** @var array<int, string> */
    private static array $completedSessions = [];

    public function __construct(string $context = 'borrowing_process')
    {
        $this->sessionId = uniqid($context . '_', true);
        $this->startedAtMicrotime = microtime(true);
        $this->events[] = "Session started [{$this->sessionId}]";
    }

    public function getSessionId(): string
    {
        return $this->sessionId;
    }

    /**
     * @return array<int, string>
     */
    public function getEvents(): array
    {
        return $this->events;
    }

    public function record(string $message): void
    {
        $this->events[] = $message;
    }

    /**
     * @return array<int, string>
     */
    public static function getCompletedSessions(): array
    {
        return self::$completedSessions;
    }

    public function __destruct()
    {
        $elapsedMs = round((microtime(true) - $this->startedAtMicrotime) * 1000, 2);
        $summary = sprintf('%s (%d events, %.2f ms)', $this->sessionId, count($this->events), $elapsedMs);
        self::$completedSessions[] = $summary;
        $this->events = [];
    }
}
