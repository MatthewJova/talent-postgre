<?php

namespace App\Http\Controllers;

use App\Services\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $extensions = implode(',', config('files.avatar.allowed_extensions'));
        $maxSize = config('files.avatar.max_size');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'avatar' => ['nullable', 'image', "mimes:{$extensions}", "max:{$maxSize}"],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        $fileStorage = app(FileStorageService::class);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                $fileStorage->delete($user->avatar);
            }
            $uploaded = $fileStorage->upload($request->file('avatar'), 'avatar', $user->id);
            $validated['avatar'] = $uploaded['path'];
        } elseif ($request->input('remove_avatar') === '1') {
            if ($user->avatar) {
                $fileStorage->delete($user->avatar);
            }
            $validated['avatar'] = null;
        } else {
            unset($validated['avatar']);
        }

        $user->update($validated);

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()->route('profile.edit')->with('success', 'Password updated successfully.');
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();

        $fileStorage = app(FileStorageService::class);
        if ($user->avatar) {
            $fileStorage->delete($user->avatar);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
