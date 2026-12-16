<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

/**
 * Base Custom Exception untuk seluruh pelanggaran aturan bisnis peminjaman fasilitas.
 * Pertemuan 11: Exception Handling.
 */
abstract class BorrowingDomainException extends RuntimeException
{
    /** @var array<string, mixed> */
    protected array $context = [];

    /**
     * @param  array<string, mixed>  $context
     */
    public function __construct(
        string $message,
        array $context = [],
        int $code = 422,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
        $this->context = $context;
    }

    /**
     * @return array<string, mixed>
     */
    public function getContext(): array
    {
        return $this->context;
    }

    public function getErrorCategory(): string
    {
        return 'Aturan Bisnis Peminjaman';
    }
}
