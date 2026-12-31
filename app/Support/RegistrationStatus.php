<?php

namespace App\Support;

use App\Models\Peserta;
use Illuminate\Support\Carbon;

/** Batas pendaftaran (tanggal tutup dan kuota), diatur di config/event.php. */
final class RegistrationStatus
{
    /** null = masih dibuka. Selain itu: alasan kenapa ditutup. */
    public static function closedReason(): ?string
    {
        $deadline = config('event.pendaftaran.batas');

        if ($deadline && now()->greaterThan(Carbon::parse($deadline))) {
            return __('Pendaftaran sudah ditutup.');
        }

        if (self::remaining() === 0) {
            return __('Kuota peserta sudah penuh.');
        }

        return null;
    }

    /** Sisa kuota. null = tanpa batas. */
    public static function remaining(): ?int
    {
        $quota = (int) config('event.pendaftaran.kuota');

        return $quota > 0 ? max(0, $quota - Peserta::count()) : null;
    }

    public static function deadlineText(): ?string
    {
        $deadline = config('event.pendaftaran.batas');

        return $deadline ? Carbon::parse($deadline)->translatedFormat('d F Y, H:i') . ' WIB' : null;
    }
}