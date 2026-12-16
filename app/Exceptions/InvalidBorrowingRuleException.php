<?php

namespace App\Exceptions;

/**
 * Custom Exception untuk pelanggaran aturan operasional khusus jenis ruang atau kebijakan kampus.
 * Pertemuan 11: Exception Handling.
 */
class InvalidBorrowingRuleException extends BorrowingDomainException
{
    public function getErrorCategory(): string
    {
        return 'Pelanggaran Aturan Operasional';
    }
}
