<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RolePermissionController extends Controller
{

    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:role_permissions.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:role_permission.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:role_permission.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:role_permission.delete'])->only(['destroy']);
    }

    public function index()
    {
        $roles = Role::with('permissions')->get();

        // KPIs
        $kpis = [
            'total_roles' => Role::count(),
            'total_permissions' => Permission::count(),
            'roles_without_permissions' => Role::doesntHave('permissions')->count(),
        ];
        $setting = Setting::first();

        return view('hrm.rolesPermission.index', compact('roles', 'kpis', 'setting'));
    }


    public function create()
    {
        $permissions = Permission::all();
        $setting = Setting::first();

        return view('hrm.rolesPermission.create', compact('permissions', 'setting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:roles,slug',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        $role = Role::create([
            'name' => $request->name,
            'slug' => $request->slug,
        ]);

        if ($request->has('permissions')) {
            $role->permissions()->sync($request->permissions);
        }

        return redirect()->route('role-permissions.index')->with('success', "Role Saved Successfully");
    }

    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::all();
        $setting = Setting::first();

        return view('hrm.rolesPermission.edit', compact('role', 'permissions', 'setting'));
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:roles,slug,' . $role->id,
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        $role->update([
            'name' => $request->name,
            'slug' => $request->slug,
        ]);

        $role->permissions()->sync($request->permissions ?? []);

        return redirect()->route('role-permissions.index')->with('success', "Role Successfully Updated");
    }

    public function show($id)
    {

        $getRecord = Role::with('permissions')->findOrFail($id);
        $permissionStats = [
            'assigned' => $getRecord->permissions->count(),
            'total'    => Permission::count(),
        ];
        $setting = Setting::first();

        return view('hrm.rolesPermission.show', compact(
            'getRecord',
            'permissionStats',
            'setting'
        ));
    }


    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->permissions()->detach(); // remove all assigned permissions
        $role->delete();

        return redirect()->route('role-permissions.index')->with('success', "Role Successfully Deleted");
    }
}
