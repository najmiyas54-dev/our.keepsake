<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CredentialHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $users = User::all();
        $credentialHistories = CredentialHistory::with('user')->latest()->get();
        return view('admin', compact('users', 'credentialHistories'));
    }

    public function changePassword(Request $request, User $user)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $request->validate(['password' => 'required|string|min:6|confirmed']);
        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password ' . $user->name . ' berhasil diubah! 🔐');
    }
}
