<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Users\UserProfile\UpdateUserProfile;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request, UpdateUserProfile $updateProfile)
    {
        $user = Auth::user();

        $updateProfile->handle($request);

        return response()->json([
            'message' => 'Profile updated',
            'user' => $user->fresh(),
        ]);
    }

    /**
     * Delete the user's account.
     */
    /*public function destroy(Request $request): RedirectResponse
    {
        if (! Auth::user()->fresh()->google_id) {

            $request->validate([
                'password' => ['required', 'current_password'],
            ]);
        }

        $user = $request->user();

        Auth::logout();

        $user?->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }*/
}
