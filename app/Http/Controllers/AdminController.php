<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BannedWord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {        
       $this->authorize('viewAdmin', User::class);

        return view('admin.dashboard', [
            /* Add paginate */
            'users' => \App\Models\User::withTrashed()->latest()->paginate(10, ['*'], 'users_page'),
            'bannedWords' => \App\Models\BannedWord::latest()->paginate(10, ['*'], 'words_page'),
        ]);
    }

    public function toggleAdmin(User $user)
    {       
       $this->authorize('viewAdmin', User::class);

        $user->is_admin = ! $user->is_admin;
        $user->save();

        return back()->with('success', 'User role updated successfully.');
    }
    
    public function toggleActive(User $user)
    {
        $this->authorize('manage', $user);

        $user->is_active = ! $user->is_active;

        $user->save();

        return back()->with('success', 'User status updated successfully.');
    }
    
    public function editPassword(User $user)
    {
        $this->authorize('changePassword', $user);

        return view('admin.edit-password', [
            'user' => $user
        ]);
    }
    
    public function updatePassword(Request $request, User $user)
    {
        $this->authorize('changePassword', $user);

        $validated = $request->validate([
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user->password = Hash::make($validated['password']);

        $user->save();

        return redirect('/admin')
            ->with('success', 'Password updated successfully.');
    }
    
    public function deleteUser(User $user)
    {
        $this->authorize('delete', $user);

        $user->delete();

        return back()->with('success', 'User soft deleted.');
    }
    
    public function restoreUser($id)
    {
        $user = User::withTrashed()->findOrFail($id);

        $this->authorize('restore', $user);

        $user->restore();

        return back()->with('success', 'User restored successfully.');
    }
    
}