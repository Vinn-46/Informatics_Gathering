<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timeline extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'lokasi',
        'waktu_mulai',
        'waktu_selesai',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime',
            'waktu_selesai' => 'datetime',
        ];
    }

    /** Contoh: "3 Apr 2027" atau "31 Des 2026 – 20 Feb 2027". Jam tidak ditampilkan. */
    public function dateRange(): string
    {
        $start = $this->waktu_mulai;
        $end = $this->waktu_selesai;

        if (! $end || $end->isSameDay($start)) {
            return $start->translatedFormat('j M Y');
        }

        $from = $start->translatedFormat($end->year === $start->year ? 'j M' : 'j M Y');

        return $from . ' – ' . $end->translatedFormat('j M Y');
    }
}