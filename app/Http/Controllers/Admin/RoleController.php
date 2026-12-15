<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    public function index()
    {
        $all_roles = Role::with('permissions')
            ->withCount('users')
            ->latest()
            ->paginate(15);

        $permissions = Permission::orderBy('module')
            ->orderBy('name')
            ->get()
            ->groupBy('module');

        return view('admin.roles.index', compact(
            'all_roles',
            'permissions'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:roles,name',
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('permissions', 'id'),
            ],
        ]);

        DB::transaction(function () use ($data) {

            $role = Role::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'description' => $data['description'] ?? null,
                'status' => $data['status'],
                'is_system' => false,
            ]);

            $role->permissions()->sync(
                $data['permissions'] ?? []
            );
        });

        return back()->with('success', 'Role created successfully.');
    }

    public function update(Request $request, Role $role)
    {
        abort_if($role->is_system, 403, 'System roles cannot be edited.');

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')->ignore($role->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('permissions', 'id'),
            ],
        ]);

        DB::transaction(function () use ($data, $role) {

            $role->update([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'description' => $data['description'] ?? null,
                'status' => $data['status'],
            ]);

            $role->permissions()->sync(
                $data['permissions'] ?? []
            );
        });

        return back()->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        abort_if($role->is_system, 403, 'System roles cannot be deleted.');

        if ($role->users()->exists()) {
            return back()->with(
                'error',
                'This role is assigned to users. Remove assigned users first.'
            );
        }

        $role->delete();

        return back()->with('success', 'Role deleted successfully.');
    }
}
