<?php

namespace App\Services\Permit;

use App\Interfaces\PermitGeneratorInterface;
use App\Models\Borrowing;
use App\Models\PermitLetter;
use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Str;

/**
 * Service penerbitan Surat Izin Peminjaman Resmi beserta checklist fasilitas & QR verifikasi SVG.
 * Pertemuan 9 & 13: Interface Implementation & Service Layer.
 */
class PermitLetterGenerator implements PermitGeneratorInterface
{
    public function generatePermitNumber(int $sequenceNumber, ?int $year = null): string
    {
        $year ??= (int) date('Y');

        return sprintf('SI/KAMPUS/%d/%03d', $year, max(1, $sequenceNumber));
    }

    public function buildVerificationToken(): string
    {
        return hash('sha256', Str::uuid()->toString() . '|' . microtime(true));
    }

    public function issueForBorrowing(Borrowing $borrowing, User $issuer, ?string $specialNotes = null): PermitLetter
    {
        if ($borrowing->permitLetter()->exists()) {
            return $borrowing->permitLetter;
        }

        $borrowing->loadMissing('facility.building');
        $domainFacility = $borrowing->facility->toDomainObject();

        $nextSequence = (int) (PermitLetter::max('id') ?? 0) + 1;
        $permitNumber = $this->generatePermitNumber($nextSequence);

        return PermitLetter::create([
            'borrowing_id' => $borrowing->id,
            'permit_number' => $permitNumber,
            'issued_by' => $issuer->id,
            'issued_at' => now(),
            'verification_token' => $this->buildVerificationToken(),
            'special_notes' => $specialNotes ?: 'Harap menjaga ketertiban, kebersihan ruangan, dan mematuhi buffer persiapan yang tercantum.',
            'equipment_checklist' => $domainFacility->getDefaultChecklist(),
        ]);
    }

    public function renderQrSvg(string $verificationUrl, int $size = 136): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 1),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        return $writer->writeString($verificationUrl);
    }
}
