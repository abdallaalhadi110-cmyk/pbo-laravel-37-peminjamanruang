<?php

namespace App\Domain\Borrowing;

/**
 * Representasi objek kebijakan dan aturan peminjaman fasilitas kampus.
 * Pertemuan 1-2: Class & Object.
 */
class BorrowingPolicy
{
    public int $minAdvanceHours = 24;
    public int $maxAdvanceDays = 60;
    public int $campusOpenHour = 7;
    public int $campusCloseHour = 21;
}
