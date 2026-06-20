<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Bidang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class usersController extends Controller
{
    public function index()
    {
        $users = User::all();
        $bidangs = Bidang::all();

        return view('admin.users.users', compact('users', 'bidangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,petugas,perangkat daerah',
            'bidang_id' => 'nullable|exists:bidangs,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'bidang_id' => $request->bidang_id,
        ]);


        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus.');
    }

    public function show(User $user)
    {
        $bidangs = Bidang::all();
        return view('admin.users.users_show_dan_edit', compact('user', 'bidangs'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'role'  => ['required', Rule::in(['petugas', 'perangkat daerah'])],
            'bidang_id' => 'nullable|exists:bidangs,id',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->role = $request->role;
        $user->bidang_id = $request->role === 'petugas' ? $request->bidang_id : null;
        $user->save();

        return redirect()->route('admin.users.show', $user->id)->with('success', 'User berhasil diperbarui.');
    }
}
