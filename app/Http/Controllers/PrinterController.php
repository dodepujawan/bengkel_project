<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PrinterController extends Controller
{
    public function index(): View
    {
        $certificatePath = config('services.qz.certificate_path');
        $privateKeyPath = config('services.qz.private_key_path');

        return view('printer.setup', [
            'qzDownloadUrl' => 'https://qz.io/download/',
            'certificateAvailable' => is_string($certificatePath) && is_readable($certificatePath),
            'privateKeyAvailable' => is_string($privateKeyPath) && is_readable($privateKeyPath),
            'defaultPrinterName' => auth()->user()?->default_printer_name,
        ]);
    }

    public function downloadPrivateKey(): BinaryFileResponse
    {
        $path = config('services.qz.private_key_path');
        abort_unless(is_string($path) && is_readable($path), 404, 'Kunci privat QZ Tray belum tersedia di server.');

        return response()->download($path, 'private-key.pem', ['Content-Type' => 'application/x-pem-file']);
    }

    public function downloadCertificate(): BinaryFileResponse
    {
        $path = config('services.qz.certificate_path');
        abort_unless(is_string($path) && is_readable($path), 404, 'Sertifikat QZ Tray belum tersedia di server.');

        return response()->download($path, 'digital-certificate.txt', ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
