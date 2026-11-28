<?php

namespace App\Http\Controllers;


use App\Models\Claim;
use App\Models\FoundItem;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;


class ClaimController extends Controller
{
    /**
     * Student submits a claim for a found item.
     */
    
/**
 * Student submits a claim for a found item.
 */
public function store(Request $request, FoundItem $foundItem)
{
    $data = $request->validate([
        'claim_reason' => 'required|string|max:2000',
        'proof_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ((int) $foundItem->user_id === (int) $request->user()->id) {
        return back()->withErrors([
            'claim' => 'You cannot claim your own found item.',
        ]);
    }

    $proofPath = $request->file('proof_image')
        ->store('claim_proofs', 'local');

    try {
        DB::transaction(function () use ($foundItem, $request, $data, $proofPath) {

            // Lock the item to prevent simultaneous claim submissions.
            $item = FoundItem::whereKey($foundItem->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->status !== 'available') {
                throw ValidationException::withMessages([
                    'claim' => 'This item is no longer available for claiming.',
                ]);
            }

            // Check whether another claim has already been approved.
            $approvedClaimExists = Claim::where('found_item_id', $item->id)
                ->where('status', 'approved')
                ->exists();

            if ($approvedClaimExists) {
                throw ValidationException::withMessages([
                    'claim' => 'This item already has an approved claim.',
                ]);
            }

            // Check whether the item has already been collected.
            $collectedClaimExists = Claim::where('found_item_id', $item->id)
                ->whereHas('qrCode', function ($query) {
                    $query->where('collection_status', 'collected');
                })
                ->exists();

            if ($collectedClaimExists) {
                throw ValidationException::withMessages([
                    'claim' => 'This item has already been collected.',
                ]);
            }

            // Prevent duplicate pending claims by the same student.
            $existingClaim = Claim::where('found_item_id', $item->id)
                ->where('user_id', $request->user()->id)
                ->where('status', 'pending')
                ->exists();

            if ($existingClaim) {
                throw ValidationException::withMessages([
                    'claim' => 'You already have a pending claim for this item.',
                ]);
            }

            $newClaim = Claim::create([
            'found_item_id' => $item->id,
            'user_id' => $request->user()->id,
            'claim_reason' => $data['claim_reason'],
            'proof_image' => $proofPath,
            'status' => 'pending',
        ]);
        });

    } catch (\Throwable $e) {
        // Remove the uploaded proof if the database operation fails.
        Storage::disk('local')->delete($proofPath);

        throw $e;
    }

    return redirect()
        ->route('my-claims.index')
        ->with('success', 'Your claim has been submitted.');
}

    /**
     * Student sees their own claims only.
     */
    public function myClaims(Request $request)
    {
        $claims = Claim::with(['foundItem', 'qrCode'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('claims.my-index', compact('claims'));
    }

    /**
     * Administrator sees all claims.
     */
    public function adminIndex()
    {
        $claims = Claim::with([
            'foundItem',
            'user',
            'reviewer',
        ])
            ->latest()
            ->paginate(15);

        return view('admin.claims.index', compact('claims'));
    }

    /**
     * Administrator approves a pending claim.
     */
    public function approve(Request $request, Claim $claim)
    {
       $data = $request->validate([
    'admin_remark' => 'nullable|string|max:2000',

    'storage_checked' => 'required|accepted',
    'item_present' => 'required|accepted',
    'details_match' => 'required|accepted',
]);

        DB::transaction(function () use ($claim, $data, $request) {
            $lockedClaim = Claim::whereKey($claim->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedClaim->status !== 'pending') {
                throw ValidationException::withMessages([
                    'claim' => 'This claim has already been reviewed.',
                ]);
            }

            $item = FoundItem::whereKey($lockedClaim->found_item_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->status !== 'available') {
                throw ValidationException::withMessages([
                    'claim' => 'This item is no longer available.',
                ]);
            }

           // Prevent approval if another claim has already been approved.
            $anotherApprovedClaim = Claim::where('found_item_id', $item->id)
                ->where('id', '!=', $lockedClaim->id)
                ->where('status', 'approved')
                ->exists();

            if ($anotherApprovedClaim) {
                throw ValidationException::withMessages([
                    'claim' => 'Another claim for this item has already been approved.',
                ]);
            }

            // Prevent approval if the item has already been collected.
            $alreadyCollected = Claim::where('found_item_id', $item->id)
                ->whereHas('qrCode', function ($query) {
                    $query->where('collection_status', 'collected');
                })
                ->exists();

            if ($alreadyCollected) {
                throw ValidationException::withMessages([
                    'claim' => 'This item has already been collected.',
                ]);
            }

            $lockedClaim->update([
                'status' => 'approved',
                'admin_remark' => $data['admin_remark'] ?? null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                
            ]);
            // Generate a unique QR Code for the approved claim.
             $lockedClaim->qrCode()->create([
                 'token' => Str::random(64),
                'collection_status' => 'pending',
             ]);
            // Notify the student who submitted the approved claim.
             Notification::create([
             'user_id' => $lockedClaim->user_id,
             'type' => 'claim_approved',
            'title' => 'Claim Approved',
            'message' => 'Your claim for "' . $item->item_name . '" has been approved by the administrator.',
            'is_read' => false,
            ]);

           // Mark the item as no longer available for claiming.
            $item->status = 'claim_approved';
            $item->save();
          // Automatically reject other pending claims for the same item.
$otherClaims = Claim::where('found_item_id', $item->id)
    ->where('id', '!=', $lockedClaim->id)
    ->where('status', 'pending')
    ->lockForUpdate()
    ->get();

foreach ($otherClaims as $otherClaim) {

    $otherClaim->update([
        'status' => 'rejected',
        'admin_remark' => 'Another claim was approved.',
        'reviewed_by' => $request->user()->id,
        'reviewed_at' => now(),
    ]);

    // Notify the student whose claim was automatically rejected.
    Notification::create([
        'user_id' => $otherClaim->user_id,
        'type' => 'claim_rejected',
        'title' => 'Claim Rejected',
        'message' => 'Your claim for "' . $item->item_name . '" was rejected because another claim for this item was approved.',
        'is_read' => false,
    ]);
}
        });

        return back()->with(
            'success',
            'Claim approved successfully.'
        );
    }

    
/**
 * Administrator rejects a pending claim.
 */
public function reject(Request $request, Claim $claim)
{
    $data = $request->validate([
        'admin_remark' => 'required|string|max:2000',
    ]);

    DB::transaction(function () use ($claim, $data, $request) {

        $lockedClaim = Claim::whereKey($claim->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($lockedClaim->status !== 'pending') {
            throw ValidationException::withMessages([
                'claim' => 'This claim has already been reviewed.',
            ]);
        }

        $lockedClaim->update([
            'status' => 'rejected',
            'admin_remark' => $data['admin_remark'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        // Get the found item information.
        $item = FoundItem::findOrFail($lockedClaim->found_item_id);

        // Notify the student that their claim has been rejected.
        Notification::create([
            'user_id' => $lockedClaim->user_id,
            'type' => 'claim_rejected',
            'title' => 'Claim Rejected',
            'message' => 'Your claim for "' . $item->item_name . '" has been rejected. Admin Remark: ' . $data['admin_remark'],
            'is_read' => false,
        ]);

    });

    return back()->with(
        'success',
        'Claim rejected successfully.'
    );
}

/**
 * Student deletes their own claim.
 */
public function destroyMyClaim(Request $request, Claim $claim)
{
    abort_unless(
        (int) $claim->user_id === (int) $request->user()->id,
        403
    );

    // Preserve approved claims and collection history.
    if ($claim->status === 'approved') {
        return back()->withErrors([
            'delete' => 'Approved claims cannot be deleted because they are linked to the collection process.',
        ]);
    }

    // Never delete a claim with a completed collection.
    if ($claim->qrCode && $claim->qrCode->collection_status === 'collected') {
        return back()->withErrors([
            'delete' => 'Collected claim records cannot be deleted.',
        ]);
    }

    DB::transaction(function () use ($claim) {
        if ($claim->proof_image) {
            Storage::disk('local')->delete($claim->proof_image);
        }

        // Remove an unused QR record, if one exists.
        if ($claim->qrCode) {
            $claim->qrCode()->delete();
        }

        $claim->delete();
    });

    return redirect()
        ->route('my-claims.index')
        ->with('success', 'Your claim has been deleted successfully.');
}

/**
 * Administrator deletes a claim.
 */
public function adminDestroy(Claim $claim)
{
    // Preserve approved claims and collection history.
    if ($claim->status === 'approved') {
        return back()->withErrors([
            'delete' => 'Approved claims cannot be deleted because they are linked to the collection process.',
        ]);
    }

    if ($claim->qrCode && $claim->qrCode->collection_status === 'collected') {
        return back()->withErrors([
            'delete' => 'Collected claim records cannot be deleted.',
        ]);
    }

    DB::transaction(function () use ($claim) {
        if ($claim->proof_image) {
            Storage::disk('local')->delete($claim->proof_image);
        }

        if ($claim->qrCode) {
            $claim->qrCode()->delete();
        }

        $claim->delete();
    });

    return redirect()
        ->route('admin.claims.index')
        ->with('success', 'Claim deleted successfully.');
}
    /**
     * Serve private ownership evidence to an administrator.
     */
    public function proof(Claim $claim)
    {
        abort_unless($claim->proof_image, 404);

        abort_unless(
            Storage::disk('local')->exists($claim->proof_image),
            404
        );

        return Storage::disk('local')->response(
            $claim->proof_image
        );
    }
}
