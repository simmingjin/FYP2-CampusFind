<?php

namespace App\Http\Controllers;



use App\Models\QRCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminQRCodeController extends Controller
{
    /**
     * Display the administrator QR Code scanner.
     */
    public function index(Request $request)
    {
        return view('admin.qr-scanner.index');
    }

    /**
     * Verify a student's QR Code token.
     */
    public function verify(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string|size:64',
        ]);

        // Find the QR Code and load related claim information.
        $qrCode = QRCode::with([
            'claim.user',
            'claim.foundItem',
        ])
            ->where('token', $data['token'])
            ->first();

        // Reject invalid QR Codes.
        if (!$qrCode) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid QR Code. No matching record found.',
            ], 404);
        }

        $claim = $qrCode->claim;

        // Check whether the claim is approved.
        if (!$claim || $claim->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'This claim has not been approved.',
            ], 422);
        }

        // Check whether the item has already been collected.
        if ($qrCode->collection_status === 'collected') {
            return response()->json([
                'success' => false,
                'message' => 'This item has already been collected.',
            ], 422);
        }

        // Return verified claim information.
        return response()->json([
            'success' => true,
            'message' => 'QR Code verified successfully.',
            'claim' => [
                'claim_id' => $claim->id,
                'student_name' => $claim->user->name,
                'student_email' => $claim->user->email,
                'item_name' => $claim->foundItem->item_name,
                'item_location' => $claim->foundItem->location,
                'claim_status' => $claim->status,
                'collection_status' => $qrCode->collection_status,
            ],
        ]);
    }


/**
 * Confirm that the student has collected the item.
 */
public function confirmCollection(Request $request)
{
    $data = $request->validate([
        'token' => 'required|string|size:64',
    ]);

    $result = DB::transaction(function () use ($data) {

        $qrCode = QRCode::where('token', $data['token'])
            ->lockForUpdate()
            ->first();

        if (!$qrCode) {
            return [
                'status' => 404,
                'message' => 'Invalid QR Code.',
            ];
        }

        $claim = $qrCode->claim()->lockForUpdate()->first();

        if (!$claim || $claim->status !== 'approved') {
            return [
                'status' => 422,
                'message' => 'This claim is not approved.',
            ];
        }

        if ($qrCode->collection_status === 'collected') {
            return [
                'status' => 422,
                'message' => 'This item has already been collected.',
            ];
        }

        // Get and lock the related Found Item.
        $foundItem = $claim->foundItem()
            ->lockForUpdate()
            ->first();

        if (!$foundItem) {
            return [
                'status' => 404,
                'message' => 'Found Item record not found.',
            ];
        }

        // Update QR Code collection status.
        $qrCode->update([
            'collection_status' => 'collected',
            'collected_at' => now(),
        ]);

        // Update Found Item status.
        $foundItem->update([
            'status' => 'collected',
        ]);

        return [
            'status' => 200,
            'message' => 'Item collection confirmed successfully.',
            'collected_at' => $qrCode->fresh()
                ->collected_at
                ->format('d M Y, h:i A'),
        ];
    });

    $status = $result['status'];
    unset($result['status']);

    return response()->json($result, $status);
}

}

