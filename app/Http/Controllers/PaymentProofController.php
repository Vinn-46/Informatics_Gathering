<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentProofController extends Controller
{
    public function __invoke(Request $request, Peserta $peserta)
    {
        $user = $request->user();

        abort_unless($user->isPanitia() || $peserta->user_id === $user->id, 403);

        $disk = Storage::disk('local');
        abort_unless($peserta->hasProof() && $disk->exists($peserta->payment_proof_path), 404);

        return $disk->response($peserta->payment_proof_path, null, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}