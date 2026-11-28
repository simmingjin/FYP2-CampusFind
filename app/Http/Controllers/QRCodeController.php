<?php

namespace App\Http\Controllers;


use App\Models\QRCode;
use Endroid\QrCode\QrCode as EndroidQrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Request;

class QRCodeController extends Controller
{
    /**
     * Display the student's QR Code.
     */
    public function show(Request $request, QRCode $qrCode)
    {
        // Only the owner of an approved claim can view this QR Code.
        abort_unless(
            $qrCode->claim->user_id === $request->user()->id
            && $qrCode->claim->status === 'approved',
            403
        );

        $qr = new EndroidQrCode(
            data: $qrCode->token,
            size: 300,
            margin: 10
        );

        $writer = new SvgWriter();

        $result = $writer->write($qr);

        return response($result->getString())
            ->header('Content-Type', 'image/svg+xml')
            ->header('Cache-Control', 'private, no-store, no-cache, must-revalidate');
    }

}
