<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function adminIndex()
    {
        $admins = User::role('admin')->paginate(10);
        return view('admin.users.admin.index', compact('admins'));
    }

    public function userIndex()
    {
        $users = User::role('user')->paginate(10);
        return view('admin.users.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
            'bio' => 'nullable|string',
            'is_anonymous' => 'boolean',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'bio' => $validated['bio'] ?? null,
            'is_anonymous' => $validated['is_anonymous'] ?? false,
        ]);
        
        // Assign role using Spatie
        $user->assignRole($validated['role']);

        return redirect()->route('admin.users.' . $validated['role'])->with('success', 'User berhasil ditambahkan');
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
            'bio' => 'nullable|string',
            'is_anonymous' => 'boolean',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->bio = $validated['bio'] ?? null;
        $user->is_anonymous = $validated['is_anonymous'] ?? false;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        
        // Sync role using Spatie
        $user->syncRoles([$validated['role']]);
        
        $user->save();

        return redirect()->route('admin.users.' . $validated['role'])->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        // Get role before deleting
        $roles = $user->getRoleNames();
        $role = $roles->count() > 0 ? $roles[0] : 'user';
        
        $user->delete();

        return redirect()->route('admin.users.' . $role)->with('success', 'User berhasil dihapus');
    }
}