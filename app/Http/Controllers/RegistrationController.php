<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    /** Langkah 1: form data peserta + akun. */
    public function create()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->homeUrl());
        }

        return view('auth.registration');
    }

    public function store(RegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'password' => $data['password'],
                'role' => User::ROLE_PESERTA,
            ]);

            $user->peserta()->create(
                Arr::only($data, ['nrp', 'program_studi', 'no_telp', 'alergi', 'pola_makan'])
            );

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('payment.show', ['registration' => 1])
            ->with('success', 'Data peserta tersimpan. Lanjutkan ke langkah 2: pembayaran.');
    }
}