<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use App\Support\IdMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $dataStatus = is_string($request->query('status_data')) ? $request->query('status_data') : null;
        $paymentStatus = is_string($request->query('status_payment')) ? $request->query('status_payment') : null;

        $peserta = Peserta::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nrp', 'like', "%{$search}%")
                        ->orWhere('program_studi', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%"));
                });
            })
            ->when($dataStatus !== null && array_key_exists($dataStatus, Peserta::DATA_STATUSES), fn ($q) => $q->where('status_data', $dataStatus))
            ->when($paymentStatus !== null && array_key_exists($paymentStatus, Peserta::PAYMENT_STATUSES), fn ($q) => $q->where('status_payment', $paymentStatus))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('panitia.peserta.index', [
            'peserta' => $peserta,
            'search' => $search,
            'dataStatus' => $dataStatus,
            'paymentStatus' => $paymentStatus,
        ]);
    }

    public function show(Peserta $peserta)
    {
        return view('panitia.peserta.show', [
            'peserta' => $peserta->load('user'),
        ]);
    }

    /** Verifikasi data diri peserta. */
    public function verifyData(Request $request, Peserta $peserta): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'terverifikasi', 'ditolak'])],
            'notes' => ['nullable', 'string', 'max:500', 'required_if:status,ditolak'],
        ], IdMessages::messages(), IdMessages::attributes());

        $peserta->status_data = $data['status'];
        $peserta->notes_data = $data['status'] === 'terverifikasi' ? null : ($data['notes'] ?? null);
        $peserta->save();

        return back()->with('success', 'Status data peserta diperbarui.');
    }

    /** Verifikasi bukti pembayaran. */
    public function verifyPayment(Request $request, Peserta $peserta): RedirectResponse
    {
        if (! $peserta->hasProof()) {
            return back()->with('error', 'Peserta belum mengunggah bukti pembayaran.');
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'terverifikasi', 'ditolak'])],
            'notes' => ['nullable', 'string', 'max:500', 'required_if:status,ditolak'],
        ], IdMessages::messages(), IdMessages::attributes());

        $peserta->status_payment = $data['status'];
        $peserta->notes_payment = $data['status'] === 'terverifikasi' ? null : ($data['notes'] ?? null);
        $peserta->save();

        return back()->with('success', 'Status pembayaran peserta diperbarui.');
    }
}