<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Timeline;
use App\Support\Guidebook;
use Illuminate\Support\Carbon;

/** Halaman Pengaturan Acara: timeline dan guide book dalam satu tempat. */
class EventSettingsController extends Controller
{
    public function index()
    {
        $exists = Guidebook::exists();

        return view('panitia.event-settings', [
            'timelines' => Timeline::orderBy('waktu_mulai')->get(),
            'exists' => $exists,
            'sizeMb' => $exists ? round(Guidebook::disk()->size(Guidebook::PATH) / 1024 / 1024, 2) : null,
            'updatedAt' => $exists ? Carbon::createFromTimestamp(Guidebook::disk()->lastModified(Guidebook::PATH)) : null,
        ]);
    }
}
