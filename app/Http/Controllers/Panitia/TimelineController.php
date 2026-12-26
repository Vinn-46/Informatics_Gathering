<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Timeline;
use App\Support\IdMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TimelineController extends Controller
{
    public function index()
    {
        return view('panitia.timeline.index', [
            'timelines' => Timeline::orderBy('waktu_mulai')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Timeline::create($this->validated($request));

        return back()->with('success', 'Jadwal ditambahkan.');
    }

    public function edit(Timeline $timeline)
    {
        return view('panitia.timeline.edit', ['timeline' => $timeline]);
    }

    public function update(Request $request, Timeline $timeline): RedirectResponse
    {
        $timeline->update($this->validated($request));

        return redirect()->route('panitia.timeline.index')->with('success', 'Jadwal diperbarui.');
    }

    public function destroy(Timeline $timeline): RedirectResponse
    {
        $timeline->delete();

        return back()->with('success', 'Jadwal dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'waktu_mulai' => ['required', 'date'],
            'waktu_selesai' => ['nullable', 'date', 'after:waktu_mulai'],
        ], IdMessages::messages(), IdMessages::attributes());
    }
}