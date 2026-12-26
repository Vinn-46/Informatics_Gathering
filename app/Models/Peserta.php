<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\Rule;

class Peserta extends Model
{
    // Nama tabel ditulis manual karena Laravel menebak bentuk jamak dengan aturan bahasa Inggris.
    protected $table = 'peserta';

    // Isi kolom alergi jika peserta tidak mengisi apa pun.
    public const NO_ALLERGY = 'Tidak Ada';

    public const DIETS = [
        'normal' => 'Normal',
        'vegetarian' => 'Vegetarian',
        'vegan' => 'Vegan',
    ];

    public const DATA_STATUSES = [
        'menunggu' => 'Menunggu verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Perlu diperbaiki',
    ];

    public const PAYMENT_STATUSES = [
        'belum_bayar' => 'Belum unggah bukti',
        'menunggu' => 'Menunggu verifikasi',
        'terverifikasi' => 'Lunas (terverifikasi)',
        'ditolak' => 'Ditolak',
    ];

    // Hanya data isian peserta yang boleh diisi massal.
    // Kolom status diisi lewat kode (oleh sistem atau panitia), bukan dari form peserta.
    protected $fillable = [
        'nrp',
        'program_studi',
        'no_telp',
        'alergi',
        'pola_makan',
    ];

    protected function casts(): array
    {
        return [
            'proof_uploaded_at' => 'datetime',
        ];
    }

    protected function alergi(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => filled(trim((string) $value)) ? trim($value) : self::NO_ALLERGY,
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dietLabel(): string
    {
        return self::DIETS[$this->pola_makan] ?? $this->pola_makan;
    }

    public function dataStatusLabel(): string
    {
        return self::DATA_STATUSES[$this->status_data] ?? $this->status_data;
    }

    public function paymentStatusLabel(): string
    {
        return self::PAYMENT_STATUSES[$this->status_payment] ?? $this->status_payment;
    }

    public function hasProof(): bool
    {
        return filled($this->payment_proof_path);
    }

    public function proofIsPdf(): bool
    {
        return $this->hasProof() && str_ends_with(strtolower($this->payment_proof_path), '.pdf');
    }

    public static function dataRules(?int $ignoreParticipantId = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'nrp' => ['required', 'alpha_num', 'max:30', Rule::unique('peserta', 'nrp')->ignore($ignoreParticipantId)],
            'program_studi' => ['required', Rule::in(config('event.program_studi', []))],
            'no_telp' => ['required', 'regex:/^\+?[0-9]{8,15}$/'],
            'alergi' => ['nullable', 'string', 'max:1000'],
            'pola_makan' => ['required', Rule::in(array_keys(self::DIETS))],
        ];
    }
}