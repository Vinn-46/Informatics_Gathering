<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use App\Support\IdMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        // is_string(): cegah error kalau ada yang membuka ?q[]=x di URL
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

        return back()->with('success', __('Status data peserta diperbarui.'));
    }

    /** Verifikasi bukti pembayaran. */
    public function verifyPayment(Request $request, Peserta $peserta): RedirectResponse
    {
        if (! $peserta->hasProof()) {
            return back()->with('error', __('Peserta belum mengunggah bukti pembayaran.'));
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'terverifikasi', 'ditolak'])],
            'notes' => ['nullable', 'string', 'max:500', 'required_if:status,ditolak'],
        ], IdMessages::messages(), IdMessages::attributes());

        $peserta->status_payment = $data['status'];
        $peserta->notes_payment = $data['status'] === 'terverifikasi' ? null : ($data['notes'] ?? null);
        $peserta->save();

        return back()->with('success', __('Status pembayaran peserta diperbarui.'));
    }

    /** Buat password sementara untuk peserta yang lupa password. Hanya ditampilkan sekali. */
    public function resetPassword(Peserta $peserta): RedirectResponse
    {
        // Selalu berisi huruf dan angka
        $password = Str::password(8, numbers: false, symbols: false) . random_int(10, 99);

        $peserta->user->update(['password' => $password]);

        return back()->with('success', __('Password baru untuk :username: :password (catat dan kirim ke peserta, tidak akan ditampilkan lagi).', ['username' => $peserta->user->username, 'password' => $password]));
    }

    /** Hapus peserta beserta akun dan bukti pembayarannya. */
    public function destroy(Peserta $peserta): RedirectResponse
    {
        $path = $peserta->payment_proof_path;
        $name = $peserta->user->name;

        $peserta->user->delete(); // data peserta ikut terhapus (cascadeOnDelete di migrasi)

        if ($path) {
            Storage::disk('local')->delete($path);
        }

        return redirect()->route('panitia.peserta.index')->with('success', __('Peserta :name dihapus.', ['name' => $name]));
    }
}