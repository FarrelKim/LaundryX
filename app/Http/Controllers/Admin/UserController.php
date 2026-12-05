<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('outlet')->paginate(10);
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        $outlets = Outlet::all();
        return view('admin.user.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:30|unique:tb_user,username',
            'password' => 'required|string|min:6',
            'id_outlet' => 'required|exists:tb_outlet,id',
            'role' => 'required|in:admin,kasir,owner',
        ]);

        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'id_outlet' => $request->id_outlet,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        $outlets = Outlet::all();
        return view('admin.user.edit', compact('user', 'outlets'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:30|unique:tb_user,username,' . $user->id,
            'id_outlet' => 'required|exists:tb_outlet,id',
            'role' => 'required|in:admin,kasir,owner',
        ]);

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'id_outlet' => $request->id_outlet,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:6']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return redirect()->route('admin.user.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus');
    }
}
