<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;  // ✅ yang ini

class AdminController extends Controller
{
    public function index()
    {
        $users = User::all();
        $roles = Role::all();
        return view('admin.user-list', compact('users', 'roles'));
    }


    public function createUser(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
        ]);

        $uid = strtoupper(uniqid());

        User::create([
            'name' => $request->name,
            'uid' => $uid,
            'email' => $request->email,
            'password' => bcrypt('password'), // set default password
        ]);


        // kasih role "user"
        $user = User::where('email', $request->email)->first();
        $user->assignRole('user');

        return redirect()->route('admin.user.list')->with('success', 'User created successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->status = $request->input('status');
        $user->save();

        return redirect()->route('admin.user.list')->with('success', 'User status updated successfully.');
    }

    public function updatePoint(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->points = $request->input('points');
        $user->save();

        return redirect()->route('admin.user.list')->with('success', 'User points updated successfully.');
    }

    public function updateRole(Request $request, User $user)
    {

        $request->validate([
            'role' => 'required|exists:roles,name',
        ]);

        $user->syncRoles([$request->role]); // hapus role lama, set role baru
        return back()->with('success', 'Role berhasil diupdate');
    }

    public function resetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->password = bcrypt('password'); // set passwordnya default "password"
        $user->save();

        return redirect()->route('admin.user.list')->with('success', 'User password reset successfully.');
    }


    // Menampilkan semua role
    public function RoleIndex()
    {
        $roles = Role::all();
        $permissions = Permission::all();
        $users = User::with('roles')->get();
        return view('admin.role-management.index', compact('roles', 'permissions', 'users'));
    }

    // Tambah role baru
    public function RoleStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);

        Role::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.role.management')->with('success', 'Role berhasil ditambahkan');
    }

    // Update role
    public function RoleUpdate(Request $request, Role $role)
    {

        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
        ]);

        $role->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.role.management')->with('success', 'Role berhasil diupdate');
    }

    // Hapus role (fix detach relasi agar tidak ikut hapus user)
    public function RoleDestroy(Role $role)
    {
        // Hapus semua relasi role dengan user & permission
        $role->users()->detach();
        $role->permissions()->detach();

        $role->delete();

        return redirect()->route('admin.role.management')->with('success', 'Role berhasil dihapus');
    }

    public function RoleUpdatePermission(Request $request, Role $role)
    {
        // Sync permission sesuai checkbox yang dipilih
        $role->syncPermissions($request->permissions);

        return redirect()->route('admin.role.management')->with('success', 'Permission berhasil diperbarui.');
    }

    public function PermissionCreate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
        ]);

        Permission::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.role.management')->with('success', 'Permission berhasil ditambahkan');
    }

    public function PermissionUpdate(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id,
        ]);

        $permission->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.role.management')->with('success', 'Permission berhasil diupdate');
    }

    public function PermissionAssignRole(Request $request, Permission $permission)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $role = Role::findOrFail($request->role_id);
        $permission->assignRole($role);

        return redirect()->route('admin.role.management')->with('success', 'Permission berhasil ditambahkan ke role.');
    }

    public function PermissionDestroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('admin.role.management')->with('success', 'Permission berhasil dihapus');
    }



    public function addUser(Request $request, Role $role)
    {
        $request->validate([
            'users'   => 'required|array',
            'users.*' => 'exists:users,id',
        ]);

        foreach ($request->users as $userId) {
            $user = User::find($userId);

            if ($user && !$user->hasRole($role->name)) {
                $user->assignRole($role->name); // <- pakai nama role
            }
        }

        return back()->with('success', 'User berhasil ditambahkan ke role.');
    }

    public function removeUser(Role $role, User $user)
    {
        // gunakan method bawaan Spatie
        $user->removeRole($role);

        return back()->with('success', "User {$user->name} berhasil dihapus dari role {$role->name}");
    }
}
