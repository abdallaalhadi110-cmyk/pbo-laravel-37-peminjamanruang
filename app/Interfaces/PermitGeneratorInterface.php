<?php

namespace App\Interfaces;

/**
 * Kontrak pembuatan nomor surat izin peminjaman dan payload verifikasi QR.
 * Pertemuan 9: Interface.
 */
interface PermitGeneratorInterface
{
    public function generatePermitNumber(int $sequenceNumber, ?int $year = null): string;

    public function buildVerificationToken(): string;
}
