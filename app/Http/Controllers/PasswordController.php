<?php

namespace App\Http\Controllers;

use App\Support\IdMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Ganti password sendiri (peserta dan panitia). */
class PasswordController extends Controller
{
    public function edit()
    {
        return view('auth.password');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
        ], IdMessages::messages(), IdMessages::attributes());

        $request->user()->update(['password' => $data['password']]);
        $request->session()->regenerate();

        return redirect($request->user()->homeUrl())->with('success', __('Password berhasil diganti.'));
    }
}