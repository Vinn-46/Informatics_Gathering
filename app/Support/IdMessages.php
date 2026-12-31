<?php

namespace App\Support;

/** Pesan validasi dan nama kolom, dipakai di semua form. Indonesia di sini; Inggris memakai bawaan Laravel. */
final class IdMessages
{
    public static function messages(): array
    {
        // Bahasa Inggris: pesan bawaan Laravel, ditambah beberapa yang khusus
        if (app()->getLocale() === 'en') {
            return [
                'password.regex' => 'The password must contain both letters and numbers.',
                'no_telp.regex' => 'The phone number must be 8-15 digits (a leading + is allowed), without spaces or dashes.',
                'notes.required_if' => 'A note is required when the status is Rejected.',
                'after_or_equal' => 'The :attribute may not be before the start date.',
            ];
        }

        return [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => [
                'string' => ':attribute maksimal :max karakter.',
                'file' => 'Ukuran :attribute maksimal :max KB.',
            ],
            'min' => [
                'string' => ':attribute minimal :min karakter.',
            ],
            'unique' => ':attribute sudah digunakan.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'alpha_num' => ':attribute hanya boleh berisi huruf dan angka (tanpa spasi).',
            'alpha_dash' => ':attribute hanya boleh berisi huruf, angka, strip (-) dan underscore (_).',
            'regex' => 'Format :attribute tidak valid.',
            'in' => ':attribute yang dipilih tidak valid.',
            'date' => ':attribute bukan tanggal/waktu yang valid.',
            'after_or_equal' => ':attribute tidak boleh sebelum tanggal mulai.',
            'file' => ':attribute harus berupa file.',
            'mimes' => ':attribute harus berupa file bertipe: :values.',
            'uploaded' => 'Unggah :attribute gagal. Periksa ukuran file atau batas unggah server (php.ini).',
            'current_password' => ':attribute salah.',
            'different' => ':attribute harus berbeda dari password lama.',
            'password.regex' => 'Password harus mengandung huruf dan angka.',
            'no_telp.regex' => 'No. telepon hanya angka (boleh diawali +), 8-15 digit, tanpa spasi atau strip.',
        ];
    }

    public static function attributes(): array
    {
        if (app()->getLocale() === 'en') {
            return [
                'name' => 'full name',
                'nrp' => 'NRP',
                'program_studi' => 'study program',
                'no_telp' => 'phone number',
                'alergi' => 'allergies',
                'pola_makan' => 'diet',
                'current_password' => 'current password',
                'payment_proof' => 'payment proof',
                'judul' => 'title',
                'deskripsi' => 'description',
                'lokasi' => 'location',
                'waktu_mulai' => 'start date',
                'waktu_selesai' => 'end date',
                'guidebook' => 'guide book file',
                'notes' => 'note',
            ];
        }

        return [
            'name' => 'Nama lengkap',
            'nrp' => 'NRP',
            'program_studi' => 'Program studi',
            'no_telp' => 'No. telepon',
            'alergi' => 'Alergi',
            'pola_makan' => 'Pola makan',
            'username' => 'Username',
            'password' => 'Password',
            'current_password' => 'Password lama',
            'payment_proof' => 'Bukti pembayaran',
            'judul' => 'Judul',
            'deskripsi' => 'Deskripsi',
            'lokasi' => 'Lokasi',
            'waktu_mulai' => 'Tanggal mulai',
            'waktu_selesai' => 'Tanggal selesai',
            'guidebook' => 'File guide book',
            'status' => 'Status',
            'notes' => 'Catatan',
        ];
    }
}