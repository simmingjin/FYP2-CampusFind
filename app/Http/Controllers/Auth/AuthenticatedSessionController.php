<?php

namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Claim;
use App\Models\FoundItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        /*
         * ADMIN LOGIN POPUP
         * Keep the existing Admin New Claim Alert logic.
         */
        if ($user->is_admin) {

            $lastChecked = $user->last_claim_alerted_at;

            $query = Claim::with(['user', 'foundItem'])
                ->where('status', 'pending')
                ->latest();

            if ($lastChecked) {
                $query->where('created_at', '>', $lastChecked);
            }

            $newClaims = $query->get();

            if ($newClaims->isNotEmpty()) {
                $request->session()->flash(
                    'admin_new_claims',
                    $newClaims->map(function ($claim) {
                        return [
                            'id' => $claim->id,
                            'item_name' => $claim->foundItem?->item_name ?? 'Unknown Item',
                            'student_name' => $claim->user?->name ?? 'Unknown Student',
                            'submitted_at' => $claim->created_at->format('d M Y, h:i A'),
                        ];
                    })->values()->all()
                );
            }

            $user->last_claim_alerted_at = now();
            $user->save();
        }

        /*
         * STUDENT LOGIN POPUP
         */
        else {

            $checkedAt = now();

            /*
             * 1. Get newly approved or rejected claims.
             */
            $lastClaimChecked = $user->last_claim_status_alerted_at;

            // First login after this feature is enabled:
            // Start tracking from now, without showing old records.
            if (!$lastClaimChecked) {
                $lastClaimChecked = $checkedAt;
            }

            $claimUpdates = Claim::with('foundItem')
                ->where('user_id', $user->id)
                ->whereIn('status', ['approved', 'rejected'])
                ->whereNotNull('reviewed_at')
                ->where('reviewed_at', '>', $lastClaimChecked)
                ->latest('reviewed_at')
                ->get();

            /*
             * 2. Get newly added Found Items from ALL users.
             */
            $lastFoundChecked = $user->last_found_item_alerted_at;

            if (!$lastFoundChecked) {
                $lastFoundChecked = $checkedAt;
            }

            $newFoundItems = FoundItem::with('user')
                ->where('created_at', '>', $lastFoundChecked)
                ->latest()
                ->take(5)
                ->get();

            /*
             * 3. Prepare the combined popup data.
             */
            if ($claimUpdates->isNotEmpty() || $newFoundItems->isNotEmpty()) {

                $request->session()->flash('student_login_updates', [
                    'claims' => $claimUpdates->map(function ($claim) {
                        return [
                            'id' => $claim->id,
                            'item_name' => $claim->foundItem?->item_name ?? 'Unknown Item',
                            'status' => $claim->status,
                            'admin_remark' => $claim->admin_remark,
                            'reviewed_at' => $claim->reviewed_at
                                ? $claim->reviewed_at->format('d M Y, h:i A')
                                : '',
                        ];
                    })->values()->all(),

                    'found_items' => $newFoundItems->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'item_name' => $item->item_name,
                            'location' => $item->location,
                            'added_at' => $item->created_at->format('d M Y, h:i A'),
                            'reporter' => $item->user?->name ?? 'Campus User',
                        ];
                    })->values()->all(),
                ]);
            }

            /*
             * 4. Update this student's last checked timestamps.
             */
            $user->last_claim_status_alerted_at = $checkedAt;
            $user->last_found_item_alerted_at = $checkedAt;
            $user->save();
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

