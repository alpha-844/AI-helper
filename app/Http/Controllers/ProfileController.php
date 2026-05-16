<?php


declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the profile edit form.
     */
    public function edit(Request $request): View
    {
        /** @var User $user */
        //$user = Auth::user();
        $user = $request->user();
        $teams = Team::orderBy('name')->get();
        $favoriteTeam = $user->favoriteTeam();

        return view('profile.edit', compact('user', 'teams', 'favoriteTeam'));
    }

    /**
     * Update the user's profile.
     * Supports both standard POST (redirect) and AJAX/Fetch (JSON).
     */
    public function update(Request $request): JsonResponse|RedirectResponse
    {
        /** @var User $user */
        //$user = Auth::user();
        $user = $request->user();

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'favorite_team_id' => [
                'nullable',
                'integer',
                Rule::exists('teams', 'id'),
            ],
        ]);

        // Update user fields
        $user->update([
            'username' => $validated['username'],
            'email'    => $validated['email'],
        ]);

        // Sync favourite team (pivot table)
        if (isset($validated['favorite_team_id']) && $validated['favorite_team_id']) {
            $user->favoriteTeams()->sync([$validated['favorite_team_id']]);
        } else {
            $user->favoriteTeams()->detach();
        }

        // Return JSON for AJAX or redirect for standard POST
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Profile updated successfully.',
                'user'    => $user->fresh(),
            ]);
        }

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profile updated successfully.');
        //->route('profile.edit')
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
