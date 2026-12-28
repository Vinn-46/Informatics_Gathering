<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Support\Guidebook;
use App\Support\IdMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GuidebookController extends Controller
{
    /** Unggah guide book baru. File lama otomatis diganti. */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'guidebook' => ['required', 'file', 'mimes:pdf', 'max:20480'], // 20 MB
        ], IdMessages::messages(), IdMessages::attributes());

        $request->file('guidebook')->storeAs(
            dirname(Guidebook::PATH),
            basename(Guidebook::PATH),
            'local'
        );

        return back()->with('success', 'Guide book berhasil diunggah. Peserta sekarang bisa mengunduhnya.');
    }

    public function download()
    {
        abort_unless(Guidebook::exists(), 404, 'Guide book belum diunggah.');

        return Guidebook::disk()->download(Guidebook::PATH, 'Guide-Book.pdf');
    }

    public function destroy(): RedirectResponse
    {
        Guidebook::disk()->delete(Guidebook::PATH);

        return back()->with('success', 'Guide book dihapus.');
    }
}
