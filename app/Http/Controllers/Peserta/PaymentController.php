<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Support\IdMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /** Langkah 2 registrasi sekaligus halaman unggah ulang bukti pembayaran. */
    public function show(Request $request)
    {
        return view('peserta.payment', [
            'peserta' => $request->user()->peserta()->firstOrFail(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $peserta = $request->user()->peserta()->firstOrFail();

        if ($peserta->status_payment === 'terverifikasi') {
            return redirect()->route('dashboard')->with('error', __('Pembayaran Anda sudah terverifikasi.'));
        }

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'], // 5 MB
        ], IdMessages::messages(), IdMessages::attributes());

        // Disimpan di storage privat dengan nama acak; hanya bisa dibuka lewat route yang dijaga login.
        $path = $request->file('payment_proof')->store('payment-proofs', 'local');

        if ($peserta->payment_proof_path) {
            Storage::disk('local')->delete($peserta->payment_proof_path);
        }

        $peserta->payment_proof_path = $path;
        $peserta->status_payment = 'menunggu';
        $peserta->notes_payment = null;
        $peserta->proof_uploaded_at = now();
        $peserta->save();

        return redirect()
            ->route('dashboard')
            ->with('success', __('Bukti pembayaran terkirim. Panitia akan memverifikasinya.'));
    }
}