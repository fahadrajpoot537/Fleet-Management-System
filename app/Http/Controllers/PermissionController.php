<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Display a listing of permissions.
     */
    public function index()
    {
        $permissions = Permission::with('roles')->latest()->get();
        
        // Group permissions by category
        $groupedPermissions = $permissions->groupBy(function ($permission) {
            $parts = explode('-', $permission->slug);
            return $parts[0] ?? 'other';
        });

        return view('admin.permissions.index', compact('permissions', 'groupedPermissions'));
    }

    /**
     * Store a newly created permission.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'unique:permissions,name', 'regex:/^[a-zA-Z\s\-]+$/'],
            'slug' => ['required', 'string', 'min:2', 'max:255', 'unique:permissions,slug', 'regex:/^[a-z0-9\-]+$/', 'lowercase'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.regex' => 'Permission name can only contain letters, spaces, and hyphens.',
            'name.min' => 'Permission name must be at least 2 characters.',
            'slug.regex' => 'Slug can only contain lowercase letters, numbers, and hyphens.',
            'slug.lowercase' => 'Slug must be in lowercase.',
        ]);

        Permission::create($validated);

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission created successfully!');
    }

    /**
     * Update the specified permission.
     */
    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'unique:permissions,name,' . $id, 'regex:/^[a-zA-Z\s\-]+$/'],
            'slug' => ['required', 'string', 'min:2', 'max:255', 'unique:permissions,slug,' . $id, 'regex:/^[a-z0-9\-]+$/', 'lowercase'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.regex' => 'Permission name can only contain letters, spaces, and hyphens.',
            'name.min' => 'Permission name must be at least 2 characters.',
            'slug.regex' => 'Slug can only contain lowercase letters, numbers, and hyphens.',
            'slug.lowercase' => 'Slug must be in lowercase.',
        ]);

        $permission->update($validated);

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission updated successfully!');
    }

    /**
     * Remove the specified permission.
     */
    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission deleted successfully!');
    }
}
