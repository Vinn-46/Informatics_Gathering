<?php

namespace App\Http\Controllers;

use App\Models\Timeline;
use App\Support\Guidebook;
use App\Support\RegistrationStatus;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'timelines' => Timeline::orderBy('waktu_mulai')->get(),
            'closedReason' => RegistrationStatus::closedReason(),
            'remaining' => RegistrationStatus::remaining(),
            'deadlineText' => RegistrationStatus::deadlineText(),
            'guidebook' => $this->guidebook(),
        ]);
    }

    /** Keterangan dan tombol kartu guide book. Aturan unduhnya tetap dicek lagi saat diunduh. */
    private function guidebook(): array
    {
        $card = ['info' => __('Belum diunggah panitia.'), 'url' => null, 'label' => null];

        if (! Guidebook::exists()) {
            return $card;
        }

        $english = app()->getLocale() === 'en';
        $size = number_format(Guidebook::disk()->size(Guidebook::PATH) / 1048576, 1, $english ? '.' : ',', $english ? ',' : '.');
        $card['info'] = "PDF, {$size} MB";
        $user = auth()->user();
        $paidOnly = config('event.guidebook_hanya_lunas', true);

        if (! $user) {
            $card['info'] .= '. ' . __('Masuk untuk mengunduh.'); // tombol Masuk sudah ada di atas kartu ini
        } elseif ($user->isPanitia()) {
            $card['url'] = route('panitia.guidebook.download');
            $card['label'] = __('Unduh');
        } elseif (! $paidOnly || $user->peserta?->status_payment === 'terverifikasi') {
            $card['url'] = route('guidebook.download');
            $card['label'] = __('Unduh');
        } else {
            $card['info'] .= '. ' . __('Bisa diunduh setelah pembayaran terverifikasi.');
        }

        return $card;
    }
}