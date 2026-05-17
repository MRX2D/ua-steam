<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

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

    public function updateVisuals(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($request->filled('name')) {
            $user->name = $request->name;
        }

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '_avatar.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/profiles'), $filename);
            $user->avatar = '/images/profiles/' . $filename;
        }

        if ($request->hasFile('background')) {
            $file = $request->file('background');
            $filename = time() . '_bg.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/profiles'), $filename);
            $user->background = '/images/profiles/' . $filename;
        }

        if ($request->has('bio')) {
            $user->bio = $request->bio;
        }

        $user->save(); 

        return back();
    }
}