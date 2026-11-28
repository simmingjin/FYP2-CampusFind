<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountSwitchController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'target_user_id' => ['required', 'integer', 'exists:users,id'],
            'password' => ['required', 'string'],
        ]);

        $targetUser = User::findOrFail($request->target_user_id);

        if (!Hash::check($request->password, $targetUser->password)) {
          return back()
        ->withErrors([
            'password' => 'The password is incorrect. Please try again.',
        ], 'accountSwitch')
        ->withInput([
            'target_user_id' => $targetUser->id,
        ]);
     }
        // Switch to the selected account.
        Auth::login($targetUser);

        // Regenerate the session ID for security.
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Account switched successfully.');
    }

/**
 * Validate remembered accounts against the database.
 */
public function validateRemembered(Request $request)
{
    $data = $request->validate([
        'ids' => ['nullable', 'array', 'max:10'],
        'ids.*' => ['required', 'integer'],
    ]);

    $ids = $data['ids'] ?? [];

    $validIds = User::whereIn('id', $ids)
        ->pluck('id')
        ->map(fn ($id) => (string) $id)
        ->values();

    return response()->json([
        'valid_ids' => $validIds,
    ]);
}

/**
 * Add another account to the remembered accounts list.
 */
public function add(Request $request)
{
    $data = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $targetUser = User::where('email', $data['email'])->first();

    if (!$targetUser || !Hash::check($data['password'], $targetUser->password)) {
        return response()->json([
            'message' => 'Invalid email or password.',
        ], 422);
    }

    return response()->json([
        'message' => 'Account added successfully.',
        'account' => [
            'id' => $targetUser->id,
            'name' => $targetUser->name,
            'email' => $targetUser->email,
            'role' => $targetUser->is_admin
                ? 'Administrator'
                : 'Student Account',
        ],
    ]);
}


}
