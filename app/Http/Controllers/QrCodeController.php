<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class QrCodeController extends Controller
{
    public function index()
    {
        return view('qr.index');
    }

   public function download(Request $request)
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2000'],
        ]);

        $qrCode = new QrCode($validated['url']);

        if (method_exists($qrCode, 'setSize')) {
            $qrCode->setSize(400);
        }
        if (method_exists($qrCode, 'setMargin')) {
            $qrCode->setMargin(10);
        }

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        $filename = 'qrcode_' . now()->format('Ymd_His') . '.png';

        return response($result->getString())
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }
}
