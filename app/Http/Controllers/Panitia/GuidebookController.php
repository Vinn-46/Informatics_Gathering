<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Support\Guidebook;
use App\Support\IdMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class GuidebookController extends Controller
{
    public function edit()
    {
        $exists = Guidebook::exists();

        return view('panitia.guidebook', [
            'exists' => $exists,
            'sizeMb' => $exists ? round(Guidebook::disk()->size(Guidebook::PATH) / 1024 / 1024, 2) : null,
            'updatedAt' => $exists ? Carbon::createFromTimestamp(Guidebook::disk()->lastModified(Guidebook::PATH)) : null,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'guidebook' => ['required', 'file', 'mimes:pdf', 'max:20480'], // 10 MB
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