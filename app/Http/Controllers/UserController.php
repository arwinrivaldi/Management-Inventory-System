<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {

        $users = User::all();

        return view('admin.users', compact('users'));

    }

    public function create()
    {

        return view('admin.users.create');
    }

    public function store(Request $request)
    {

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
            'jabatan' => $request->jabatan,
        ]);

        return redirect()->route(\App\Support\Rute::nama('users.index'))
            ->with('success', 'Pegawai berhasil ditambahkan');
    }

    public function edit(User $users)
    {
        return view('admin.users.edit', compact('users'));
    }

    public function update(Request $request, $id)
    {

        $user = User::findOrFail($id);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'jabatan' => $request->jabatan,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'User berhasil diupdate');

    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route(\App\Support\Rute::nama('users.index'))
            ->with('success', 'Pegawai berhasil dihapus');
    }
}
