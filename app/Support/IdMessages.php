<?php

namespace App\Support;

/** Pesan validasi Bahasa Indonesia, dipakai di semua form. */
final class IdMessages
{
    public static function messages(): array
    {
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
            'after' => ':attribute harus setelah waktu mulai.',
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
            'waktu_mulai' => 'Waktu mulai',
            'waktu_selesai' => 'Waktu selesai',
            'guidebook' => 'File guide book',
            'status' => 'Status',
            'notes' => 'Catatan',
        ];
    }
}