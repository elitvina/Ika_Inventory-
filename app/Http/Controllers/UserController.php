<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->get();
        $roles = Role::pluck('name');

        return view('admin.user.user', compact('users','roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'roles'    => 'required'
        ]);

        $user = User::create([
            'name'     => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'status'   => 'active'
        ]);

        $user->assignRole($request->roles);

        return redirect()->route('user.index')
            ->with('success','User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::pluck('name');
        $userRole = $user->roles->pluck('name')->first();

        return view('admin.user.editUser', compact('user','roles','userRole'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,'.$id,
            'roles'    => 'required',
            'status'   => 'required|in:active,inactive'
        ]);

        $user = User::findOrFail($id);

        $data = [
            'name'   => $request->username,
            'email'  => $request->email,
            'status' => $request->status
        ];

        if($request->password){
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        $user->syncRoles([$request->roles]);

        return redirect()->route('user.index')
            ->with('success','User berhasil diupdate');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('user.index')
            ->with('success','User berhasil dihapus');
    }
}
