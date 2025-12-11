<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of roles.
     */
    public function index()
    {
        $roles = Role::with('permissions')->latest()->get();
        $permissions = Permission::all()->groupBy(function ($permission) {
            // Group by category (first part of slug before dash)
            $parts = explode('-', $permission->slug);
            return $parts[0] ?? 'other';
        });

        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    /**
     * Show the form for editing role permissions.
     */
    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::all()->groupBy(function ($permission) {
            $parts = explode('-', $permission->slug);
            return $parts[0] ?? 'other';
        });

        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    /**
     * Update role permissions.
     */
    public function updatePermissions(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ], [
            'permissions.*.exists' => 'One or more selected permissions do not exist.',
        ]);

        // Sync permissions (remove old, add new)
        $role->permissions()->sync($request->permissions ?? []);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role permissions updated successfully!');
    }

    /**
     * Store a newly created role.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'unique:roles,name', 'regex:/^[a-zA-Z\s\-]+$/'],
            'slug' => ['required', 'string', 'min:2', 'max:255', 'unique:roles,slug', 'regex:/^[a-z0-9\-]+$/', 'lowercase'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.regex' => 'Role name can only contain letters, spaces, and hyphens.',
            'name.min' => 'Role name must be at least 2 characters.',
            'slug.regex' => 'Slug can only contain lowercase letters, numbers, and hyphens.',
            'slug.lowercase' => 'Slug must be in lowercase.',
        ]);

        $role = Role::create($validated);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role created successfully!');
    }

    /**
     * Update the specified role.
     */
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'unique:roles,name,' . $id, 'regex:/^[a-zA-Z\s\-]+$/'],
            'slug' => ['required', 'string', 'min:2', 'max:255', 'unique:roles,slug,' . $id, 'regex:/^[a-z0-9\-]+$/', 'lowercase'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.regex' => 'Role name can only contain letters, spaces, and hyphens.',
            'name.min' => 'Role name must be at least 2 characters.',
            'slug.regex' => 'Slug can only contain lowercase letters, numbers, and hyphens.',
            'slug.lowercase' => 'Slug must be in lowercase.',
        ]);

        $role->update($validated);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role updated successfully!');
    }

    /**
     * Remove the specified role.
     */
    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        // Prevent deletion of default roles
        $defaultRoles = ['admin', 'manager', 'employee'];
        if (in_array($role->slug, $defaultRoles)) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Cannot delete default system roles.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role deleted successfully!');
    }
}
