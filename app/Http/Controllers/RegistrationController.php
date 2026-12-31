<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\User;
use App\Support\RegistrationStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    /** Langkah 1: form data peserta + akun. */
    public function create()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->homeUrl());
        }

        if ($reason = RegistrationStatus::closedReason()) {
            return redirect()->route('home')->with('error', $reason);
        }

        return view('auth.registration');
    }

    public function store(RegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Lock: dua orang yang mendaftar bersamaan tidak bisa melewati kuota.
        $user = Cache::lock('registration', 10)->block(5, function () use ($data) {
            if (RegistrationStatus::closedReason()) {
                return null;
            }

            return DB::transaction(function () use ($data) {
                $user = User::create([
                    'name' => $data['name'],
                    'username' => $data['username'],
                    'password' => $data['password'],
                    'role' => User::ROLE_PESERTA, // pendaftar publik selalu peserta
                ]);

                $user->peserta()->create(
                    Arr::only($data, ['nrp', 'program_studi', 'no_telp', 'alergi', 'pola_makan'])
                );

                return $user;
            });
        });

        if (! $user) {
            return redirect()->route('home')->with('error', RegistrationStatus::closedReason() ?? __('Pendaftaran sudah ditutup.'));
        }

        // Peserta langsung login supaya bisa lanjut ke langkah 2 (pembayaran).
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('payment.show', ['registration' => 1])
            ->with('success', __('Data peserta tersimpan. Lanjutkan ke langkah 2: pembayaran.'));
    }
}