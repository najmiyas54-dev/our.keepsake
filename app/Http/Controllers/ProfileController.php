<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\CredentialHistory;

class ProfileController extends Controller
{
    public function show()
    {
        $partner = \App\Models\User::where('id', '!=', auth()->id())->first();
        return view('profile', compact('partner'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'display_name' => 'nullable|string|max:50',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user = auth()->user();
        $data = ['display_name' => $request->display_name ?: null];

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);
        return back()->with('success', 'Profil diperbarui! ✨');
    }

    public function updateCredentials(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'username' => 'required|string|max:50|unique:users,name,' . $user->id,
            'password' => $request->filled('password') ? 'required|string|min:6|confirmed' : 'nullable',
        ]);

        $usernameChanged = $request->username !== $user->name;
        $passwordChanged = $request->filled('password');
        $oldUsername = $user->name;

        CredentialHistory::create([
            'user_id'      => $user->id,
            'old_username' => $user->name,
            'new_username' => $request->username,
            'new_password' => $passwordChanged ? $request->password : null,
        ]);

        $data = ['name' => $request->username];
        if ($passwordChanged) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        Auth::login($user->fresh());

        // Update reply_by di messages yang pakai username lama
        if ($usernameChanged) {
            \App\Models\Message::where('reply_by', $oldUsername)->update(['reply_by' => $request->username]);
        }

        return back()->with('success', 'Berhasil diubah! 🔐');
    }

    public function removeAvatar()
    {
        $user = auth()->user();
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->update(['avatar' => null]);
        }
        return back()->with('success', 'Foto profil dihapus.');
    }
}
