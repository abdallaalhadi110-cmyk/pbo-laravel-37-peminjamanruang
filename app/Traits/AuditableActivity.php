<?php

namespace App\Traits;

use DateTimeImmutable;

/**
 * Trait perilaku reusable untuk pembuatan kode unik dan entri jejak audit.
 * Pertemuan 10: Trait.
 */
trait AuditableActivity
{
    public static function generateScopedCode(string $prefix, int $sequence, ?DateTimeImmutable $date = null): string
    {
        $date ??= new DateTimeImmutable('now');

        return sprintf(
            '%s-%s-%03d',
            strtoupper(trim($prefix)),
            $date->format('Ymd'),
            max(1, $sequence)
        );
    }

    /**
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    protected function buildAuditEntry(string $action, string $description, array $context = []): array
    {
        return [
            'action' => $action,
            'description' => $description,
            'context' => $context,
            'logged_at' => (new DateTimeImmutable('now'))->format('Y-m-d H:i:s'),
        ];
    }
}
