<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use App\Models\Timeline;
use App\Support\Guidebook;
use App\Support\IdMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return view('peserta.dashboard', [
            'peserta' => $request->user()->peserta()->firstOrFail(),
            'timelines' => Timeline::orderBy('waktu_mulai')->get(),
            'guidebookReady' => Guidebook::exists(),
            'guidebookLocked' => $this->guidebookLocked($request),
        ]);
    }

    /** Peserta boleh memperbaiki datanya selama belum diverifikasi panitia. */
    public function editData(Request $request)
    {
        $peserta = $request->user()->peserta()->firstOrFail();

        if ($peserta->status_data === 'terverifikasi') {
            return redirect()->route('dashboard')->with('error', __('Data Anda sudah terverifikasi dan tidak bisa diubah.'));
        }

        return view('peserta.edit-data', ['peserta' => $peserta]);
    }

    public function updateData(Request $request): RedirectResponse
    {
        $user = $request->user();
        $peserta = $user->peserta()->firstOrFail();

        if ($peserta->status_data === 'terverifikasi') {
            return redirect()->route('dashboard')->with('error', __('Data Anda sudah terverifikasi dan tidak bisa diubah.'));
        }

        $data = $request->validate(
            Peserta::dataRules($peserta->id),
            IdMessages::messages(),
            IdMessages::attributes()
        );

        DB::transaction(function () use ($user, $peserta, $data) {
            $user->update(['name' => $data['name']]);
            $peserta->update(Arr::only($data, ['nrp', 'program_studi', 'no_telp', 'alergi', 'pola_makan']));

            // Setelah diperbaiki, data kembali antre untuk diverifikasi.
            $peserta->status_data = 'menunggu';
            $peserta->notes_data = null;
            $peserta->save();
        });

        return redirect()->route('dashboard')->with('success', __('Data berhasil diperbarui dan menunggu verifikasi panitia.'));
    }

    public function guidebook(Request $request)
    {
        abort_if($this->guidebookLocked($request), 403, 'Guide book bisa diunduh setelah pembayaran terverifikasi.');

        abort_unless(Guidebook::exists(), 404, 'Guide book belum tersedia.');

        return Guidebook::disk()->download(
            Guidebook::PATH,
            'Guide-Book-' . Str::slug(config('event.nama')) . '.pdf'
        );
    }

    /** Diatur lewat 'guidebook_hanya_lunas' di config/event.php. */
    private function guidebookLocked(Request $request): bool
    {
        return config('event.guidebook_hanya_lunas', true)
            && $request->user()->peserta()->value('status_payment') !== 'terverifikasi';
    }
}