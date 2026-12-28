<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('PANITIA_USERNAME') ?: 'panitia';
        $name = env('PANITIA_NAMA') ?: 'Panitia';
        $password = env('PANITIA_PASSWORD');

        $user = User::firstOrNew(['username' => $username]);
        $isNew = ! $user->exists;

        $user->name = $name;
        $user->role = User::ROLE_PANITIA;

        $generated = null;
        if ($password) {
            $user->password = $password;
        } elseif ($isNew) {
            $generated = Str::password(16);
            $user->password = $generated;
        }

        $user->save();

        if ($generated !== null) {
            $this->command?->warn("Akun panitia: {$username} / {$generated}  (simpan sekarang, tidak ditampilkan lagi)");
        } else {
            $this->command?->info("Akun panitia siap: {$username}");
        }
    }
}
