<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * User listing
     */
    public function index(Request $request)
    {
        $query = User::with('roles');

        // Search by name or phone number
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // Filter by system role
        if ($request->filled('system_role')) {
            $query->where('role', $request->system_role);
        }else{
            $query->where('role', 'admin');
        }

        // Filter by RBAC role
        if ($request->filled('rbac_role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('roles.id', $request->rbac_role);
            });
        }

        $users = $query->latest()
            ->paginate(15)
            ->withQueryString();

        // AJAX request: return only table and pagination
        if ($request->ajax()) {
            return view('admin.users._list', compact('users'));
        }

        $roles = Role::where('status', 1)
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Create user
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'phone' => [
                'required',
                'string',
                'max:255',
                'unique:users,phone',
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'user']),
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],
        ]);

        User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'phone' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'user']),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
            ],
        ]);

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Assign / update RBAC roles
     */
    public function updateRoles(Request $request, User $user)
    {
        $validated = $request->validate([
            'roles' => ['nullable', 'array'],

            'roles.*' => [
                'integer',
                'distinct',
                Rule::exists('roles', 'id')
                    ->where('status', 1),
            ],
        ]);

        $user->roles()->sync($validated['roles'] ?? []);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User roles updated successfully.');
    }
}
