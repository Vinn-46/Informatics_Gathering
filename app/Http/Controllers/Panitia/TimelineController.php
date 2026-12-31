<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Timeline;
use App\Support\IdMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TimelineController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        Timeline::create($this->validated($request));

        return back()->with('success', __('Jadwal ditambahkan.'));
    }

    public function edit(Timeline $timeline)
    {
        return view('panitia.timeline.edit', ['timeline' => $timeline]);
    }

    public function update(Request $request, Timeline $timeline): RedirectResponse
    {
        $timeline->update($this->validated($request));

        return redirect()->route('panitia.event-settings')->with('success', __('Jadwal diperbarui.'));
    }

    public function destroy(Timeline $timeline): RedirectResponse
    {
        $timeline->delete();

        return back()->with('success', __('Jadwal dihapus.'));
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'waktu_mulai' => ['required', 'date'],
            'waktu_selesai' => ['nullable', 'date', 'after_or_equal:waktu_mulai'],
        ], IdMessages::messages(), IdMessages::attributes());

        // Panitia hanya memilih tanggal: simpan sebagai satu hari penuh
        $data['waktu_selesai'] = Carbon::parse($data['waktu_selesai'] ?? $data['waktu_mulai'])->endOfDay();
        $data['waktu_mulai'] = Carbon::parse($data['waktu_mulai'])->startOfDay();

        return $data;
    }
}