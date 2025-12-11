<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Services\UserService;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Display a listing of users.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Admin can see all users
        // Manager can see managers and employees (not admins)
        // Employee can't see user list
        if ($user->isAdmin()) {
            $users = User::with('roles')->latest()->paginate(15);
        } elseif ($user->isManager()) {
            $users = User::with('roles')
                ->whereHas('roles', function ($query) {
                    $query->whereIn('slug', ['manager', 'employee']);
                })
                ->latest()
                ->paginate(15);
        } else {
            abort(403, 'Unauthorized access. Only Admin and Manager can view users.');
        }

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $user = auth()->user();
        
        // Determine which roles can be assigned
        if ($user->isAdmin()) {
            $roles = Role::all();
        } elseif ($user->isManager()) {
            $roles = Role::whereIn('slug', ['manager', 'employee'])->get();
        } else {
            abort(403, 'Unauthorized access.');
        }

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();
        $image = $request->hasFile('image') ? $request->file('image') : null;

        $this->userService->createUser($validated, $image);

        $redirectRoute = $this->userService->getRedirectRoute();
        return redirect()->route($redirectRoute)
            ->with('success', 'User created successfully!');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id)
    {
        $user = auth()->user();
        $editUser = User::with('roles')->findOrFail($id);

        // Check permissions
        if ($user->isManager() && $editUser->isAdmin()) {
            abort(403, 'Managers cannot edit admin users.');
        }

        // Determine which roles can be assigned
        if ($user->isAdmin()) {
            $roles = Role::all();
        } elseif ($user->isManager()) {
            $roles = Role::whereIn('slug', ['manager', 'employee'])->get();
        } else {
            abort(403, 'Unauthorized access.');
        }

        return view('admin.users.edit', compact('editUser', 'roles'));
    }

    /**
     * Update the specified user.
     */
    public function update(UpdateUserRequest $request, $id)
    {
        $user = auth()->user();
        $editUser = User::findOrFail($id);

        // Check permissions
        if ($user->isManager() && $editUser->isAdmin()) {
            abort(403, 'Managers cannot edit admin users.');
        }

        $validated = $request->validated();
        $image = $request->hasFile('image') ? $request->file('image') : null;

        $this->userService->updateUser($editUser, $validated, $image);

        $redirectRoute = $this->userService->getRedirectRoute();
        return redirect()->route($redirectRoute)
            ->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified user.
     */
    public function destroy($id)
    {
        $user = auth()->user();
        $deleteUser = User::findOrFail($id);

        // Prevent self-deletion
        $redirectRoute = $this->userService->getRedirectRoute();
        
        if ($user->id === $deleteUser->id) {
            return redirect()->route($redirectRoute)
                ->with('error', 'You cannot delete your own account.');
        }

        // Check permissions
        if ($user->isManager() && $deleteUser->isAdmin()) {
            abort(403, 'Managers cannot delete admin users.');
        }

        $this->userService->deleteUser($deleteUser);

        return redirect()->route($redirectRoute)
            ->with('success', 'User deleted successfully!');
    }
}
