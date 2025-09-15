<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
     public function index()
    {
        $roles = Role::all();
        $users = User::all();
        return view('backend.ui.user.list', compact('users', 'roles'));
    }
    public function admin()
    {
        $admins = User::whereHas('roles', function($q){
            $q->where('name', 'owner')->orWhere('name', 'admin');
        })->get();
        $roles = Role::all();
        return view('backend.ui.admin.list' , compact('admins' , 'roles'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $role = Role::findById($request->role_id);

        $user->syncRoles([$role->name]);

        return back()->with('success', 'User role updated successfully!');
    }
    public function updateAdmin(Request $request, User $admin)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $role = Role::findById($request->role_id);

        $admin->syncRoles([$role->name]);

        return back()->with('success', 'User role updated successfully!');
    }
}
