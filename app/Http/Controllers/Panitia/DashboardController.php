<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index()
    {
        return view('panitia.dashboard', [
            'total' => Peserta::count(),
            'dataCounts' => Peserta::selectRaw('status_data, count(*) as total')->groupBy('status_data')->pluck('total', 'status_data'),
            'paymentCounts' => Peserta::selectRaw('status_payment, count(*) as total')->groupBy('status_payment')->pluck('total', 'status_payment'),
            'dietCounts' => Peserta::selectRaw('pola_makan, count(*) as total')->groupBy('pola_makan')->pluck('total', 'pola_makan'),
            'programCounts' => Peserta::selectRaw('program_studi, count(*) as total')->groupBy('program_studi')->orderByDesc('total')->get(),
            'allergyList' => Peserta::with('user')->whereNotNull('alergi')->where('alergi', '!=', '')->where('alergi', '!=', Peserta::NO_ALLERGY)->orderBy('id')->get(),
        ]);
    }

    public function export(): StreamedResponse
    {
        $filename = 'rekap-peserta-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Nama Lengkap',
                'NRP',
                'Program Studi',
                'No. Telepon',
                'Alergi',
                'Pola Makan',
                'Username',
                'Status Data',
                'Status Pembayaran',
                'Tanggal Daftar',
            ], ';');

            Peserta::with('user')->orderBy('id')->chunk(200, function ($chunk) use ($out) {
                foreach ($chunk as $p) {
                    fputcsv($out, [
                        self::safe($p->user?->name),
                        $p->nrp,
                        self::safe($p->program_studi),
                        $p->no_telp,
                        self::safe($p->alergi),
                        $p->dietLabel(),
                        self::safe($p->user?->username),
                        $p->dataStatusLabel(),
                        $p->paymentStatusLabel(),
                        $p->created_at?->format('Y-m-d H:i'),
                    ], ';');
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private static function safe(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }
}
