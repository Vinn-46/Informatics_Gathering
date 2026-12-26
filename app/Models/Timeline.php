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

    public function timeRange(): string
    {
        $text = $this->waktu_mulai->format('H:i');

        if ($this->waktu_selesai) {
            $text .= $this->waktu_selesai->isSameDay($this->waktu_mulai)
                ? ' – ' . $this->waktu_selesai->format('H:i')
                : ' – ' . $this->waktu_selesai->translatedFormat('d M H:i');
        }

        return $text . ' ' . $this->waktu_mulai->format('T');
    }
}