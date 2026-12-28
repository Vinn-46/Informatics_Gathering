<?php

namespace Database\Seeders;

use App\Models\Peserta;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** 50 peserta dummy untuk uji coba. Jalankan: php artisan db:seed --class=DummyPesertaSeeder */
class DummyPesertaSeeder extends Seeder
{
    private const TOTAL = 50;

    public function run(): void
    {
        $firstNames = [
            'Adi',
            'Bagas',
            'Citra',
            'Dewi',
            'Eka',
            'Fajar',
            'Gilang',
            'Hana',
            'Indra',
            'Jihan',
            'Kevin',
            'Laras',
            'Made',
            'Nadia',
            'Oscar',
            'Putri',
            'Rafi',
            'Salsa',
            'Teguh',
            'Vania',
            'Wahyu',
            'Yoga',
            'Zahra',
            'Aldo',
            'Bella',
            'Dimas',
            'Felicia',
            'Michael',
            'Ayu',
            'Rizky',
        ];
        $lastNames = [
            'Pratama',
            'Saputra',
            'Wijaya',
            'Lestari',
            'Santoso',
            'Nugroho',
            'Permata',
            'Kusuma',
            'Hidayat',
            'Ramadhan',
            'Setiawan',
            'Maharani',
            'Gunawan',
            'Utami',
            'Tanjung',
            'Hartono',
            'Siregar',
            'Anggraini',
            'Susanto',
            'Wibowo',
        ];
        $allergies = ['Udang', 'Suki', 'Susu sapi', 'Telur', 'Ikan laut', 'Gandum', 'Debu', 'Cumi'];

        $programs = config('event.program_studi');
        $diets = array_keys(Peserta::DIETS);

        // Nama lengkap acak tanpa ada yang kembar
        $names = collect($firstNames)->crossJoin($lastNames)->shuffle()->take(self::TOTAL)
            ->map(fn(array $name) => implode(' ', $name))->values();

        // 1/4 peserta (12 orang) punya alergi
        $withAllergy = collect(range(1, self::TOTAL))->random(intdiv(self::TOTAL, 4))->all();

        $created = 0;

        DB::transaction(function () use ($names, $programs, $diets, $allergies, $withAllergy, &$created) {
            for ($i = 1; $i <= self::TOTAL; $i++) {
                $username = "member{$i}";
                $nrp = sprintf('160426%03d', $i);

                // Sudah ada? Lewati, supaya aman dijalankan berulang.
                if (User::where('username', $username)->exists() || Peserta::where('nrp', $nrp)->exists()) {
                    continue;
                }

                $user = User::create([
                    'name' => $names[$i - 1],
                    'username' => $username,
                    'password' => 'member123', // otomatis di-hash oleh model User
                    'role' => User::ROLE_PESERTA,
                ]);

                $user->peserta()->create([
                    'nrp' => $nrp,
                    'program_studi' => $programs[array_rand($programs)],
                    'no_telp' => '08' . random_int(1000000000, 9999999999),
                    'alergi' => in_array($i, $withAllergy) ? $allergies[array_rand($allergies)] : null,
                    'pola_makan' => $diets[array_rand($diets)],
                ]);

                $created++;
            }
        });

        $this->command?->info("Peserta dummy dibuat: {$created}");
    }
}
